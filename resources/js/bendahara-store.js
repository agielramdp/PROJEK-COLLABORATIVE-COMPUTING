/**
 * SI-AKAD Bendahara Centralized Store & Cross-Page State Engine v2
 * Menjaga seluruh statistik, tabel, notifikasi, pencarian global, dan aksi
 * tetap tersinkronisasi antar seluruh 10 halaman Bendahara.
 */

const STORAGE_KEY = 'siakad_bendahara_state_v2';

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function createFallbackState() {
    const students = [
        { id: 1,  nim: '22115924', nama: 'Aditya Pratama',     prodi: 'S1 Sistem Informasi',      semester: 5, tagihan: 5000000, potongan: 0,       terbayar: 1500000, krsLocked: true,  status: 'Belum Lunas' },
        { id: 2,  nim: '22115112', nama: 'Rani Wijaya',        prodi: 'S1 Teknik Informatika',    semester: 5, tagihan: 4500000, potongan: 0,       terbayar: 1000000, krsLocked: true,  status: 'Belum Lunas' },
        { id: 3,  nim: '22115041', nama: 'Andi Saputra',       prodi: 'S1 Sistem Informasi',      semester: 5, tagihan: 4500000, potongan: 0,       terbayar: 1000000, krsLocked: true,  status: 'Cicilan Aktif' },
        { id: 4,  nim: '23115201', nama: 'Siti Nurhaliza',     prodi: 'S1 Manajemen Informatika', semester: 3, tagihan: 4500000, potongan: 0,       terbayar: 2700000, krsLocked: true,  status: 'Belum Lunas' },
        { id: 5,  nim: '22115012', nama: 'Nadia Kusuma',       prodi: 'S1 Teknik Informatika',    semester: 5, tagihan: 4500000, potongan: 2250000, terbayar: 2250000, krsLocked: false, status: 'Lunas (Beasiswa 50%)' },
        { id: 6,  nim: '23115023', nama: 'Dimas Prayoga',      prodi: 'S1 Sistem Informasi',      semester: 3, tagihan: 4500000, potongan: 2250000, terbayar: 2250000, krsLocked: false, status: 'Lunas (Beasiswa 50%)' },
        { id: 7,  nim: '22115088', nama: 'Bagas Kurniawan',    prodi: 'S1 Teknik Informatika',    semester: 5, tagihan: 4800000, potongan: 0,       terbayar: 2000000, krsLocked: true,  status: 'Belum Lunas' },
        { id: 8,  nim: '23115109', nama: 'Putri Maharani',     prodi: 'S1 Sistem Informasi',      semester: 3, tagihan: 4500000, potongan: 0,       terbayar: 1500000, krsLocked: true,  status: 'Belum Lunas' },
        { id: 9,  nim: '24115015', nama: 'Rizky Ramadhan',     prodi: 'S1 Ilmu Komputer',         semester: 1, tagihan: 5200000, potongan: 0,       terbayar: 2000000, krsLocked: true,  status: 'Tunggakan' },
        { id: 10, nim: '22115307', nama: 'Aulia Rahman',       prodi: 'S1 Sistem Informasi',      semester: 5, tagihan: 4500000, potongan: 0,       terbayar: 1200000, krsLocked: true,  status: 'Tunggakan' },
        { id: 11, nim: '23115412', nama: 'Fajar Nugroho',      prodi: 'S1 Teknik Informatika',    semester: 3, tagihan: 4750000, potongan: 0,       terbayar: 1500000, krsLocked: true,  status: 'Tunggakan' },
        { id: 12, nim: '22115519', nama: 'Clara Salsabila',    prodi: 'S1 Sistem Informasi',      semester: 5, tagihan: 4500000, potongan: 0,       terbayar: 2000000, krsLocked: true,  status: 'Tunggakan' },
        { id: 13, nim: '24115077', nama: 'Ilham Mahendra',     prodi: 'S1 Ilmu Komputer',         semester: 1, tagihan: 5000000, potongan: 0,       terbayar: 1800000, krsLocked: true,  status: 'Tunggakan' },
        { id: 14, nim: '23115602', nama: 'Dewi Anggraini',     prodi: 'S1 Manajemen Informatika', semester: 3, tagihan: 4200000, potongan: 0,       terbayar: 1000000, krsLocked: true,  status: 'Tunggakan' },
        { id: 15, nim: '22115640', nama: 'Hendra Gunawan',     prodi: 'S1 Teknik Informatika',    semester: 5, tagihan: 4500000, potongan: 0,       terbayar: 2200000, krsLocked: true,  status: 'Tunggakan' },
        { id: 16, nim: '23115711', nama: 'Melati Puspita',     prodi: 'S1 Sistem Informasi',      semester: 3, tagihan: 4500000, potongan: 0,       terbayar: 1500000, krsLocked: true,  status: 'Tunggakan' },
        { id: 17, nim: '24115118', nama: 'Yusuf Alfarizi',     prodi: 'S1 Teknik Informatika',    semester: 1, tagihan: 5100000, potongan: 0,       terbayar: 2500000, krsLocked: true,  status: 'Tunggakan' },
        { id: 18, nim: '22115790', nama: 'Salsaabila Azzahra', prodi: 'S1 Ilmu Komputer',         semester: 5, tagihan: 4500000, potongan: 0,       terbayar: 1750000, krsLocked: true,  status: 'Tunggakan' },
        { id: 19, nim: '23115833', nama: 'Kevin Hartanto',     prodi: 'S1 Sistem Informasi',      semester: 3, tagihan: 4500000, potongan: 0,       terbayar: 2100000, krsLocked: true,  status: 'Tunggakan' },
        { id: 20, nim: '24115204', nama: 'Tari Wulandari',     prodi: 'S1 Manajemen Informatika', semester: 1, tagihan: 4300000, potongan: 0,       terbayar: 1500000, krsLocked: true,  status: 'Tunggakan' },
        { id: 21, nim: '22115891', nama: 'Galih Permana',      prodi: 'S1 Teknik Informatika',    semester: 5, tagihan: 4500000, potongan: 0,       terbayar: 4500000, krsLocked: false, status: 'Lunas' },
        { id: 22, nim: '23115905', nama: 'Intan Lestari',      prodi: 'S1 Sistem Informasi',      semester: 3, tagihan: 4500000, potongan: 0,       terbayar: 4500000, krsLocked: false, status: 'Lunas' },
    ];

    const managedTagihan = students.reduce((acc, s) => acc + Math.max(0, s.tagihan - s.potongan), 0);
    const managedTerbayar = students.reduce((acc, s) => acc + s.terbayar, 0);

    return {
        semester: 'Semester Ganjil 2026/2027',
        profile: {
            name: 'Bendahara',
            authName: 'Bendahara Keuangan SI-AKAD',
            unit: 'Bagian Keuangan & Bendahara',
            nip: '19880412201501',
            email: 'bendahara@siakad.ac.id',
            phone: '+62 812-3456-7890',
            googleConnected: true,
            googleEmail: 'bendahara.siakad@gmail.com',
        },
        cohortBase: {
            baseTagihan: 4250000000 - managedTagihan,
            baseTerverifikasi: 3120500000 - managedTerbayar,
            initialTagihanTotal: 4250000000,
            initialVerifiedTotal: 3120500000,
            initialVerifiedPct: 92,
            krsLockThreshold: 1000000,
            autoLockBeforeKrs: true,
        },
        cohortPricing: [
            { angkatan: '2026', nominal: 4500000 },
            { angkatan: '2025', nominal: 4250000 },
            { angkatan: '2024', nominal: 4000000 },
        ],
        cicilanPolicy: {
            maxTenor: 3,
            minDp: 1500000,
            dueDay: 10,
            deadlineLabel: 'Minggu ke-4 awal semester',
        },
        securityLogs: [
            { time: '02 Des 2026, 08:15', desc: 'Login via Google | Chrome - Jakarta, ID' },
            { time: '01 Des 2026, 14:10', desc: 'Verifikasi Transaksi Manual | IP 192.168.1.42' },
            { time: '30 Nov 2026, 09:30', desc: 'Update Besaran Biaya Semester | IP 192.168.1.42' },
        ],
        tariffs: [
            { id: 'TRF-01', kode: 'UKT-REG',   nama: 'Uang Kuliah Tunggal (UKT) - Reguler',        kategori: 'Wajib Semester', nominal: 4500000, satuan: 'Per Semester', prodi: 'S1 - Semua Prodi',    aktif: true },
            { id: 'TRF-02', kode: 'UKT-KRY',   nama: 'Uang Kuliah Tunggal (UKT) - Kelas Karyawan', kategori: 'Wajib Semester', nominal: 5250000, satuan: 'Per Semester', prodi: 'S1 - Kelas Malam',    aktif: true },
            { id: 'TRF-03', kode: 'BIAYA-SKS', nama: 'Biaya SKS Teoritis (per SKS)',               kategori: 'Variabel SKS',   nominal: 150000,  satuan: 'Per SKS',      prodi: 'S1 - Semua Prodi',    aktif: true },
            { id: 'TRF-04', kode: 'SKS-PRK',   nama: 'Biaya SKS Praktikum / Lab (per SKS)',        kategori: 'Variabel SKS',   nominal: 200000,  satuan: 'Per SKS',      prodi: 'S1 - TI & SI',        aktif: true },
            { id: 'TRF-05', kode: 'IUR-MHS',   nama: 'Iuran Kemahasiswaan & Almamater',            kategori: 'Wajib Tahunan',  nominal: 350000,  satuan: 'Per Tahun',    prodi: 'S1 - Mahasiswa Baru', aktif: true },
            { id: 'TRF-06', kode: 'BIAYA-UTS', nama: 'Biaya Ujian Tengah Semester (UTS)',          kategori: 'Wajib Semester', nominal: 250000,  satuan: 'Per Semester', prodi: 'S1 - Semua Prodi',    aktif: true },
            { id: 'TRF-07', kode: 'BIAYA-UAS', nama: 'Biaya Ujian Akhir Semester (UAS)',           kategori: 'Wajib Semester', nominal: 250000,  satuan: 'Per Semester', prodi: 'S1 - Semua Prodi',    aktif: true },
            { id: 'TRF-08', kode: 'LAB-KOM',   nama: 'Biaya Praktikum Lab Terpadu',                kategori: 'Fasilitas',      nominal: 400000,  satuan: 'Per Semester', prodi: 'S1 - Sistem Informasi', aktif: true },
        ],
        agendas: [
            { id: 'AGD-01', judul: 'Seminar Nasional SI',                    waktu: 'Desember 2026', periode: '15 Des - 30 Des 2026', tanggal: '2026-12-18', biaya: 250000,  sasaran: 'S1 - Semester 5 & 7',       status: 'Terjadwal',      kategori: 'Seminar Wajib' },
            { id: 'AGD-02', judul: 'Biaya Praktikum Terpadu Semester Genap', waktu: 'Februari 2027', periode: '01 Feb - 20 Feb 2027', tanggal: '2027-02-20', biaya: 400000,  sasaran: 'S1 - Angkatan 2025 & 2026', status: 'Terjadwal',      kategori: 'Praktikum' },
            { id: 'AGD-03', judul: 'Biaya Pendaftaran Wisuda Periode I 2027',waktu: 'Januari 2027',  periode: '10 Jan - 31 Jan 2027', tanggal: '2027-02-25', biaya: 1250000, sasaran: 'S1 - Mahasiswa Akhir',      status: 'Dipublikasikan', kategori: 'Wisuda' },
            { id: 'AGD-04', judul: 'Ujian Kompetensi & Sertifikasi BNSP',    waktu: 'Januari 2027',  periode: '05 Jan - 20 Jan 2027', tanggal: '2027-02-12', biaya: 600000,  sasaran: 'S1 - Sistem Informasi',     status: 'Dipublikasikan', kategori: 'Sertifikasi' },
            { id: 'AGD-05', judul: 'Kuliah Kerja Nyata (KKN) Tematik 2027',  waktu: 'Februari 2027', periode: '15 Jan - 10 Feb 2027', tanggal: '2027-06-15', biaya: 850000,  sasaran: 'S1 - Semester 6',           status: 'Terjadwal',      kategori: 'KKN / Lapangan' },
            { id: 'AGD-06', judul: 'LDKM & Orientasi Kepemimpinan',          waktu: 'Januari 2027',  periode: '10 Jan - 25 Jan 2027', tanggal: '2027-02-05', biaya: 150000,  sasaran: 'S1 - Mahasiswa Baru',       status: 'Dipublikasikan', kategori: 'Kegiatan Mhs' },
        ],
        scholarships: [
            { id: 'POT-01', nama: 'Beasiswa Prestasi 50%',        persen: 50,  nims: ['22115012', '23115023'], sk: 'SK Rektor No. 244/2026',  totalPotongan: 4500000, semester: 'Semester Ganjil 2026/2027', tanggal: '2026-09-10' },
            { id: 'POT-02', nama: 'Beasiswa KIP-Kuliah 100%',     persen: 100, nims: [],                     sk: 'SK Kemendikbud 2026',     totalPotongan: 0,       semester: 'Semester Ganjil 2026/2027', tanggal: '2026-09-05' },
            { id: 'POT-03', nama: 'Beasiswa Afiliasi Yayasan 25%',persen: 25,  nims: [],                     sk: 'SK Yayasan No. 112/2026', totalPotongan: 0,       semester: 'Semester Ganjil 2026/2027', tanggal: '2026-09-05' },
            { id: 'POT-04', nama: 'Beasiswa Bantuan UKT 30%',     persen: 30,  nims: [],                     sk: 'SK Dekan No. 088/2026',   totalPotongan: 0,       semester: 'Semester Ganjil 2026/2027', tanggal: '2026-09-05' },
        ],
        students,
        cicilan: [
            { id: 'CIC-01', nim: '22115924', nama: 'Aditya Pratama',     prodi: 'S1 Sistem Informasi',      tagihan: 5000000, skema: '3x Angsuran', alasan: 'Beasiswa belum cair',           dokumen: 'Surat_Pernyataan.pdf', status: 'pending',  tanggal: '2026-12-01', tenor: 3 },
            { id: 'CIC-02', nim: '22115112', nama: 'Rani Wijaya',        prodi: 'S1 Teknik Informatika',    tagihan: 4500000, skema: '2x Angsuran', alasan: 'Masalah ekonomi',               dokumen: 'Bukti_Slip_Gaji.pdf',  status: 'pending',  tanggal: '2026-12-01', tenor: 2 },
            { id: 'CIC-03', nim: '24115015', nama: 'Rizky Ramadhan',     prodi: 'S1 Ilmu Komputer',         tagihan: 5200000, skema: '3x Angsuran', alasan: 'Menunggu pencairan dana orang tua', dokumen: 'SKTM_Kelurahan.pdf', status: 'pending', tanggal: '2026-12-01', tenor: 3 },
            { id: 'CIC-04', nim: '22115307', nama: 'Aulia Rahman',       prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '2x Angsuran', alasan: 'Orang tua terdampak PHK',       dokumen: 'Surat_PHK.pdf',        status: 'pending',  tanggal: '2026-11-30', tenor: 2 },
            { id: 'CIC-05', nim: '23115412', nama: 'Fajar Nugroho',      prodi: 'S1 Teknik Informatika',    tagihan: 4750000, skema: '3x Angsuran', alasan: 'Biaya berobat keluarga',        dokumen: 'Rincian_RS.pdf',       status: 'pending',  tanggal: '2026-11-30', tenor: 3 },
            { id: 'CIC-06', nim: '22115519', nama: 'Clara Salsabila',    prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '2x Angsuran', alasan: 'Cicilan biaya semester paralel',dokumen: 'Surat_Keterangan.pdf', status: 'pending',  tanggal: '2026-11-29', tenor: 2 },
            { id: 'CIC-07', nim: '24115077', nama: 'Ilham Mahendra',     prodi: 'S1 Ilmu Komputer',         tagihan: 5000000, skema: '4x Angsuran', alasan: 'Beasiswa daerah tertunda',      dokumen: 'SK_Beasiswa.pdf',      status: 'pending',  tanggal: '2026-11-29', tenor: 4 },
            { id: 'CIC-08', nim: '23115602', nama: 'Dewi Anggraini',     prodi: 'S1 Manajemen Informatika', tagihan: 4200000, skema: '2x Angsuran', alasan: 'Penyesuaian gaji bulanan',      dokumen: 'Slip_Gaji_Ortu.pdf',   status: 'pending',  tanggal: '2026-11-28', tenor: 2 },
            { id: 'CIC-09', nim: '22115640', nama: 'Hendra Gunawan',     prodi: 'S1 Teknik Informatika',    tagihan: 4500000, skema: '3x Angsuran', alasan: 'Membantu biaya adik sekolah',   dokumen: 'KK_Keluarga.pdf',      status: 'pending',  tanggal: '2026-11-28', tenor: 3 },
            { id: 'CIC-10', nim: '23115711', nama: 'Melati Puspita',     prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '2x Angsuran', alasan: 'Usaha keluarga belum stabil',   dokumen: 'Surat_Usaha.pdf',      status: 'pending',  tanggal: '2026-11-28', tenor: 2 },
            { id: 'CIC-11', nim: '24115118', nama: 'Yusuf Alfarizi',     prodi: 'S1 Teknik Informatika',    tagihan: 5100000, skema: '3x Angsuran', alasan: 'Beasiswa KIP tahap verifikasi', dokumen: 'Bukti_KIP.pdf',        status: 'pending',  tanggal: '2026-11-27', tenor: 3 },
            { id: 'CIC-12', nim: '22115790', nama: 'Salsaabila Azzahra', prodi: 'S1 Ilmu Komputer',         tagihan: 4500000, skema: '2x Angsuran', alasan: 'Masalah ekonomi keluarga',      dokumen: 'SKTM_2026.pdf',        status: 'pending',  tanggal: '2026-11-27', tenor: 2 },
            { id: 'CIC-13', nim: '23115833', nama: 'Kevin Hartanto',     prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '3x Angsuran', alasan: 'Cicilan mandiri mahasiswa',     dokumen: 'Surat_Magang.pdf',     status: 'pending',  tanggal: '2026-11-26', tenor: 3 },
            { id: 'CIC-14', nim: '24115204', nama: 'Tari Wulandari',     prodi: 'S1 Manajemen Informatika', tagihan: 4300000, skema: '2x Angsuran', alasan: 'Pendapatan usaha musiman',      dokumen: 'Pernyataan_Ortu.pdf',  status: 'pending',  tanggal: '2026-11-26', tenor: 2 },
            { id: 'CIC-15', nim: '22115901', nama: 'Reza Pahlevi',       prodi: 'S1 Teknik Informatika',    tagihan: 4500000, skema: '3x Angsuran', alasan: 'Pengajuan keringanan UKT',      dokumen: 'Form_Keringanan.pdf',  status: 'pending',  tanggal: '2026-11-25', tenor: 3 },
            { id: 'CIC-16', nim: '23115912', nama: 'Novianti Putri',     prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '2x Angsuran', alasan: 'Menunggu klaim asuransi',       dokumen: 'Klaim_BPJS.pdf',       status: 'pending',  tanggal: '2026-11-25', tenor: 2 },
            { id: 'CIC-17', nim: '22115935', nama: 'Daffa Maulana',      prodi: 'S1 Ilmu Komputer',         tagihan: 4800000, skema: '3x Angsuran', alasan: 'Magang belum menerima honor',   dokumen: 'Kontrak_Magang.pdf',   status: 'pending',  tanggal: '2026-11-24', tenor: 3 },
            { id: 'CIC-18', nim: '23115944', nama: 'Gita Permata',       prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '2x Angsuran', alasan: 'Beasiswa Yayasan tertunda',     dokumen: 'Surat_Yayasan.pdf',    status: 'pending',  tanggal: '2026-11-24', tenor: 2 },
            { id: 'CIC-19', nim: '24115950', nama: 'Bima Sakti',         prodi: 'S1 Teknik Informatika',    tagihan: 5000000, skema: '3x Angsuran', alasan: 'Keterbatasan dana tunai',       dokumen: 'Surat_Permohonan.pdf', status: 'pending',  tanggal: '2026-11-23', tenor: 3 },
            { id: 'CIC-20', nim: '22115961', nama: 'Zahra Amalia',       prodi: 'S1 Manajemen Informatika', tagihan: 4200000, skema: '2x Angsuran', alasan: 'Cicilan UKT semester ganjil',   dokumen: 'Slip_Penghasilan.pdf', status: 'pending',  tanggal: '2026-11-23', tenor: 2 },
            { id: 'CIC-21', nim: '23115972', nama: 'Raka Pradana',       prodi: 'S1 Teknik Informatika',    tagihan: 4500000, skema: '3x Angsuran', alasan: 'Keperluan biaya KKN & UKT',     dokumen: 'Surat_KKN.pdf',        status: 'pending',  tanggal: '2026-11-22', tenor: 3 },
            { id: 'CIC-22', nim: '24115983', nama: 'Vina Oktaviani',     prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '2x Angsuran', alasan: 'Penghasilan keluarga menurun',  dokumen: 'SKTM_Desa.pdf',        status: 'pending',  tanggal: '2026-11-22', tenor: 2 },
            { id: 'CIC-23', nim: '22115990', nama: 'Taufik Hidayat',     prodi: 'S1 Ilmu Komputer',         tagihan: 4900000, skema: '3x Angsuran', alasan: 'Menunggu pencairan BUMN',       dokumen: 'Surat_Beasiswa.pdf',   status: 'pending',  tanggal: '2026-11-21', tenor: 3 },
            { id: 'CIC-24', nim: '23115998', nama: 'Laila Kartika',      prodi: 'S1 Sistem Informasi',      tagihan: 4500000, skema: '2x Angsuran', alasan: 'Masalah ekonomi sementara',     dokumen: 'Surat_Wali.pdf',       status: 'pending',  tanggal: '2026-11-21', tenor: 2 },
            { id: 'CIC-25', nim: '22115891', nama: 'Galih Permana',      prodi: 'S1 Teknik Informatika',    tagihan: 4500000, skema: '2x Angsuran', alasan: 'Cicilan disetujui tahap 1',     dokumen: 'Dokumen.pdf',          status: 'approved', 'tanggal': '2026-11-15', tenor: 2 },
        ],
        pembayaran: [
            { id: 'PAY-01', nim: '22115041', nama: 'Andi Saputra',     prodi: 'S1 Sistem Informasi',      nominal: 3500000, metode: 'Mandiri Transfer',        bank: 'Bank Mandiri',           rekening: '137-00-0981234-5', ref: 'TRX-MDR-20261202-01', filename: 'Bukti_TF_Mandiri.jpg', tanggal: '2026-12-02 09:15', catatan: 'Pelunasan sisa UKT Semester Ganjil', status: 'pending' },
            { id: 'PAY-02', nim: '23115201', nama: 'Siti Nurhaliza',   prodi: 'S1 Manajemen Informatika', nominal: 1800000, metode: 'BNI Transfer',            bank: 'Bank BNI',               rekening: '024-8812-7761',     ref: 'TRX-BNI-20261202-02', filename: 'Bukti_TF_BNI.pdf',     tanggal: '2026-12-02 10:02', catatan: 'Pembayaran angsuran ke-2 UKT',      status: 'pending' },
            { id: 'PAY-03', nim: '22115088', nama: 'Bagas Kurniawan',  prodi: 'S1 Teknik Informatika',    nominal: 2800000, metode: 'BRI Transfer',            bank: 'Bank BRI',               rekening: '0012-01-044512-50', ref: 'TRX-BRI-20261202-03', filename: 'BRI_TF_22115088.jpg',  tanggal: '2026-12-02 10:34', catatan: 'Pembayaran UKT + Praktikum',        status: 'pending' },
            { id: 'PAY-04', nim: '23115109', nama: 'Putri Maharani',   prodi: 'S1 Sistem Informasi',      nominal: 3000000, metode: 'BCA Transfer',            bank: 'Bank BCA',               rekening: '524-0912-881',      ref: 'TRX-BCA-20261202-04', filename: 'BCA_TF_23115109.jpg',  tanggal: '2026-12-02 11:10', catatan: 'Transfer via m-BCA',                status: 'pending' },
            { id: 'PAY-05', nim: '24115015', nama: 'Rizky Ramadhan',   prodi: 'S1 Ilmu Komputer',         nominal: 1600000, metode: 'Mandiri Transfer',        bank: 'Bank Mandiri',           rekening: '137-00-5519201-2', ref: 'TRX-MDR-20261201-05', filename: 'Mandiri_24115015.jpg', tanggal: '2026-12-01 16:40', catatan: 'Cicilan tahap 1 mahasiswa baru',    status: 'pending' },
            { id: 'PAY-06', nim: '22115307', nama: 'Aulia Rahman',     prodi: 'S1 Sistem Informasi',      nominal: 2250000, metode: 'BNI Transfer',            bank: 'Bank BNI',               rekening: '024-7731-9012',     ref: 'TRX-BNI-20261201-06', filename: 'BNI_ATM_22115307.jpg', tanggal: '2026-12-01 15:22', catatan: 'Transfer ATM BNI',                  status: 'pending' },
            { id: 'PAY-07', nim: '23115412', nama: 'Fajar Nugroho',    prodi: 'S1 Teknik Informatika',    nominal: 1750000, metode: 'BSI Transfer',            bank: 'Bank Syariah Indonesia', rekening: '712-9012-441',      ref: 'TRX-BSI-20261201-07', filename: 'BSI_TF_23115412.jpg',  tanggal: '2026-12-01 14:05', catatan: 'Angsuran biaya SKS & Lab',         status: 'pending' },
            { id: 'PAY-08', nim: '22115519', nama: 'Clara Salsabila',  prodi: 'S1 Sistem Informasi',      nominal: 2500000, metode: 'BCA Transfer',            bank: 'Bank BCA',               rekening: '524-1189-330',      ref: 'TRX-BCA-20261201-08', filename: 'BCA_TF_22115519.jpg',  tanggal: '2026-12-01 13:18', catatan: 'Pelunasan tunggakan KRS',           status: 'pending' },
            { id: 'PAY-09', nim: '22115891', nama: 'Galih Permana',    prodi: 'S1 Teknik Informatika',    nominal: 4500000, metode: 'Mandiri Virtual Account', bank: 'Bank Mandiri',           rekening: '88908-22115891',    ref: 'TRX-MDR-20261120-09', filename: 'Bukti_VA_Galih.jpg',   tanggal: '2026-11-20 08:45', catatan: 'Lunas UKT Semester Ganjil',         status: 'verified' },
            { id: 'PAY-10', nim: '23115905', nama: 'Intan Lestari',    prodi: 'S1 Sistem Informasi',      nominal: 4500000, metode: 'BNI Virtual Account',     bank: 'Bank BNI',               rekening: '88100-23115905',    ref: 'TRX-BNI-20261118-10', filename: 'Bukti_VA_Intan.jpg',   tanggal: '2026-11-18 11:30', catatan: 'Lunas UKT Semester Ganjil',         status: 'verified' },
        ],
        history: [
            { id: 'HIS-01', tanggal: '2026-11-20 08:45', ref: 'TRX-MDR-20261120-09', kategori: 'Pembayaran', nim: '22115891',          nama: 'Galih Permana',      prodi: 'S1 Teknik Informatika', deskripsi: 'Verifikasi pembayaran Galih Permana',  nominal: 4500000, metode: 'Mandiri Virtual Account', status: 'Terverifikasi' },
            { id: 'HIS-02', tanggal: '2026-11-18 11:30', ref: 'TRX-BNI-20261118-10', kategori: 'Pembayaran', nim: '23115905',          nama: 'Intan Lestari',      prodi: 'S1 Sistem Informasi',   deskripsi: 'Verifikasi pembayaran Intan Lestari',  nominal: 4500000, metode: 'BNI Virtual Account',     status: 'Terverifikasi' },
            { id: 'HIS-03', tanggal: '2026-11-15 14:12', ref: 'CIC-25',              kategori: 'Cicilan',    nim: '22115891',          nama: 'Galih Permana',      prodi: 'S1 Teknik Informatika', deskripsi: 'Persetujuan cicilan 2x Galih Permana', nominal: 4500000, metode: '2x Angsuran',             status: 'Disetujui' },
            { id: 'HIS-04', tanggal: '2026-09-10 09:00', ref: 'POT-01',              kategori: 'Beasiswa',   nim: '22115012, 23115023',nama: 'Nadia & Dimas',      prodi: 'TI / SI',               deskripsi: 'Beasiswa Prestasi 50% diterapkan',     nominal: 4500000, metode: 'Potongan 50%',            status: 'Aktif' },
        ],
        notifications: [
            { id: 'NTF-01', title: '8 Bukti Transfer Baru',     message: 'Andi Saputra, Siti Nurhaliza, dan 6 mahasiswa lainnya mengunggah bukti transfer.', time: '5 menit lalu',  read: false, route: '/bendahara/konfirmasi-pembayaran' },
            { id: 'NTF-02', title: '24 Ajuan Cicilan Pending',  message: 'Aditya Pratama (22115924) & Rani Wijaya (22115112) menunggu persetujuan cicilan.', time: '18 menit lalu', read: false, route: '/bendahara/cicilan' },
            { id: 'NTF-03', title: '18 KRS Mahasiswa Terkunci', message: 'Sistem menandai 18 mahasiswa dengan tunggakan > Rp 1.000.000.',                  time: '1 jam lalu',    read: false, route: '/bendahara/kunci-krs' },
        ],
    };
}

class BendaharaStore {
    constructor() {
        this.state = this.loadLocal() || createFallbackState();
        this.listeners = new Set();
        this.searchQuery = '';
        this.initialized = false;
    }

    loadLocal() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            if (parsed && Array.isArray(parsed.students) && Array.isArray(parsed.cicilan)) {
                return parsed;
            }
        } catch (_) {}
        return null;
    }

    saveLocal() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(this.state));
        } catch (_) {}
    }

    async init() {
        if (this.initialized) return this.state;
        this.initialized = true;

        const hasLocal = !!this.loadLocal();
        try {
            const res = await fetch('/api/bendahara/bootstrap', { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const json = await res.json();
                if (json?.success && json.data) {
                    if (!hasLocal) {
                        this.state = json.data;
                        this.saveLocal();
                    } else if (json.data.profile?.authName) {
                        this.state.profile = {
                            ...this.state.profile,
                            authUserId: json.data.profile.authUserId,
                            email: this.state.profile.email || json.data.profile.email,
                        };
                        this.saveLocal();
                    }
                    this.emit();
                }
            }
        } catch (_) {}
        return this.state;
    }

    subscribe(fn) {
        this.listeners.add(fn);
        return () => this.listeners.delete(fn);
    }

    emit() {
        this.listeners.forEach((fn) => {
            try { fn(this.state, this.getMetrics(), this.searchQuery); } catch (_) {}
        });
    }

    setSearch(query) {
        this.searchQuery = String(query || '').trim();
        this.emit();
    }

    getSearch() {
        return this.searchQuery;
    }

    commit(auditAction = '', auditDetail = '') {
        this.saveLocal();
        this.emit();
        fetch('/api/bendahara/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({ state: this.state, auditAction, auditDetail }),
        }).catch(() => {});
    }

    getState() { return this.state; }

    getMetrics() {
        const s = this.state;
        const base = s.cohortBase || {};
        const managedTagihan = (s.students || []).reduce((sum, st) => sum + Math.max(0, Number(st.tagihan || 0) - Number(st.potongan || 0)), 0);
        const managedVerified = (s.students || []).reduce((sum, st) => sum + Number(st.terbayar || 0), 0);

        const totalTagihan = Number(base.baseTagihan || 0) + managedTagihan;
        const terverifikasi = Number(base.baseTerverifikasi || 0) + managedVerified;
        const totalTunggakan = Math.max(0, totalTagihan - terverifikasi);
        const diffVerified = terverifikasi - Number(base.initialVerifiedTotal || terverifikasi);
        const basePct = Number(base.initialVerifiedPct ?? 92);
        const rawPct = Math.min(100, Math.max(0, basePct + (totalTagihan > 0 ? (diffVerified / totalTagihan) * 100 : 0)));
        const persentase = Number.isInteger(rawPct) ? `${rawPct}%` : `${rawPct.toFixed(1)}%`;

        const cicilanPending = (s.cicilan || []).filter((c) => c.status === 'pending').length;
        const pembayaranPending = (s.pembayaran || []).filter((p) => p.status === 'pending').length;
        const krsLockedCount = (s.students || []).filter((st) => !!st.krsLocked).length;

        const uktReguler = (s.tariffs || []).find((t) => t.kode === 'UKT-REG')?.nominal ?? 4500000;
        const biayaSks = (s.tariffs || []).find((t) => t.kode === 'BIAYA-SKS')?.nominal ?? 150000;
        const nextAgenda = (s.agendas || [])[0] || null;
        const activeScholarships = (s.scholarships || []).filter((sc) => (sc.nims || []).length > 0);
        const latestScholarship = activeScholarships[0] || (s.scholarships || [])[0] || null;

        return {
            totalTagihan,
            terverifikasi,
            totalTunggakan,
            persentase,
            cicilanPending,
            pembayaranPending,
            krsLockedCount,
            uktReguler,
            biayaSks,
            nextAgenda,
            latestScholarship,
            unreadNotifications: (s.notifications || []).filter((n) => !n.read).length,
        };
    }

    nowTimestamp() {
        const d = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
    }

    pushNotification(title, message, route = '/bendahara/dashboard') {
        this.state.notifications.unshift({
            id: 'NTF-' + Date.now().toString().slice(-6),
            title,
            message,
            time: 'Baru saja',
            read: false,
            route,
        });
        if (this.state.notifications.length > 25) this.state.notifications = this.state.notifications.slice(0, 25);
    }

    pushHistory({ ref, kategori, nim, nama, prodi, deskripsi, nominal, metode, status }) {
        this.state.history.unshift({
            id: 'HIS-' + Date.now().toString().slice(-6),
            tanggal: this.nowTimestamp(),
            ref: ref || '-',
            kategori,
            nim: nim || '-',
            nama: nama || '-',
            prodi: prodi || '-',
            deskripsi,
            nominal: Number(nominal || 0),
            metode: metode || '-',
            status,
        });
    }

    pushSecurityLog(desc) {
        if (!Array.isArray(this.state.securityLogs)) this.state.securityLogs = [];
        this.state.securityLogs.unshift({ time: this.nowTimestamp(), desc });
        if (this.state.securityLogs.length > 10) this.state.securityLogs = this.state.securityLogs.slice(0, 10);
    }

    // -------------------------------------------------------------------------
    // BUSINESS ACTIONS
    // -------------------------------------------------------------------------

    decideCicilan(id, decision, note = '') {
        const item = this.state.cicilan.find((c) => c.id === id);
        if (!item || item.status !== 'pending') return false;

        item.status = decision === 'approved' ? 'approved' : 'rejected';
        if (note) item.catatanBendahara = note;

        const student = this.state.students.find((s) => s.nim === item.nim);
        if (student) {
            student.status = decision === 'approved' ? 'Cicilan Aktif' : 'Belum Lunas';
        }

        const label = decision === 'approved' ? 'Disetujui' : 'Ditolak';
        this.pushHistory({
            ref: item.id,
            kategori: 'Cicilan',
            nim: item.nim,
            nama: item.nama,
            prodi: item.prodi,
            deskripsi: `Ajuan cicilan ${item.skema} a.n. ${item.nama} (${label})`,
            nominal: item.tagihan,
            metode: item.skema,
            status: label,
        });

        this.pushNotification(
            `Cicilan ${label}: ${item.nama}`,
            `Ajuan ${item.skema} (${item.nim}) sebesar ${this.formatRupiah(item.tagihan)} telah ${label.toLowerCase()}.`,
            '/bendahara/cicilan'
        );

        this.commit('decide_cicilan', `${item.id} ${label}`);
        this.toast(`Ajuan Cicilan ${label}`, `${item.nama} (${item.nim}) - ${item.skema} berhasil ${label.toLowerCase()}.`, decision === 'approved' ? 'success' : 'warning');
        return true;
    }

    verifyPayment(id, decision, note = '') {
        const pay = this.state.pembayaran.find((p) => p.id === id);
        if (!pay || pay.status !== 'pending') return false;

        pay.status = decision === 'verified' ? 'verified' : 'rejected';
        if (note) pay.catatanBendahara = note;

        let autoUnlockedMsg = '';
        const student = this.state.students.find((s) => s.nim === pay.nim);

        if (decision === 'verified') {
            if (student) {
                student.terbayar = Number(student.terbayar || 0) + Number(pay.nominal || 0);
                const sisa = Math.max(0, Number(student.tagihan) - Number(student.potongan || 0) - student.terbayar);
                student.status = sisa <= 0 ? 'Lunas' : 'Cicilan Aktif';
                const threshold = Number(this.state.cohortBase?.krsLockThreshold ?? 1000000);
                if (student.krsLocked && sisa <= threshold) {
                    student.krsLocked = false;
                    autoUnlockedMsg = ' Akses KRS otomatis dibuka.';
                }
            } else {
                this.state.students.push({
                    id: Date.now(),
                    nim: pay.nim,
                    nama: pay.nama,
                    prodi: pay.prodi || 'S1 Sistem Informasi',
                    semester: 5,
                    tagihan: Number(pay.nominal),
                    potongan: 0,
                    terbayar: Number(pay.nominal),
                    krsLocked: false,
                    status: 'Lunas',
                });
            }
        } else if (student) {
            student.status = 'Belum Lunas';
        }

        const statusLabel = decision === 'verified' ? 'Terverifikasi' : 'Ditolak';
        this.pushHistory({
            ref: pay.ref || pay.id,
            kategori: 'Pembayaran',
            nim: pay.nim,
            nama: pay.nama,
            prodi: pay.prodi,
            deskripsi: `Pembayaran ${pay.nama} (${pay.metode}) - ${statusLabel}`,
            nominal: pay.nominal,
            metode: pay.metode,
            status: statusLabel,
        });
        this.pushSecurityLog(`Verifikasi Transaksi Manual (${pay.ref || pay.id}) - ${statusLabel}`);
        this.pushNotification(`Pembayaran ${statusLabel}: ${pay.nama}`, `${this.formatRupiah(pay.nominal)} via ${pay.metode}.${autoUnlockedMsg}`, '/bendahara/konfirmasi-pembayaran');

        this.commit('verify_payment', `${pay.id} ${statusLabel}`);
        this.toast(`Pembayaran ${statusLabel}`, `${pay.nama} (${this.formatRupiah(pay.nominal)}) telah ${statusLabel.toLowerCase()}.${autoUnlockedMsg}`, decision === 'verified' ? 'success' : 'danger');
        return true;
    }

    updateTariff(payload) {
        if (payload.id) {
            const existing = this.state.tariffs.find((t) => t.id === payload.id);
            if (existing) {
                existing.nama = payload.nama ?? existing.nama;
                existing.kategori = payload.kategori ?? existing.kategori;
                existing.nominal = Number(payload.nominal ?? existing.nominal);
                existing.satuan = payload.satuan ?? existing.satuan;
                existing.prodi = payload.prodi ?? existing.prodi;
                existing.aktif = payload.aktif !== undefined ? !!payload.aktif : existing.aktif;
            }
        } else {
            this.state.tariffs.push({
                id: 'TRF-' + Date.now().toString().slice(-4),
                kode: (payload.kode || 'KOMP-' + (this.state.tariffs.length + 1)).toUpperCase(),
                nama: payload.nama,
                kategori: payload.kategori || 'Wajib Semester',
                nominal: Number(payload.nominal || 0),
                satuan: payload.satuan || 'Per Semester',
                prodi: payload.prodi || 'S1 - Semua Prodi',
                aktif: payload.aktif !== undefined ? !!payload.aktif : true,
            });
        }

        this.pushHistory({
            ref: payload.kode || 'TARIF',
            kategori: 'Tarif Semester',
            nim: '-',
            nama: 'Komponen Tarif',
            prodi: payload.prodi || 'Semua Prodi',
            deskripsi: `Pembaruan tarif: ${payload.nama} (${this.formatRupiah(payload.nominal)})`,
            nominal: Number(payload.nominal || 0),
            metode: payload.satuan || 'Per Semester',
            status: 'Tersimpan',
        });
        this.pushSecurityLog(`Update Besaran Biaya: ${payload.nama}`);
        this.pushNotification('Tarif Semester Diperbarui', `${payload.nama} ditetapkan menjadi ${this.formatRupiah(payload.nominal)}.`, '/bendahara/biaya-tarif');
        this.commit('update_tariff', payload.nama);
        this.toast('Tarif Disimpan', `${payload.nama} berhasil diperbarui.`, 'success');
    }

    deleteTariff(id) {
        const item = this.state.tariffs.find((t) => t.id === id);
        if (!item) return;
        this.state.tariffs = this.state.tariffs.filter((t) => t.id !== id);
        this.commit('delete_tariff', item.nama);
        this.toast('Komponen Dihapus', `${item.nama} dihapus dari daftar tarif.`, 'info');
    }

    updateQuickTariffs(uktNominal, sksNominal, labNominal) {
        const ukt = this.state.tariffs.find((t) => t.kode === 'UKT-REG');
        const sks = this.state.tariffs.find((t) => t.kode === 'BIAYA-SKS');
        const lab = this.state.tariffs.find((t) => t.kode === 'LAB-KOM');
        if (ukt) ukt.nominal = Number(uktNominal);
        if (sks) sks.nominal = Number(sksNominal);
        if (lab && labNominal !== undefined) lab.nominal = Number(labNominal);

        this.pushHistory({
            ref: 'TRF-SEM',
            kategori: 'Tarif Semester',
            nim: '-',
            nama: 'Tarif Semester',
            prodi: 'Semua Prodi',
            deskripsi: `Set tarif semester: UKT ${this.formatRupiah(uktNominal)} | SKS ${this.formatRupiah(sksNominal)}`,
            nominal: Number(uktNominal),
            metode: 'Neraca Biaya',
            status: 'Tersimpan',
        });
        this.pushNotification('Tarif Semester Diperbarui', `UKT Reguler ${this.formatRupiah(uktNominal)} | SKS ${this.formatRupiah(sksNominal)}.`, '/bendahara/biaya-tarif');
        this.commit('update_quick_tariffs', `UKT ${uktNominal}, SKS ${sksNominal}`);
        this.toast('Tarif Semester Diperbarui', `UKT Reguler ${this.formatRupiah(uktNominal)} & SKS ${this.formatRupiah(sksNominal)} tersimpan.`, 'success');
    }

    updateCicilanPolicy(policy) {
        this.state.cicilanPolicy = {
            ...this.state.cicilanPolicy,
            ...policy,
            maxTenor: Number(policy.maxTenor || 3),
            minDp: Number(policy.minDp || 1500000),
            dueDay: Number(policy.dueDay || 10),
        };
        this.commit('update_cicilan_policy', 'Policy updated');
        this.toast('Kebijakan Angsuran Disimpan', `Maksimal ${this.state.cicilanPolicy.maxTenor}x cicilan, DP minimal ${this.formatRupiah(this.state.cicilanPolicy.minDp)}.`, 'success');
    }

    updateCohortPricing(list) {
        this.state.cohortPricing = list;
        this.commit('update_cohort_pricing', 'Cohort pricing updated');
        this.toast('Tarif Angkatan Diperbarui', 'Rincian biaya per angkatan berhasil disimpan.', 'success');
    }

    saveAgenda(payload) {
        if (payload.id) {
            const idx = this.state.agendas.findIndex((a) => a.id === payload.id);
            if (idx >= 0) {
                this.state.agendas[idx] = { ...this.state.agendas[idx], ...payload, biaya: Number(payload.biaya || 0) };
            }
        } else {
            this.state.agendas.unshift({
                id: 'AGD-' + Date.now().toString().slice(-4),
                judul: payload.judul,
                waktu: payload.waktu || 'Desember 2026',
                periode: payload.periode || payload.waktu || 'Desember 2026',
                tanggal: payload.tanggal || '2026-12-28',
                biaya: Number(payload.biaya || 0),
                sasaran: payload.sasaran || 'S1 - Semua Prodi',
                status: payload.status || 'Terjadwal',
                kategori: payload.kategori || 'Kegiatan',
            });
        }

        this.pushHistory({
            ref: 'AGENDA',
            kategori: 'Agenda',
            nim: '-',
            nama: payload.judul,
            prodi: payload.sasaran || 'Semua Prodi',
            deskripsi: `Agenda: ${payload.judul} (${payload.status || 'Terjadwal'})`,
            nominal: Number(payload.biaya || 0),
            metode: payload.kategori || 'Kegiatan',
            status: payload.status || 'Terjadwal',
        });
        this.pushNotification('Agenda Keuangan Ditambahkan', `${payload.judul} (${payload.waktu || payload.periode}) - Biaya ${this.formatRupiah(payload.biaya || 0)}.`, '/bendahara/jadwal-agenda');
        this.commit('save_agenda', payload.judul);
        this.toast('Agenda Tersimpan', `${payload.judul} telah ditambahkan & disinkronkan.`, 'success');
    }

    toggleAgendaStatus(id) {
        const ag = this.state.agendas.find((a) => a.id === id);
        if (!ag) return;
        ag.status = ag.status === 'Dipublikasikan' ? 'Terjadwal' : 'Dipublikasikan';
        this.commit('toggle_agenda', `${ag.id} -> ${ag.status}`);
        this.toast('Status Agenda Diubah', `${ag.judul} kini berstatus ${ag.status}.`, 'success');
    }

    deleteAgenda(id) {
        const ag = this.state.agendas.find((a) => a.id === id);
        this.state.agendas = this.state.agendas.filter((a) => a.id !== id);
        this.commit('delete_agenda', id);
        if (ag) this.toast('Agenda Dihapus', `${ag.judul} dihapus dari daftar.`, 'info');
    }

    applyScholarship({ nama, persen, nimsRaw, sk = 'SK Rektor 2026' }) {
        const pct = Math.min(100, Math.max(1, Number(persen || 0)));
        const nims = String(nimsRaw || '')
            .split(/[\s,;]+/)
            .map((s) => s.trim())
            .filter(Boolean);

        if (nims.length === 0) {
            this.toast('NIM Kosong', 'Masukkan minimal satu NIM mahasiswa.', 'warning');
            return false;
        }

        let totalPotonganApplied = 0;
        const threshold = Number(this.state.cohortBase?.krsLockThreshold ?? 1000000);

        nims.forEach((nim) => {
            let st = this.state.students.find((s) => s.nim === nim);
            if (!st) {
                st = {
                    id: Date.now() + Math.floor(Math.random() * 1000),
                    nim,
                    nama: `Mahasiswa ${nim}`,
                    prodi: 'S1 Sistem Informasi',
                    semester: 3,
                    tagihan: 4500000,
                    potongan: 0,
                    terbayar: 0,
                    krsLocked: true,
                    status: 'Belum Lunas',
                };
                this.state.students.push(st);
            }
            const pot = Math.round((Number(st.tagihan) * pct) / 100);
            st.potongan = pot;
            totalPotonganApplied += pot;
            const sisa = Math.max(0, st.tagihan - st.potongan - st.terbayar);
            if (sisa <= 0) {
                st.status = `Lunas (Beasiswa ${pct}%)`;
                st.krsLocked = false;
            } else if (sisa <= threshold) {
                st.krsLocked = false;
            }
        });

        this.state.scholarships.unshift({
            id: 'POT-' + Date.now().toString().slice(-4),
            nama: `${nama} ${pct}%`.replace(`${pct}% ${pct}%`, `${pct}%`),
            persen: pct,
            nims,
            sk,
            totalPotongan: totalPotonganApplied,
            semester: this.state.semester,
            tanggal: this.nowTimestamp().split(' ')[0],
        });

        this.pushHistory({
            ref: 'POTONGAN',
            kategori: 'Beasiswa',
            nim: nims.join(', '),
            nama: `${nama} (${pct}%)`,
            prodi: 'Lintas Prodi',
            deskripsi: `${nama} (${pct}%) diterapkan ke ${nims.length} mahasiswa`,
            nominal: totalPotonganApplied,
            metode: `Potongan ${pct}%`,
            status: 'Diterapkan',
        });
        this.pushNotification('Potongan & Beasiswa Diterapkan', `${nama} (${pct}%) applied to NIM ${nims.join(', ')}.`, '/bendahara/potongan-beasiswa');
        this.commit('apply_scholarship', `${nama} -> ${nims.join(',')}`);
        this.toast('Potongan Diterapkan', `${nama} (${pct}%) berhasil diterapkan ke ${nims.length} NIM.`, 'success');
        return true;
    }

    revokeScholarshipNim(nim) {
        const st = this.state.students.find((s) => s.nim === nim);
        if (!st) return;
        st.potongan = 0;
        const sisa = Math.max(0, st.tagihan - st.terbayar);
        st.status = sisa <= 0 ? 'Lunas' : 'Belum Lunas';
        this.state.scholarships.forEach((sc) => {
            sc.nims = (sc.nims || []).filter((n) => n !== nim);
        });
        this.commit('revoke_scholarship', nim);
        this.toast('Potongan Dibatalkan', `Potongan biaya untuk ${st.nama} (${nim}) dicabut.`, 'warning');
    }

    setStudentKrsLock(nimOrId, locked, reason = '') {
        const st = this.state.students.find((s) => s.nim === nimOrId || String(s.id) === String(nimOrId));
        if (!st) return false;
        st.krsLocked = !!locked;
        if (reason) st.dispensationNote = reason;

        const actionLabel = st.krsLocked ? 'Dikunci' : 'Dibuka';
        this.pushHistory({
            ref: 'KRS-' + st.nim,
            kategori: 'Akses KRS',
            nim: st.nim,
            nama: st.nama,
            prodi: st.prodi,
            deskripsi: `Akses KRS ${st.nama} (${st.nim}) ${actionLabel}${reason ? ' - ' + reason : ''}`,
            nominal: Math.max(0, st.tagihan - (st.potongan || 0) - st.terbayar),
            metode: 'Kontrol KRS',
            status: actionLabel,
        });
        this.pushNotification(`Akses KRS ${actionLabel}`, `Status KRS ${st.nama} (${st.nim}) kini ${actionLabel.toLowerCase()}.`, '/bendahara/kunci-krs');
        this.commit('set_krs_lock', `${st.nim} ${actionLabel}`);
        this.toast(`Akses KRS ${actionLabel}`, `${st.nama} (${st.nim}) berhasil ${actionLabel.toLowerCase()}.`, st.krsLocked ? 'warning' : 'success');
        return true;
    }

    bulkKrsAction(mode) {
        const threshold = Number(this.state.cohortBase?.krsLockThreshold ?? 1000000);
        let affected = 0;

        this.state.students.forEach((st) => {
            const sisa = Math.max(0, Number(st.tagihan) - Number(st.potongan || 0) - Number(st.terbayar));
            if (mode === 'unlock_all' && st.krsLocked) {
                st.krsLocked = false;
                affected++;
            } else if (mode === 'unlock_eligible' && st.krsLocked && sisa <= threshold) {
                st.krsLocked = false;
                affected++;
            } else if (mode === 'lock_overdue' && !st.krsLocked && sisa > threshold) {
                st.krsLocked = true;
                affected++;
            }
        });

        const msgMap = {
            unlock_all: `${affected} akses KRS mahasiswa dibuka (penangguhan dicabut).`,
            unlock_eligible: `${affected} akses KRS dengan tunggakan ≤ ${this.formatRupiah(threshold)} dibuka.`,
            lock_overdue: `${affected} akses KRS dengan tunggakan > ${this.formatRupiah(threshold)} dikunci.`,
        };

        this.pushHistory({
            ref: 'KRS-BULK',
            kategori: 'Akses KRS',
            nim: 'Massal',
            nama: 'Aksi Massal KRS',
            prodi: 'Semua Prodi',
            deskripsi: msgMap[mode] || 'Pembaruan massal akses KRS',
            nominal: 0,
            metode: 'Kontrol Massal',
            status: 'Selesai',
        });
        this.pushNotification('Kontrol Akses KRS Diperbarui', msgMap[mode] || 'Status KRS diperbarui.', '/bendahara/kunci-krs');
        this.commit('bulk_krs', mode);
        this.toast('Status KRS Diperbarui', msgMap[mode] || 'Perubahan akses KRS berhasil disimpan.', affected > 0 ? 'success' : 'info');
        return affected;
    }

    addInvoice(payload) {
        const nim = String(payload.nim || '').trim();
        const existing = this.state.students.find((s) => s.nim === nim);
        const tagihan = Number(payload.tagihan || 0);
        const potongan = Number(payload.potongan || 0);
        const terbayar = Number(payload.terbayar || 0);
        const sisa = Math.max(0, tagihan - potongan - terbayar);
        const threshold = Number(this.state.cohortBase?.krsLockThreshold ?? 1000000);

        if (existing) {
            existing.tagihan += tagihan;
            existing.potongan += potongan;
            existing.terbayar += terbayar;
            const newSisa = Math.max(0, existing.tagihan - existing.potongan - existing.terbayar);
            existing.status = newSisa <= 0 ? 'Lunas' : 'Belum Lunas';
            if (newSisa > threshold) existing.krsLocked = true;
        } else {
            this.state.students.unshift({
                id: Date.now(),
                nim,
                nama: payload.nama,
                prodi: payload.prodi || 'S1 Sistem Informasi',
                semester: Number(payload.semester || 5),
                tagihan,
                potongan,
                terbayar,
                krsLocked: sisa > threshold,
                status: sisa <= 0 ? 'Lunas' : 'Belum Lunas',
            });
        }

        this.pushHistory({
            ref: 'TAG-' + nim,
            kategori: 'Tagihan',
            nim,
            nama: payload.nama,
            prodi: payload.prodi || 'S1 Sistem Informasi',
            deskripsi: `Tagihan baru a.n. ${payload.nama} (${this.formatRupiah(tagihan)})`,
            nominal: tagihan,
            metode: 'Tagihan Semester',
            status: sisa <= 0 ? 'Lunas' : 'Aktif',
        });
        this.pushNotification('Tagihan Mahasiswa Ditambahkan', `${payload.nama} (${nim}) sebesar ${this.formatRupiah(tagihan)}.`, '/bendahara/tagihan');
        this.commit('add_invoice', nim);
        this.toast('Tagihan Ditambahkan', `Tagihan ${payload.nama} (${nim}) berhasil disimpan.`, 'success');
    }

    recordDirectPayment(nim, nominal, metode = 'Tunai Loket') {
        const st = this.state.students.find((s) => s.nim === nim);
        if (!st) return false;
        const amt = Number(nominal || 0);
        if (amt <= 0) return false;

        st.terbayar = Number(st.terbayar || 0) + amt;
        const sisa = Math.max(0, Number(st.tagihan) - Number(st.potongan || 0) - st.terbayar);
        st.status = sisa <= 0 ? 'Lunas' : 'Cicilan Aktif';
        const threshold = Number(this.state.cohortBase?.krsLockThreshold ?? 1000000);
        if (st.krsLocked && sisa <= threshold) st.krsLocked = false;

        const ref = 'LKT-' + Date.now().toString().slice(-6);
        this.state.pembayaran.unshift({
            id: 'PAY-' + Date.now().toString().slice(-4),
            nim: st.nim,
            nama: st.nama,
            prodi: st.prodi,
            nominal: amt,
            metode,
            bank: 'Loket Kampus',
            rekening: 'KAS-BENDAHARA',
            ref,
            filename: 'Kwitansi_Loket.pdf',
            tanggal: this.nowTimestamp(),
            catatan: 'Pembayaran langsung terverifikasi Bendahara',
            status: 'verified',
        });

        this.pushHistory({
            ref,
            kategori: 'Pembayaran',
            nim: st.nim,
            nama: st.nama,
            prodi: st.prodi,
            deskripsi: `Pembayaran langsung ${st.nama} via ${metode}`,
            nominal: amt,
            metode,
            status: 'Terverifikasi',
        });
        this.pushNotification('Pembayaran Dicatat', `${st.nama} (${st.nim}) membayar ${this.formatRupiah(amt)}.`, '/bendahara/tagihan');
        this.commit('direct_payment', `${st.nim} ${amt}`);
        this.toast('Pembayaran Tercatat', `${this.formatRupiah(amt)} untuk ${st.nama} langsung terverifikasi.`, 'success');
        return true;
    }

    markAllNotificationsRead() {
        this.state.notifications.forEach((n) => { n.read = true; });
        this.commit('read_notifications', 'all');
    }

    markNotificationRead(id) {
        const n = this.state.notifications.find((x) => x.id === id);
        if (n) {
            n.read = true;
            this.commit('read_notification', id);
        }
    }

    updateProfile(patch) {
        this.state.profile = { ...this.state.profile, ...patch };
        this.pushSecurityLog('Pembaruan Profil Akun Bendahara');
        this.commit('update_profile', 'Profile updated');
        this.toast('Profil Disimpan', 'Pengaturan akun Bendahara berhasil diperbarui.', 'success');
    }

    updateKrsRule(newThreshold, autoLockBeforeKrs = true) {
        this.state.cohortBase.krsLockThreshold = Number(newThreshold || 1000000);
        this.state.cohortBase.autoLockBeforeKrs = !!autoLockBeforeKrs;
        this.commit('update_threshold', String(newThreshold));
        this.toast('Aturan KRS Disimpan', `Batas toleransi tunggakan diatur ke ${this.formatRupiah(newThreshold)}.`, 'success');
    }

    async resetDemoData() {
        localStorage.removeItem(STORAGE_KEY);
        this.state = createFallbackState();
        try {
            const res = await fetch('/api/bendahara/reset', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() },
            });
            if (res.ok) {
                const json = await res.json();
                if (json?.data) this.state = json.data;
            }
        } catch (_) {}
        this.saveLocal();
        this.emit();
        this.toast('Data Direset', 'Data simulasi Bendahara telah dikembalikan ke kondisi awal.', 'info');
    }

    // -------------------------------------------------------------------------
    // EXPORTS (CSV & PRINTABLE PDF)
    // -------------------------------------------------------------------------

    exportCsv(type = 'rekap', filterNim = '') {
        const rows = [];
        let filename = `rekap-keuangan-siakad-${new Date().toISOString().slice(0, 10)}.csv`;

        if (type === 'tunggakan') {
            filename = `riwayat-tunggakan-krs-${new Date().toISOString().slice(0, 10)}.csv`;
            rows.push(['NIM', 'Nama Mahasiswa', 'Program Studi', 'Total Tagihan', 'Potongan', 'Terbayar', 'Sisa Tunggakan', 'Status KRS', 'Status Tagihan']);
            this.state.students.forEach((s) => {
                const sisa = Math.max(0, s.tagihan - (s.potongan || 0) - s.terbayar);
                if (sisa > 0 || s.krsLocked) {
                    rows.push([s.nim, s.nama, s.prodi, s.tagihan, s.potongan || 0, s.terbayar, sisa, s.krsLocked ? 'Terkunci' : 'Terbuka', s.status]);
                }
            });
        } else if (type === 'cicilan') {
            filename = `rekap-cicilan-${new Date().toISOString().slice(0, 10)}.csv`;
            rows.push(['ID', 'NIM', 'Nama Mahasiswa', 'Prodi', 'Tagihan', 'Skema', 'Alasan', 'Dokumen', 'Status', 'Tanggal']);
            this.state.cicilan.forEach((c) => {
                rows.push([c.id, c.nim, c.nama, c.prodi, c.tagihan, c.skema, c.alasan, c.dokumen || '-', c.status, c.tanggal]);
            });
        } else {
            rows.push(['Tanggal', 'Kode Referensi', 'Kategori', 'NIM', 'Deskripsi', 'Nominal', 'Metode', 'Status']);
            this.state.history
                .filter((h) => !filterNim || String(h.nim).includes(filterNim))
                .forEach((h) => {
                    rows.push([h.tanggal, h.ref, h.kategori, h.nim, h.deskripsi, h.nominal, h.metode, h.status]);
                });
        }

        const csvContent = '\uFEFF' + rows
            .map((r) => r.map((cell) => `"${String(cell ?? '').replace(/"/g, '""')}"`).join(','))
            .join('\r\n');

        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);

        this.toast('Unduhan Berhasil', `File ${filename} berhasil diunduh.`, 'success');
    }

    openPrintableReport(mode = 'transaksi', targetNim = '') {
        const m = this.getMetrics();
        const isTunggakan = mode === 'tunggakan';
        const isStudent = mode === 'mahasiswa' && targetNim;
        const student = isStudent ? this.state.students.find((s) => s.nim === targetNim) : null;
        const title = isStudent
            ? `Kartu Keuangan Mahasiswa - ${student ? student.nama : targetNim} (${targetNim})`
            : isTunggakan
                ? 'Laporan Riwayat Tunggakan & Status KRS'
                : 'Bukti & Rekap Transaksi Keuangan';

        let tableRows = '';
        if (isTunggakan) {
            const list = this.state.students.filter((s) => Math.max(0, s.tagihan - (s.potongan || 0) - s.terbayar) > 0 || s.krsLocked);
            tableRows = `
                <thead><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Tagihan Netto</th><th>Terbayar</th><th>Tunggakan</th><th>KRS</th></tr></thead>
                <tbody>
                    ${list.map((s) => {
                        const net = Math.max(0, s.tagihan - (s.potongan || 0));
                        const sisa = Math.max(0, net - s.terbayar);
                        return `<tr>
                            <td>${this.esc(s.nim)}</td><td>${this.esc(s.nama)}</td><td>${this.esc(s.prodi)}</td>
                            <td>${this.formatRupiah(net)}</td><td>${this.formatRupiah(s.terbayar)}</td>
                            <td><strong>${this.formatRupiah(sisa)}</strong></td><td>${s.krsLocked ? 'Terkunci' : 'Terbuka'}</td>
                        </tr>`;
                    }).join('')}
                </tbody>
            `;
        } else {
            const hist = isStudent ? this.state.history.filter((h) => String(h.nim).includes(targetNim)) : this.state.history;
            tableRows = `
                <thead><tr><th>Tanggal</th><th>Ref</th><th>Kategori</th><th>NIM</th><th>Deskripsi</th><th>Nominal</th><th>Status</th></tr></thead>
                <tbody>
                    ${hist.map((h) => `<tr>
                        <td>${this.esc(h.tanggal)}</td><td>${this.esc(h.ref)}</td><td>${this.esc(h.kategori)}</td>
                        <td>${this.esc(h.nim)}</td><td>${this.esc(h.deskripsi)}</td>
                        <td><strong>${this.formatRupiah(h.nominal)}</strong></td><td>${this.esc(h.status)}</td>
                    </tr>`).join('') || '<tr><td colspan="7" style="text-align:center;">Belum ada catatan transaksi.</td></tr>'}
                </tbody>
            `;
        }

        const win = window.open('', '_blank', 'width=980,height=720');
        if (!win) {
            this.toast('Popup Diblokir', 'Izinkan popup browser untuk mencetak laporan PDF.', 'warning');
            return;
        }

        win.document.write(`
            <!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>${this.esc(title)} - SI-AKAD</title>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; padding: 32px; }
                .head { display:flex; justify-content:space-between; border-bottom: 3px solid #a17917; padding-bottom: 14px; margin-bottom: 20px; }
                h1 { margin: 0 0 4px; font-size: 20px; color: #0f172a; }
                .sub { font-size: 12.5px; color: #64748b; }
                .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
                .box { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; background: #f8fafc; }
                .box .lbl { font-size: 11px; color: #64748b; }
                .box .val { font-size: 15px; font-weight: 700; margin-top: 2px; }
                table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
                th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
                th { background: #f1f5f9; font-weight: 700; }
                .sign { margin-top: 36px; text-align: right; font-size: 12.5px; }
                .sign .space { height: 56px; }
                @media print { .no-print { display: none; } }
            </style></head><body>
            <div class="head">
                <div><h1>SI-AKAD — Institut Informatika & Komputer</h1><div class="sub">${this.esc(title)} | ${this.esc(this.state.semester)}</div></div>
                <div style="text-align:right; font-size:12px;"><div>Dicetak: ${this.esc(this.nowTimestamp())}</div><div>NIP: ${this.esc(this.state.profile.nip)}</div></div>
            </div>
            <div class="summary">
                <div class="box"><div class="lbl">Total Tagihan</div><div class="val">${this.formatRupiah(m.totalTagihan)}</div></div>
                <div class="box"><div class="lbl">Terverifikasi</div><div class="val">${this.formatRupiah(m.terverifikasi)} (${m.persentase})</div></div>
                <div class="box"><div class="lbl">Cicilan Pending</div><div class="val">${m.cicilanPending} Mahasiswa</div></div>
                <div class="box"><div class="lbl">KRS Terkunci</div><div class="val">${m.krsLockedCount} Mahasiswa</div></div>
            </div>
            <table>${tableRows}</table>
            <div class="sign"><div>Mengetahui, Bagian Keuangan & Bendahara</div><div class="space"></div><strong>${this.esc(this.state.profile.authName || 'Bendahara')}</strong><br>NIP ${this.esc(this.state.profile.nip)}</div>
            <div class="no-print" style="margin-top:24px; text-align:center;"><button onclick="window.print()" style="padding:10px 22px; background:#a17917; color:#fff; border:none; border-radius:8px; font-weight:700; cursor:pointer;">Cetak / Simpan sebagai PDF</button></div>
            </body></html>
        `);
        win.document.close();
        this.toast('Pratinjau PDF Siap', `${title} dibuka di tab cetak.`, 'info');
    }

    formatRupiah(amount) {
        return 'Rp ' + Math.round(Number(amount || 0)).toLocaleString('id-ID');
    }

    esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    toast(title, message, variant = 'success') {
        const container = document.getElementById('ben-toast-container');
        if (!container) return;
        const colors = {
            success: { bg: '#ecfdf5', border: '#10b981', text: '#065f46', icon: '✓' },
            warning: { bg: '#fffbeb', border: '#f59e0b', text: '#92400e', icon: '!' },
            danger:  { bg: '#fef2f2', border: '#ef4444', text: '#991b1b', icon: '✕' },
            info:    { bg: '#eff6ff', border: '#3b82f6', text: '#1e40af', icon: 'i' },
        };
        const c = colors[variant] || colors.info;
        const el = document.createElement('div');
        el.style.cssText = `background:${c.bg}; border:1px solid ${c.border}; color:${c.text}; padding:12px 14px; border-radius:10px; box-shadow:0 10px 25px rgba(15,23,42,0.12); display:flex; align-items:flex-start; gap:10px; min-width:290px; max-width:380px; transition:all .25s ease;`;
        el.innerHTML = `
            <span style="width:22px;height:22px;border-radius:50%;background:${c.border};color:#fff;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">${c.icon}</span>
            <div style="flex:1;min-width:0;">
                <div style="font-size:12.5px;font-weight:800;line-height:1.25;">${this.esc(title)}</div>
                <div style="font-size:11.5px;opacity:0.9;margin-top:2px;line-height:1.35;">${this.esc(message)}</div>
            </div>
        `;
        container.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(16px)';
            setTimeout(() => el.remove(), 260);
        }, 3800);
    }
}

window.BendaharaApp = new BendaharaStore();
export default window.BendaharaApp;
