{{-- Shared cashier confirm / alert pop-up --}}
<div id="cashierDialog"
    class="fixed inset-0 z-[95] hidden items-end justify-center bg-slate-950/60 p-0 backdrop-blur-sm sm:items-center sm:p-4"
    role="dialog" aria-modal="true" aria-labelledby="cashierDialogTitle" aria-hidden="true">
    <div class="max-h-[min(90dvh,100%)] w-full max-w-md overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <div class="flex items-start gap-3">
                <span id="cashierDialogIcon"
                    class="grid h-11 w-11 flex-none place-items-center rounded-full bg-agri-50 text-agri-700">
                    <i data-lucide="circle-help" class="h-5 w-5"></i>
                </span>
                <div class="min-w-0">
                    <h2 id="cashierDialogTitle" class="text-lg font-extrabold text-slate-900">Confirm</h2>
                    <p id="cashierDialogMessage" class="mt-1 text-sm leading-6 text-slate-500"></p>
                </div>
            </div>
        </div>
        <div id="cashierDialogDetails" class="hidden border-b border-slate-100 bg-slate-50 px-5 py-4 text-sm text-slate-700 sm:px-6"></div>
        <div class="flex flex-col-reverse gap-3 px-5 py-5 safe-pb sm:flex-row sm:justify-end sm:px-6">
            <button id="cashierDialogCancel" type="button" class="btn btn-ghost w-full sm:min-w-[7.5rem] sm:w-auto">
                Cancel
            </button>
            <button id="cashierDialogConfirm" type="button" class="btn btn-primary w-full sm:min-w-[7.5rem] sm:w-auto">
                Confirm
            </button>
        </div>
    </div>
</div>
