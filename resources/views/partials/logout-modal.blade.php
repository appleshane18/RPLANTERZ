@php
    $logoutTitle = $logoutTitle ?? 'Log out?';
    $logoutMessage = $logoutMessage ?? 'You will be signed out of RPLANTERZ on this device.';
    $logoutConfirm = $logoutConfirm ?? 'Log Out';
    $logoutCancel = $logoutCancel ?? 'Stay';
@endphp
<div id="appLogoutModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/55 p-4 backdrop-blur-sm"
    data-logout-modal
    aria-hidden="true">
    <section role="dialog" aria-modal="true" aria-labelledby="appLogoutTitle"
        class="max-h-[min(90dvh,100%)] w-full max-w-md overflow-y-auto rounded-3xl bg-white p-6 text-center shadow-2xl sm:p-7">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-rose-50 text-rose-600">
            <i data-lucide="log-out" class="h-8 w-8"></i>
        </span>
        <h2 id="appLogoutTitle" class="mt-5 text-2xl font-extrabold text-slate-900">{{ $logoutTitle }}</h2>
        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $logoutMessage }}</p>
        <div class="mt-6 grid gap-3 sm:grid-cols-2">
            <button type="button" data-logout-cancel
                class="h-11 rounded-xl border border-slate-300 text-sm font-bold text-slate-700 hover:bg-slate-50">
                {{ $logoutCancel }}
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="h-11 w-full rounded-xl bg-rose-600 text-sm font-bold text-white hover:bg-rose-700">
                    {{ $logoutConfirm }}
                </button>
            </form>
        </div>
    </section>
</div>
