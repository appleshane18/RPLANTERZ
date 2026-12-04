{{-- Shared cashier confirm / alert pop-up --}}
<div id="cashierDialog"
    class="fixed inset-0 z-[95] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
    role="dialog" aria-modal="true" aria-labelledby="cashierDialogTitle" aria-hidden="true">
    <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="border-b border-slate-100 px-6 py-5">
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
        <div id="cashierDialogDetails" class="hidden border-b border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-700"></div>
        <div class="flex flex-col-reverse gap-3 px-6 py-5 sm:flex-row sm:justify-end">
            <button id="cashierDialogCancel" type="button" class="btn btn-ghost min-w-[7.5rem]">
                Cancel
            </button>
            <button id="cashierDialogConfirm" type="button" class="btn btn-primary min-w-[7.5rem]">
                Confirm
            </button>
        </div>
    </div>
</div>
