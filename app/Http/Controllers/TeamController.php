<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\TeamInvitation;
use App\Models\TeamMembership;

class TeamController extends Controller
{

    public function index()
    {
        $teams = auth()->user()->teams;

        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        // Create a new team
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        DB::transaction(function () use ($request, $validated) {

            $team = $request->user()->createdTeams()->create($validated);

        TeamMembership::create([
            'team_id' => $team->id,
            'user_id' => auth()->id(),
            'role' => 'owner',
        ]);

        });

        return redirect()
            ->route('teams.index')
            ->with('success', 'Team created successfully.');        
    }

    public function show($id)
    {
        $team = auth()->user()
            ->teams()
            ->with(['creator', 'members'])
            ->findOrFail($id);

        return view('teams.show', compact('team'));
    }

    public function addMember(Request $request, $id)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);
        $team = auth()->user()->teams()->where('teams.id', $id)->firstOrFail();

        if ($team->pivot->role !== 'owner') {
            abort(403);
        }
        
        $user = User::where('email', $validated['email'])->firstOrFail();
        
        if ($team->members()->where('users.id', $user->id)->exists()) {
            return back()->withErrors([
                'email' => 'This user is already a member of the team.',
            ])->withInput();
        }
        $membership = TeamMembership::withTrashed()->firstOrNew([
            'team_id' => $team->id,
            'user_id' => $user->id,
        ]);

        $membership->role = 'member';

        if ($membership->exists && $membership->trashed()) {
            $membership->restore();
        } else {
            $membership->save();
        }

        return redirect()
            ->route('teams.show', $team->id)
            ->with('success', 'Member added successfully.');        
    }

    public function inviteMember(Request $request, $id)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $team = auth()->user()->teams()
            ->where('teams.id', $id)
            ->firstOrFail();

        if ($team->pivot->role !== 'owner') {
            abort(403);
        }

        $token = Str::random(64);
        $expiresAt = now()->addDays(7);

        $team->invitations()->create([
            'invited_by' => auth()->id(),
            'email' => $validated['email'],
            'token' => $token,
            'expires_at' => $expiresAt,
        ]);

        return redirect()
            ->route('teams.show', $team->id)
            ->with('success', 'Invitation created successfully.')
            ->with('invitation_link', route('invitations.show', $token));
    }

    public function showInvitation($token)
    {
        $invitation = TeamInvitation::where('token', $token)->firstOrFail();

        if ($invitation->status !== 'pending' || $invitation->expires_at->isPast()) {
            abort(410, 'This invitation is no longer valid.');
        }

        $invitation->load('team');

        return view('invitations.show', compact('invitation'));        
    }

    public function acceptInvitation($token)
    {
        $invitation = DB::transaction(function () use ($token) {

            $invitation = TeamInvitation::where('token', $token)
                ->lockForUpdate()
                ->firstOrFail();

            if ($invitation->status !== 'pending' || $invitation->expires_at->isPast()) {
                abort(410, 'This invitation is no longer valid.');
            }

            if (strtolower(auth()->user()->email) !== strtolower($invitation->email)) {
                abort(403, 'This invitation belongs to another email address.');
            }

            $membership = TeamMembership::withTrashed()->firstOrNew([
                'team_id' => $invitation->team_id,
                'user_id' => auth()->id(),
            ]);

            $membership->role = 'member';

            if ($membership->exists && $membership->trashed()) {
                $membership->restore();
            } else {
                $membership->save();
            }

            $invitation->update([
                'status' => 'accepted',
                'accepted_at' => now(),
            ]);

            return $invitation;
        });

        return redirect()
            ->route('teams.show', $invitation->team_id)
            ->with('success', 'You have successfully joined the team.');
    }

    public function removeMember($id, $userId)
    {
        $team = auth()->user()
            ->teams()
            ->where('teams.id', $id)
            ->firstOrFail();

        if ($team->pivot->role !== 'owner') {
            abort(403);
        }
        $membership = TeamMembership::where('team_id', $team->id)
            ->where('user_id', $userId)
            ->firstOrFail();

        if ($membership->role === 'owner') {
            return back()->withErrors([
                'member' => 'The team owner cannot be removed.',
            ]);
        }
        $membership->delete();

        $team->tasks->each(function ($task) use ($userId) {
            $task->assignees()->detach($userId);
        });

        return redirect()
            ->route('teams.show', $team->id)
            ->with('success', 'Member removed successfully.');                
    }

    public function leaveTeam($id)
    {
        $team = auth()->user()
            ->teams()
            ->where('teams.id', $id)
            ->firstOrFail();

        if ($team->pivot->role === 'owner') {
            return back()->withErrors([
                'team' => 'The team owner cannot leave the team.',
            ]);
        }

        $membership = TeamMembership::where('team_id', $team->id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $membership->delete();

        $team->tasks->each(function ($task) use ($membership) {
            $task->assignees()->detach($membership->user_id);
        });

        return redirect()
            ->route('teams.index')
            ->with('success', 'You have successfully left the team.');
    }

        public function transferOwnership($id, Request $request)
        {
            $team = auth()->user()
                ->teams()
                ->where('teams.id', $id)
                ->firstOrFail();

            if ($team->pivot->role !== 'owner') {
                abort(403);
            }

            $validated = $request->validate([
                'user_id' => ['required', 'integer', 'exists:users,id'],
            ]);

            $newOwner = TeamMembership::where('team_id', $team->id)
                ->where('user_id', $validated['user_id'])
                ->firstOrFail();

            if ($newOwner->user_id === auth()->id()) {
                return back()->withErrors([
                    'user_id' => 'You are already the owner of this team.',
                ]);
            }

            DB::transaction(function () use ($team, $newOwner) {

                $currentOwner = TeamMembership::where('team_id', $team->id)
                    ->where('user_id', auth()->id())
                    ->lockForUpdate()
                    ->firstOrFail();

                $newOwner = TeamMembership::where('team_id', $team->id)
                    ->where('user_id', $newOwner->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $currentOwner->update([
                    'role' => 'member',
                ]);

                $newOwner->update([
                    'role' => 'owner',
                ]);
            });

            return redirect()
                ->route('teams.show', $team->id)
                ->with('success', 'Team ownership transferred successfully.');
        }
}
