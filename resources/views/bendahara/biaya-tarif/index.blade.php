@extends('bendahara.layouts.app')

@section('title', 'Biaya & Tarif Semester')
@section('breadcrumb', 'Biaya & Tarif Semester')

@section('content')
    <!-- TOP FILTER / ACTION BAR -->
    <div class="ben-filter-card">
        <div class="ben-filter-top" style="align-items:center;">
            <div>
                <h1 class="ben-filter-title">Atur Besaran Rincian Biaya &amp; Tarif per Semester</h1>
                <div class="ben-filter-sub">Kelola komponen tarif pendidikan semester, biaya SKS, dan rincian biaya angkatan</div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <div class="ben-ctrl-group">
                    <span class="ben-ctrl-label">Tahun Akademik:</span>
                    <select class="ben-ctrl-select" id="bt-filter-ta">
                        <option value="2026/2027 Ganjil">2026/2027 Ganjil</option>
                        <option value="2025/2026 Genap">2025/2026 Genap</option>
                    </select>
                </div>
                <div class="ben-ctrl-group">
                    <span class="ben-ctrl-label">Program Studi:</span>
                    <select class="ben-ctrl-select" id="bt-filter-prodi">
                        <option value="all">Semua Program Studi</option>
                        <option value="TI">S1 - Teknik Informatika</option>
                        <option value="SI">S1 - Sistem Informasi</option>
                        <option value="Kelas Malam">S1 - Kelas Malam</option>
                    </select>
                </div>
                <button type="button" class="ben-btn ben-btn-gold" style="height:34px;margin-top:16px;" onclick="openTariffEditor(null)">+ Tambah Komponen Biaya</button>
            </div>
        </div>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="ben-summary-3">
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 10h4.5a1.5 1.5 0 0 1 0 3H10a1.5 1.5 0 0 0 0 3H15"/>
                </svg>
                <span>Tarif UKT Dasar (Reguler)</span>
            </div>
            <div class="ben-sum-val" id="bt-ukt-val">Rp 4.500.000 / Semester</div>
            <div class="ben-sum-sub">Berlaku untuk angkatan 2024-2026</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
                <span>Biaya Per SKS</span>
            </div>
            <div class="ben-sum-val" id="bt-sks-val">Rp 150.000 / SKS</div>
            <div class="ben-sum-sub" id="bt-prk-sub">Praktikum: Rp 200.000 / SKS</div>
        </div>
        <div class="ben-sum-card">
            <div class="ben-sum-head">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                    <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 12l2 2 4-4"/>
                </svg>
                <span>Total Komponen Aktif</span>
            </div>
            <div class="ben-sum-val" id="bt-count-val">8 Komponen Biaya</div>
            <div class="ben-sum-sub">Wajib &amp; Opsional Semester Ganjil</div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="ben-card">
        <div class="ben-card-head">
            <h2 class="ben-card-title" id="bt-table-title">Daftar Rincian Tarif &amp; Biaya Pendidikan - Semester Ganjil 2026/2027</h2>
        </div>
        <div class="ben-table-wrap">
            <table class="ben-table">
                <thead>
                    <tr>
                        <th style="width:52px;">No.</th>
                        <th>Komponen Biaya</th>
                        <th>Kategori</th>
                        <th>Jenjang / Prodi</th>
                        <th>Besaran Biaya</th>
                        <th>Status</th>
                        <th style="text-align:right;width:165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="bt-tbody"></tbody>
            </table>
        </div>
    </div>

    <!-- BOTTOM 2 CARDS -->
    <div class="ben-bottom-2">
        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Atur Skema Pembayaran &amp; Pembagian Angsuran</div>
            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                <div style="font-size:12px;color:#334155;line-height:1.55;" id="bt-policy-summary">
                    <div><strong>Opsi Cicilan diperbolehkan:</strong> Maksimal 3x pembayaran per semester</div>
                    <div style="margin-top:4px;"><strong>Batas Pengajuan Cicilan:</strong> Minggu ke-4 awal semester</div>
                </div>
                <button type="button" class="ben-btn ben-btn-gold" onclick="openPolicyModal()">Atur Kebijakan Angsuran</button>
            </div>
        </div>

        <div class="ben-panel-card">
            <div style="font-size:14.5px;font-weight:800;color:#0f172a;">Rincian Biaya per Angkatan (Cohort Pricing)</div>
            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                <div style="font-size:12px;color:#334155;line-height:1.6;" id="bt-cohort-summary"></div>
                <button type="button" class="ben-btn ben-btn-outline" onclick="openCohortModal()">Perbarui Tarif Angkatan</button>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT KOMPONEN TARIF -->
    <div class="ben-modal-backdrop" id="modal-tarif-edit">
        <div class="ben-modal">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title" id="modal-tarif-title">Edit Komponen Tarif</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-tarif-edit')">&times;</button>
            </div>
            <form onsubmit="submitTariffForm(event)">
                <input type="hidden" id="trf-id">
                <div class="ben-modal-body">
                    <div style="display:grid;grid-template-columns:1fr 2fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Kode</label>
                            <input type="text" class="ben-input" id="trf-kode" placeholder="LAB-KOM" required>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Nama Komponen Biaya</label>
                            <input type="text" class="ben-input" id="trf-nama" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ben-field">
                            <label class="ben-label">Kategori</label>
                            <select class="ben-select" id="trf-kategori">
                                <option value="Wajib Semester">Wajib Semester</option>
                                <option value="Variabel SKS">Variabel SKS</option>
                                <option value="Wajib Tahunan">Wajib Tahunan</option>
                                <option value="Fasilitas">Fasilitas</option>
                            </select>
                        </div>
                        <div class="ben-field">
                            <label class="ben-label">Besaran Biaya (Rp)</label>
                            <input type="number" class="ben-input" id="trf-nominal" min="0" step="10000" required>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
                        <div class="ben-field" style="margin-bottom:0;">
                            <label class="ben-label">Satuan</label>
                            <select class="ben-select" id="trf-satuan">
                                <option value="Per Semester">Per Semester</option>
                                <option value="Per SKS">Per SKS</option>
                                <option value="Per Tahun">Per Tahun</option>
                            </select>
                        </div>
                        <div class="ben-field" style="margin-bottom:0;">
                            <label class="ben-label">Jenjang / Prodi</label>
                            <input type="text" class="ben-input" id="trf-prodi" value="S1 - Semua Prodi" required>
                        </div>
                        <div class="ben-field" style="margin-bottom:0;">
                            <label class="ben-label">Status</label>
                            <select class="ben-select" id="trf-aktif">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-tarif-edit')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Komponen</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KEBIJAKAN ANGSURAN -->
    <div class="ben-modal-backdrop" id="modal-policy-edit">
        <div class="ben-modal" style="max-width:440px;">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Atur Kebijakan Angsuran</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-policy-edit')">&times;</button>
            </div>
            <form onsubmit="submitPolicyForm(event)">
                <div class="ben-modal-body">
                    <div class="ben-field">
                        <label class="ben-label">Maksimal Tenor Cicilan (kali per semester)</label>
                        <input type="number" class="ben-input" id="pol-tenor" min="1" max="6" required>
                    </div>
                    <div class="ben-field">
                        <label class="ben-label">DP Minimal Sebelum KRS (Rp)</label>
                        <input type="number" class="ben-input" id="pol-dp" min="0" step="100000" required>
                    </div>
                    <div class="ben-field" style="margin-bottom:0;">
                        <label class="ben-label">Batas Pengajuan Cicilan</label>
                        <input type="text" class="ben-input" id="pol-deadline" required>
                    </div>
                </div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-policy-edit')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Kebijakan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL COHORT PRICING -->
    <div class="ben-modal-backdrop" id="modal-cohort-edit">
        <div class="ben-modal" style="max-width:440px;">
            <div class="ben-modal-head">
                <h3 class="ben-modal-title">Perbarui Tarif per Angkatan</h3>
                <button type="button" class="ben-modal-close" onclick="closeBenModal('modal-cohort-edit')">&times;</button>
            </div>
            <form onsubmit="submitCohortForm(event)">
                <div class="ben-modal-body" id="cohort-inputs-wrap"></div>
                <div class="ben-modal-foot">
                    <button type="button" class="ben-btn ben-btn-ghost" onclick="closeBenModal('modal-cohort-edit')">Batal</button>
                    <button type="submit" class="ben-btn ben-btn-gold">Simpan Tarif Angkatan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openTariffEditor(id) {
        const app = window.BendaharaApp;
        const item = id ? app.getState().tariffs.find((t) => t.id === id) : null;
        document.getElementById('modal-tarif-title').textContent = item ? `Edit Komponen: ${item.nama}` : 'Tambah Komponen Biaya';
        document.getElementById('trf-id').value = item?.id || '';
        document.getElementById('trf-kode').value = item?.kode || '';
        document.getElementById('trf-kode').readOnly = !!item;
        document.getElementById('trf-nama').value = item?.nama || '';
        document.getElementById('trf-kategori').value = item?.kategori || 'Wajib Semester';
        document.getElementById('trf-nominal').value = item?.nominal ?? 250000;
        document.getElementById('trf-satuan').value = item?.satuan || 'Per Semester';
        document.getElementById('trf-prodi').value = item?.prodi || 'S1 - Semua Prodi';
        document.getElementById('trf-aktif').value = item ? (item.aktif ? '1' : '0') : '1';
        openBenModal('modal-tarif-edit');
    }

    function submitTariffForm(e) {
        e.preventDefault();
        window.BendaharaApp.updateTariff({
            id: document.getElementById('trf-id').value || null,
            kode: document.getElementById('trf-kode').value.trim(),
            nama: document.getElementById('trf-nama').value.trim(),
            kategori: document.getElementById('trf-kategori').value,
            nominal: document.getElementById('trf-nominal').value,
            satuan: document.getElementById('trf-satuan').value,
            prodi: document.getElementById('trf-prodi').value.trim(),
            aktif: document.getElementById('trf-aktif').value === '1',
        });
        closeBenModal('modal-tarif-edit');
    }

    function openPolicyModal() {
        const pol = window.BendaharaApp.getState().cicilanPolicy || {};
        document.getElementById('pol-tenor').value = pol.maxTenor ?? 3;
        document.getElementById('pol-dp').value = pol.minDp ?? 1500000;
        document.getElementById('pol-deadline').value = pol.deadlineLabel || 'Minggu ke-4 awal semester';
        openBenModal('modal-policy-edit');
    }

    function submitPolicyForm(e) {
        e.preventDefault();
        window.BendaharaApp.updateCicilanPolicy({
            maxTenor: document.getElementById('pol-tenor').value,
            minDp: document.getElementById('pol-dp').value,
            deadlineLabel: document.getElementById('pol-deadline').value.trim(),
        });
        closeBenModal('modal-policy-edit');
    }

    function openCohortModal() {
        const app = window.BendaharaApp;
        const list = app.getState().cohortPricing || [];
        document.getElementById('cohort-inputs-wrap').innerHTML = list.map((c, idx) => `
            <div class="ben-field">
                <label class="ben-label">Tarif UKT Angkatan ${app.esc(c.angkatan)} (Rp / Semester)</label>
                <input type="number" class="ben-input cohort-inp" data-angkatan="${app.esc(c.angkatan)}" value="${c.nominal}" min="0" step="50000" required>
            </div>
        `).join('');
        openBenModal('modal-cohort-edit');
    }

    function submitCohortForm(e) {
        e.preventDefault();
        const updated = Array.from(document.querySelectorAll('.cohort-inp')).map((el) => ({
            angkatan: el.dataset.angkatan,
            nominal: Number(el.value || 0),
        }));
        window.BendaharaApp.updateCohortPricing(updated);
        closeBenModal('modal-cohort-edit');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = window.BendaharaApp;
        const prodiSel = document.getElementById('bt-filter-prodi');
        prodiSel?.addEventListener('change', () => render(app.getState(), app.getMetrics(), app.getSearch()));

        function render(state, metrics, query) {
            const q = (query || '').toLowerCase();
            const prodiFilter = prodiSel?.value || 'all';
            const sksPrk = state.tariffs.find((t) => t.kode === 'SKS-PRK')?.nominal ?? 200000;

            document.getElementById('bt-ukt-val').textContent = `${app.formatRupiah(metrics.uktReguler)} / Semester`;
            document.getElementById('bt-sks-val').textContent = `${app.formatRupiah(metrics.biayaSks)} / SKS`;
            document.getElementById('bt-prk-sub').textContent = `Praktikum: ${app.formatRupiah(sksPrk)} / SKS`;
            document.getElementById('bt-count-val').textContent = `${state.tariffs.filter((t) => t.aktif).length} Komponen Biaya`;

            const pol = state.cicilanPolicy || { maxTenor: 3, deadlineLabel: 'Minggu ke-4 awal semester' };
            document.getElementById('bt-policy-summary').innerHTML = `
                <div><strong>Opsi Cicilan diperbolehkan:</strong> Maksimal ${pol.maxTenor}x pembayaran per semester</div>
                <div style="margin-top:4px;"><strong>Batas Pengajuan Cicilan:</strong> ${app.esc(pol.deadlineLabel)}</div>
            `;

            document.getElementById('bt-cohort-summary').innerHTML = (state.cohortPricing || [])
                .map((c) => `<div>Angkatan ${app.esc(c.angkatan)}: <strong>${app.formatRupiah(c.nominal)}/smtr</strong></div>`)
                .join('');

            const rows = state.tariffs.filter((t) => {
                if (prodiFilter !== 'all' && !t.prodi.includes(prodiFilter) && !t.prodi.includes('Semua')) return false;
                if (q && !t.nama.toLowerCase().includes(q) && !t.kategori.toLowerCase().includes(q) && !t.prodi.toLowerCase().includes(q)) return false;
                return true;
            });

            document.getElementById('bt-tbody').innerHTML = rows.map((t, i) => `
                <tr>
                    <td style="color:#64748b;font-weight:600;">${i + 1}</td>
                    <td><strong>${app.esc(t.nama)}</strong></td>
                    <td>${app.esc(t.kategori || 'Wajib Semester')}</td>
                    <td>${app.esc(t.prodi)}</td>
                    <td style="font-weight:700;color:#0f172a;">${app.formatRupiah(t.nominal)}</td>
                    <td>${t.aktif ? '<span class="ben-pill ben-pill-green">Aktif</span>' : '<span class="ben-pill ben-pill-slate">Nonaktif</span>'}</td>
                    <td style="text-align:right;">
                        <div style="display:inline-flex;gap:6px;">
                            <button type="button" class="ben-btn ben-btn-outline ben-btn-sm" onclick="openTariffEditor('${t.id}')">Edit</button>
                            <button type="button" class="ben-btn ben-btn-red ben-btn-sm" onclick="if(confirm('Hapus komponen ${app.esc(t.nama)}?')) window.BendaharaApp.deleteTariff('${t.id}')">Hapus</button>
                        </div>
                    </td>
                </tr>
            `).join('') || '<tr><td colspan="7" style="text-align:center;padding:24px;color:#64748b;">Tidak ada komponen tarif yang sesuai.</td></tr>';
        }
        app.subscribe(render);
        render(app.getState(), app.getMetrics(), app.getSearch());
    });
</script>
@endpush
