@extends('bendahara.layouts.app')

@section('title', 'Potongan & Beasiswa')
@section('breadcrumb', 'Potongan & Beasiswa')

@section('content')
    <!-- TOP FILTER CARD -->
    <div class="ben-filter-card">
        <div class="ben-filter-top">
            <div>
                <h1 class="ben-filter-title">Penerapan Potongan Biaya &amp; Beasiswa</h1>
                <div class="ben-filter-sub">Kelola, ajukan, dan terapkan potongan biaya pendidikan (Beasiswa Prestasi, KIP-K, Afiliasi, dll.) ke akun mahasiswa</div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="ben-btn ben-btn-gold" onclick="openBenModal('modal-pb-apply')">+ Terapkan Potongan Baru</button>
            </div>
        </div>
        <div class="ben-filter-controls">
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Jenis Beasiswa:</span>
                <select class="ben-ctrl-select" id="pb-flt-jenis">
                    <option value="all">Semua Jenis Potongan</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Tahun Akademik:</span>
                <select class="ben-ctrl-select">
                    <option>2026/2027 Ganjil</option>
                </select>
            </div>
            <div class="ben-ctrl-group">
                <span class="ben-ctrl-label">Status Potongan:</span>
                <select class="ben-ctrl-select" id="pb-flt-status">
                    <option value="Aktif">Aktif</option>
                    <option value="all">Semua</option>
                </select>
            </div>
            <div class="ben-ctrl-group" style="flex:1;min-width:200px;">
                <span class="ben-ctrl-label">Cari Mahasiswa:</span>
                <input type="text" class="ben-ctrl-input" id="pb-flt-search" placeholder="Cari NIM / Nama...">
            </div>
            <button type="button" class="ben-btn ben-btn-outline" style="height:34px;" onclick="openBenModal('modal-pb-apply')">Atur Kategori Beasiswa</button>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <path d="M12 15l-2 5l2-1l2 1l-2-5z"/><circle cx="12" cy="9" r="5"/>
                </svg>
                <span>Mahasiswa Penerima Beasiswa</span>
            </div>
            <div class="ben-sum-val" id="pb-sum-mhs">2 Mahasiswa</div>
            <div class="ben-sum-sub">Aktif semester ini</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/><path d="M9 15l6-6"/><circle cx="9.5" cy="9.5" r="0.5" fill="currentColor"/><circle cx="14.5" cy="14.5" r="0.5" fill="currentColor"/>
                </svg>
                <span>Total Nilai Subsidi / Potongan</span>
            </div>
            <div class="ben-sum-val" id="pb-sum-total">Rp 4.500.000</div>
            <div class="ben-sum-sub">Subsidi biaya semester ganjil</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
                <span>Kategori Beasiswa Aktif</span>
            </div>
            <div class="ben-sum-val" id="pb-sum-cats">4 Kategori Potongan</div>
            <div class="ben-sum-sub">Dari Beasiswa Prestasi s/d KIP-K</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="ben-card">
        <div class="ben-card-head">
            <h2 class="ben-card-title">Daftar Mahasiswa Penerima Potongan Biaya &amp; Beasiswa</h2>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table ben-table-compact">
                <thead>
                    <tr>
                        <th>Mahasiswa / NIM</th>
                        <th>Jenis Beasiswa / Potongan</th>
                        <th>Biaya Asli</th>
                        <th>Potongan</th>
                        <th>Tagihan Akhir</th>
                        <th>Status</th>
                        <th style="text-align:right;width:135px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="pb-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Form Cepat Apply Potongan ke Mahasiswa</div>
            <form onsubmit="submitQuickScholarship(event)" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">NIM Mahasiswa (atau pisahkan koma):</label>
                    <input type="text" class="ben-ctrl-input" id="qpb-nim" value="22115924" style="width:100%;" required>
                </div>
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Nama Mahasiswa:</label>
                    <input type="text" class="ben-ctrl-input" id="qpb-nama-mhs" value="Aditya Pratama" style="width:100%;" readonly>
                </div>
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Jenis Potongan:</label>
                    <select class="ben-ctrl-select" id="qpb-jenis" style="width:100%;">
                        <option value="Beasiswa Prestasi|50">Beasiswa Prestasi 50%</option>
                        <option value="Beasiswa KIP-Kuliah|100">KIP-Kuliah 100%</option>
                        <option value="Beasiswa Afiliasi Yayasan|25">Beasiswa Afiliasi 25%</option>
                        <option value="Beasiswa Bantuan UKT|30">Beasiswa Bantuan 30%</option>
                    </select>
                </div>
                <div>
                    <label class="ben-ctrl-label" style="display:block;margin-bottom:4px;">Catatan SK:</label>
                    <input type="text" class="ben-ctrl-input" id="qpb-sk" value="SK_Rektor_No_244_2026.pdf" style="width:100%;">
                </div>
                <div style="grid-column:1/-1;display:flex;justify-content:flex-end;">
                    <button type="submit" class="ben-btn ben-btn-gold">Terapkan Potongan ke Akun</button>
                </div>
            </form>
        </div>

        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Kategori Potongan Biaya Tersedia</div>
            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                <ul style="margin:0;padding-left:18px;font-size:12px;color:#334155;line-height:1.65;" id="pb-cat-list"></ul>
                <button type="button" class="ben-btn ben-btn-outline" onclick="openBenModal('modal-pb-apply')">Kelola Jenis Beasiswa</button>
            </div>
        </div>
    </div>

    <!-- MODAL TERAPKAN POTONGAN BARU -->
    <div class="ben-modal-backdrop" id="modal-pb-apply">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Terapkan Potongan / Beasiswa Baru</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-pb-apply')">&times;</button>
            </div>
            <form onsubmit="submitModalScholarship(event)">
                <div class="ben-modal-body">
                    <div class="ben-field">
                        <label class="ben-label">Nama Program Beasiswa / Potongan</label>
                        <input type="text" class="ben-input" id="mpb-nama" value="Beasiswa Prestasi" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Persentase Potongan (%)</label>
                            <input type="number" class="ben-input" id="mpb-persen" value="50" min="1" max="100" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Nomor SK / Referensi</label>
                            <input type="text" class="ben-input" id="mpb-sk" value="SK Rektor No. 244/2026">
                        </div>
                    </div>
                    <div class="ben-field" style="margin-bottom:0;">
                        <label class="ben-label">NIM Penerima (pisahkan dengan koma)</label>
                        <textarea class="ben-textarea" id="mpb-nims" rows="2" placeholder="22115924, 22115112" required></textarea>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-pb-apply')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Terapkan Potongan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function submitQuickScholarship(e) {
        e.preventDefault();
        const [nama, persen] = document.getElementById('qpb-jenis').value.split('|');
        window.BendaharaApp.applyScholarship({
            nama,
            persen: Number(persen),
            nimsRaw: document.getElementById('qpb-nim').value,
            sk: document.getElementById('qpb-sk').value.trim(),
        });
    }

    function submitModalScholarship(e) {
        e.preventDefault();
        const ok = window.BendaharaApp.applyScholarship({
            nama: document.getElementById('mpb-nama').value.trim(),
            persen: document.getElementById('mpb-persen').value,
            nimsRaw: document.getElementById('mpb-nims').value,
            sk: document.getElementById('mpb-sk').value.trim(),
        });
        if (ok) {
            document.getElementById('mpb-nims').value = '';
            closeBenModal('modal-pb-apply');
        }
    }

    function openEditDiscountPrompt(nim) {
        const app = window.BendaharaApp;
        const pct = prompt(`Masukkan persentase potongan baru (1-100%) untuk NIM ${nim}:`, '50');
        if (pct === null) return;
        const val = Number(pct);
        if (isNaN(val) || val < 1 || val > 100) {
            app.toast('Input Tidak Valid', 'Masukkan angka 1 sampai 100.', 'warning');
            return;
        }
        app.applyScholarship({ nama: 'Penyesuaian Beasiswa', persen: val, nimsRaw: nim });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const jenisSel = document.getElementById('pb-flt-jenis');
        const localSearch = document.getElementById('pb-flt-search');
        const quickNim = document.getElementById('qpb-nim');

        quickNim?.addEventListener('input', () => {
            const st = app.getState().students.find((s) => s.nim === quickNim.value.trim());
            document.getElementById('qpb-nama-mhs').value = st ? st.nama : 'Mahasiswa Baru / Multi-NIM';
        });

        jenisSel?.addEventListener('change', () => render(app.getState(), app.getMetrics(), app.getSearch()));
        localSearch?.addEventListener('input', () => render(app.getState(), app.getMetrics(), app.getSearch()));

        function render(state, metrics, globalQuery) {
            const q = (localSearch?.value || globalQuery || '').toLowerCase().trim();
            const jenisF = jenisSel?.value || 'all';

            // Populate dropdown options
            if (jenisSel && jenisSel.options.length <= 1) {
                state.scholarships.forEach((sc) => {
                    const opt = document.createElement('option');
                    opt.value = sc.nama;
                    opt.textContent = sc.nama;
                    jenisSel.appendChild(opt);
                });
            }

            const recipients = state.students.filter((s) => Number(s.potongan || 0) > 0);
            const totalSubsidy = recipients.reduce((sum, s) => sum + Number(s.potongan || 0), 0);

            document.getElementById('pb-sum-mhs').textContent = `${recipients.length} Mahasiswa`;
            document.getElementById('pb-sum-total').textContent = app.formatRupiah(totalSubsidy);
            document.getElementById('pb-sum-cats').textContent = `${state.scholarships.length} Kategori Potongan`;

            document.getElementById('pb-cat-list').innerHTML = state.scholarships.slice(0, 4)
                .map((sc) => `<li>${app.esc(sc.nama)}</li>`)
                .join('');

            const rows = recipients.filter((s) => {
                const scMatch = state.scholarships.find((sc) => (sc.nims || []).includes(s.nim));
                const jenisName = scMatch ? scMatch.nama : `Potongan ${Math.round((s.potongan / Math.max(1, s.tagihan)) * 100)}%`;
                if (jenisF !== 'all' && jenisName !== jenisF) return false;
                if (q && !s.nama.toLowerCase().includes(q) && !s.nim.includes(q) && !jenisName.toLowerCase().includes(q)) return false;
                return true;
            });

            document.getElementById('pb-tbody').innerHTML = rows.map((s) => {
                const scMatch = state.scholarships.find((sc) => (sc.nims || []).includes(s.nim));
                const pct = Math.round((s.potongan / Math.max(1, s.tagihan)) * 100);
                const jenisName = scMatch ? scMatch.nama : `Beasiswa / Potongan ${pct}%`;
                const akhir = Math.max(0, s.tagihan - s.potongan);

                return `
                    <tr>
                        <td>
                            <div style="font-weight:700;color:#0f172a;">${app.esc(s.nama)}</div>
                            <div style="font-size:11px;color:#64748b;"><span style="font-family:monospace;font-weight:700;color:#334155;">${app.esc(s.nim)}</span> &bull; ${app.esc(s.prodi)}</div>
                        </td>
                        <td><strong>${app.esc(jenisName)}</strong> <span style="color:#64748b;">(${pct}%)</span></td>
                        <td style="white-space:nowrap;">${app.formatRupiah(s.tagihan)}</td>
                        <td style="color:#16a34a;font-weight:700;white-space:nowrap;">${app.formatRupiah(s.potongan)}</td>
                        <td style="font-weight:800;white-space:nowrap;">${app.formatRupiah(akhir)}</td>
                        <td><span class="ben-pill ben-pill-green">Aktif</span></td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:5px;white-space:nowrap;">
                                <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="openEditDiscountPrompt('${s.nim}')">Edit</button>
                                <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="window.BendaharaApp.revokeScholarshipNim('${s.nim}')">Batalkan</button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('') || '<tr><td colspan="7" style="text-align:center;padding:24px;color:#64748b;">Belum ada mahasiswa penerima potongan yang sesuai filter.</td></tr>';
        }
        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
