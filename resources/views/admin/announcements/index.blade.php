@extends('admin.layouts.app')

@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')
@section('top_sub', 'Universitas Informatika & Komputer')
@section('breadcrumb', 'Pengumuman')

@push('styles')
<style>

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --color-sidebar-bg: #0e2954;
            --color-sidebar-hover: rgba(255, 255, 255, 0.08);
            --color-sidebar-active-border: rgba(255, 255, 255, 0.55);
            --color-sidebar-text: #e2e8f0;
            --color-primary-blue: #0d6efd;
            --color-bg-page: #f8fafc;
            --color-border: #e2e8f0;
            --color-text-dark: #1e293b;
            --color-text-muted: #64748b;
            --color-success: #10b981;
            --color-danger: #ef4444;
        }

        

        /* ========================================================
           SIDEBAR
           ======================================================== */
        .sidebar {
            width: 270px;
            background-color: var(--color-sidebar-bg);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            min-height: 100vh;
            position: sticky;
            top: 0;
            padding: 24px 16px 20px 16px;
            z-index: 50;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.08);
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 24px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-logo-wrap { width: 44px; height: 44px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .brand-text-col { display: flex; flex-direction: column; }
        .brand-title { font-size: 19px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff; line-height: 1.2; }
        .brand-sub1 { font-size: 11px; font-weight: 600; color: rgba(255, 255, 255, 0.85); line-height: 1.3; }
        .brand-sub2 { font-size: 9.5px; font-weight: 400; color: rgba(255, 255, 255, 0.65); line-height: 1.2; }

        .nav-menu { display: flex; flex-direction: column; gap: 6px; list-style: none; flex: 1; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            color: var(--color-sidebar-text);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .nav-item:hover { background-color: var(--color-sidebar-hover); color: #ffffff; }
        .nav-item.active {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: var(--color-sidebar-active-border);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; stroke-width: 1.8; opacity: 0.9; }

        .sidebar-footer { margin-top: auto; padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-logout-sidebar {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fecaca;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-logout-sidebar:hover { background: rgba(239, 68, 68, 0.25); color: #ffffff; }

        /* ========================================================
           MAIN WORKSPACE
           ======================================================== */
        .main-wrapper { flex: 1; display: flex; flex-direction: column; min-width: 0; background-color: #f8fafc; }

        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 32px;
            background-color: #ffffff;
            border-bottom: 1px solid var(--color-border);
            gap: 16px;
            flex-wrap: wrap;
        }

        .header-left { display: flex; align-items: center; gap: 16px; }
        .header-avatar-circle {
            width: 52px; height: 52px; border-radius: 50%;
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            display: flex; align-items: center; justify-content: center;
            color: #1e3a8a; flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(96, 165, 250, 0.3);
        }

        .header-title-group { display: flex; flex-direction: column; }
        .header-welcome { font-size: 12px; font-weight: 500; color: var(--color-text-muted); margin-bottom: 2px; }
        .header-title { font-size: 23px; font-weight: 800; color: #0f172a; letter-spacing: -0.4px; line-height: 1.2; }
        .header-subtitle { font-size: 12.5px; color: var(--color-text-muted); margin-top: 3px; }

        .header-right { display: flex; align-items: center; gap: 16px; }
        .header-search { position: relative; width: 290px; }
        .header-search svg {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px; color: #94a3b8; pointer-events: none;
        }
        .header-search input {
            width: 100%; padding: 9px 14px 9px 38px;
            border: 1px solid #e2e8f0; border-radius: 999px;
            background-color: #f8fafc; font-family: inherit; font-size: 12.5px;
            color: var(--color-text-dark); outline: none; transition: all 0.2s;
        }
        .header-search input:focus {
            background-color: #ffffff; border-color: var(--color-primary-blue);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
        }

        .notif-btn {
            position: relative; width: 40px; height: 40px; border-radius: 50%;
            border: 1px solid #e2e8f0; background: #ffffff;
            display: flex; align-items: center; justify-content: center;
            color: #475569; cursor: pointer; transition: all 0.2s;
        }
        .notif-btn:hover { background: #f1f5f9; color: #0f172a; }
        .notif-badge {
            position: absolute; top: -3px; right: -3px; width: 18px; height: 18px;
            border-radius: 50%; background: #ef4444; color: #ffffff;
            font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center;
            border: 2px solid #ffffff;
        }

        .profile-pill {
            display: flex; align-items: center; gap: 10px;
            padding: 5px 14px 5px 6px; border-radius: 999px;
            background: #f8fafc; border: 1px solid #e2e8f0;
        }
        .profile-initials {
            width: 32px; height: 32px; border-radius: 50%;
            background: #0e2954; color: #ffffff; font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .profile-name { font-size: 12.5px; font-weight: 600; color: #1e293b; }

        /* ========================================================
           PAGE CONTENT
           ======================================================== */
        .page-content {
            padding: 24px 32px 40px 32px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .action-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbar-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .btn-primary-navy {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background-color: #0e2954; color: #ffffff;
            border: none; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(14, 41, 84, 0.18);
        }
        .btn-primary-navy:hover { background-color: #163b75; transform: translateY(-1px); }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 16px; background-color: #ffffff; color: #1e293b;
            border: 1px solid #cbd5e1; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
        }
        .btn-outline:hover { background-color: #f1f5f9; border-color: #94a3b8; }

        .dropdown-wrap { position: relative; }
        .dropdown-menu {
            position: absolute; top: calc(100% + 6px); left: 0; min-width: 190px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12); padding: 6px;
            z-index: 40; display: none; max-height: 260px; overflow-y: auto;
        }
        .dropdown-menu.show { display: block; }
        .dropdown-item {
            width: 100%; text-align: left; padding: 8px 12px; border: none;
            background: transparent; border-radius: 7px; font-family: inherit;
            font-size: 13px; font-weight: 500; color: #334155; cursor: pointer;
            display: flex; align-items: center; justify-content: space-between;
        }
        .dropdown-item:hover { background: #f1f5f9; color: #0f172a; }
        .dropdown-item.active { background: #eff6ff; color: #0e2954; font-weight: 700; }

        /* STAT CARDS */
        .stat-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 20px 24px; box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06); }
        .stat-label { font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 8px; }
        .stat-value { font-size: 30px; font-weight: 800; color: #0f172a; letter-spacing: -0.6px; line-height: 1.1; }

        /* TABLE CARD */
        .table-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            overflow: hidden; box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
        }
        .table-responsive { width: 100%; overflow-x: auto; }
        table.data-table { width: 100%; border-collapse: collapse; text-align: left; }
        table.data-table thead th {
            padding: 15px 18px; font-size: 13px; font-weight: 700; color: #0f172a;
            background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; white-space: nowrap;
        }
        table.data-table tbody td {
            padding: 15px 18px; font-size: 13px; color: #334155;
            border-bottom: 1px solid #f1f5f9; vertical-align: middle;
        }
        table.data-table tbody tr:last-child td { border-bottom: none; }
        table.data-table tbody tr:hover { background-color: #f8fafc; }

        .status-pill {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 4px 14px; border-radius: 999px;
            font-size: 11.5px; font-weight: 700; color: #ffffff;
            min-width: 78px;
        }
        .status-pill.active { background-color: #22c55e; }
        .status-pill.done { background-color: #94a3b8; }
        .status-pill.draft { background-color: #eab308; }

        .action-icons { display: flex; align-items: center; gap: 6px; }
        .icon-btn {
            width: 30px; height: 30px; border-radius: 8px; border: 1px solid transparent;
            background: transparent; display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.15s; color: #475569;
        }
        .icon-btn.view:hover { background: #f1f5f9; color: #0f172a; border-color: #cbd5e1; }
        .icon-btn.edit:hover { background: #eff6ff; color: #0d6efd; border-color: #bfdbfe; }
        .icon-btn.delete:hover { background: #fef2f2; color: #ef4444; border-color: #fecaca; }

        /* PAGINATION */
        .pagination-footer {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 20px; border-top: 1px solid #e2e8f0; background: #ffffff;
            flex-wrap: wrap; gap: 12px;
        }
        .pagination-info { font-size: 13px; color: #64748b; font-weight: 500; }
        .pagination-controls { display: flex; align-items: center; gap: 6px; }
        .page-btn {
            min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px;
            border: 1px solid #e2e8f0; background: #ffffff; color: #334155;
            font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;
        }
        .page-btn:hover:not(:disabled) { background: #f1f5f9; border-color: #cbd5e1; }
        .page-btn.active { background: #0e2954; color: #ffffff; border-color: #0e2954; }
        .page-btn:disabled { opacity: 0.45; cursor: not-allowed; }

        /* MODAL */
        .modal-backdrop {
            position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px); display: none; align-items: center; justify-content: center;
            z-index: 100; padding: 20px;
        }
        .modal-backdrop.show { display: flex; }
        .modal-box {
            background: #ffffff; border-radius: 16px; width: 100%; max-width: 560px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2); overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-10px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-header { padding: 18px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; }
        .modal-title { font-size: 17px; font-weight: 700; color: #0f172a; }
        .modal-close {
            width: 32px; height: 32px; border-radius: 8px; border: none; background: #f1f5f9;
            color: #475569; cursor: pointer; font-size: 18px; display: flex; align-items: center; justify-content: center;
        }
        .modal-close:hover { background: #e2e8f0; color: #0f172a; }
        .modal-
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-label { font-size: 12.5px; font-weight: 600; color: #334155; }
        .form-control {
            padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;
            font-family: inherit; font-size: 13px; color: #0f172a; outline: none; background: #ffffff;
        }
        .form-control:focus { border-color: #0e2954; box-shadow: 0 0 0 3px rgba(14, 41, 84, 0.1); }
        textarea.form-control { min-height: 90px; resize: vertical; }
        .modal-footer {
            padding: 16px 24px; border-top: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: flex-end; gap: 10px; background: #f8fafc;
        }

        .btn-danger-solid {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background-color: #dc2626; color: #ffffff;
            border: none; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s;
        }
        .btn-danger-solid:hover { background-color: #b91c1c; }

        .detail-grid { display: grid; grid-template-columns: 130px 1fr; gap: 10px 14px; font-size: 13px; }
        .detail-label { font-weight: 600; color: #64748b; }
        .detail-val { font-weight: 600; color: #0f172a; }

        /* TOAST */
        .toast-container { position: fixed; bottom: 24px; right: 24px; z-index: 200; display: flex; flex-direction: column; gap: 10px; }
        .toast {
            padding: 12px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); animation: slideIn 0.25s ease-out;
        }
        .toast.success { background: #059669; }
        .toast.error { background: #dc2626; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }

        .empty-state { padding: 48px 20px; text-align: center; color: #64748b; font-size: 13.5px; }

        @media (max-width: 1024px) {
            .stat-cards-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            
            .sidebar { width: 100%; min-height: auto; position: static; padding: 16px; }
            .nav-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 6px; }
            .header-search { width: 100%; }
            .page-content { padding: 20px 16px; }
            .form-row { grid-template-columns: 1fr; }
        }
    
</style>
@endpush

@section('content')
<!-- ACTION TOOLBAR -->
            <div class="action-toolbar">
                <div class="toolbar-left">
                    <button type="button" class="btn-primary-navy" onclick="openCreateModal()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <span>Buat Pengumuman</span>
                    </button>

                    <div class="dropdown-wrap">
                        <button type="button" class="btn-outline" onclick="toggleDropdown('categoryMenu')">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                            </svg>
                            <span id="filterCategoryLabel">Filter Kategori</span>
                        </button>
                        <div class="dropdown-menu" id="categoryMenu">
                            <button type="button" class="dropdown-item active" onclick="setCategoryFilter('')">Semua Kategori</button>
                            <button type="button" class="dropdown-item" onclick="setCategoryFilter('Akademik')">Akademik</button>
                            <button type="button" class="dropdown-item" onclick="setCategoryFilter('Keuangan')">Keuangan</button>
                            <button type="button" class="dropdown-item" onclick="setCategoryFilter('Evaluasi')">Evaluasi</button>
                            <button type="button" class="dropdown-item" onclick="setCategoryFilter('Umum')">Umum</button>
                        </div>
                    </div>

                    <button type="button" class="btn-outline" onclick="exportCsv()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        <span>Ekspor data</span>
                    </button>
                </div>
            </div>

            <!-- STAT CARDS -->
            <div class="stat-cards-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Pengumuman:</div>
                    <div class="stat-value" id="statTotal">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Aktif/Berlangsung:</div>
                    <div class="stat-value" id="statActive">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Draft:</div>
                    <div class="stat-value" id="statDraft">0</div>
                </div>
            </div>

            <!-- DATA TABLE -->
            <div class="table-card">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 55px;">No</th>
                                <th>Tanggal</th>
                                <th>Judul Pengumuman</th>
                                <th>Kategori</th>
                                <th>Target</th>
                                <th>Status</th>
                                <th style="width: 130px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                </div>

                <div class="pagination-footer">
                    <div class="pagination-info" id="paginationInfo">Menampilkan 0-0 dari 0 data</div>
                    <div class="pagination-controls" id="paginationControls"></div>
                </div>
            </div>

<!-- MODAL CREATE / EDIT -->
    <div class="modal-backdrop" id="formModal">
        <div class="modal-box">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Buat Pengumuman</h2>
                <button type="button" class="modal-close" onclick="closeModal('formModal')">&times;</button>
            </div>
            <form id="announcementForm" onsubmit="saveAnnouncement(event)">
                <div class="modal-body">
                    <input type="hidden" id="editId">
                    <div class="form-group">
                        <label class="form-label" for="inputJudul">Judul Pengumuman</label>
                        <input type="text" class="form-control" id="inputJudul" placeholder="Masukkan judul pengumuman" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="inputTanggal">Tanggal</label>
                            <input type="date" class="form-control" id="inputTanggal" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="inputKategori">Kategori</label>
                            <select class="form-control" id="inputKategori" required>
                                <option value="Akademik">Akademik</option>
                                <option value="Keuangan">Keuangan</option>
                                <option value="Evaluasi">Evaluasi</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="inputTarget">Target</label>
                            <input type="text" class="form-control" id="inputTarget" placeholder="Contoh: Semua Mahasiswa" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="inputStatus">Status</label>
                            <select class="form-control" id="inputStatus" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Draft">Draft</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputIsi">Isi Pengumuman</label>
                        <textarea class="form-control" id="inputIsi" placeholder="Tuliskan detail pengumuman..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeModal('formModal')">Batal</button>
                    <button type="submit" class="btn-primary-navy">Simpan Pengumuman</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DETAIL -->
    <div class="modal-backdrop" id="detailModal">
        <div class="modal-box" style="max-width: 500px;">
            <div class="modal-header">
                <h2 class="modal-title">Detail Pengumuman</h2>
                <button type="button" class="modal-close" onclick="closeModal('detailModal')">&times;</button>
            </div>
            <div class="modal-body" id="detailModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn-primary-navy" onclick="closeModal('detailModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div class="modal-backdrop" id="deleteModal">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h2 class="modal-title">Hapus Pengumuman</h2>
                <button type="button" class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 13.5px; color: #334155; line-height: 1.6;">
                    Apakah Anda yakin ingin menghapus pengumuman <strong id="deleteTargetName"></strong>?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="closeModal('deleteModal')">Batal</button>
                <button type="button" class="btn-danger-solid" onclick="confirmDelete()">Hapus</button>
            </div>
        </div>
    </div>

    <div class="toast-container" id="toastContainer"></div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        let announcements = [];
        let currentPage = 1;
        const perPage = 10;
        let searchQuery = '';
        let categoryFilter = '';
        let deleteTargetId = null;

        async function loadAnnouncements() {
            try {
                const res = await fetch('/api/admin/announcements', {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await res.json();
                if (result.success && Array.isArray(result.data)) {
                    announcements = result.data;
                }
            } catch (err) {
                console.error('Gagal memuat pengumuman:', err);
            } finally {
                renderTable();
            }
        }

        function updateStats() {
            document.getElementById('statTotal').textContent = announcements.length.toLocaleString('id-ID');
            document.getElementById('statActive').textContent = announcements.filter(a => a.status === 'Aktif').length.toLocaleString('id-ID');
            document.getElementById('statDraft').textContent = announcements.filter(a => a.status === 'Draft').length.toLocaleString('id-ID');
        }

        function getFilteredData() {
            return announcements.filter(item => {
                const matchSearch = !searchQuery ||
                    item.judul.toLowerCase().includes(searchQuery) ||
                    item.kategori.toLowerCase().includes(searchQuery) ||
                    item.target.toLowerCase().includes(searchQuery);
                const matchCategory = !categoryFilter || item.kategori === categoryFilter;
                return matchSearch && matchCategory;
            });
        }

        function getStatusClass(status) {
            if (status === 'Aktif') return 'active';
            if (status === 'Draft') return 'draft';
            return 'done';
        }

        function renderTable() {
            updateStats();
            const filtered = getFilteredData();
            const totalItems = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / perPage));

            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * perPage;
            const pageItems = filtered.slice(startIdx, startIdx + perPage);

            const tbody = document.getElementById('tableBody');
            if (pageItems.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="empty-state">Belum ada data pengumuman.</td></tr>`;
            } else {
                tbody.innerHTML = pageItems.map((item, idx) => `
                    <tr>
                        <td>${startIdx + idx + 1}</td>
                        <td>${escapeHtml(item.tanggal)}</td>
                        <td>${escapeHtml(item.judul)}</td>
                        <td>${escapeHtml(item.kategori)}</td>
                        <td>${escapeHtml(item.target)}</td>
                        <td><span class="status-pill ${getStatusClass(item.status)}">${escapeHtml(item.status)}</span></td>
                        <td>
                            <div class="action-icons">
                                <button type="button" class="icon-btn view" title="Lihat Detail" onclick="openDetailModal(${item.id})">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                                <button type="button" class="icon-btn edit" title="Edit Pengumuman" onclick="openEditModal(${item.id})">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </button>
                                <button type="button" class="icon-btn delete" title="Hapus Pengumuman" onclick="openDeleteModal(${item.id})">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            const showStart = totalItems === 0 ? 0 : startIdx + 1;
            const showEnd = Math.min(startIdx + pageItems.length, totalItems);
            document.getElementById('paginationInfo').textContent =
                `Menampilkan ${showStart}-${showEnd} dari ${totalItems.toLocaleString('id-ID')} data`;

            renderPagination(totalPages);
        }

        function renderPagination(totalPages) {
            const container = document.getElementById('paginationControls');
            let html = `<button type="button" class="page-btn" ${currentPage === 1 ? 'disabled' : ''} onclick="goToPage(${currentPage - 1})">Sebelumnya</button>`;

            for (let p = 1; p <= totalPages; p++) {
                html += `<button type="button" class="page-btn ${currentPage === p ? 'active' : ''}" onclick="goToPage(${p})">${p}</button>`;
            }

            html += `<button type="button" class="page-btn" ${currentPage >= totalPages ? 'disabled' : ''} onclick="goToPage(${currentPage + 1})">Selanjutnya</button>`;
            container.innerHTML = html;
        }

        function goToPage(page) {
            currentPage = Math.max(1, page);
            renderTable();
        }

        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('show');
        }

        function setCategoryFilter(val) {
            categoryFilter = val;
            document.getElementById('filterCategoryLabel').textContent = val || 'Filter Kategori';
            document.querySelectorAll('#categoryMenu .dropdown-item').forEach(btn => {
                btn.classList.toggle('active', (val === '' && btn.textContent === 'Semua Kategori') || btn.textContent === val);
            });
            document.getElementById('categoryMenu').classList.remove('show');
            currentPage = 1;
            renderTable();
        }

        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Buat Pengumuman';
            document.getElementById('editId').value = '';
            document.getElementById('announcementForm').reset();
            document.getElementById('formModal').classList.add('show');
        }

        function openEditModal(id) {
            const item = announcements.find(a => a.id === id);
            if (!item) return;
            document.getElementById('modalTitle').textContent = 'Edit Pengumuman';
            document.getElementById('editId').value = item.id;
            document.getElementById('inputJudul').value = item.judul;
            document.getElementById('inputTanggal').value = item.tanggal;
            document.getElementById('inputKategori').value = item.kategori;
            document.getElementById('inputTarget').value = item.target;
            document.getElementById('inputStatus').value = item.status;
            document.getElementById('inputIsi').value = item.isi || '';
            document.getElementById('formModal').classList.add('show');
        }

        function openDetailModal(id) {
            const item = announcements.find(a => a.id === id);
            if (!item) return;
            document.getElementById('detailModalBody').innerHTML = `
                <div class="detail-grid">
                    <div class="detail-label">Tanggal</div><div class="detail-val">${escapeHtml(item.tanggal)}</div>
                    <div class="detail-label">Judul</div><div class="detail-val">${escapeHtml(item.judul)}</div>
                    <div class="detail-label">Kategori</div><div class="detail-val">${escapeHtml(item.kategori)}</div>
                    <div class="detail-label">Target</div><div class="detail-val">${escapeHtml(item.target)}</div>
                    <div class="detail-label">Status</div><div class="detail-val"><span class="status-pill ${getStatusClass(item.status)}">${escapeHtml(item.status)}</span></div>
                    <div class="detail-label">Isi</div><div class="detail-val" style="font-weight: 400; line-height: 1.5;">${escapeHtml(item.isi || '-')}</div>
                </div>
            `;
            document.getElementById('detailModal').classList.add('show');
        }

        async function saveAnnouncement(e) {
            e.preventDefault();
            const editId = document.getElementById('editId').value;
            const payload = {
                judul: document.getElementById('inputJudul').value.trim(),
                tanggal: document.getElementById('inputTanggal').value,
                kategori: document.getElementById('inputKategori').value,
                target: document.getElementById('inputTarget').value.trim(),
                status: document.getElementById('inputStatus').value,
                isi: document.getElementById('inputIsi').value.trim()
            };

            try {
                const url = editId ? `/api/admin/announcements/${editId}` : '/api/admin/announcements';
                const method = editId ? 'PUT' : 'POST';
                const res = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();
                if (result.success) {
                    showToast(result.message || 'Pengumuman berhasil disimpan.', 'success');
                    closeModal('formModal');
                    await loadAnnouncements();
                } else {
                    showToast(result.message || 'Gagal menyimpan pengumuman.', 'error');
                }
            } catch (err) {
                showToast('Terjadi kesalahan koneksi server.', 'error');
            }
        }

        function openDeleteModal(id) {
            const item = announcements.find(a => a.id === id);
            if (!item) return;
            deleteTargetId = id;
            document.getElementById('deleteTargetName').textContent = item.judul;
            document.getElementById('deleteModal').classList.add('show');
        }

        async function confirmDelete() {
            if (deleteTargetId !== null) {
                try {
                    const res = await fetch(`/api/admin/announcements/${deleteTargetId}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    const result = await res.json();
                    if (result.success) {
                        showToast(result.message || 'Pengumuman berhasil dihapus.', 'success');
                        closeModal('deleteModal');
                        deleteTargetId = null;
                        await loadAnnouncements();
                    } else {
                        showToast(result.message || 'Gagal menghapus pengumuman.', 'error');
                    }
                } catch (err) {
                    showToast('Terjadi kesalahan koneksi server.', 'error');
                }
            }
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('show');
        }

        function exportCsv() {
            const rows = getFilteredData();
            const header = ['No', 'Tanggal', 'Judul Pengumuman', 'Kategori', 'Target', 'Status'];
            const csv = [
                header.join(','),
                ...rows.map((r, i) => [i + 1, `"${r.tanggal}"`, `"${r.judul}"`, `"${r.kategori}"`, `"${r.target}"`, `"${r.status}"`].join(','))
            ].join('\n');

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'pengumuman.csv';
            a.click();
            URL.revokeObjectURL(url);
            showToast('Data pengumuman berhasil diekspor.', 'success');
        }

        function showToast(msg, type = 'success') {
            const container = document.getElementById('toastContainer');
            const el = document.createElement('div');
            el.className = `toast ${type}`;
            el.textContent = msg;
            container.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[m]);
        }

        async function handleLogout() {
            try {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
            } finally {
                window.location.href = '{{ route("login") }}';
            }
        }

        document.getElementById('searchInput').addEventListener('input', (e) => {
            searchQuery = e.target.value.trim().toLowerCase();
            currentPage = 1;
            renderTable();
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown-wrap')) {
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
            }
        });

        loadAnnouncements();

</script>
@endpush