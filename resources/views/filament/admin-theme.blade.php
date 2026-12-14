{{-- Tema dashboard Filament: terang, bersih, kartu statistik berwarna. Dipasang lewat render hook (tanpa build Vite). --}}
<style>
    /* ===== Latar & kerangka ===== */
    html:not(.dark) .fi-body { background-color: #f4f7f5; }
    html:not(.dark) .fi-sidebar { background-color: #fff; }
    html:not(.dark) .fi-topbar > nav { background-color: #fff; }

    .fi-header-heading { font-weight: 800; letter-spacing: -0.01em; }

    /* ===== Sidebar ===== */
    .fi-sidebar-group-label { font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .fi-sidebar-item-button { border-radius: .75rem; transition: background-color .2s ease, color .2s ease; }
    .fi-sidebar-item.fi-active > .fi-sidebar-item-button,
    .fi-sidebar-item-active > .fi-sidebar-item-button { position: relative; font-weight: 700; }
    .fi-sidebar-item.fi-active > .fi-sidebar-item-button::before,
    .fi-sidebar-item-active > .fi-sidebar-item-button::before {
        content: ''; position: absolute; left: -1.5rem; top: 20%; bottom: 20%; width: 4px;
        border-radius: 0 4px 4px 0; background: #16a34a;
    }

    /* ===== Kartu umum ===== */
    .fi-section, .fi-ta-ctn { border-radius: 1rem; box-shadow: 0 1px 3px rgba(16, 35, 26, .05); }
    .fi-section-header-heading { font-weight: 700; }

    /* ===== Kartu statistik berwarna ===== */
    .fi-wi-stats-overview-stat.stat-card {
        position: relative; overflow: hidden; border: 0 !important; border-radius: 1rem;
        box-shadow: 0 8px 20px -10px rgba(16, 35, 26, .35); --tw-ring-shadow: 0 0 #0000 !important;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .fi-wi-stats-overview-stat.stat-card:hover { transform: translateY(-3px); box-shadow: 0 16px 28px -12px rgba(16, 35, 26, .45); }
    .stat-card.stat-green  { background: linear-gradient(135deg, #15803d, #22c55e) !important; }
    .stat-card.stat-blue   { background: linear-gradient(135deg, #1d4ed8, #38bdf8) !important; }
    .stat-card.stat-purple { background: linear-gradient(135deg, #6d28d9, #a78bfa) !important; }
    .stat-card.stat-orange { background: linear-gradient(135deg, #c2410c, #fb923c) !important; }

    .stat-card, .stat-card * { color: #fff !important; }
    .stat-card .fi-wi-stats-overview-stat-label { opacity: .92; font-size: .8rem; font-weight: 600; }
    .stat-card .fi-wi-stats-overview-stat-value { font-size: 2rem; line-height: 2.4rem; font-weight: 800; letter-spacing: -0.02em; }
    .stat-card .fi-wi-stats-overview-stat-description {
        opacity: .95; font-size: .78rem; margin-top: .75rem; padding-top: .65rem; border-top: 1px solid rgba(255, 255, 255, .28);
    }
    .stat-card::after {
        content: ''; position: absolute; top: 1.1rem; right: 1.1rem; width: 2.75rem; height: 2.75rem;
        background-repeat: no-repeat; background-position: center; background-size: contain; opacity: .9;
    }
    .stat-card.stat-green::after  { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2'/%3E%3Ccircle cx='9' cy='7' r='4'/%3E%3Cpath d='M22 21v-2a4 4 0 0 0-3-3.87'/%3E%3Cpath d='M16 3.13a4 4 0 0 1 0 7.75'/%3E%3C/svg%3E"); }
    .stat-card.stat-blue::after   { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z'/%3E%3Cpath d='M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12'/%3E%3C/svg%3E"); }
    .stat-card.stat-purple::after { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1'/%3E%3Cpath d='M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4'/%3E%3C/svg%3E"); }
    .stat-card.stat-orange::after { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z'/%3E%3Cpath d='M3 6h18'/%3E%3Cpath d='M16 10a4 4 0 0 1-8 0'/%3E%3C/svg%3E"); }

    @media (prefers-reduced-motion: reduce) {
        .fi-wi-stats-overview-stat.stat-card { transition: none; }
        .fi-wi-stats-overview-stat.stat-card:hover { transform: none; }
    }
</style>
