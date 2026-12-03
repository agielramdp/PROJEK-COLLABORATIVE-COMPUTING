@extends('admin.layouts.app')

@section('title', 'Master Data Akademik')
@section('page_title', 'Master Data Akademik')
@section('top_sub', 'Universitas Informatika & Komputer')
@section('breadcrumb', 'Master Data Akademik')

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
            --color-primary-hover: #0b5ed7;
            --color-avatar-blue: #60a5fa;
            --color-bg-page: #f8fafc;
            --color-border: #e2e8f0;
            --color-text-dark: #1e293b;
            --color-text-muted: #64748b;
            --color-success: #10b981;
            --color-warning: #f59e0b;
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

        .brand-logo-wrap {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-text-col { display: flex; flex-direction: column; }
        .brand-title { font-size: 19px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff; line-height: 1.2; }
        .brand-sub1 { font-size: 11px; font-weight: 600; color: rgba(255, 255, 255, 0.85); line-height: 1.3; }
        .brand-sub2 { font-size: 9.5px; font-weight: 400; color: rgba(255, 255, 255, 0.65); line-height: 1.2; }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            list-style: none;
            flex: 1;
        }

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

        .nav-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke-width: 1.8;
            opacity: 0.9;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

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

        .btn-logout-sidebar:hover {
            background: rgba(239, 68, 68, 0.25);
            color: #ffffff;
        }

        /* ========================================================
           MAIN WORKSPACE
           ======================================================== */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: #f8fafc;
        }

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

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-avatar-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1e3a8a;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(96, 165, 250, 0.3);
        }

        .header-title-group { display: flex; flex-direction: column; }
        .header-welcome { font-size: 12px; font-weight: 500; color: var(--color-text-muted); margin-bottom: 2px; }
        .header-title { font-size: 23px; font-weight: 800; color: #0f172a; letter-spacing: -0.4px; line-height: 1.2; }
        .header-subtitle { font-size: 12.5px; color: var(--color-text-muted); margin-top: 3px; }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-search {
            position: relative;
            width: 300px;
        }

        .header-search svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #94a3b8;
            pointer-events: none;
        }

        .header-search input {
            width: 100%;
            padding: 9px 14px 9px 38px;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            background-color: #f8fafc;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--color-text-dark);
            outline: none;
            transition: all 0.2s;
        }

        .header-search input:focus {
            background-color: #ffffff;
            border-color: var(--color-primary-blue);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
        }

        .notif-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
        }

        .notif-btn:hover { background: #f1f5f9; color: #0f172a; }
        .notif-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }

        .profile-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 14px 5px 6px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .profile-initials {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #0e2954;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* ACTION TOOLBAR */
        .action-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-primary-navy {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: #0e2954;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(14, 41, 84, 0.18);
        }

        .btn-primary-navy:hover {
            background-color: #163b75;
            transform: translateY(-1px);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            background-color: #f1f5f9;
            border-color: #94a3b8;
        }

        .dropdown-wrap {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            min-width: 210px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
            padding: 6px;
            z-index: 40;
            display: none;
        }

        .dropdown-menu.show { display: block; }

        .dropdown-item {
            width: 100%;
            text-align: left;
            padding: 9px 12px;
            border: none;
            background: transparent;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.15s;
        }

        .dropdown-item:hover { background: #f1f5f9; color: #0f172a; }
        .dropdown-item.active { background: #eff6ff; color: #0e2954; font-weight: 700; }

        /* STAT CARDS (3 COLUMNS) */
        .stat-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 24px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        }

        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.6px;
            line-height: 1.1;
        }

        /* TABLE CARD */
        .table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        table.data-table thead th {
            padding: 15px 18px;
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        table.data-table tbody td {
            padding: 15px 18px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        table.data-table tbody tr:last-child td {
            border-bottom: none;
        }

        table.data-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pill.aktif {
            background-color: #dcfce7;
            color: #15803d;
        }

        .status-pill.nonaktif {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .action-icons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
            color: #475569;
        }

        .icon-btn.edit:hover { background: #eff6ff; color: #0d6efd; border-color: #bfdbfe; }
        .icon-btn.delete:hover { background: #fef2f2; color: #ef4444; border-color: #fecaca; }

        /* PAGINATION FOOTER */
        .pagination-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-info {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-btn {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
        }

        .page-btn:hover:not(:disabled) { background: #f1f5f9; border-color: #cbd5e1; }
        .page-btn.active { background: #0e2954; color: #ffffff; border-color: #0e2954; }
        .page-btn:disabled { opacity: 0.45; cursor: not-allowed; }

        /* MODAL */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 20px;
        }

        .modal-backdrop.show { display: flex; }

        .modal-box {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-10px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title { font-size: 17px; font-weight: 700; color: #0f172a; }
        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: #f1f5f9;
            color: #475569;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-close:hover { background: #e2e8f0; color: #0f172a; }

        .modal-

        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-label { font-size: 12.5px; font-weight: 600; color: #334155; }
        .form-control {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s;
            background: #ffffff;
        }
        .form-control:focus { border-color: #0e2954; box-shadow: 0 0 0 3px rgba(14, 41, 84, 0.1); }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        /* TOAST */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 200;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.25s ease-out;
        }

        .toast.success { background: #059669; }
        .toast.error { background: #dc2626; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .empty-state {
            padding: 48px 20px;
            text-align: center;
            color: #64748b;
            font-size: 13.5px;
        }

        @media (max-width: 1024px) {
            .stat-cards-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            
            .sidebar { width: 100%; min-height: auto; position: static; padding: 16px; }
            .nav-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 6px; }
            .header-search { width: 100%; }
            .page-content { padding: 20px 16px; }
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
                        <span id="btnAddLabel">Tambah Data</span>
                    </button>
                </div>

                <div class="toolbar-right">
                    <div class="dropdown-wrap">
                        <button type="button" class="btn-outline" onclick="toggleDropdown('kategoriMenu')">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                            </svg>
                            <span id="kategoriLabel">Kategori: Program Studi</span>
                        </button>
                        <div class="dropdown-menu" id="kategoriMenu">
                            <button type="button" class="dropdown-item active" data-cat="prodi" onclick="switchCategory('prodi')">
                                <span>Program Studi</span>
                            </button>
                            <button type="button" class="dropdown-item" data-cat="fakultas" onclick="switchCategory('fakultas')">
                                <span>Fakultas</span>
                            </button>
                            <button type="button" class="dropdown-item" data-cat="matkul" onclick="switchCategory('matkul')">
                                <span>Mata Kuliah</span>
                            </button>
                            <button type="button" class="dropdown-item" data-cat="kurikulum" onclick="switchCategory('kurikulum')">
                                <span>Kurikulum</span>
                            </button>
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

            <!-- 3 STAT CARDS -->
            <div class="stat-cards-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Fakultas</div>
                    <div class="stat-value" id="statFaculties">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Program Studi</div>
                    <div class="stat-value" id="statPrograms">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Mata Kuliah</div>
                    <div class="stat-value" id="statCourses">0</div>
                </div>
            </div>

            <!-- DATA TABLE -->
            <div class="table-card">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead id="tableHead"></thead>
                        <tbody id="tableBody">
                            <tr><td colspan="7" class="empty-state">Memuat data akademik...</td></tr>
                        </tbody>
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
                <h3 class="modal-title" id="modalTitle">Tambah Data</h3>
                <button type="button" class="modal-close" onclick="closeModal('formModal')">&times;</button>
            </div>
            <form id="masterForm" onsubmit="submitForm(event)">
                <div class="modal-body" id="modalFields"></div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline" onclick="closeModal('formModal')">Batal</button>
                    <button type="submit" class="btn-primary-navy" id="btnSubmit">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DELETE CONFIRMATION -->
    <div class="modal-backdrop" id="deleteModal">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h3 class="modal-title">Konfirmasi Hapus</h3>
                <button type="button" class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6;">
                    Apakah Anda yakin ingin menghapus <strong id="deleteItemName" style="color: #0f172a;">data ini</strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="closeModal('deleteModal')">Batal</button>
                <button type="button" class="btn-primary-navy" style="background: #dc2626;" onclick="confirmDelete()">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <div class="toast-container" id="toastContainer"></div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const state = {
            category: 'prodi',
            search: '',
            page: 1,
            perPage: 5,
            editingId: null,
            deletingId: null,
            faculties: [],
            educationLevels: [],
            studyPrograms: [],
            courses: [],
            curriculums: [],
        };

        const categoryNames = {
            prodi: 'Program Studi',
            fakultas: 'Fakultas',
            matkul: 'Mata Kuliah',
            kurikulum: 'Kurikulum',
        };

        document.addEventListener('DOMContentLoaded', () => {
            loadAllData();
            document.getElementById('searchInput').addEventListener('input', (e) => {
                state.search = e.target.value.toLowerCase().trim();
                state.page = 1;
                renderTable();
            });
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.dropdown-wrap')) {
                    document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
                }
            });
        });

        async function apiFetch(url, options = {}) {
            const res = await fetch(url, {
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    ...(options.headers || {}),
                },
                ...options,
            });
            const data = await res.json();
            if (!res.ok || data.success === false) {
                throw new Error(data.message || 'Terjadi kesalahan pada server.');
            }
            return data;
        }

        async function loadAllData() {
            try {
                const [facRes, lvlRes, prodiRes, courseRes, currRes] = await Promise.all([
                    apiFetch('/api/admin/faculties'),
                    apiFetch('/api/admin/education-levels'),
                    apiFetch('/api/admin/study-programs'),
                    apiFetch('/api/admin/courses'),
                    apiFetch('/api/admin/curriculums'),
                ]);

                state.faculties = facRes.data || [];
                state.educationLevels = lvlRes.data || [];
                state.studyPrograms = prodiRes.data || [];
                state.courses = courseRes.data || [];
                state.curriculums = currRes.data || [];

                document.getElementById('statFaculties').textContent = state.faculties.length;
                document.getElementById('statPrograms').textContent = state.studyPrograms.length;
                document.getElementById('statCourses').textContent = state.courses.length;

                renderTable();
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        function switchCategory(cat) {
            state.category = cat;
            state.page = 1;
            document.getElementById('kategoriLabel').textContent = 'Kategori: ' + categoryNames[cat];
            document.querySelectorAll('#kategoriMenu .dropdown-item').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.cat === cat);
            });
            document.getElementById('kategoriMenu').classList.remove('show');
            renderTable();
        }

        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('show');
        }

        function getFilteredItems() {
            const q = state.search;
            if (state.category === 'prodi') {
                return state.studyPrograms.filter(p => !q ||
                    (p.code || '').toLowerCase().includes(q) ||
                    (p.name || '').toLowerCase().includes(q) ||
                    (p.faculty?.name || '').toLowerCase().includes(q) ||
                    (p.education_level?.code || '').toLowerCase().includes(q)
                );
            }
            if (state.category === 'fakultas') {
                return state.faculties.filter(f => !q ||
                    (f.code || '').toLowerCase().includes(q) ||
                    (f.name || '').toLowerCase().includes(q) ||
                    (f.dean_name || '').toLowerCase().includes(q)
                );
            }
            if (state.category === 'matkul') {
                return state.courses.filter(c => !q ||
                    (c.code || '').toLowerCase().includes(q) ||
                    (c.name || '').toLowerCase().includes(q) ||
                    (c.study_program?.name || '').toLowerCase().includes(q)
                );
            }
            return state.curriculums.filter(c => !q ||
                (c.code || '').toLowerCase().includes(q) ||
                (c.name || '').toLowerCase().includes(q) ||
                (c.study_program?.name || '').toLowerCase().includes(q)
            );
        }

        function renderTable() {
            const thead = document.getElementById('tableHead');
            const tbody = document.getElementById('tableBody');
            const items = getFilteredItems();

            const total = items.length;
            const totalPages = Math.max(1, Math.ceil(total / state.perPage));
            if (state.page > totalPages) state.page = totalPages;

            const startIdx = (state.page - 1) * state.perPage;
            const pageItems = items.slice(startIdx, startIdx + state.perPage);

            if (state.category === 'prodi') {
                thead.innerHTML = `<tr>
                    <th style="width:60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Program Studi</th>
                    <th>Jenjang</th>
                    <th>Fakultas</th>
                    <th>Status</th>
                    <th style="width:100px;">Aksi</th>
                </tr>`;
            } else if (state.category === 'fakultas') {
                thead.innerHTML = `<tr>
                    <th style="width:60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Fakultas</th>
                    <th>Dekan</th>
                    <th>Jumlah Prodi</th>
                    <th>Status</th>
                    <th style="width:100px;">Aksi</th>
                </tr>`;
            } else if (state.category === 'matkul') {
                thead.innerHTML = `<tr>
                    <th style="width:60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Program Studi</th>
                    <th>Status</th>
                    <th style="width:100px;">Aksi</th>
                </tr>`;
            } else {
                thead.innerHTML = `<tr>
                    <th style="width:60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Kurikulum</th>
                    <th>Tahun</th>
                    <th>Program Studi</th>
                    <th>Status</th>
                    <th style="width:100px;">Aksi</th>
                </tr>`;
            }

            if (pageItems.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" class="empty-state">Belum ada data ${categoryNames[state.category]}. Klik <strong>+ Tambah Data</strong> untuk menambahkan.</td></tr>`;
            } else {
                tbody.innerHTML = pageItems.map((item, idx) => {
                    const no = startIdx + idx + 1;
                    const active = item.is_active !== false && item.is_active !== 0;
                    const statusBadge = `<span class="status-pill ${active ? 'aktif' : 'nonaktif'}">${active ? 'Aktif' : 'Nonaktif'}</span>`;
                    const actions = `<div class="action-icons">
                        <button type="button" class="icon-btn edit" title="Edit" onclick="openEditModal(${item.id})">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        <button type="button" class="icon-btn delete" title="Hapus" onclick="openDeleteModal(${item.id}, '${escapeHtml(item.name || item.code)}')">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                        </button>
                    </div>`;

                    if (state.category === 'prodi') {
                        return `<tr>
                            <td>${no}</td>
                            <td><strong>${escapeHtml(item.code)}</strong></td>
                            <td>${escapeHtml(item.name)}</td>
                            <td>${escapeHtml(item.education_level?.code || item.education_level?.name || '-')}</td>
                            <td>${escapeHtml(item.faculty?.name || '-')}</td>
                            <td>${statusBadge}</td>
                            <td>${actions}</td>
                        </tr>`;
                    }
                    if (state.category === 'fakultas') {
                        return `<tr>
                            <td>${no}</td>
                            <td><strong>${escapeHtml(item.code)}</strong></td>
                            <td>${escapeHtml(item.name)}</td>
                            <td>${escapeHtml(item.dean_name || '-')}</td>
                            <td>${item.study_programs_count ?? 0} Prodi</td>
                            <td>${statusBadge}</td>
                            <td>${actions}</td>
                        </tr>`;
                    }
                    if (state.category === 'matkul') {
                        return `<tr>
                            <td>${no}</td>
                            <td><strong>${escapeHtml(item.code)}</strong></td>
                            <td>${escapeHtml(item.name)}</td>
                            <td>${item.total_credits ?? ((item.credits_theory || 0) + (item.credits_practical || 0))} SKS</td>
                            <td>Semester ${item.semester ?? '-'}</td>
                            <td>${escapeHtml(item.study_program?.name || '-')}</td>
                            <td>${statusBadge}</td>
                            <td>${actions}</td>
                        </tr>`;
                    }
                    return `<tr>
                        <td>${no}</td>
                        <td><strong>${escapeHtml(item.code)}</strong></td>
                        <td>${escapeHtml(item.name)}</td>
                        <td>${item.year_start ?? '-'}</td>
                        <td>${escapeHtml(item.study_program?.name || '-')}</td>
                        <td>${statusBadge}</td>
                        <td>${actions}</td>
                    </tr>`;
                }).join('');
            }

            const from = total === 0 ? 0 : startIdx + 1;
            const to = Math.min(startIdx + state.perPage, total);
            document.getElementById('paginationInfo').textContent = `Menampilkan ${from}-${to} dari ${total} data`;

            renderPagination(totalPages);
        }

        function renderPagination(totalPages) {
            const container = document.getElementById('paginationControls');
            let html = `<button type="button" class="page-btn" ${state.page <= 1 ? 'disabled' : ''} onclick="goToPage(${state.page - 1})">Sebelumnya</button>`;
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || Math.abs(i - state.page) <= 1) {
                    html += `<button type="button" class="page-btn ${i === state.page ? 'active' : ''}" onclick="goToPage(${i})">${i}</button>`;
                } else if (Math.abs(i - state.page) === 2) {
                    html += `<span style="padding:0 4px;color:#64748b;">...</span>`;
                }
            }
            html += `<button type="button" class="page-btn" ${state.page >= totalPages ? 'disabled' : ''} onclick="goToPage(${state.page + 1})">Selanjutnya</button>`;
            container.innerHTML = html;
        }

        function goToPage(p) {
            state.page = p;
            renderTable();
        }

        function openCreateModal() {
            state.editingId = null;
            document.getElementById('modalTitle').textContent = 'Tambah ' + categoryNames[state.category];
            renderModalFields({});
            openModal('formModal');
        }

        function openEditModal(id) {
            state.editingId = id;
            document.getElementById('modalTitle').textContent = 'Edit ' + categoryNames[state.category];
            let item = {};
            if (state.category === 'prodi') item = state.studyPrograms.find(x => x.id === id) || {};
            else if (state.category === 'fakultas') item = state.faculties.find(x => x.id === id) || {};
            else if (state.category === 'matkul') item = state.courses.find(x => x.id === id) || {};
            else item = state.curriculums.find(x => x.id === id) || {};
            renderModalFields(item);
            openModal('formModal');
        }

        function renderModalFields(item) {
            const container = document.getElementById('modalFields');
            const isActive = item.is_active !== false && item.is_active !== 0;

            if (state.category === 'prodi') {
                const facOptions = state.faculties.map(f => `<option value="${f.id}" ${item.faculty_id == f.id ? 'selected' : ''}>${escapeHtml(f.name)}</option>`).join('');
                const lvlOptions = state.educationLevels.map(l => `<option value="${l.id}" ${item.education_level_id == l.id ? 'selected' : ''}>${escapeHtml(l.code)} - ${escapeHtml(l.name)}</option>`).join('');
                container.innerHTML = `
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kode Prodi *</label>
                            <input type="text" class="form-control" name="code" value="${escapeHtml(item.code || '')}" placeholder="Contoh: IF-01" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenjang *</label>
                            <select class="form-control" name="education_level_id" required>
                                <option value="">Pilih Jenjang</option>${lvlOptions}
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Program Studi *</label>
                        <input type="text" class="form-control" name="name" value="${escapeHtml(item.name || '')}" placeholder="Contoh: Teknik Informatika" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fakultas *</label>
                        <select class="form-control" name="faculty_id" required>
                            <option value="">Pilih Fakultas</option>${facOptions}
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Akreditasi</label>
                            <input type="text" class="form-control" name="accreditation" value="${escapeHtml(item.accreditation || '')}" placeholder="Unggul / A / Baik Sekali">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="is_active">
                                <option value="1" ${isActive ? 'selected' : ''}>Aktif</option>
                                <option value="0" ${!isActive ? 'selected' : ''}>Nonaktif</option>
                            </select>
                        </div>
                    </div>`;
            } else if (state.category === 'fakultas') {
                container.innerHTML = `
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kode Fakultas *</label>
                            <input type="text" class="form-control" name="code" value="${escapeHtml(item.code || '')}" placeholder="Contoh: FTI" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="is_active">
                                <option value="1" ${isActive ? 'selected' : ''}>Aktif</option>
                                <option value="0" ${!isActive ? 'selected' : ''}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Fakultas *</label>
                        <input type="text" class="form-control" name="name" value="${escapeHtml(item.name || '')}" placeholder="Contoh: Teknologi & Informatika" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Dekan</label>
                        <input type="text" class="form-control" name="dean_name" value="${escapeHtml(item.dean_name || '')}" placeholder="Contoh: Prof. Dr. Ahmad, M.T.">
                    </div>`;
            } else if (state.category === 'matkul') {
                const prodiOptions = state.studyPrograms.map(p => `<option value="${p.id}" ${item.study_program_id == p.id ? 'selected' : ''}>${escapeHtml(p.name)}</option>`).join('');
                container.innerHTML = `
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kode Mata Kuliah *</label>
                            <input type="text" class="form-control" name="code" value="${escapeHtml(item.code || '')}" placeholder="Contoh: IF101" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Semester *</label>
                            <input type="number" class="form-control" name="semester" min="1" max="14" value="${item.semester || 1}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Mata Kuliah *</label>
                        <input type="text" class="form-control" name="name" value="${escapeHtml(item.name || '')}" placeholder="Contoh: Pemrograman Web" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">SKS Teori *</label>
                            <input type="number" class="form-control" name="credits_theory" min="0" value="${item.credits_theory ?? 2}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">SKS Praktik *</label>
                            <input type="number" class="form-control" name="credits_practical" min="0" value="${item.credits_practical ?? 1}" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Program Studi</label>
                            <select class="form-control" name="study_program_id">
                                <option value="">Pilih Prodi</option>${prodiOptions}
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenis *</label>
                            <select class="form-control" name="course_type" required>
                                <option value="Wajib" ${item.course_type === 'Wajib' ? 'selected' : ''}>Wajib</option>
                                <option value="Pilihan" ${item.course_type === 'Pilihan' ? 'selected' : ''}>Pilihan</option>
                                <option value="Wajib Peminatan" ${item.course_type === 'Wajib Peminatan' ? 'selected' : ''}>Wajib Peminatan</option>
                            </select>
                        </div>
                    </div>`;
            } else {
                const prodiOptions = state.studyPrograms.map(p => `<option value="${p.id}" ${item.study_program_id == p.id ? 'selected' : ''}>${escapeHtml(p.name)}</option>`).join('');
                container.innerHTML = `
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kode Kurikulum *</label>
                            <input type="text" class="form-control" name="code" value="${escapeHtml(item.code || '')}" placeholder="Contoh: KUR-2025" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tahun Mulai *</label>
                            <input type="number" class="form-control" name="year_start" min="2000" max="2100" value="${item.year_start || 2025}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Kurikulum *</label>
                        <input type="text" class="form-control" name="name" value="${escapeHtml(item.name || '')}" placeholder="Contoh: Kurikulum Merdeka 2025" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Program Studi *</label>
                        <select class="form-control" name="study_program_id" required>
                            <option value="">Pilih Prodi</option>${prodiOptions}
                        </select>
                    </div>`;
            }
        }

        async function submitForm(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const payload = Object.fromEntries(formData.entries());
            if ('is_active' in payload) payload.is_active = payload.is_active === '1';

            const endpoints = {
                prodi: '/api/admin/study-programs',
                fakultas: '/api/admin/faculties',
                matkul: '/api/admin/courses',
                kurikulum: '/api/admin/curriculums',
            };
            const baseUrl = endpoints[state.category];
            const url = state.editingId ? `${baseUrl}/${state.editingId}` : baseUrl;
            const method = state.editingId ? 'PUT' : 'POST';

            try {
                const res = await apiFetch(url, { method, body: JSON.stringify(payload) });
                showToast(res.message || 'Data berhasil disimpan!', 'success');
                closeModal('formModal');
                await loadAllData();
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        function openDeleteModal(id, name) {
            state.deletingId = id;
            document.getElementById('deleteItemName').textContent = name;
            openModal('deleteModal');
        }

        async function confirmDelete() {
            const endpoints = {
                prodi: '/api/admin/study-programs',
                fakultas: '/api/admin/faculties',
                matkul: '/api/admin/courses',
                kurikulum: '/api/admin/curriculums',
            };
            try {
                const res = await apiFetch(`${endpoints[state.category]}/${state.deletingId}`, { method: 'DELETE' });
                showToast(res.message || 'Data berhasil dihapus!', 'success');
                closeModal('deleteModal');
                await loadAllData();
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        function exportCsv() {
            const items = getFilteredItems();
            if (!items.length) {
                showToast('Tidak ada data untuk diekspor.', 'error');
                return;
            }
            let headers = [], rows = [];
            if (state.category === 'prodi') {
                headers = ['No', 'Kode', 'Nama Program Studi', 'Jenjang', 'Fakultas', 'Status'];
                rows = items.map((p, i) => [i + 1, p.code, p.name, p.education_level?.code || '-', p.faculty?.name || '-', p.is_active ? 'Aktif' : 'Nonaktif']);
            } else if (state.category === 'fakultas') {
                headers = ['No', 'Kode', 'Nama Fakultas', 'Dekan', 'Status'];
                rows = items.map((f, i) => [i + 1, f.code, f.name, f.dean_name || '-', f.is_active ? 'Aktif' : 'Nonaktif']);
            } else if (state.category === 'matkul') {
                headers = ['No', 'Kode', 'Nama Mata Kuliah', 'SKS', 'Semester', 'Program Studi'];
                rows = items.map((c, i) => [i + 1, c.code, c.name, c.total_credits || 0, c.semester || '-', c.study_program?.name || '-']);
            } else {
                headers = ['No', 'Kode', 'Nama Kurikulum', 'Tahun Mulai', 'Program Studi'];
                rows = items.map((c, i) => [i + 1, c.code, c.name, c.year_start, c.study_program?.name || '-']);
            }
            const csv = [headers, ...rows].map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `master-data-${state.category}.csv`;
            link.click();
        }

        function openModal(id) { document.getElementById(id).classList.add('show'); }
        function closeModal(id) { document.getElementById(id).classList.remove('show'); }

        function showToast(msg, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.textContent = msg;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 3500);
        }

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        async function handleLogout() {
            try {
                await fetch('/api/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } });
            } catch (_) {}
            window.location.href = '/login';
        }

</script>
@endpush