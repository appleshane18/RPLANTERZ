<style>
    :root {
        --agri: #1f7a2e;
        --agri-dark: #0f5a1f;
        --sky: #0b6ea8;
        --amber: #d97706;
        --rose: #dc2626;
        --violet: #5b21b6;
        --teal: #0f766e;
        --ink: #0f172a;
    }

    html { font-size: 16.5px; }
    body {
        color: #0f172a;
        font-size: 1rem;
        line-height: 1.55;
        background:
            radial-gradient(1200px 420px at 0% -10%, rgba(31, 122, 46, 0.14), transparent 55%),
            radial-gradient(900px 360px at 100% 0%, rgba(11, 110, 168, 0.12), transparent 50%),
            #eef3ee;
    }
    h1, h2, h3, h4 { color: #0b1726; letter-spacing: -0.01em; }
    p, td, th, label, small, span, a, button, input, select, textarea {
        font-size: inherit;
    }

    .soft-card {
        border: 1px solid #c9d6c9;
        background: #ffffff;
        border-radius: 1.1rem;
        box-shadow: 0 10px 28px rgba(15, 50, 28, 0.1);
    }

    .section-kicker {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #157a28;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-height: 2.9rem;
        padding: 0.7rem 1.15rem;
        border-radius: 0.9rem;
        font-size: 0.95rem;
        font-weight: 800;
        letter-spacing: 0.01em;
        transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        color: #fff;
    }
    .btn:hover { transform: translateY(-1px); }
    .btn:active { transform: translateY(0); }

    .btn-primary {
        background: linear-gradient(135deg, #22a03a, #0f5a1f);
        box-shadow: 0 12px 24px rgba(15, 90, 31, 0.35);
    }
    .btn-sky {
        background: linear-gradient(135deg, #1490d0, #0b5f90);
        box-shadow: 0 12px 24px rgba(11, 95, 144, 0.32);
    }
    .btn-amber {
        background: linear-gradient(135deg, #f59e0b, #b45309);
        box-shadow: 0 12px 24px rgba(180, 83, 9, 0.3);
    }
    .btn-rose {
        background: linear-gradient(135deg, #ef4444, #b91c1c);
        box-shadow: 0 12px 24px rgba(185, 28, 28, 0.3);
    }
    .btn-teal {
        background: linear-gradient(135deg, #14b8a6, #0f766e);
        box-shadow: 0 12px 24px rgba(15, 118, 110, 0.3);
    }
    .btn-violet {
        background: linear-gradient(135deg, #7c3aed, #5b21b6);
        box-shadow: 0 12px 24px rgba(91, 33, 182, 0.3);
    }

    .btn-ghost {
        background: #fff;
        border-color: #b7c7b7;
        color: #1e293b;
        box-shadow: none;
    }
    .btn-ghost:hover { background: #f3faf3; border-color: #8fb48f; }

    .btn-outline-agri {
        background: #fff;
        border-color: #2f9e42;
        color: #0f5a1f;
        box-shadow: none;
    }
    .btn-outline-agri:hover { background: #e7f8ea; }

    .btn-sm {
        min-height: 2.4rem;
        padding: 0.45rem 0.9rem;
        font-size: 0.86rem;
        border-radius: 0.8rem;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border-radius: 999px;
        padding: 0.4rem 0.85rem;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
    .chip-green { background: #d9f5de; color: #0f5a1f; }
    .chip-amber { background: #ffe8bf; color: #92400e; }
    .chip-rose { background: #fecaca; color: #991b1b; }
    .chip-sky { background: #cfeeff; color: #075985; }
    .chip-violet { background: #e9d5ff; color: #5b21b6; }
    .chip-teal { background: #ccfbf1; color: #115e59; }
    .chip-slate { background: #e2e8f0; color: #334155; }

    .icon-tile {
        display: grid;
        place-items: center;
        width: 3rem;
        height: 3rem;
        border-radius: 0.95rem;
        flex: none;
        font-weight: 800;
    }
    .tile-green { background: #c9efd0; color: #0f5a1f; }
    .tile-sky { background: #bfe6fb; color: #0b5f90; }
    .tile-amber { background: #ffd89a; color: #92400e; }
    .tile-rose { background: #fecaca; color: #991b1b; }
    .tile-violet { background: #ddd6fe; color: #5b21b6; }
    .tile-teal { background: #99f6e4; color: #115e59; }

    .kpi-card { position: relative; overflow: hidden; }
    .kpi-card::after {
        content: "";
        position: absolute;
        right: -18px;
        top: -18px;
        width: 96px;
        height: 96px;
        border-radius: 999px;
        opacity: 0.22;
        background: currentColor;
    }

    .field {
        width: 100%;
        height: 2.9rem;
        border-radius: 0.9rem;
        border: 1.5px solid #aebfaf;
        background: #fff;
        padding: 0 1rem;
        font-size: 1rem;
        color: #0f172a;
        outline: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .field:focus {
        border-color: #1f7a2e;
        box-shadow: 0 0 0 4px rgba(31, 122, 46, 0.16);
    }
    textarea.field {
        height: auto;
        padding-top: 0.8rem;
        padding-bottom: 0.8rem;
    }

    .toggle {
        position: relative;
        width: 3.25rem;
        height: 1.8rem;
        border-radius: 999px;
        border: 0;
        cursor: pointer;
        background: #94a3b8;
        transition: background .2s ease;
        flex: none;
    }
    .toggle::after {
        content: "";
        position: absolute;
        top: 0.2rem;
        left: 0.2rem;
        width: 1.4rem;
        height: 1.4rem;
        border-radius: 999px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.25);
        transition: transform .2s ease;
    }
    .toggle.is-on { background: linear-gradient(135deg, #22c55e, #15803d); }
    .toggle.is-on::after { transform: translateX(1.4rem); }
    .toggle.is-off { background: linear-gradient(135deg, #94a3b8, #475569); }
    .toggle-label {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 0.9rem;
        font-weight: 800;
    }

    .export-menu { position: relative; display: inline-block; }
    .export-menu__list {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 0.4rem);
        z-index: 40;
        min-width: 12rem;
        border-radius: 0.9rem;
        border: 1px solid #c9d6c9;
        background: #fff;
        box-shadow: 0 16px 36px rgba(15, 50, 28, 0.16);
        overflow: hidden;
    }
    .export-menu.is-open .export-menu__list { display: block; }
    .export-menu__list button {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.85rem 1rem;
        border: 0;
        background: #fff;
        color: #0f172a;
        font-size: 0.95rem;
        font-weight: 700;
        text-align: left;
        cursor: pointer;
    }
    .export-menu__list button:hover { background: #eef8ef; color: #0f5a1f; }

    .doc-sheet {
        background: #fff;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        border-radius: 1rem;
        padding: 1.5rem;
    }
    .doc-sheet table { width: 100%; border-collapse: collapse; }
    .doc-sheet th, .doc-sheet td {
        border-bottom: 1px solid #e2e8f0;
        padding: 0.7rem 0.45rem;
        text-align: left;
        font-size: 0.98rem;
    }
    .doc-sheet th { font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; }

    .user-menu { position: relative; }
    .user-menu__button {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        border-radius: 999px;
        border: 1.5px solid #b7c7b7;
        background: #fff;
        padding: 0.28rem 0.7rem 0.28rem 0.28rem;
        cursor: pointer;
        transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
    }
    .user-menu__button:hover,
    .user-menu.is-open .user-menu__button {
        border-color: #2f9e42;
        background: #f3faf3;
        box-shadow: 0 8px 18px rgba(15, 90, 31, 0.12);
    }
    .user-menu__panel {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 0.45rem);
        z-index: 50;
        width: 15.5rem;
        overflow: hidden;
        border-radius: 1rem;
        border: 1px solid #c9d6c9;
        background: #fff;
        box-shadow: 0 18px 40px rgba(15, 50, 28, 0.16);
    }
    .user-menu.is-open .user-menu__panel { display: block; }
    .user-menu__panel form button,
    .user-menu__panel a {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        border: 0;
        background: transparent;
        padding: 0.9rem 1rem;
        color: #0f172a;
        font-size: 0.95rem;
        font-weight: 700;
        text-align: left;
        cursor: pointer;
        text-decoration: none;
    }
    .user-menu__panel form button:hover,
    .user-menu__panel a:hover {
        background: #eef8ef;
        color: #0f5a1f;
    }
    .user-menu__panel .danger:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .page-shell { animation: rise .35s ease; }
    @keyframes rise {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media print {
        @page { margin: 12mm; }
        html, body {
            background: #fff !important;
            font-size: 12pt !important;
            color: #000 !important;
        }
        .no-print,
        aside,
        header,
        .export-menu,
        .user-menu,
        #sidebar,
        #sidebarBackdrop,
        #openSidebar,
        #closeSidebar,
        .lg\:ml-\[270px\],
        .lg\:ml-\[280px\] {
            display: none !important;
        }
        .min-h-screen.lg\:ml-\[270px\],
        .min-h-screen.lg\:ml-\[280px\],
        .lg\:ml-\[270px\],
        .lg\:ml-\[280px\] {
            margin-left: 0 !important;
        }
        .doc-sheet,
        .soft-card,
        #exportableDocument {
            box-shadow: none !important;
            border: 0 !important;
            background: #fff !important;
        }
        a[href]::after { content: ""; }
        .btn { display: none !important; }
    }
</style>
