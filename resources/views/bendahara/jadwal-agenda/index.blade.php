@extends('bendahara.layouts.app')

@section('title', 'Jadwal Pembayaran & Agenda')
@section('breadcrumb', 'Jadwal Pembayaran & Agenda')

@section('content')
    <!-- TOP FILTER CARD -->
    <div class="ben-filter-card">
        <div class="ben-filter-top">
            <div>
                <h1 class="ben-filter-title">Atur Jadwal Pembayaran &amp; Agenda Mendatang</h1>
                <div class="ben-filter-sub">Atur dan buat agenda pembayaran masa depan, kegiatan, seminar, praktikum, dan wisuda</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-gold" onclick="openAgendaModal(null)">+ Buat Agenda Baru</button>
                <a href="{{ route('bendahara.laporan') }}" class="ben-btn ben-btn-outline">Kalender Pembayaran</a>
            </div>
        </div>
        <div class="ben-filter-controls">
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Tahun Akademik:</span>
                <select class="ben-ctrl-select">
                    <option>2026/2027</option>
                    <option>2025/2026</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Status Agenda:</span>
                <select class="ben-ctrl-select" id="agd-flt-status">
                    <option value="all">Semua Agenda</option>
                    <option value="Dipublikasikan">Terpublikasi</option>
                    <option value="Terjadwal">Draft / Terjadwal</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Kategori:</span>
                <select class="ben-ctrl-select" id="agd-flt-kat">
                    <option value="all">Semua Kategori</option>
                    <option value="Seminar Wajib">Seminar Wajib</option>
                    <option value="Praktikum">Praktikum</option>
                    <option value="Wisuda">Wisuda</option>
                    <option value="Sertifikasi">Sertifikasi</option>
                    <option value="KKN / Lapangan">KKN / Lapangan</option>
                    <option value="Kegiatan Mhs">Kegiatan Mhs</option>
                </select>
            </div>
            <div class="ben-ctrl-group" style="flex:1;min-width:200px;">
                <span class="ben-ctrl-label">Cari Agenda:</span>
                <input type="text" class="ben-ctrl-input" id="agd-flt-search" placeholder="Cari agenda...">
            </div>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>Agenda Terjadwal</span>
            </div>
            <div class="ben-sum-val" id="agd-sum-total">6 Agenda Aktif</div>
            <div class="ben-sum-sub">Bulan depan &amp; masa depan</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>
                </svg>
                <span>Total Estimasi Penerimaan</span>
            </div>
            <div class="ben-sum-val" id="agd-sum-est">Rp 645.000.000</div>
            <div class="ben-sum-sub">Dari seluruh peserta agenda</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                </svg>
                <span>Publikasi Informasi</span>
            </div>
            <div class="ben-sum-val" id="agd-sum-pub">3 Agenda Terpublikasi</div>
            <div class="ben-sum-sub">Sudah tampil di portal mahasiswa</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD (TANPA SCROLL HORIZONTAL) -->
    <div class="ben-card">
        <div class="ben-card-head">
            <h2 class="ben-card-title">Daftar Agenda &amp; Jadwal Pembayaran Masa Depan</h2>
            <span class="ben-card-subtitle" id="agd-table-count">Menampilkan 6 agenda</span>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table ben-table-compact">
                <thead>
                    <tr>
                        <th>Agenda / Kategori &amp; Sasaran</th>
                        <th>Besaran Biaya</th>
                        <th>Periode &amp; Target Tanggal</th>
                        <th>Status Publikasi</th>
                        <th style="text-align:right;width:210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="agd-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS (LAYOUT RAPI 2x2 TANPA BERTABRAKAN) -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Buat Agenda Pembayaran Baru (Quick Setup)</div>
            <form onsubmit="submitQuickAgenda(event)" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Nama Kegiatan:</label>
                    <input type="text" class="ben-ctrl-input" id="qa-judul" placeholder="Seminar Bulan Depan" style="width:100%;" required>
                </div>
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Besaran Biaya (Rp):</label>
                    <input type="number" class="ben-ctrl-input" id="qa-biaya" value="200000" min="0" step="10000" style="width:100%;" required>
                </div>
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Periode Pembayaran:</label>
                    <input type="text" class="ben-ctrl-input" id="qa-waktu" value="Des 2026" style="width:100%;" required>
                </div>
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Sasaran Mahasiswa:</label>
                    <input type="text" class="ben-ctrl-input" id="qa-sasaran" value="S1 Sistem Informasi" style="width:100%;" required>
                </div>
                <div style="grid-column:1/-1;display:flex;justify-content:flex-end;margin-top:2px;">
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan &amp; Publikasikan</button>
                </div>
            </form>
        </div>

        <div class="ben-panel-card">
            <div>
                <div style="font-size:14.5px;font-weight:800;color:#0f172a;margin-bottom:10px;">Pengumuman &amp; Notifikasi ke Mahasiswa</div>
                <div style="font-size:12.5px;color:#334155;line-height:1.75;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px 14px;">
                    <div><span style="color:#16a34a;font-weight:800;">✓</span> Kirim pengumuman otomatis ke aplikasi portal SI-AKAD</div>
                    <div><span style="color:#16a34a;font-weight:800;">✓</span> Kirim reminder tagihan via email (H-7 dan H-1 jatuh tempo)</div>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;margin-top:4px;">
                <button type="button" class="ben-btn ben-btn-gold" onclick="sendBulkAgendaNotif()">Kirim Notifikasi Massal</button>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH / EDIT AGENDA -->
    <div class="ben-modal-backdrop" id="modal-agenda-page">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title" id="ag-modal-title">Buat Agenda Pembayaran Baru</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-agenda-page')">&times;</button>
            </div>
            <form onsubmit="submitAgendaPage(event)">
                <input type="hidden" id="ag-id">
                <div class="ben-modal-body">
                    <div class="ben-field">
                        <label class="ben-label">Nama Agenda / Kegiatan</label>
                        <input type="text" class="ben-input" id="ag-judul" required placeholder="Contoh: Seminar Nasional Teknologi & AI">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Kategori</label>
                            <select class="ben-select" id="ag-kat">
                                <option value="Seminar Wajib">Seminar Wajib</option>
                                <option value="Praktikum">Praktikum</option>
                                <option value="Wisuda">Wisuda</option>
                                <option value="Sertifikasi">Sertifikasi</option>
                                <option value="KKN / Lapangan">KKN / Lapangan</option>
                                <option value="Kegiatan Mhs">Kegiatan Mhs</option>
                            </select>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Sasaran Mahasiswa</label>
                            <input type="text" class="ben-input" id="ag-sasaran" value="S1 - Semua Prodi" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Besaran Biaya (Rp)</label>
                            <input type="number" class="ben-input" id="ag-biaya" value="250000" min="0" step="10000" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Periode Pembayaran</label>
                            <input type="text" class="ben-input" id="ag-periode" value="15 Des - 30 Des 2026" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field" style="margin-bottom:0;">
                            <label class="ben-label">Target Tanggal Pelaksanaan</label>
                            <input type="date" class="ben-input" id="ag-tanggal" value="2026-12-22" required>
                        </div>
                        <div class="ben-field" style="margin-bottom:0;">
                            <label class="ben-label">Status Publikasi</label>
                            <select class="ben-select" id="ag-status">
                                <option value="Dipublikasikan">Terpublikasi</option>
                                <option value="Terjadwal">Draft / Terjadwal</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-agenda-page')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Agenda</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openAgendaModal(id) {
        const app = window.BendaharaApp;
        const ag = id ? app.getState().agendas.find((a) => a.id === id) : null;
        document.getElementById('ag-modal-title').textContent = ag ? `Edit Agenda: ${ag.judul}` : 'Buat Agenda Pembayaran Baru';
        document.getElementById('ag-id').value = ag?.id || '';
        document.getElementById('ag-judul').value = ag?.judul || '';
        document.getElementById('ag-kat').value = ag?.kategori || 'Seminar Wajib';
        document.getElementById('ag-sasaran').value = ag?.sasaran || 'S1 - Semua Prodi';
        document.getElementById('ag-biaya').value = ag?.biaya ?? 250000;
        document.getElementById('ag-periode').value = ag?.periode || ag?.waktu || '15 Des - 30 Des 2026';
        document.getElementById('ag-tanggal').value = ag?.tanggal || '2026-12-22';
        document.getElementById('ag-status').value = ag?.status || 'Dipublikasikan';
        openBenModal('modal-agenda-page');
    }

    function submitAgendaPage(e) {
        e.preventDefault();
        window.BendaharaApp.saveAgenda({
            id: document.getElementById('ag-id').value || null,
            judul: document.getElementById('ag-judul').value.trim(),
            kategori: document.getElementById('ag-kat').value,
            sasaran: document.getElementById('ag-sasaran').value.trim(),
            biaya: document.getElementById('ag-biaya').value,
            periode: document.getElementById('ag-periode').value.trim(),
            waktu: document.getElementById('ag-periode').value.trim(),
            tanggal: document.getElementById('ag-tanggal').value,
            status: document.getElementById('ag-status').value,
        });
        closeBenModal('modal-agenda-page');
    }

    function submitQuickAgenda(e) {
        e.preventDefault();
        window.BendaharaApp.saveAgenda({
            judul: document.getElementById('qa-judul').value.trim(),
            kategori: 'Seminar Wajib',
            sasaran: document.getElementById('qa-sasaran').value.trim(),
            biaya: document.getElementById('qa-biaya').value,
            periode: document.getElementById('qa-waktu').value.trim(),
            waktu: document.getElementById('qa-waktu').value.trim(),
            tanggal: '2026-12-28',
            status: 'Dipublikasikan',
        });
        document.getElementById('qa-judul').value = '';
    }

    function sendBulkAgendaNotif() {
        const app = window.BendaharaApp;
        const pub = app.getState().agendas.filter((a) => a.status === 'Dipublikasikan').length;
        app.pushNotification('Notifikasi Agenda Terkirim', `Pengumuman & reminder untuk ${pub} agenda terpublikasi dikirim ke mahasiswa.`, '/bendahara/jadwal-agenda');
        app.commit('bulk_agenda_notif', `${pub} agendas`);
        app.toast('Notifikasi Massal Terkirim', `Pengumuman ${pub} agenda aktif dikirim ke portal & email mahasiswa.`, 'success');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const statusSel = document.getElementById('agd-flt-status');
        const katSel = document.getElementById('agd-flt-kat');
        const localSearch = document.getElementById('agd-flt-search');

        [statusSel, katSel].forEach((el) => el?.addEventListener('change', () => render(app.getState(), app.getMetrics(), app.getSearch())));
        localSearch?.addEventListener('input', () => render(app.getState(), app.getMetrics(), app.getSearch()));

        function render(state, metrics, globalQuery) {
            const q = (localSearch?.value || globalQuery || '').toLowerCase().trim();
            const statusF = statusSel?.value || 'all';
            const katF = katSel?.value || 'all';

            const pubCount = state.agendas.filter((a) => a.status === 'Dipublikasikan').length;
            const estRev = state.agendas.reduce((sum, a) => sum + (Number(a.biaya || 0) * 185), 0);
            document.getElementById('agd-sum-total').textContent = `${state.agendas.length} Agenda Aktif`;
            document.getElementById('agd-sum-est').textContent = app.formatRupiah(estRev);
            document.getElementById('agd-sum-pub').textContent = `${pubCount} Agenda Terpublikasi`;

            const rows = state.agendas.filter((a) => {
                if (statusF !== 'all' && a.status !== statusF) return false;
                if (katF !== 'all' && a.kategori !== katF) return false;
                if (q && !a.judul.toLowerCase().includes(q) && !a.kategori.toLowerCase().includes(q) && !(a.sasaran || '').toLowerCase().includes(q)) return false;
                return true;
            });

            document.getElementById('agd-table-count').textContent = `Menampilkan ${rows.length} dari ${state.agendas.length} agenda`;
            document.getElementById('agd-tbody').innerHTML = rows.map((a) => `
                <tr>
                    <td>
                        <div style="font-weight:700;color:#0f172a;">${app.esc(a.judul)}</div>
                        <div style="font-size:11px;color:#64748b;margin-top:2px;">
                            <span style="font-weight:600;color:#475569;">${app.esc(a.kategori)}</span> &bull; ${app.esc(a.sasaran || 'S1 - Semua Prodi')}
                        </div>
                    </td>
                    <td style="font-weight:700;white-space:nowrap;">${a.biaya > 0 ? app.formatRupiah(a.biaya) : 'Gratis / Wajib'}</td>
                    <td style="white-space:nowrap;">
                        <div style="font-weight:600;color:#1e293b;">${app.esc(a.periode || a.waktu)}</div>
                        <div style="font-size:11px;color:#64748b;">Target: ${app.esc(a.tanggal)}</div>
                    </td>
                    <td>
                        <button type="button" onclick="window.BendaharaApp.toggleAgendaStatus('${a.id}')" style="border:none;background:none;padding:0;cursor:pointer;" title="Klik untuk ubah status publikasi">
                            ${a.status === 'Dipublikasikan'
                                ? '<span class="ben-pill ben-pill-green">Terpublikasi</span>'
                                : '<span class="ben-pill ben-pill-yellow">Draft / Terjadwal</span>'}
                        </button>
                    </td>
                    <td style="text-align:right;">
                        <div style="display:inline-flex;gap:5px;white-space:nowrap;">
                            <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="openAgendaModal('${a.id}')">Edit</button>
                            <button type="button" class="ben-btn ben-btn-gold ben-btn-sm" onclick="window.BendaharaApp.toggleAgendaStatus('${a.id}')">${a.status === 'Dipublikasikan' ? 'Draft' : 'Publikasi'}</button>
                            <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="window.BendaharaApp.deleteAgenda('${a.id}')">Hapus</button>
                        </div>
                    </td>
                </tr>
            `).join('') || '<tr><td colspan="5" style="text-align:center;padding:24px;color:#64748b;">Tidak ada agenda yang sesuai filter.</td></tr>';
        }
        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
