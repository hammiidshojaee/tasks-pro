<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'created_by',
    ];

    // User who created the team
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Team members
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['role', 'deleted_at'])
            ->withTimestamps()
            ->wherePivotNull('deleted_at');
    }

    //retrun Team members from memberships
    public function memberships(): HasMany
    {
        return $this->hasMany(TeamMembership::class, 'team_id');
    }    

    // Tasks belonging to this team
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    // Invitations belonging to this team
    public function invitations(): HasMany
    {
        return $this->hasMany(TeamInvitation::class);
    }
}
