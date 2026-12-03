@extends('admin.layouts.app')

@section('title', 'Audit Log')
@section('page_title', 'Audit Log')
@section('top_sub', 'Universitas Informatika & Komputer')
@section('breadcrumb', 'Audit Log')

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
        .toolbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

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
        .dropdown-menu.right { left: auto; right: 0; }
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
            min-width: 74px;
        }
        .status-pill.success { background-color: #22c55e; }
        .status-pill.failed { background-color: #dc2626; }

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
        }
    
</style>
@endpush

@section('content')
<!-- ACTION TOOLBAR -->
            <div class="action-toolbar">
                <div class="toolbar-left">
                    <button type="button" class="btn-primary-navy" onclick="exportCsv()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        <span>Ekspor Log</span>
                    </button>

                    <div class="dropdown-wrap">
                        <button type="button" class="btn-outline" onclick="toggleDropdown('roleMenu')">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                            </svg>
                            <span id="filterRoleLabel">Filter Peran</span>
                        </button>
                        <div class="dropdown-menu" id="roleMenu">
                            <button type="button" class="dropdown-item active" onclick="setRoleFilter('')">Semua Peran</button>
                            <button type="button" class="dropdown-item" onclick="setRoleFilter('Admin')">Admin</button>
                            <button type="button" class="dropdown-item" onclick="setRoleFilter('Dosen')">Dosen</button>
                            <button type="button" class="dropdown-item" onclick="setRoleFilter('Mahasiswa')">Mahasiswa</button>
                        </div>
                    </div>

                    <div class="dropdown-wrap">
                        <button type="button" class="btn-outline" onclick="toggleDropdown('timeMenu')">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span id="filterTimeLabel">Filter Waktu</span>
                        </button>
                        <div class="dropdown-menu" id="timeMenu">
                            <button type="button" class="dropdown-item active" onclick="setTimeFilter('')">Semua Waktu</button>
                            <button type="button" class="dropdown-item" onclick="setTimeFilter('Hari Ini')">Hari Ini</button>
                            <button type="button" class="dropdown-item" onclick="setTimeFilter('7 Hari Terakhir')">7 Hari Terakhir</button>
                            <button type="button" class="dropdown-item" onclick="setTimeFilter('30 Hari Terakhir')">30 Hari Terakhir</button>
                        </div>
                    </div>
                </div>

                <div class="toolbar-right">
                    <div class="dropdown-wrap">
                        <button type="button" class="btn-outline" onclick="toggleDropdown('statusMenu')">
                            <span id="filterStatusLabel">Semua Aktivitas</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu right" id="statusMenu">
                            <button type="button" class="dropdown-item active" onclick="setStatusFilter('')">Semua Aktivitas</button>
                            <button type="button" class="dropdown-item" onclick="setStatusFilter('Sukses')">Sukses</button>
                            <button type="button" class="dropdown-item" onclick="setStatusFilter('Gagal')">Gagal</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STAT CARDS -->
            <div class="stat-cards-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Log Tercatat:</div>
                    <div class="stat-value" id="statTotal">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Aktivitas Hari Ini:</div>
                    <div class="stat-value" id="statToday">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Gagal Login/Peringatan:</div>
                    <div class="stat-value" id="statFailed">0</div>
                </div>
            </div>

            <!-- DATA TABLE -->
            <div class="table-card">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 55px;">No</th>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Peran</th>
                                <th>Aktivitas</th>
                                <th>IP Address</th>
                                <th style="width: 110px;">Status</th>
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

<div class="toast-container" id="toastContainer"></div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        let auditLogs = [];
        let currentPage = 1;
        const perPage = 10;
        let searchQuery = '';
        let roleFilter = '';
        let timeFilter = '';
        let statusFilter = '';

        async function loadAuditLogs() {
            try {
                const res = await fetch('/api/admin/audit-logs?per_page=100', {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await res.json();
                if (result.success && Array.isArray(result.data)) {
                    auditLogs = result.data;
                }
            } catch (err) {
                console.error('Gagal memuat audit log:', err);
            } finally {
                renderTable();
            }
        }

        function updateStats() {
            document.getElementById('statTotal').textContent = auditLogs.length.toLocaleString('id-ID');
            document.getElementById('statToday').textContent = auditLogs.filter(l => l.isToday).length.toLocaleString('id-ID');
            document.getElementById('statFailed').textContent = auditLogs.filter(l => l.status === 'Gagal').length.toLocaleString('id-ID');
        }

        function getFilteredData() {
            return auditLogs.filter(item => {
                const matchSearch = !searchQuery ||
                    item.pengguna.toLowerCase().includes(searchQuery) ||
                    item.aktivitas.toLowerCase().includes(searchQuery) ||
                    item.ip.toLowerCase().includes(searchQuery);
                const matchRole = !roleFilter || item.peran === roleFilter;
                const matchStatus = !statusFilter || item.status === statusFilter;
                return matchSearch && matchRole && matchStatus;
            });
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
                tbody.innerHTML = `<tr><td colspan="7" class="empty-state">Belum ada data audit log.</td></tr>`;
            } else {
                tbody.innerHTML = pageItems.map((item, idx) => `
                    <tr>
                        <td>${startIdx + idx + 1}</td>
                        <td>${escapeHtml(item.waktu)}</td>
                        <td>${escapeHtml(item.pengguna)}</td>
                        <td>${escapeHtml(item.peran)}</td>
                        <td>${escapeHtml(item.aktivitas)}</td>
                        <td>${escapeHtml(item.ip)}</td>
                        <td><span class="status-pill ${item.status === 'Sukses' ? 'success' : 'failed'}">${escapeHtml(item.status)}</span></td>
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
            document.querySelectorAll('.dropdown-menu').forEach(m => {
                if (m.id !== id) m.classList.remove('show');
            });
            document.getElementById(id).classList.toggle('show');
        }

        function setRoleFilter(val) {
            roleFilter = val;
            document.getElementById('filterRoleLabel').textContent = val || 'Filter Peran';
            document.querySelectorAll('#roleMenu .dropdown-item').forEach(btn => {
                btn.classList.toggle('active', (val === '' && btn.textContent === 'Semua Peran') || btn.textContent === val);
            });
            document.getElementById('roleMenu').classList.remove('show');
            currentPage = 1;
            renderTable();
        }

        function setTimeFilter(val) {
            timeFilter = val;
            document.getElementById('filterTimeLabel').textContent = val || 'Filter Waktu';
            document.querySelectorAll('#timeMenu .dropdown-item').forEach(btn => {
                btn.classList.toggle('active', (val === '' && btn.textContent === 'Semua Waktu') || btn.textContent === val);
            });
            document.getElementById('timeMenu').classList.remove('show');
            currentPage = 1;
            renderTable();
        }

        function setStatusFilter(val) {
            statusFilter = val;
            document.getElementById('filterStatusLabel').textContent = val || 'Semua Aktivitas';
            document.querySelectorAll('#statusMenu .dropdown-item').forEach(btn => {
                btn.classList.toggle('active', (val === '' && btn.textContent === 'Semua Aktivitas') || btn.textContent === val);
            });
            document.getElementById('statusMenu').classList.remove('show');
            currentPage = 1;
            renderTable();
        }

        function exportCsv() {
            const rows = getFilteredData();
            const header = ['No', 'Waktu', 'Pengguna', 'Peran', 'Aktivitas', 'IP Address', 'Status'];
            const csv = [
                header.join(','),
                ...rows.map((r, i) => [i + 1, `"${r.waktu}"`, `"${r.pengguna}"`, `"${r.peran}"`, `"${r.aktivitas}"`, `"${r.ip}"`, `"${r.status}"`].join(','))
            ].join('\n');

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'audit-log.csv';
            a.click();
            URL.revokeObjectURL(url);
            showToast('Audit log berhasil diekspor.', 'success');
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

        loadAuditLogs();

</script>
@endpush