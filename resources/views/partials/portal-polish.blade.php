<style>
    @keyframes siakadFadeSlideUp {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes siakadModalPop {
        from { opacity: 0; transform: scale(0.96) translateY(6px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Sidebar polish (menyamakan Bendahara & Dosen Pengajar) */
    .sidebar {
        max-height: 100vh;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.28) transparent;
        box-shadow: 4px 0 22px rgba(15, 23, 42, 0.08);
    }
    @media (max-width: 960px) {
        .sidebar { max-height: none; }
    }

    .nav-item {
        transition: all 0.16s ease !important;
        border-radius: 9px;
    }

    .nav-item.active {
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
    }

    .logout-btn {
        transition: background 0.18s ease, transform 0.15s ease !important;
    }
    .logout-btn:hover {
        background: rgba(220, 38, 38, 0.35) !important;
    }

    /* Topbar glassmorphism */
    .topbar {
        background: rgba(255, 255, 255, 0.84) !important;
        backdrop-filter: blur(14px) saturate(160%);
        -webkit-backdrop-filter: blur(14px) saturate(160%);
        border-bottom: 1px solid rgba(226, 232, 240, 0.82) !important;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        transition: background 0.2s ease, box-shadow 0.2s ease;
    }

    /* Card entrance & hover transitions */
    .card, .stat-card, .qr-card, .rekap-card, .izin-card, .riwayat-card, .setting-card, .panel, .info-banner {
        animation: siakadFadeSlideUp 0.26s cubic-bezier(0.16, 1, 0.3, 1) both;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    /* Button tactile feel */
    button, .btn, [class*="btn-"] {
        transition: all 0.16s ease;
    }
    button:active, .btn:active, [class*="btn-"]:active {
        transform: scale(0.98);
    }

    /* Input & table transitions */
    input, select, textarea {
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }

    tbody tr {
        transition: background-color 0.14s ease;
    }

    /* Modal blur & pop */
    .modal-backdrop {
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
    }
    .modal-backdrop.open .modal-box,
    .modal-backdrop.open .modal {
        animation: siakadModalPop 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
</style>
