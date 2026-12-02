@extends('dosen-pengajar.layouts.app')

@section('title', 'Jadwal & Ketersediaan')
@section('breadcrumb', 'Jadwal & Ketersediaan')
@section('search_placeholder', 'Cari ruang, jadwal, atau mata kuliah...')

@section('content')
    <div class="dp-page-head">
        <div>
            <h1 class="dp-page-title">Jadwal Mengajar &amp; Pengajuan Ketersediaan Waktu</h1>
            <div class="dp-page-sub">Lihat jadwal perkuliahan mingguan, lokasi kelas/gedung, serta ajukan slot ketersediaan waktu mengajar dosen</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="dp-btn dp-btn-brown" onclick="document.getElementById('avail-form-panel').scrollIntoView({behavior:'smooth'}); document.getElementById('avail-time').focus();">+ Ajukan Ketersediaan Waktu</button>
            <button type="button" class="dp-btn dp-btn-outline" onclick="openWeeklyCalendarModal()">Lihat Kalender Mingguan</button>
        </div>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="dp-summary-3">
        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
                <span>Total Jam Mengajar</span>
            </div>
            <div class="dp-sum-val" id="jad-sum-sks">12 SKS / Minggu</div>
            <div class="dp-sum-sub" id="jad-sum-sem">Semester Ganjil 2026/2027</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/>
                </svg>
                <span>Jumlah Kelas &amp; Ruang</span>
            </div>
            <div class="dp-sum-val" id="jad-sum-classes">5 Kelas &bull; 2 Gedung</div>
            <div class="dp-sum-sub">Gedung SH &amp; Gedung Utama</div>
        </div>

        <div class="dp-sum-card">
            <div class="dp-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M9 14l2 2 4-4"/>
                </svg>
                <span>Status Ketersediaan Waktu</span>
            </div>
            <div class="dp-sum-val" id="jad-sum-slots">3 Slot Diajukan</div>
            <div class="dp-sum-sub" id="jad-sum-slot-status">Status: Disetujui Prodi</div>
        </div>
    </div>

    <!-- TABEL JADWAL PERKULIAHAN MINGGUAN -->
    <div class="dp-card">
        <div class="dp-card-head">
            <h2 class="dp-card-title">Jadwal Perkuliahan Mingguan &amp; Detail Ruangan</h2>
            <div style="display:flex;gap:8px;align-items:center;">
                <select class="dp-ctrl-select" id="jad-filter-hari" style="height:32px;font-size:12px;">
                    <option value="all">Semua Hari</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                </select>
            </div>
        </div>
        <div class="dp-table-wrap">
            <table class="dp-table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam Kuliah</th>
                        <th>Mata Kuliah</th>
                        <th>Prodi / Semester</th>
                        <th>Kelas</th>
                        <th>Gedung / Ruang</th>
                        <th>SKS</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="jad-table-body"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 PANELS -->
    <div class="dp-bottom-2">
        <!-- Form Pengajuan Ketersediaan Waktu -->
        <div class="dp-panel-card" id="avail-form-panel">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:10px;">Form Pengajuan Ketersediaan Waktu Mengajar (Teaching Availability)</h2>
                <form onsubmit="submitAvailabilityForm(event)">
                    <div class="dp-field">
                        <label class="dp-label">Pilih Hari Tersedia</label>
                        <div style="display:flex;gap:12px;flex-wrap:wrap;font-size:12.5px;" id="avail-days-wrap">
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day)
                                <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;font-weight:600;">
                                    <input type="checkbox" class="avail-day-cb" value="{{ $day }}"> {{ $day }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="dp-field">
                        <label class="dp-label">Jam Tersedia</label>
                        <input type="text" class="dp-input" id="avail-time" placeholder="08:00 - 12:00, 13:00 - 16:00" required>
                    </div>
                    <div class="dp-field">
                        <label class="dp-label">Preferensi Mengajar</label>
                        <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:12.5px;">
                            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;font-weight:600;">
                                <input type="checkbox" id="avail-offline"> Tatap Muka (Offline)
                            </label>
                            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;font-weight:600;">
                                <input type="checkbox" id="avail-hybrid"> Hybrid / Lab Praktikum
                            </label>
                        </div>
                    </div>
                    <div class="dp-field">
                        <label class="dp-label">Catatan untuk Kaprodi</label>
                        <input type="text" class="dp-input" id="avail-note" placeholder="Contoh: Tidak bersedia hari Jumat karena kegiatan riset.">
                    </div>
                    <button type="submit" class="dp-btn dp-btn-brown">Kirim Pengajuan ke Kaprodi</button>
                </form>
            </div>
        </div>

        <!-- Lokasi & Fasilitas Gedung -->
        <div class="dp-panel-card">
            <div>
                <h2 class="dp-card-title" style="margin-bottom:12px;">Lokasi &amp; Fasilitas Gedung Kuliah Terjadwal</h2>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div style="display:flex;gap:12px;align-items:flex-start;padding:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                            <rect x="4" y="2" width="16" height="20" rx="2"/><line x1="9" y1="6" x2="9.01" y2="6"/><line x1="15" y1="6" x2="15.01" y2="6"/><line x1="9" y1="10" x2="9.01" y2="10"/><line x1="15" y1="10" x2="15.01" y2="10"/>
                        </svg>
                        <div>
                            <div style="font-size:13.5px;font-weight:800;color:#0f172a;">Gedung SH (Gedung Sistem Informasi)</div>
                            <div style="font-size:12px;color:#475569;margin-top:2px;">Lab Komputer C (Lantai 3) &bull; Kapasitas: 40 PC, Proyektor, AC</div>
                            <div style="font-size:11.5px;color:#64748b;margin-top:2px;">Ruang 202 (Lantai 2) &bull; Kapasitas: 38 Kursi, Smart TV, Audio</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:flex-start;padding:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#7c4916" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                            <path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/>
                        </svg>
                        <div>
                            <div style="font-size:13.5px;font-weight:800;color:#0f172a;">Gedung Utama</div>
                            <div style="font-size:12px;color:#475569;margin-top:2px;">Ruang 304 (Lantai 3) &bull; Kapasitas: 45 Kursi, Proyektor, Audio</div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <button type="button" class="dp-btn dp-btn-outline" onclick="openDpModal('dp-rooms-guide-modal')">Panduan Ruang &amp; Lab</button>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL JADWAL -->
    <div class="dp-modal-backdrop" id="dp-sched-detail-modal">
        <div class="dp-modal" style="max-width:500px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Detail Sesi Perkuliahan</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-sched-detail-modal')">&times;</button>
            </div>
            <div class="dp-modal-body" id="dp-sched-detail-body"></div>
            <div class="dp-modal-foot" id="dp-sched-detail-foot"></div>
        </div>
    </div>

    <!-- MODAL KALENDER MINGGUAN -->
    <div class="dp-modal-backdrop" id="dp-weekly-cal-modal">
        <div class="dp-modal" style="max-width:760px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Kalender Perkuliahan Mingguan Dosen</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-weekly-cal-modal')">&times;</button>
            </div>
            <div class="dp-modal-body" id="dp-weekly-cal-body"></div>
            <div class="dp-modal-foot">
                <button type="button" class="dp-btn dp-btn-outline" onclick="closeDpModal('dp-weekly-cal-modal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL PANDUAN RUANG & LAB -->
    <div class="dp-modal-backdrop" id="dp-rooms-guide-modal">
        <div class="dp-modal" style="max-width:560px;">
            <div class="dp-modal-head">
                <h3 class="dp-modal-title">Panduan Fasilitas Ruang &amp; Laboratorium</h3>
                <button type="button" class="dp-modal-close" onclick="closeDpModal('dp-rooms-guide-modal')">&times;</button>
            </div>
            <div class="dp-modal-body">
                <div style="display:flex;flex-direction:column;gap:10px;font-size:12.5px;">
                    <div style="padding:10px 12px;border:1px solid #e2e8f0;border-radius:8px;">
                        <strong>Gedung SH - Lab Komputer C (Lantai 3)</strong><br>
                        40 Unit PC (Core i7, RAM 16GB), Git/Docker/VS Code terpasang, Proyektor Laser HD, WiFi Kampus Eduroam. Akses kunci lab melalui teknisi Lantai 3.
                    </div>
                    <div style="padding:10px 12px;border:1px solid #e2e8f0;border-radius:8px;">
                        <strong>Gedung SH - Ruang 202 (Lantai 2)</strong><br>
                        38 Kursi kuliah ergonomis, Smart TV 75", HDMI Wireless Presenter, Papan Tulis Kaca &amp; Sistem Audio Ruang.
                    </div>
                    <div style="padding:10px 12px;border:1px solid #e2e8f0;border-radius:8px;">
                        <strong>Gedung Utama - Ruang 304 (Lantai 3)</strong><br>
                        45 Kursi kuliah, Proyektor Epson, Sistem Audio Nirkabel, Stopkontak mahasiswa di setiap baris meja.
                    </div>
                </div>
            </div>
            <div class="dp-modal-foot">
                <button type="button" class="dp-btn dp-btn-brown" onclick="closeDpModal('dp-rooms-guide-modal')">Mengerti</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function submitAvailabilityForm(e) {
    e.preventDefault();
    const days = Array.from(document.querySelectorAll('.avail-day-cb:checked')).map((cb) => cb.value);
    window.DosenPengajarApp.submitAvailability({
        days,
        timeRange: document.getElementById('avail-time').value.trim(),
        prefOffline: document.getElementById('avail-offline').checked,
        prefHybrid: document.getElementById('avail-hybrid').checked,
        note: document.getElementById('avail-note').value.trim(),
    });
}

function openSchedDetailModal(schedId) {
    const app = window.DosenPengajarApp;
    const sch = app.getState().schedules.find((s) => s.id === schedId);
    if (!sch) return;
    const course = app.getCourse(sch.courseId);

    document.getElementById('dp-sched-detail-body').innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12.5px;margin-bottom:14px;">
            <div><span style="color:#64748b;display:block;font-size:11px;">Mata Kuliah</span><strong>${app.esc(sch.mataKuliah)} (${app.esc(course.kode)})</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Kelas / Prodi</span><strong>${app.esc(sch.kelas)} &bull; ${app.esc(sch.prodiSem)}</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Jadwal</span><strong>${app.esc(sch.hari)}, ${app.esc(sch.jam)}</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Ruang / Gedung</span><strong>${app.esc(sch.gedungRuang)}</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Mahasiswa Terdaftar</span><strong>${app.esc(course.enrolledTotal)} Mahasiswa</strong></div>
            <div><span style="color:#64748b;display:block;font-size:11px;">Ubah Status Sesi</span>
                <select class="dp-select" style="padding:5px 8px;margin-top:3px;" onchange="window.DosenPengajarApp.updateScheduleStatus('${sch.id}', this.value)">
                    <option value="Selesai" ${sch.status === 'Selesai' ? 'selected' : ''}>Selesai</option>
                    <option value="Berlangsung" ${sch.status === 'Berlangsung' ? 'selected' : ''}>Berlangsung</option>
                    <option value="Mendatang" ${sch.status === 'Mendatang' ? 'selected' : ''}>Mendatang</option>
                    <option value="Terjadwal" ${sch.status === 'Terjadwal' ? 'selected' : ''}>Terjadwal</option>
                </select>
            </div>
        </div>
    `;
    document.getElementById('dp-sched-detail-foot').innerHTML = `
        <button type="button" class="dp-btn dp-btn-ghost" onclick="closeDpModal('dp-sched-detail-modal')">Tutup</button>
        <button type="button" class="dp-btn dp-btn-brown" onclick="closeDpModal('dp-sched-detail-modal'); openSharedBapModal('${sch.courseId}');">Catat BAP Sesi Ini</button>
    `;
    openDpModal('dp-sched-detail-modal');
}

function openWeeklyCalendarModal() {
    const app = window.DosenPengajarApp;
    const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    const schedules = app.getState().schedules;

    document.getElementById('dp-weekly-cal-body').innerHTML = `
        <div style="display:grid;grid-template-columns:repeat(5, minmax(120px, 1fr));gap:10px;overflow-x:auto;">
            ${days.map((d) => {
                const items = schedules.filter((s) => s.hari === d);
                return `
                    <div style="border:1px solid #e2e8f0;border-radius:10px;padding:10px;background:#fafbfc;">
                        <div style="font-size:12.5px;font-weight:800;color:#7c4916;border-bottom:1px solid #e2e8f0;padding-bottom:6px;margin-bottom:8px;">${d}</div>
                        ${items.length ? items.map((s) => `
                            <div style="background:#ffffff;border:1px solid #e2e8f0;border-left:3px solid #7c4916;border-radius:7px;padding:7px 8px;margin-bottom:8px;font-size:11px;">
                                <div style="font-weight:800;color:#0f172a;">${app.esc(s.jam)}</div>
                                <div style="font-weight:700;color:#1e293b;margin-top:2px;">${app.esc(s.mataKuliah)}</div>
                                <div style="color:#64748b;margin-top:2px;">${app.esc(s.kelas)} &bull; ${app.esc(s.gedungRuang)}</div>
                            </div>
                        `).join('') : '<div style="font-size:11px;color:#94a3b8;font-style:italic;">Kosong / Riset</div>'}
                    </div>
                `;
            }).join('')}
        </div>
    `;
    openDpModal('dp-weekly-cal-modal');
}

document.addEventListener('DOMContentLoaded', () => {
    const app = window.DosenPengajarApp;
    if (!app) return;

    const hariFilter = document.getElementById('jad-filter-hari');
    hariFilter.addEventListener('change', () => renderJadwal(app.getState(), app.getMetrics(), app.getSearch()));

    let formSeeded = false;

    function renderJadwal(state, metrics, query) {
        document.getElementById('jad-sum-sks').textContent = `${metrics.weeklySks} SKS / Minggu`;
        document.getElementById('jad-sum-sem').textContent = `Semester ${state.semester}`;
        document.getElementById('jad-sum-classes').textContent = `${metrics.totalCourses} Kelas • 2 Gedung`;

        const av = state.availability;
        document.getElementById('jad-sum-slots').textContent = `${av.slotsSubmitted} Slot Diajukan`;
        document.getElementById('jad-sum-slot-status').textContent = `Status: ${av.approvalStatus}`;

        if (!formSeeded) {
            document.querySelectorAll('.avail-day-cb').forEach((cb) => {
                cb.checked = av.days.includes(cb.value);
            });
            document.getElementById('avail-time').value = av.timeRange;
            document.getElementById('avail-offline').checked = !!av.prefOffline;
            document.getElementById('avail-hybrid').checked = !!av.prefHybrid;
            document.getElementById('avail-note').value = av.note || '';
            formSeeded = true;
        }

        const q = (query || '').toLowerCase();
        const selHari = hariFilter.value;
        const rows = state.schedules.filter((s) => {
            if (selHari !== 'all' && s.hari !== selHari) return false;
            if (!q) return true;
            return s.mataKuliah.toLowerCase().includes(q)
                || s.kelas.toLowerCase().includes(q)
                || s.gedungRuang.toLowerCase().includes(q)
                || s.hari.toLowerCase().includes(q)
                || s.prodiSem.toLowerCase().includes(q);
        });

        const tbody = document.getElementById('jad-table-body');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;color:#64748b;padding:22px;">Tidak ada jadwal perkuliahan yang sesuai filter.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.slice(0, 5).map((s) => {
            const pillClass = s.status === 'Selesai'
                ? 'dp-pill-green'
                : s.status === 'Berlangsung'
                    ? 'dp-pill-yellow'
                    : 'dp-pill-blue';
            return `
                <tr>
                    <td><strong>${app.esc(s.hari)}</strong></td>
                    <td>${app.esc(s.jam)}</td>
                    <td><strong>${app.esc(s.mataKuliah)}</strong></td>
                    <td>${app.esc(s.prodiSem)}</td>
                    <td>${app.esc(s.kelas)}</td>
                    <td>${app.esc(s.gedungRuang)}</td>
                    <td>${app.esc(s.sks)} SKS</td>
                    <td><span class="dp-pill ${pillClass}">${app.esc(s.status)}</span></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openSchedDetailModal('${s.id}')">Detail</button>
                            <button type="button" class="dp-btn dp-btn-outline dp-btn-sm" onclick="openSharedBapModal('${s.courseId}')">BAP</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    app.subscribe(renderJadwal);
    renderJadwal(app.getState(), app.getMetrics(), app.getSearch());
});
</script>
@endpush
