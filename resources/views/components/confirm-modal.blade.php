<div id="confirm-modal"
     onclick="if (event.target === this) closeConfirmModal()"
     class="fixed inset-0 z-[110] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">

        <!-- Icon -->
        <div id="confirm-modal-icon"
             class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-5">
            !
        </div>

        <!-- Title -->
        <h3 id="confirm-modal-title"
            class="text-lg font-bold text-slate-900">
            Are you sure?
        </h3>

        <!-- Message -->
        <p id="confirm-modal-message"
           class="text-sm text-slate-500 mt-2">
            Please confirm this action.
        </p>

        <!-- Actions -->
        <div class="flex justify-end gap-3 mt-7">

            <button type="button"
                    onclick="closeConfirmModal()"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium transition">
                Cancel
            </button>

            <button type="button"
                    id="confirm-modal-button"
                    onclick="confirmModalAction()"
                    class="px-4 py-2.5 rounded-xl font-semibold text-white transition">
                Confirm
            </button>

        </div>

    </div>

</div>