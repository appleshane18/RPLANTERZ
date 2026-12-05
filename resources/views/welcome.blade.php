<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>RPLANTERZ | RBS Planterz Agri-Supply</title>
    <meta name="description" content="Browse agricultural products and explore the RPLANTERZ system for sales, inventory, finance, and BIR reference reporting across Kabacan and M'lang." />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        field: {
                            50: '#f3f8f3',
                            100: '#e3efe4',
                            200: '#c5dcc8',
                            400: '#4f9a58',
                            500: '#2f7d3a',
                            600: '#246b32',
                            700: '#1b5428',
                            800: '#143f20',
                            900: '#0d2c16',
                            950: '#071810',
                        },
                        soil: {
                            400: '#c4a574',
                            500: '#a8844f',
                        },
                    },
                    fontFamily: {
                        display: ['"Bricolage Grotesque"', 'Georgia', 'serif'],
                        sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    maxWidth: {
                        shell: '72rem',
                    },
                },
            },
        };
    </script>

    <style>
        :root {
            --shell: 72rem;
            --gutter: clamp(1.5rem, 5vw, 2.75rem);
            --section-y: clamp(4.5rem, 10vw, 7rem);
            --header-h: 4.5rem;
            --ink: #132418;
            --muted: #5a6b5f;
            --line: rgba(19, 36, 24, 0.1);
            --field: #246b32;
            --field-deep: #0d2c16;
            --glow: rgba(79, 154, 88, 0.35);
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: calc(var(--header-h) + 0.75rem);
        }

        body {
            margin: 0;
            min-width: 320px;
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 8% -10%, rgba(79, 154, 88, 0.14), transparent 60%),
                radial-gradient(700px 380px at 100% 8%, rgba(168, 132, 79, 0.1), transparent 55%),
                #f7faf7;
            font-family: Figtree, ui-sans-serif, system-ui, sans-serif;
        }

        .shell {
            width: min(100% - (var(--gutter) * 2), var(--shell));
            margin-inline: auto;
        }

        .section {
            padding-block: var(--section-y);
        }

        .nav-link {
            position: relative;
            color: #3d4f42;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            transition: color 0.25s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -0.35rem;
            width: 100%;
            height: 2px;
            background: var(--field);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.28s ease;
        }

        .nav-link:hover,
        .nav-link.is-active {
            color: var(--field);
        }

        .nav-link:hover::after,
        .nav-link.is-active::after {
            transform: scaleX(1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 2.85rem;
            padding: 0.7rem 1.35rem;
            border-radius: 0.65rem;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .btn:hover { transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }

        .btn-primary {
            background: linear-gradient(180deg, #348a42, #246b32);
            color: #fff;
            box-shadow: 0 12px 28px rgba(36, 107, 50, 0.28);
        }

        .btn-primary:hover { background: linear-gradient(180deg, #2f7d3a, #1b5428); }

        .btn-ghost {
            border: 1.5px solid rgba(255, 255, 255, 0.55);
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
        }

        .btn-ghost:hover {
            background: #fff;
            color: var(--field-deep);
            border-color: #fff;
        }

        .btn-outline {
            border: 1.5px solid var(--field);
            color: var(--field-deep);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--field);
            color: #fff;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 50;
            height: var(--header-h);
            border-bottom: 1px solid transparent;
            background: transparent;
            transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, color 0.3s ease;
        }

        .site-header .brand-title { color: #e8f6ea; }
        .site-header .brand-sub { color: rgba(232, 246, 234, 0.7); }
        .site-header .brand-icon {
            background: rgba(255, 255, 255, 0.14);
            color: #b7ebba;
        }
        .site-header .nav-link { color: rgba(255, 255, 255, 0.82); }
        .site-header .nav-link:hover,
        .site-header .nav-link.is-active { color: #fff; }
        .site-header .nav-link::after { background: #9fdd9a; }
        .site-header .btn-outline {
            border-color: rgba(255, 255, 255, 0.45);
            color: #fff;
        }
        .site-header .btn-outline:hover {
            background: #fff;
            color: var(--field-deep);
            border-color: #fff;
        }
        .site-header #menuOpen {
            border-color: rgba(255, 255, 255, 0.35);
            color: #fff;
        }

        .site-header.is-scrolled {
            background: rgba(255, 255, 255, 0.94);
            border-bottom-color: var(--line);
            box-shadow: 0 10px 30px rgba(13, 44, 22, 0.06);
            backdrop-filter: blur(14px);
        }

        .site-header.is-scrolled .brand-title { color: #1b5428; }
        .site-header.is-scrolled .brand-sub { color: rgba(19, 36, 24, 0.5); }
        .site-header.is-scrolled .brand-icon {
            background: #e3efe4;
            color: #246b32;
        }
        .site-header.is-scrolled .nav-link { color: #3d4f42; }
        .site-header.is-scrolled .nav-link:hover,
        .site-header.is-scrolled .nav-link.is-active { color: var(--field); }
        .site-header.is-scrolled .nav-link::after { background: var(--field); }
        .site-header.is-scrolled .btn-outline {
            border-color: var(--field);
            color: var(--field-deep);
        }
        .site-header.is-scrolled .btn-outline:hover {
            background: var(--field);
            color: #fff;
        }
        .site-header.is-scrolled #menuOpen {
            border-color: #c5dcc8;
            color: #1b5428;
        }

        /* Pull hero under sticky header so first paint is one composition */
        .hero {
            position: relative;
            isolation: isolate;
            margin-top: calc(var(--header-h) * -1);
            padding-top: var(--header-h);
            min-height: 100svh;
            display: grid;
            align-items: end;
            overflow: hidden;
            color: #fff;
        }

        .hero__media,
        .hero__shade {
            position: absolute;
            inset: 0;
            z-index: -1;
        }

        .hero__media {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: scale(1.04);
            animation: heroDrift 18s ease-in-out infinite alternate;
        }

        .hero__shade {
            background:
                linear-gradient(105deg, rgba(7, 24, 16, 0.78) 6%, rgba(13, 44, 22, 0.48) 52%, rgba(7, 24, 16, 0.28) 100%),
                linear-gradient(180deg, rgba(7, 24, 16, 0.18) 0%, rgba(7, 24, 16, 0.66) 100%);
        }

        .hero__copy {
            width: min(100% - (var(--gutter) * 2), var(--shell));
            margin: 0 auto;
            padding: clamp(3.5rem, 11vh, 6.5rem) 0 clamp(3.25rem, 8vh, 5rem);
        }

        .brand-mark {
            font-family: 'Bricolage Grotesque', Georgia, serif;
            font-weight: 800;
            letter-spacing: 0.04em;
            line-height: 0.95;
            font-size: clamp(2.9rem, 7.5vw, 5.6rem);
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #9fdd9a;
        }

        .section-title {
            font-family: 'Bricolage Grotesque', Georgia, serif;
            font-weight: 700;
            font-size: clamp(1.85rem, 3.6vw, 2.75rem);
            letter-spacing: -0.02em;
            line-height: 1.1;
            color: var(--field-deep);
        }

        .section-lead {
            margin-top: 0.85rem;
            max-width: 36rem;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.65;
        }

        .module-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: 1fr;
        }

        @media (min-width: 720px) {
            .module-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (min-width: 1024px) {
            .module-grid { grid-template-columns: repeat(3, 1fr); }
        }

        .module-item {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            padding: 1.35rem 1.25rem;
            border-top: 1px solid var(--line);
            transition: background 0.25s ease, transform 0.25s ease, border-color 0.25s ease;
        }

        .module-item:hover {
            background: rgba(36, 107, 50, 0.04);
            border-top-color: rgba(36, 107, 50, 0.35);
            transform: translateY(-2px);
        }

        .module-icon {
            display: grid;
            place-items: center;
            width: 2.6rem;
            height: 2.6rem;
            border-radius: 0.75rem;
            background: #e5f2e7;
            color: var(--field);
        }

        .step-rail {
            display: grid;
            gap: 1.25rem;
        }

        @media (min-width: 900px) {
            .step-rail {
                grid-template-columns: repeat(3, 1fr);
                gap: 1.5rem;
            }
        }

        .step {
            position: relative;
            padding: 1.5rem 0 0;
        }

        .step-num {
            font-family: 'Bricolage Grotesque', Georgia, serif;
            font-size: 2.5rem;
            font-weight: 800;
            color: rgba(36, 107, 50, 0.18);
            line-height: 1;
        }

        .branch-panel {
            display: grid;
            gap: 1.25rem;
        }

        @media (min-width: 860px) {
            .branch-panel { grid-template-columns: 1.1fr 0.9fr; align-items: stretch; }
        }

        .branch-card {
            padding: 1.5rem 0;
            border-top: 1px solid var(--line);
        }

        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: none;
        }

        .reveal-delay-1 { transition-delay: 0.08s; }
        .reveal-delay-2 { transition-delay: 0.16s; }
        .reveal-delay-3 { transition-delay: 0.24s; }

        .mobile-drawer {
            position: fixed;
            inset: 0;
            z-index: 60;
            pointer-events: none;
        }

        .mobile-drawer.is-open { pointer-events: auto; }

        .mobile-drawer__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(7, 24, 16, 0.45);
            opacity: 0;
            transition: opacity 0.28s ease;
        }

        .mobile-drawer.is-open .mobile-drawer__backdrop { opacity: 1; }

        .mobile-drawer__panel {
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            width: min(20rem, 88vw);
            background: #fff;
            padding: max(1.25rem, env(safe-area-inset-top, 0px)) 1.25rem max(1.25rem, env(safe-area-inset-bottom, 0px));
            transform: translateX(100%);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: -20px 0 50px rgba(7, 24, 16, 0.12);
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .mobile-drawer.is-open .mobile-drawer__panel { transform: none; }

        .mobile-link {
            display: block;
            padding: 0.9rem 0.65rem;
            border-radius: 0.6rem;
            font-weight: 600;
            color: #2b3b31;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .mobile-link:hover {
            background: #eef6ef;
            color: var(--field);
        }

        @keyframes heroDrift {
            from { transform: scale(1.04) translate3d(0, 0, 0); }
            to { transform: scale(1.08) translate3d(-1.2%, -0.8%, 0); }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .hero__media { animation: none; }
            .reveal { opacity: 1; transform: none; transition: none; }
            .btn:hover { transform: none; }
        }
    </style>
</head>
<body>
    <header class="site-header" id="siteHeader">
        <div class="shell flex h-full items-center justify-between gap-4">
            <a href="#home" class="flex items-center gap-3" aria-label="RPLANTERZ home">
                <span class="brand-icon grid h-10 w-10 place-items-center rounded-full transition-colors">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 4C12 4 6 8 6 14c0 3 2 5 5 5 6 0 9-7 9-15Z"></path>
                        <path d="M4 21c2-6 6-9 12-12"></path>
                    </svg>
                </span>
                <span>
                    <strong class="brand-title block font-display text-[1.05rem] font-extrabold tracking-[0.08em] transition-colors">RPLANTERZ</strong>
                    <small class="brand-sub block text-[0.78rem] font-semibold transition-colors">RBS Planterz Agri-Supply</small>
                </span>
            </a>

            <nav class="hidden items-center gap-5 xl:gap-6 lg:flex" aria-label="Main navigation">
                <a href="#home" class="nav-link is-active" data-nav>Home</a>
                <a href="#features" class="nav-link" data-nav>Features</a>
                <a href="#modules" class="nav-link" data-nav>Modules</a>
                <a href="#process" class="nav-link" data-nav>Process</a>
                <a href="#branches" class="nav-link" data-nav>Branches</a>
                <a href="{{ route('catalog.index') }}" class="nav-link">Catalog</a>
            </nav>

            <div class="hidden items-center gap-2 lg:flex">
                <a href="{{ route('login', ['role' => 'employee']) }}" class="btn btn-outline !min-h-10 !px-3.5 !text-[0.86rem]">Employee</a>
                <a href="{{ route('login', ['role' => 'owner']) }}" class="btn btn-primary !min-h-10 !px-3.5 !text-[0.86rem]">Owner</a>
            </div>

            <button type="button" id="menuOpen" class="grid h-10 w-10 place-items-center rounded-lg border border-field-200 text-field-700 lg:hidden" aria-label="Open menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>
            </button>
        </div>
    </header>

    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
        <div class="mobile-drawer__backdrop" data-close-menu></div>
        <aside class="mobile-drawer__panel" role="dialog" aria-label="Mobile navigation">
            <div class="mb-3 flex items-center justify-between">
                <strong class="font-display tracking-[0.08em] text-field-700">Menu</strong>
                <button type="button" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200" data-close-menu aria-label="Close menu">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"></path>
                    </svg>
                </button>
            </div>
            <a href="#home" class="mobile-link" data-close-menu>Home</a>
            <a href="#features" class="mobile-link" data-close-menu>Features</a>
            <a href="#modules" class="mobile-link" data-close-menu>Modules</a>
            <a href="#process" class="mobile-link" data-close-menu>Process</a>
            <a href="#branches" class="mobile-link" data-close-menu>Branches</a>
            <a href="{{ route('catalog.index') }}" class="mobile-link">Product Catalog</a>
            <div class="mt-auto grid gap-2 pt-6">
                <a href="{{ route('login', ['role' => 'employee']) }}" class="btn btn-outline w-full">Employee Login</a>
                <a href="{{ route('login', ['role' => 'owner']) }}" class="btn btn-primary w-full">Owner Login</a>
            </div>
        </aside>
    </div>

    <main id="home">
        <section class="hero" aria-label="Welcome">
            <img
                class="hero__media"
                src="{{ asset('assets/rplanterz-farm-landscape.png') }}"
                alt="Green agricultural fields below the mountains"
            />
            <div class="hero__shade" aria-hidden="true"></div>

            <div class="hero__copy">
                <p class="kicker reveal">
                    <span class="inline-block h-px w-8 bg-current/70"></span>
                    Welcome to
                </p>
                <h1 class="brand-mark mt-3 reveal reveal-delay-1">RPLANTERZ</h1>
                <p class="mt-3 text-lg font-semibold text-[#9fdd9a] reveal reveal-delay-1">RBS Planterz Agri-Supply</p>
                <p class="mt-5 max-w-xl text-[1.08rem] leading-relaxed text-white/90 reveal reveal-delay-2">
                    Quality farm supplies for Kabacan and M'lang — browse stock online, then pick up and pay at your branch.
                </p>
                <div class="mt-8 flex flex-col gap-3 reveal reveal-delay-3 sm:flex-row sm:flex-wrap">
                    <a href="{{ route('catalog.index') }}" class="btn btn-primary w-full sm:w-auto">
                        Browse Catalog
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="#features" class="btn btn-ghost w-full sm:w-auto">Explore the system</a>
                </div>
            </div>
        </section>

        <section id="features" class="section bg-white">
            <div class="shell">
                <div class="max-w-2xl reveal">
                    <p class="kicker !text-field-500">
                        <span class="inline-block h-px w-8 bg-current/50"></span>
                        Why farmers choose us
                    </p>
                    <h2 class="section-title mt-3">Everything you need, closer to home.</h2>
                    <p class="section-lead">Check availability before you visit. Two local branches, clear stock visibility, and a simple cash pickup flow.</p>
                </div>

                <div class="mt-12 grid gap-10 border-t border-[var(--line)] pt-10 md:grid-cols-3">
                    <article class="reveal">
                        <div class="module-icon">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-field-900">Product availability</h3>
                        <p class="mt-2 text-[0.98rem] leading-relaxed text-[var(--muted)]">Search the catalog and see what’s in stock at Kabacan or M'lang before heading out.</p>
                    </article>
                    <article class="reveal reveal-delay-1">
                        <div class="module-icon">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 10v10h16V10"></path>
                                <path d="M3 10l2-6h14l2 6"></path>
                                <path d="M9 20v-5h6v5"></path>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-field-900">Two local branches</h3>
                        <p class="mt-2 text-[0.98rem] leading-relaxed text-[var(--muted)]">Branch-specific inventory so you can choose the store closest to your farm.</p>
                    </article>
                    <article class="reveal reveal-delay-2">
                        <div class="module-icon">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 8h12l1 13H5L6 8Z"></path>
                                <path d="M9 9V6a3 3 0 0 1 6 0v3"></path>
                            </svg>
                        </div>
                        <h3 class="mt-4 font-display text-xl font-bold text-field-900">Pickup & cash payment</h3>
                        <p class="mt-2 text-[0.98rem] leading-relaxed text-[var(--muted)]">No online checkout — reserve your list, pick up in store, and pay cash at the counter.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="modules" class="section bg-field-50/80">
            <div class="shell">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl reveal">
                        <p class="kicker !text-field-500">
                            <span class="inline-block h-px w-8 bg-current/50"></span>
                            System modules
                        </p>
                        <h2 class="section-title mt-3">Built for the whole agri operation.</h2>
                        <p class="section-lead">From counter sales to inventory, accounting, and BIR reference reports — one connected platform for Owner, Cashier, and Checker.</p>
                    </div>
                    <a href="{{ route('login', ['role' => 'employee']) }}" class="btn btn-outline reveal shrink-0 self-start lg:self-auto">Staff login</a>
                </div>

                <div class="module-grid mt-12 reveal">
                    <article class="module-item">
                        <span class="module-icon" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h10M4 17h7"/><path d="m15 14 5 3-5 3v-6Z"/></svg>
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-bold text-field-900">Point of Sale</h3>
                            <p class="mt-1 text-sm leading-relaxed text-[var(--muted)]">Barcode scanning, cash & credit sales, refunds, and receipts — with offline queueing when signal drops.</p>
                        </div>
                    </article>
                    <article class="module-item">
                        <span class="module-icon" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/></svg>
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-bold text-field-900">Inventory & FIFO</h3>
                            <p class="mt-1 text-sm leading-relaxed text-[var(--muted)]">Purchases, adjustments, barcodes, stock levels, and batch costing under First-In, First-Out.</p>
                        </div>
                    </article>
                    <article class="module-item">
                        <span class="module-icon" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-bold text-field-900">Inter-branch transfers</h3>
                            <p class="mt-1 text-sm leading-relaxed text-[var(--muted)]">Move stock between Kabacan and M'lang with trust receipts and receive confirmation.</p>
                        </div>
                    </article>
                    <article class="module-item">
                        <span class="module-icon" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5V5a2 2 0 0 1 2-2h11"/><path d="M8 7h8M8 11h8M8 15h5"/><path d="M18 21V9h4"/></svg>
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-bold text-field-900">Financial management</h3>
                            <p class="mt-1 text-sm leading-relaxed text-[var(--muted)]">Journal, ledger, trial balance, statements, receivables, loans, and fixed-asset depreciation.</p>
                        </div>
                    </article>
                    <article class="module-item">
                        <span class="module-icon" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h5"/></svg>
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-bold text-field-900">BIR reference reports</h3>
                            <p class="mt-1 text-sm leading-relaxed text-[var(--muted)]">Percentage Tax (2551Q), Income Tax worksheet, Sales Book, and Annual Inventory List — form-ready downloads.</p>
                        </div>
                    </article>
                    <article class="module-item">
                        <span class="module-icon" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-bold text-field-900">Roles & controls</h3>
                            <p class="mt-1 text-sm leading-relaxed text-[var(--muted)]">Owner, Cashier, and Checker access with employee management, activity logs, and branch controls.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="process" class="section bg-white">
            <div class="shell">
                <div class="max-w-2xl reveal">
                    <p class="kicker !text-field-500">
                        <span class="inline-block h-px w-8 bg-current/50"></span>
                        Simple customer flow
                    </p>
                    <h2 class="section-title mt-3">From browse to branch in three steps.</h2>
                    <p class="section-lead">Designed for farmers who want clarity online and a fast, familiar purchase at the store.</p>
                </div>

                <div class="step-rail mt-12">
                    <article class="step reveal">
                        <p class="step-num">01</p>
                        <h3 class="mt-3 font-display text-xl font-bold text-field-900">Browse before you visit</h3>
                        <p class="mt-2 text-[0.98rem] leading-relaxed text-[var(--muted)]">Open the catalog on any device and check what’s available at each branch.</p>
                    </article>
                    <article class="step reveal reveal-delay-1">
                        <p class="step-num">02</p>
                        <h3 class="mt-3 font-display text-xl font-bold text-field-900">Pick up at your branch</h3>
                        <p class="mt-2 text-[0.98rem] leading-relaxed text-[var(--muted)]">Head to Kabacan or M'lang and collect the items you need from the floor or counter.</p>
                    </article>
                    <article class="step reveal reveal-delay-2">
                        <p class="step-num">03</p>
                        <h3 class="mt-3 font-display text-xl font-bold text-field-900">Pay in cash</h3>
                        <p class="mt-2 text-[0.98rem] leading-relaxed text-[var(--muted)]">Complete the purchase at the cashier — no online payment, no delivery tracking.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="branches" class="section">
            <div class="shell branch-panel">
                <div class="reveal rounded-2xl px-6 py-10 text-white sm:px-10 sm:py-12" style="background: linear-gradient(145deg, #0d2c16 0%, #143f20 48%, #1b5428 100%);">
                    <p class="kicker">
                        <span class="inline-block h-px w-8 bg-current/70"></span>
                        Visit us
                    </p>
                    <h2 class="mt-3 font-display text-[clamp(1.9rem,3.4vw,2.6rem)] font-extrabold leading-tight">Two branches serving Cotabato farms.</h2>
                    <p class="mt-4 max-w-lg text-base leading-relaxed text-white/75">Stock is tracked per branch so availability stays accurate. Come in for pickup and cash payment when you’re ready.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('catalog.index') }}" class="btn btn-primary">Open catalog</a>
                        <a href="{{ route('login', ['role' => 'owner']) }}" class="btn btn-ghost">Owner access</a>
                    </div>
                </div>

                <div class="reveal reveal-delay-1">
                    <article class="branch-card">
                        <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-field-500">Branch 01</p>
                        <h3 class="mt-2 font-display text-2xl font-bold text-field-900">Kabacan</h3>
                        <p class="mt-2 text-[0.98rem] text-[var(--muted)]">Kabacan, Cotabato</p>
                        <p class="mt-3 text-sm font-semibold text-field-700">In-store pickup · Cash payment</p>
                    </article>
                    <article class="branch-card">
                        <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-field-500">Branch 02</p>
                        <h3 class="mt-2 font-display text-2xl font-bold text-field-900">M'lang</h3>
                        <p class="mt-2 text-[0.98rem] text-[var(--muted)]">M'lang, Cotabato</p>
                        <p class="mt-3 text-sm font-semibold text-field-700">In-store pickup · Cash payment</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-[var(--line)] bg-white">
        <div class="shell grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-2 text-field-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 4C12 4 6 8 6 14c0 3 2 5 5 5 6 0 9-7 9-15Z"></path>
                        <path d="M4 21c2-6 6-9 12-12"></path>
                    </svg>
                    <strong class="font-display tracking-[0.08em]">RPLANTERZ</strong>
                </div>
                <p class="mt-2 text-sm text-[var(--muted)]">RBS Planterz Agri-Supply</p>
                <p class="mt-5 max-w-xs text-sm font-semibold leading-relaxed text-field-800">Growing together, harvesting success.</p>
            </div>

            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-field-500">Explore</p>
                <ul class="mt-4 space-y-2.5 text-sm font-semibold text-[#3d4f42]">
                    <li><a class="transition hover:text-field-600" href="#features">Features</a></li>
                    <li><a class="transition hover:text-field-600" href="#modules">Modules</a></li>
                    <li><a class="transition hover:text-field-600" href="#process">Process</a></li>
                    <li><a class="transition hover:text-field-600" href="{{ route('catalog.index') }}">Product catalog</a></li>
                </ul>
            </div>

            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-field-500">Staff access</p>
                <ul class="mt-4 space-y-2.5 text-sm font-semibold text-[#3d4f42]">
                    <li><a class="transition hover:text-field-600" href="{{ route('login', ['role' => 'employee']) }}">Employee login</a></li>
                    <li><a class="transition hover:text-field-600" href="{{ route('login', ['role' => 'owner']) }}">Owner login</a></li>
                </ul>
            </div>

            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-field-500">Branches</p>
                <ul class="mt-4 space-y-2.5 text-sm font-semibold text-[#3d4f42]">
                    <li>Kabacan, Cotabato</li>
                    <li>M'lang, Cotabato</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-[var(--line)]">
            <div class="shell flex flex-col gap-2 py-5 text-sm text-[var(--muted)] sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} RBS Planterz Agri-Supply. All rights reserved.</p>
                <p class="font-semibold text-field-700/70">RPLANTERZ · Capstone system</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const header = document.getElementById('siteHeader');
            const drawer = document.getElementById('mobileDrawer');
            const openBtn = document.getElementById('menuOpen');
            const navLinks = document.querySelectorAll('[data-nav]');
            const sections = ['home', 'features', 'modules', 'process', 'branches']
                .map((id) => document.getElementById(id))
                .filter(Boolean);

            function setDrawer(open) {
                drawer.classList.toggle('is-open', open);
                drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
                document.body.style.overflow = open ? 'hidden' : '';
            }

            openBtn?.addEventListener('click', () => setDrawer(true));
            drawer?.querySelectorAll('[data-close-menu]').forEach((el) => {
                el.addEventListener('click', () => setDrawer(false));
            });

            window.addEventListener('scroll', () => {
                header.classList.toggle('is-scrolled', window.scrollY > 12);
            }, { passive: true });

            const revealEls = document.querySelectorAll('.reveal');

            function revealNow(el) {
                el.classList.add('is-visible');
            }

            // Hero starts visible immediately
            document.querySelectorAll('.hero .reveal').forEach(revealNow);

            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            revealNow(entry.target);
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -4% 0px' });
                revealEls.forEach((el) => io.observe(el));

                const navIo = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const id = entry.target.id;
                        navLinks.forEach((link) => {
                            const href = link.getAttribute('href') || '';
                            link.classList.toggle('is-active', href === '#' + id);
                        });
                    });
                }, { rootMargin: '-35% 0px -55% 0px', threshold: 0 });
                sections.forEach((section) => navIo.observe(section));
            } else {
                revealEls.forEach(revealNow);
            }
        })();
    </script>
</body>
</html>
