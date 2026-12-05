@php
    $roleLabel = $roleLabel ?? 'User';
    $mode = $mode ?? 'direct'; // direct | confirm
@endphp
<div class="user-menu no-print" data-user-menu>
    <button type="button" class="user-menu__button" data-user-menu-toggle aria-haspopup="true" aria-expanded="false">
        <span class="grid h-10 w-10 place-items-center rounded-full bg-agri-100 text-xs font-extrabold text-agri-700">
            {{ $initials }}
        </span>
        <span class="hidden min-w-0 text-left sm:block">
            <strong class="block truncate text-sm text-slate-900">{{ $displayName }}</strong>
            <small class="block text-xs text-slate-500">{{ $roleLabel }}</small>
        </span>
        <i data-lucide="chevron-down" class="mr-1 h-4 w-4 text-slate-500"></i>
    </button>

    <div class="user-menu__panel" role="menu">
        <div class="border-b border-slate-100 px-4 py-3 sm:hidden">
            <strong class="block text-sm text-slate-900">{{ $displayName }}</strong>
            <small class="text-xs text-slate-500">{{ $roleLabel }}</small>
        </div>
        @if ($mode === 'confirm')
            <button type="button" class="user-menu__item danger" data-user-logout-confirm role="menuitem">
                <i data-lucide="log-out" class="h-4 w-4"></i>
                Log Out
            </button>
        @else
            <form method="POST" action="{{ route('logout') }}" data-user-logout-form>
                @csrf
                <button type="submit" class="user-menu__item danger" role="menuitem">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                    Log Out
                </button>
            </form>
        @endif
    </div>
</div>
