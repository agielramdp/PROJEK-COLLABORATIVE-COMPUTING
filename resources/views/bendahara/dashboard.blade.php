@extends('bendahara.layouts.app')

@section('title', 'Beranda Bendahara')

@push('styles')
<style>
    .ben-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 18px;
    }

    .ben-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 15px 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        gap: 6px;
        transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }

    .ben-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
        border-color: #cbd5e1;
    }

    .ben-stat-top {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
    }

    .ben-stat-val {
        font-size: 21px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }

    .ben-stat-sub {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
    }

    .ben-section-gap { margin-bottom: 18px; }

    .ben-bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .ben-action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 13px 18px;
        border-bottom: 1px solid #f1f5f9;
    }

    .ben-action-row:last-child { border-bottom: none; }

    .ben-action-title { font-size: 13px; font-weight: 700; color: #0f172a; }
    .ben-action-desc { font-size: 12px; color: #475569; margin-top: 2px; line-height: 1.35; }

    .ben-krs-box {
        padding: 15px 18px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .ben-download-box { padding: 15px 18px; }

    .ben-download-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .ben-link-all {
        font-size: 12px;
        font-weight: 700;
        color: #a27a18;
        text-decoration: none;
    }
    .ben-link-all:hover { text-decoration: underline; }

    @media (max-width: 1180px) {
        .ben-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 900px) {
        .ben-bottom-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .ben-stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <!-- 4 KARTU RINGKASAN ATAS -->
    <div class="ben-stats-grid">
        <a href="{{ route('bendahara.tagihan') }}" class="ben-stat-card" title="Lihat detail semua tagihan mahasiswa">
            <div class="ben-stat-top">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
                <span>Total Tagihan Semester</span>
            </div>
            <div class="ben-stat-val" id="dash-total-tagihan">Rp 4.250.000.000</div>
            <div class="ben-stat-sub" id="dash-semester-label">Semester Ganjil 2026/2027</div>
        </a>

        <a href="{{ route('bendahara.konfirmasi-pembayaran') }}" class="ben-stat-card" title="Lihat verifikasi pembayaran">
            <div class="ben-stat-top">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2">
                    <circle cx="12" cy="12" r="9"/>
                    <polyline points="8.5 12.5 11 15 15.5 9.5"/>
                </svg>
                <span>Pembayaran Terverifikasi</span>
            </div>
            <div class="ben-stat-val" id="dash-total-verified">Rp 3.120.500.000</div>
            <div class="ben-stat-sub" id="dash-verified-pct">92% dari Total Tagihan</div>
        </a>

        <a href="{{ route('bendahara.cicilan') }}" class="ben-stat-card" title="Kelola ajuan cicilan">
            <div class="ben-stat-top">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>Ajuan Cicilan Pending</span>
            </div>
            <div class="ben-stat-val" id="dash-cicilan-pending">24 Mahasiswa</div>
            <div class="ben-stat-sub">Perlu review segera</div>
        </a>

        <a href="{{ route('bendahara.kunci-krs') }}" class="ben-stat-card" title="Kelola kunci akses KRS">
            <div class="ben-stat-top">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#e11d48" stroke-width="2">
                    <rect x="4" y="11" width="16" height="10" rx="2"/>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
                <span>KRS Terkunci (Tunggakan)</span>
            </div>
            <div class="ben-stat-val" id="dash-krs-locked">18 Mahasiswa</div>
            <div class="ben-stat-sub">Status penangguhan</div>
        </a>
    </div>

    <!-- TABEL 1: AJUAN CICILAN MAHASISWA -->
    <div class="ben-card ben-section-gap">
        <div class="ben-card-head">
            <div>
                <h2 class="ben-card-title">Ajuan Cicilan Mahasiswa (Menunggu Persetujuan)</h2>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" id="dash-toggle-cicilan-btn">Tampilkan Semua</button>
                <a href="{{ route('bendahara.cicilan') }}" class="ben-link-all" id="dash-cicilan-link">Kelola Semua (24) &rarr;</a>
            </div>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table">
                <thead>
                    <tr>
                        <th>Nama / NIM</th>
                        <th>Tagihan</th>
                        <th>Pengajuan Cicilan</th>
                        <th>Alasan</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dash-cicilan-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- TABEL 2: KONFIRMASI & VERIFIKASI BUKTI PEMBAYARAN MANUAL -->
    <div class="ben-card ben-section-gap">
        <div class="ben-card-head">
            <div>
                <h2 class="ben-card-title">Konfirmasi &amp; Verifikasi Bukti Pembayaran Manual</h2>
                <div class="ben-card-subtitle" id="dash-pembayaran-subtitle">8 bukti transfer baru diunggah mahasiswa</div>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <button type="button" class="ben-btn ben-btn-ghost ben-btn-sm" id="dash-toggle-pay-btn">Tampilkan Semua</button>
                <a href="{{ route('bendahara.konfirmasi-pembayaran') }}" class="ben-link-all" id="dash-pay-link">Kelola Semua (8) &rarr;</a>
            </div>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table">
                <thead>
                    <tr>
                        <th>Nama / NIM</th>
                        <th>Tagihan</th>
                        <th>Metode / Pengajuan</th>
                        <th style="width:270px;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dash-pembayaran-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- BARIS BAWAH 2 KOLOM -->
    <div class="ben-bottom-grid">
        <!-- PANEL KIRI BAWAH: RINCIAN BIAYA & AGENDA -->
        <div class="ben-card">
            <div class="ben-card-head">
                <h2 class="ben-card-title">Rincian Biaya per Semester &amp; Jadwal Agenda Mendatang</h2>
            </div>
            <div>
                <div class="ben-action-row">
                    <div>
                        <div class="ben-action-title">Set tarif Semester</div>
                        <div class="ben-action-desc" id="dash-tarif-summary">UKT Reguler Rp 4.500.000 | SKS Rp 150.000</div>
                    </div>
                    <button type="button" class="ben-btn ben-btn-gold" onclick="openDashTariffModal()">Atur Biaya</button>
                </div>

                <div class="ben-action-row">
                    <div>
                        <div class="ben-action-title">Agenda Mendatang</div>
                        <div class="ben-action-desc" id="dash-agenda-summary">
                            Seminar Nasional SI (Desember 2026)<br>
                            Biaya Rp 250.000 - Status: Terjadwal / Publikasi Sekarang
                        </div>
                    </div>
                    <button type="button" class="ben-btn ben-btn-gold" onclick="openDashAgendaModal()">Tambah Agenda</button>
                </div>

                <div class="ben-action-row">
                    <div>
                        <div class="ben-action-title">Apply Potongan Biaya</div>
                        <div class="ben-action-desc" id="dash-potongan-summary">Beasiswa Prestasi 50% applied to NIM 22115012, 23115023</div>
                    </div>
                    <button type="button" class="ben-btn ben-btn-gold" onclick="openDashPotonganModal()">Terapkan Potongan</button>
                </div>
            </div>
        </div>

        <!-- PANEL KANAN BAWAH: KONTROL AKSES KRS & UNDUH LAPORAN -->
        <div class="ben-card">
            <div class="ben-card-head">
                <h2 class="ben-card-title">Kontrol Akses KRS &amp; Unduh Laporan</h2>
            </div>
            <div>
                <div class="ben-krs-box">
                    <div>
                        <div class="ben-action-title">Status Akses KRS Mahasiswa</div>
                        <div class="ben-action-desc" id="dash-krs-summary">18 Mahasiswa Terkunci (Tunggakan &gt; Rp 1.000.000)</div>
                    </div>
                    <div style="display:flex;gap:8px;">
                        <button type="button" class="ben-btn ben-btn-green" onclick="openDashKrsModal('unlock')">Buka Akses</button>
                        <button type="button" class="ben-btn ben-btn-red" onclick="openDashKrsModal('lock')">Kunci Akses</button>
                    </div>
                </div>

                <div class="ben-download-box">
                    <div class="ben-action-title">Download Catatan Keuangan &amp; Histori Transaksi</div>
                    <div class="ben-download-grid">
                        <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.exportCsv('rekap')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Unduh Rekap CSV/Excel
                        </button>
                        <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.openPrintableReport('transaksi')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Unduh Bukti Transaksi PDF
                        </button>
                        <button type="button" class="ben-btn ben-btn-outline" onclick="window.BendaharaApp.exportCsv('tunggakan')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Unduh Riwayat Tunggakan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ATUR BIAYA SEMESTER -->
    <div class="ben-modal-backdrop" id="modal-atur-biaya">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Atur Biaya &amp; Tarif Semester</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-atur-biaya')">&times;</button>
            </div>
            <form onsubmit="submitDashTariff(event)">
                <div class="ben-modal-body">
                    <div class="ben-field">
                        <label class="ben-label">Tarif UKT Reguler (Rp / Semester)</label>
                        <input type="number" class="ben-input" id="inp-tarif-ukt" min="0" step="50000" required>
                    </div>
                    <div class="ben-field">
                        <label class="ben-label">Tarif Biaya per SKS (Rp / SKS)</label>
                        <input type="number" class="ben-input" id="inp-tarif-sks" min="0" step="10000" required>
                    </div>
                    <div class="ben-field" style="margin-bottom:0;">
                        <label class="ben-label">Biaya Praktikum Lab (Rp / Semester)</label>
                        <input type="number" class="ben-input" id="inp-tarif-lab" min="0" step="25000" required>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <a href="{{ route('bendahara.biaya-tarif') }}" class="ben-btn ben-btn-outline" style="margin-right:auto;">Buka Neraca Lengkap</a>
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-atur-biaya')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Tarif</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TAMBAH AGENDA -->
    <div class="ben-modal-backdrop" id="modal-tambah-agenda">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Tambah Jadwal Pembayaran / Agenda</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-tambah-agenda')">&times;</button>
            </div>
            <form onsubmit="submitDashAgenda(event)">
                <div class="ben-modal-body">
                    <div class="ben-field">
                        <label class="ben-label">Nama Agenda / Kegiatan</label>
                        <input type="text" class="ben-input" id="inp-agenda-judul" placeholder="Contoh: Seminar Nasional AI &amp; Cloud" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Periode / Bulan</label>
                            <input type="text" class="ben-input" id="inp-agenda-waktu" value="Desember 2026" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Tanggal Pelaksanaan</label>
                            <input type="date" class="ben-input" id="inp-agenda-tanggal" value="2026-12-22" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Biaya Registrasi (Rp)</label>
                            <input type="number" class="ben-input" id="inp-agenda-biaya" value="250000" min="0" step="10000" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Status Publikasi</label>
                            <select class="ben-select" id="inp-agenda-status">
                                <option value="Terjadwal">Terjadwal</option>
                                <option value="Dipublikasikan">Dipublikasikan Sekarang</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <a href="{{ route('bendahara.jadwal-agenda') }}" class="ben-btn ben-btn-outline" style="margin-right:auto;">Kelola Agenda</a>
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-tambah-agenda')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Agenda</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TERAPKAN POTONGAN -->
    <div class="ben-modal-backdrop" id="modal-terapkan-potongan">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Apply Potongan &amp; Beasiswa Mahasiswa</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-terapkan-potongan')">&times;</button>
            </div>
            <form onsubmit="submitDashPotongan(event)">
                <div class="ben-modal-body">
                    <div class="ben-field">
                        <label class="ben-label">Program Beasiswa / Potongan</label>
                        <input type="text" class="ben-input" id="inp-pot-nama" value="Beasiswa Prestasi" required>
                    </div>
                    <div class="ben-field">
                        <label class="ben-label">Persentase Potongan (%)</label>
                        <input type="number" class="ben-input" id="inp-pot-persen" value="50" min="1" max="100" required>
                    </div>
                    <div class="ben-field" style="margin-bottom:0;">
                        <label class="ben-label">Daftar NIM Penerima (pisahkan dengan koma)</label>
                        <textarea class="ben-textarea" id="inp-pot-nims" rows="2" placeholder="22115012, 23115023" required>22115924, 22115112</textarea>
                        <div style="font-size:11px;color:#64748b;margin-top:4px;">Potongan otomatis mengurangi tagihan mahasiswa dan memperbarui Total Tagihan Semester.</div>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <a href="{{ route('bendahara.potongan-beasiswa') }}" class="ben-btn ben-btn-outline" style="margin-right:auto;">Halaman Beasiswa</a>
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-terapkan-potongan')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Terapkan Potongan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONTROL AKSES KRS -->
    <div class="ben-modal-backdrop" id="modal-krs-action">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title" id="modal-krs-title">Kontrol Akses KRS Mahasiswa</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-krs-action')">&times;</button>
            </div>
            <div class="ben-modal-body">
                <div id="modal-krs-desc" style="font-size:12.5px;color:#475569;margin-bottom:12px;"></div>
                <div id="modal-krs-list" style="max-height:270px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:8px;"></div>
            </div>
            <div class="ben-modal-foot" id="modal-krs-foot"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let showAllCicilanDash = false;
    let showAllPayDash = false;

    function openDashTariffModal() {
        const s = window.BendaharaApp.getState();
        document.getElementById('inp-tarif-ukt').value = s.tariffs.find((t) => t.kode === 'UKT-REG')?.nominal ?? 4500000;
        document.getElementById('inp-tarif-sks').value = s.tariffs.find((t) => t.kode === 'BIAYA-SKS')?.nominal ?? 150000;
        document.getElementById('inp-tarif-lab').value = s.tariffs.find((t) => t.kode === 'LAB-KOM')?.nominal ?? 350000;
        openBenModal('modal-atur-biaya');
    }

    function submitDashTariff(e) {
        e.preventDefault();
        window.BendaharaApp.updateQuickTariffs(
            document.getElementById('inp-tarif-ukt').value,
            document.getElementById('inp-tarif-sks').value,
            document.getElementById('inp-tarif-lab').value
        );
        closeBenModal('modal-atur-biaya');
    }

    function openDashAgendaModal() {
        document.getElementById('inp-agenda-judul').value = '';
        openBenModal('modal-tambah-agenda');
    }

    function submitDashAgenda(e) {
        e.preventDefault();
        window.BendaharaApp.saveAgenda({
            judul: document.getElementById('inp-agenda-judul').value.trim(),
            waktu: document.getElementById('inp-agenda-waktu').value.trim(),
            tanggal: document.getElementById('inp-agenda-tanggal').value,
            biaya: document.getElementById('inp-agenda-biaya').value,
            status: document.getElementById('inp-agenda-status').value,
            kategori: 'Seminar',
        });
        closeBenModal('modal-tambah-agenda');
    }

    function openDashPotonganModal() {
        openBenModal('modal-terapkan-potongan');
    }

    function submitDashPotongan(e) {
        e.preventDefault();
        const ok = window.BendaharaApp.applyScholarship({
            nama: document.getElementById('inp-pot-nama').value.trim(),
            persen: document.getElementById('inp-pot-persen').value,
            nimsRaw: document.getElementById('inp-pot-nims').value,
        });
        if (ok) closeBenModal('modal-terapkan-potongan');
    }

    function openDashKrsModal(mode) {
        const app = window.BendaharaApp;
        const s = app.getState();
        const isUnlock = mode === 'unlock';
        const threshold = Number(s.cohortBase?.krsLockThreshold ?? 1000000);

        document.getElementById('modal-krs-title').textContent = isUnlock ? 'Buka Akses KRS Mahasiswa' : 'Kunci Akses KRS Mahasiswa (Tunggakan)';
        document.getElementById('modal-krs-desc').textContent = isUnlock
            ? 'Pilih mahasiswa yang ingin dibuka akses KRS-nya, atau buka seluruh akses terkunci secara massal.'
            : `Pilih mahasiswa untuk dikunci akses KRS-nya, atau kunci otomatis seluruh tunggakan > ${app.formatRupiah(threshold)}.`;

        const targetList = s.students.filter((st) => isUnlock ? st.krsLocked : !st.krsLocked);
        const listEl = document.getElementById('modal-krs-list');
        if (!targetList.length) {
            listEl.innerHTML = `<div style="padding:18px;text-align:center;color:#64748b;">Tidak ada mahasiswa dengan status ${isUnlock ? 'Terkunci' : 'Terbuka'}.</div>`;
        } else {
            listEl.innerHTML = targetList.map((st) => {
                const sisa = Math.max(0, st.tagihan - (st.potongan || 0) - st.terbayar);
                return `
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 12px;border-bottom:1px solid #f1f5f9;">
                        <div>
                            <div style="font-weight:700;font-size:12.5px;color:#0f172a;">${app.esc(st.nama)} (${app.esc(st.nim)})</div>
                            <div style="font-size:11px;color:#64748b;">Tunggakan: ${app.formatRupiah(sisa)} • ${app.esc(st.prodi)}</div>
                        </div>
                        <button type="button"
                                class="ben-btn ${isUnlock ? 'ben-btn-green' : 'ben-btn-red'}"
                                onclick="window.BendaharaApp.setStudentKrsLock('${st.nim}', ${!isUnlock}); openDashKrsModal('${mode}');">
                            ${isUnlock ? 'Buka Akses' : 'Kunci Akses'}
                        </button>
                    </div>
                `;
            }).join('');
        }

        document.getElementById('modal-krs-foot').innerHTML = `
            <a href="{{ route('bendahara.kunci-krs') }}" class="ben-btn ben-btn-outline" style="margin-right:auto;">Kelola Lengkap</a>
            <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-krs-action')">Tutup</button>
            ${isUnlock
                ? `<button type="button" class="ben-btn ben-btn-green" onclick="window.BendaharaApp.bulkKrsAction('unlock_all'); closeBenModal('modal-krs-action');">Buka Semua Terkunci</button>`
                : `<button type="button" class="ben-btn ben-btn-red" onclick="window.BendaharaApp.bulkKrsAction('lock_overdue'); closeBenModal('modal-krs-action');">Kunci Semua Tunggakan &gt; 1 Juta</button>`
            }
        `;
        openBenModal('modal-krs-action');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        if (!app) return;

        document.getElementById('dash-toggle-cicilan-btn')?.addEventListener('click', (e) => {
            showAllCicilanDash = !showAllCicilanDash;
            e.target.textContent = showAllCicilanDash ? 'Ringkas (2 Baris)' : 'Tampilkan Semua';
            renderDashboard(app.getState(), app.getMetrics(), app.getSearch());
        });

        document.getElementById('dash-toggle-pay-btn')?.addEventListener('click', (e) => {
            showAllPayDash = !showAllPayDash;
            e.target.textContent = showAllPayDash ? 'Ringkas (2 Baris)' : 'Tampilkan Semua';
            renderDashboard(app.getState(), app.getMetrics(), app.getSearch());
        });

        function renderDashboard(state, metrics, query) {
            const q = (query || '').toLowerCase();

            // 1. Stat Cards
            document.getElementById('dash-total-tagihan').textContent = app.formatRupiah(metrics.totalTagihan);
            document.getElementById('dash-semester-label').textContent = state.semester || 'Semester Ganjil 2026/2027';
            document.getElementById('dash-total-verified').textContent = app.formatRupiah(metrics.terverifikasi);
            document.getElementById('dash-verified-pct').textContent = `${metrics.persentase} dari Total Tagihan`;
            document.getElementById('dash-cicilan-pending').textContent = `${metrics.cicilanPending} Mahasiswa`;
            document.getElementById('dash-krs-locked').textContent = `${metrics.krsLockedCount} Mahasiswa`;

            document.getElementById('dash-cicilan-link').textContent = `Kelola Semua (${metrics.cicilanPending}) \u2192`;
            document.getElementById('dash-pembayaran-subtitle').textContent = `${metrics.pembayaranPending} bukti transfer baru diunggah mahasiswa`;
            document.getElementById('dash-pay-link').textContent = `Kelola Semua (${metrics.pembayaranPending}) \u2192`;

            // 2. Ajuan Cicilan Pending Table
            const pendingCicilan = state.cicilan.filter((c) => c.status === 'pending' && (!q || c.nama.toLowerCase().includes(q) || c.nim.includes(q) || c.alasan.toLowerCase().includes(q)));
            const cicilanDisplay = (showAllCicilanDash || q) ? pendingCicilan : pendingCicilan.slice(0, 2);
            const cicTbody = document.getElementById('dash-cicilan-tbody');

            if (!cicilanDisplay.length) {
                cicTbody.innerHTML = `<tr><td colspan="5" style="text-align:center;padding:24px;color:#64748b;">${q ? 'Tidak ada ajuan cicilan yang cocok dengan pencarian.' : 'Semua ajuan cicilan telah diproses.'}</td></tr>`;
            } else {
                cicTbody.innerHTML = cicilanDisplay.map((c) => `
                    <tr>
                        <td><strong>${app.esc(c.nama)}</strong> <span style="color:#475569;">(${app.esc(c.nim)})</span></td>
                        <td style="font-weight:600;">${app.formatRupiah(c.tagihan)}</td>
                        <td>${app.esc(c.skema)}</td>
                        <td>${app.esc(c.alasan)}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <button type="button" class="ben-btn ben-btn-green ben-btn-sm" onclick="window.BendaharaApp.decideCicilan('${c.id}', 'approved')">Terima</button>
                                <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="window.BendaharaApp.decideCicilan('${c.id}', 'rejected')">Tolak</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            // 3. Verifikasi Bukti Pembayaran Manual Table
            const pendingPay = state.pembayaran.filter((p) => p.status === 'pending' && (!q || p.nama.toLowerCase().includes(q) || p.nim.includes(q) || p.metode.toLowerCase().includes(q)));
            const payDisplay = (showAllPayDash || q) ? pendingPay : pendingPay.slice(0, 2);
            const payTbody = document.getElementById('dash-pembayaran-tbody');

            if (!payDisplay.length) {
                payTbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:24px;color:#64748b;">${q ? 'Tidak ada bukti pembayaran yang cocok dengan pencarian.' : 'Seluruh bukti transfer baru sudah diverifikasi.'}</td></tr>`;
            } else {
                payTbody.innerHTML = payDisplay.map((p) => `
                    <tr>
                        <td><strong>${app.esc(p.nama)}</strong> <span style="color:#475569;">(${app.esc(p.nim)})</span></td>
                        <td style="font-weight:600;">${app.formatRupiah(p.nominal)}</td>
                        <td>${app.esc(p.metode)}</td>
                        <td>
                            <div style="display:flex;justify-content:flex-end;gap:6px;">
                                <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="openPaymentReceiptModal('${p.id}')">Lihat Bukti</button>
                                <button type="button" class="ben-btn ben-btn-green ben-btn-sm" onclick="window.BendaharaApp.verifyPayment('${p.id}', 'verified')">Konfirmasi</button>
                                <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="window.BendaharaApp.verifyPayment('${p.id}', 'rejected')">Tolak</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            // 4. Bottom Left Panel
            document.getElementById('dash-tarif-summary').textContent = `UKT Reguler ${app.formatRupiah(metrics.uktReguler)} | SKS ${app.formatRupiah(metrics.biayaSks)}`;

            const ag = metrics.nextAgenda;
            const agendaEl = document.getElementById('dash-agenda-summary');
            if (ag) {
                const actionSpan = ag.status === 'Terjadwal'
                    ? `<button type="button" onclick="window.BendaharaApp.toggleAgendaStatus('${ag.id}')" style="border:none;background:none;color:#a27a18;font-weight:700;cursor:pointer;padding:0;text-decoration:underline;">Publikasi Sekarang</button>`
                    : `<span style="color:#16a34a;font-weight:700;">Sudah Dipublikasikan</span>`;
                agendaEl.innerHTML = `
                    ${app.esc(ag.judul)} (${app.esc(ag.waktu)})<br>
                    Biaya ${app.formatRupiah(ag.biaya)} - Status: ${app.esc(ag.status)} / ${actionSpan}
                `;
            } else {
                agendaEl.textContent = 'Belum ada agenda terjadwal.';
            }

            const sc = metrics.latestScholarship;
            document.getElementById('dash-potongan-summary').textContent = sc && sc.nims.length
                ? `${sc.nama} applied to NIM ${sc.nims.join(', ')}`
                : 'Belum ada potongan aktif diterapkan.';

            // 5. Bottom Right Panel
            const threshold = Number(state.cohortBase?.krsLockThreshold ?? 1000000);
            document.getElementById('dash-krs-summary').textContent = `${metrics.krsLockedCount} Mahasiswa Terkunci (Tunggakan > ${app.formatRupiah(threshold)})`;
        }

        app.subscribe(renderDashboard);
        renderDashboard(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
