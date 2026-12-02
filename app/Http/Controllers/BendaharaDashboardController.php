<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\PortalState;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class BendaharaDashboardController extends Controller
{
    private const SESSION_STATE_KEY = 'bendahara_portal_state_v2';

    // =========================================================================
    // WEB VIEW ROUTES (10 MENU INTEGRATED)
    // =========================================================================

    public function index()
    {
        return view('bendahara.dashboard');
    }

    public function biayaTarif()
    {
        return view('bendahara.biaya-tarif.index');
    }

    public function tagihan()
    {
        return view('bendahara.tagihan.index');
    }

    public function cicilan()
    {
        return view('bendahara.cicilan.index');
    }

    public function jadwalAgenda()
    {
        return view('bendahara.jadwal-agenda.index');
    }

    public function konfirmasiPembayaran()
    {
        return view('bendahara.konfirmasi-pembayaran.index');
    }

    public function potonganBeasiswa()
    {
        return view('bendahara.potongan-beasiswa.index');
    }

    public function kunciKrs()
    {
        return view('bendahara.kunci-krs.index');
    }

    public function laporan()
    {
        return view('bendahara.laporan.index');
    }

    public function pengaturan()
    {
        return view('bendahara.pengaturan.index');
    }

    // =========================================================================
    // API ENDPOINTS (/api/bendahara/...)
    // =========================================================================

    public function apiBootstrap(Request $request)
    {
        $user = Auth::user();
        $portalKey = 'bendahara_portal';
        $record = PortalState::where('portal_key', $portalKey)->first();

        if (!$record || !is_array($record->state_json)) {
            $state = $this->buildDefaultState();
            $record = PortalState::updateOrCreate(
                ['portal_key' => $portalKey],
                ['user_id' => $user?->id, 'state_json' => $state]
            );
        } else {
            $state = $record->state_json;
        }

        if ($user) {
            $state['profile']['authUserId'] = $user->id;
            $state['profile']['authName'] = $user->name ?: $state['profile']['authName'];
            $state['profile']['email'] = $user->email ?: $state['profile']['email'];
            if (!empty($user->google_id)) {
                $state['profile']['googleConnected'] = true;
            }
        }

        return response()->json([
            'success' => true,
            'data'    => $state,
        ]);
    }

    public function apiSyncState(Request $request)
    {
        $payload = $request->input('state');
        if (!is_array($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Format state tidak valid.',
            ], 422);
        }

        $user = Auth::user();
        $portalKey = 'bendahara_portal';

        PortalState::updateOrCreate(
            ['portal_key' => $portalKey],
            ['user_id' => $user?->id, 'state_json' => $payload]
        );

        $actionLog = (string) $request->input('auditAction', '');
        if ($user && $actionLog === 'update_profile' && isset($payload['profile'])) {
            $newName = trim((string) ($payload['profile']['authName'] ?? ''));
            if ($newName !== '') {
                $user->name = $newName;
            }
            $user->save();
        }

        if ($actionLog !== '') {
            $this->safeAuditLog('Bendahara', $actionLog, (string) $request->input('auditDetail', ''));
        }

        return response()->json([
            'success' => true,
            'message' => 'State Bendahara tersinkronisasi ke database.',
        ]);
    }

    public function apiResetState(Request $request)
    {
        $user = Auth::user();
        $state = $this->buildDefaultState();
        PortalState::updateOrCreate(
            ['portal_key' => 'bendahara_portal'],
            ['user_id' => $user?->id, 'state_json' => $state]
        );

        return response()->json([
            'success' => true,
            'data'    => $state,
            'message' => 'Data portal Bendahara dikembalikan ke kondisi awal.',
        ]);
    }

    public function apiExport(Request $request, string $type)
    {
        $record = PortalState::where('portal_key', 'bendahara_portal')->first();
        $state = ($record && is_array($record->state_json)) ? $record->state_json : $this->buildDefaultState();

        $filename = match ($type) {
            'tunggakan' => 'riwayat-tunggakan-krs-' . date('Y-m-d') . '.csv',
            'cicilan'   => 'rekap-ajuan-cicilan-' . date('Y-m-d') . '.csv',
            default     => 'rekap-keuangan-siakad-' . date('Y-m-d') . '.csv',
        };

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream(function () use ($type, $state) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            if ($type === 'tunggakan') {
                fputcsv($out, ['NIM', 'Nama Mahasiswa', 'Program Studi', 'Total Tagihan', 'Sudah Dibayar', 'Sisa Tunggakan', 'Status KRS', 'Status Tagihan']);
                foreach (($state['students'] ?? []) as $s) {
                    $sisa = max(0, ($s['tagihan'] ?? 0) - ($s['potongan'] ?? 0) - ($s['terbayar'] ?? 0));
                    if ($sisa > 0 || !empty($s['krsLocked'])) {
                        fputcsv($out, [
                            $s['nim'] ?? '',
                            $s['nama'] ?? '',
                            $s['prodi'] ?? '',
                            $s['tagihan'] ?? 0,
                            $s['terbayar'] ?? 0,
                            $sisa,
                            !empty($s['krsLocked']) ? 'Terkunci' : 'Terbuka',
                            $s['status'] ?? 'Belum Lunas',
                        ]);
                    }
                }
            } elseif ($type === 'cicilan') {
                fputcsv($out, ['ID', 'NIM', 'Nama Mahasiswa', 'Tagihan', 'Skema Cicilan', 'Alasan', 'Status', 'Tanggal Ajuan']);
                foreach (($state['cicilan'] ?? []) as $c) {
                    fputcsv($out, [
                        $c['id'] ?? '',
                        $c['nim'] ?? '',
                        $c['nama'] ?? '',
                        $c['tagihan'] ?? 0,
                        $c['skema'] ?? '',
                        $c['alasan'] ?? '',
                        strtoupper($c['status'] ?? 'pending'),
                        $c['tanggal'] ?? '',
                    ]);
                }
            } else {
                fputcsv($out, ['Tanggal', 'Kode Referensi', 'Kategori', 'NIM', 'Nama / Deskripsi', 'Nominal', 'Metode / Keterangan', 'Status']);
                foreach (($state['history'] ?? []) as $h) {
                    fputcsv($out, [
                        $h['tanggal'] ?? '',
                        $h['ref'] ?? '',
                        $h['kategori'] ?? '',
                        $h['nim'] ?? '-',
                        $h['deskripsi'] ?? '',
                        $h['nominal'] ?? 0,
                        $h['metode'] ?? '',
                        $h['status'] ?? '',
                    ]);
                }
            }

            fclose($out);
        }, 200, $headers);
    }

    private function safeAuditLog(string $module, string $action, string $description): void
    {
        try {
            if (class_exists(AuditLogger::class)) {
                AuditLogger::log(strtoupper($action), $module, ['detail' => $description]);
            }
        } catch (Throwable $e) {
            // Silently ignore if DB is offline
        }
    }

    private function buildDefaultState(): array
    {
        $semesterLabel = 'Semester Ganjil 2026/2027';

        try {
            $activeYear = AcademicYear::where('is_active', true)->first();
            if ($activeYear && !empty($activeYear->name)) {
                $semesterLabel = $activeYear->name;
            }
        } catch (Throwable $e) {
            // Keep fallback label
        }

        $students = [
            ['id' => 1,  'nim' => '22115924', 'nama' => 'Aditya Pratama',     'prodi' => 'S1 Sistem Informasi',      'semester' => 5, 'tagihan' => 5000000, 'potongan' => 0,       'terbayar' => 1500000, 'krsLocked' => true,  'status' => 'Belum Lunas'],
            ['id' => 2,  'nim' => '22115112', 'nama' => 'Rani Wijaya',        'prodi' => 'S1 Teknik Informatika',    'semester' => 5, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 1000000, 'krsLocked' => true,  'status' => 'Belum Lunas'],
            ['id' => 3,  'nim' => '22115041', 'nama' => 'Andi Saputra',       'prodi' => 'S1 Sistem Informasi',      'semester' => 5, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 1000000, 'krsLocked' => true,  'status' => 'Cicilan Aktif'],
            ['id' => 4,  'nim' => '23115201', 'nama' => 'Siti Nurhaliza',     'prodi' => 'S1 Manajemen Informatika', 'semester' => 3, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 2700000, 'krsLocked' => true,  'status' => 'Belum Lunas'],
            ['id' => 5,  'nim' => '22115012', 'nama' => 'Nadia Kusuma',       'prodi' => 'S1 Teknik Informatika',    'semester' => 5, 'tagihan' => 4500000, 'potongan' => 2250000, 'terbayar' => 2250000, 'krsLocked' => false, 'status' => 'Lunas (Beasiswa 50%)'],
            ['id' => 6,  'nim' => '23115023', 'nama' => 'Dimas Prayoga',      'prodi' => 'S1 Sistem Informasi',      'semester' => 3, 'tagihan' => 4500000, 'potongan' => 2250000, 'terbayar' => 2250000, 'krsLocked' => false, 'status' => 'Lunas (Beasiswa 50%)'],
            ['id' => 7,  'nim' => '22115088', 'nama' => 'Bagas Kurniawan',    'prodi' => 'S1 Teknik Informatika',    'semester' => 5, 'tagihan' => 4800000, 'potongan' => 0,       'terbayar' => 2000000, 'krsLocked' => true,  'status' => 'Belum Lunas'],
            ['id' => 8,  'nim' => '23115109', 'nama' => 'Putri Maharani',     'prodi' => 'S1 Sistem Informasi',      'semester' => 3, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 1500000, 'krsLocked' => true,  'status' => 'Belum Lunas'],
            ['id' => 9,  'nim' => '24115015', 'nama' => 'Rizky Ramadhan',     'prodi' => 'S1 Ilmu Komputer',         'semester' => 1, 'tagihan' => 5200000, 'potongan' => 0,       'terbayar' => 2000000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 10, 'nim' => '22115307', 'nama' => 'Aulia Rahman',       'prodi' => 'S1 Sistem Informasi',      'semester' => 5, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 1200000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 11, 'nim' => '23115412', 'nama' => 'Fajar Nugroho',      'prodi' => 'S1 Teknik Informatika',    'semester' => 3, 'tagihan' => 4750000, 'potongan' => 0,       'terbayar' => 1500000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 12, 'nim' => '22115519', 'nama' => 'Clara Salsabila',    'prodi' => 'S1 Sistem Informasi',      'semester' => 5, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 2000000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 13, 'nim' => '24115077', 'nama' => 'Ilham Mahendra',     'prodi' => 'S1 Ilmu Komputer',         'semester' => 1, 'tagihan' => 5000000, 'potongan' => 0,       'terbayar' => 1800000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 14, 'nim' => '23115602', 'nama' => 'Dewi Anggraini',     'prodi' => 'S1 Manajemen Informatika', 'semester' => 3, 'tagihan' => 4200000, 'potongan' => 0,       'terbayar' => 1000000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 15, 'nim' => '22115640', 'nama' => 'Hendra Gunawan',     'prodi' => 'S1 Teknik Informatika',    'semester' => 5, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 2200000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 16, 'nim' => '23115711', 'nama' => 'Melati Puspita',     'prodi' => 'S1 Sistem Informasi',      'semester' => 3, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 1500000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 17, 'nim' => '24115118', 'nama' => 'Yusuf Alfarizi',     'prodi' => 'S1 Teknik Informatika',    'semester' => 1, 'tagihan' => 5100000, 'potongan' => 0,       'terbayar' => 2500000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 18, 'nim' => '22115790', 'nama' => 'Salsaabila Azzahra', 'prodi' => 'S1 Ilmu Komputer',         'semester' => 5, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 1750000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 19, 'nim' => '23115833', 'nama' => 'Kevin Hartanto',     'prodi' => 'S1 Sistem Informasi',      'semester' => 3, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 2100000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 20, 'nim' => '24115204', 'nama' => 'Tari Wulandari',     'prodi' => 'S1 Manajemen Informatika', 'semester' => 1, 'tagihan' => 4300000, 'potongan' => 0,       'terbayar' => 1500000, 'krsLocked' => true,  'status' => 'Tunggakan'],
            ['id' => 21, 'nim' => '22115891', 'nama' => 'Galih Permana',      'prodi' => 'S1 Teknik Informatika',    'semester' => 5, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 4500000, 'krsLocked' => false, 'status' => 'Lunas'],
            ['id' => 22, 'nim' => '23115905', 'nama' => 'Intan Lestari',      'prodi' => 'S1 Sistem Informasi',      'semester' => 3, 'tagihan' => 4500000, 'potongan' => 0,       'terbayar' => 4500000, 'krsLocked' => false, 'status' => 'Lunas'],
        ];

        $managedTagihan = array_sum(array_map(fn ($s) => max(0, $s['tagihan'] - $s['potongan']), $students));
        $managedTerbayar = array_sum(array_map(fn ($s) => $s['terbayar'], $students));

        $cicilan = [
            ['id' => 'CIC-01', 'nim' => '22115924', 'nama' => 'Aditya Pratama',     'prodi' => 'S1 Sistem Informasi',      'tagihan' => 5000000, 'skema' => '3x Angsuran', 'alasan' => 'Beasiswa belum cair',           'dokumen' => 'Surat_Pernyataan.pdf', 'status' => 'pending',  'tanggal' => '2026-12-01', 'tenor' => 3],
            ['id' => 'CIC-02', 'nim' => '22115112', 'nama' => 'Rani Wijaya',        'prodi' => 'S1 Teknik Informatika',    'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Masalah ekonomi',               'dokumen' => 'Bukti_Slip_Gaji.pdf',  'status' => 'pending',  'tanggal' => '2026-12-01', 'tenor' => 2],
            ['id' => 'CIC-03', 'nim' => '24115015', 'nama' => 'Rizky Ramadhan',     'prodi' => 'S1 Ilmu Komputer',         'tagihan' => 5200000, 'skema' => '3x Angsuran', 'alasan' => 'Menunggu pencairan dana orang tua','dokumen' => 'SKTM_Kelurahan.pdf', 'status' => 'pending',  'tanggal' => '2026-12-01', 'tenor' => 3],
            ['id' => 'CIC-04', 'nim' => '22115307', 'nama' => 'Aulia Rahman',       'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Orang tua terdampak PHK',       'dokumen' => 'Surat_PHK.pdf',        'status' => 'pending',  'tanggal' => '2026-11-30', 'tenor' => 2],
            ['id' => 'CIC-05', 'nim' => '23115412', 'nama' => 'Fajar Nugroho',      'prodi' => 'S1 Teknik Informatika',    'tagihan' => 4750000, 'skema' => '3x Angsuran', 'alasan' => 'Biaya berobat keluarga',        'dokumen' => 'Rincian_RS.pdf',       'status' => 'pending',  'tanggal' => '2026-11-30', 'tenor' => 3],
            ['id' => 'CIC-06', 'nim' => '22115519', 'nama' => 'Clara Salsabila',    'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Cicilan biaya semester paralel','dokumen' => 'Surat_Keterangan.pdf', 'status' => 'pending',  'tanggal' => '2026-11-29', 'tenor' => 2],
            ['id' => 'CIC-07', 'nim' => '24115077', 'nama' => 'Ilham Mahendra',     'prodi' => 'S1 Ilmu Komputer',         'tagihan' => 5000000, 'skema' => '4x Angsuran', 'alasan' => 'Beasiswa daerah tertunda',      'dokumen' => 'SK_Beasiswa.pdf',      'status' => 'pending',  'tanggal' => '2026-11-29', 'tenor' => 4],
            ['id' => 'CIC-08', 'nim' => '23115602', 'nama' => 'Dewi Anggraini',     'prodi' => 'S1 Manajemen Informatika', 'tagihan' => 4200000, 'skema' => '2x Angsuran', 'alasan' => 'Penyesuaian gaji bulanan',      'dokumen' => 'Slip_Gaji_Ortu.pdf',   'status' => 'pending',  'tanggal' => '2026-11-28', 'tenor' => 2],
            ['id' => 'CIC-09', 'nim' => '22115640', 'nama' => 'Hendra Gunawan',     'prodi' => 'S1 Teknik Informatika',    'tagihan' => 4500000, 'skema' => '3x Angsuran', 'alasan' => 'Membantu biaya adik sekolah',   'dokumen' => 'KK_Keluarga.pdf',      'status' => 'pending',  'tanggal' => '2026-11-28', 'tenor' => 3],
            ['id' => 'CIC-10', 'nim' => '23115711', 'nama' => 'Melati Puspita',     'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Usaha keluarga belum stabil',   'dokumen' => 'Surat_Usaha.pdf',      'status' => 'pending',  'tanggal' => '2026-11-28', 'tenor' => 2],
            ['id' => 'CIC-11', 'nim' => '24115118', 'nama' => 'Yusuf Alfarizi',     'prodi' => 'S1 Teknik Informatika',    'tagihan' => 5100000, 'skema' => '3x Angsuran', 'alasan' => 'Beasiswa KIP tahap verifikasi', 'dokumen' => 'Bukti_KIP.pdf',        'status' => 'pending',  'tanggal' => '2026-11-27', 'tenor' => 3],
            ['id' => 'CIC-12', 'nim' => '22115790', 'nama' => 'Salsaabila Azzahra', 'prodi' => 'S1 Ilmu Komputer',         'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Masalah ekonomi keluarga',      'dokumen' => 'SKTM_2026.pdf',        'status' => 'pending',  'tanggal' => '2026-11-27', 'tenor' => 2],
            ['id' => 'CIC-13', 'nim' => '23115833', 'nama' => 'Kevin Hartanto',     'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '3x Angsuran', 'alasan' => 'Cicilan mandiri mahasiswa',     'dokumen' => 'Surat_Magang.pdf',     'status' => 'pending',  'tanggal' => '2026-11-26', 'tenor' => 3],
            ['id' => 'CIC-14', 'nim' => '24115204', 'nama' => 'Tari Wulandari',     'prodi' => 'S1 Manajemen Informatika', 'tagihan' => 4300000, 'skema' => '2x Angsuran', 'alasan' => 'Pendapatan usaha musiman',      'dokumen' => 'Pernyataan_Ortu.pdf',  'status' => 'pending',  'tanggal' => '2026-11-26', 'tenor' => 2],
            ['id' => 'CIC-15', 'nim' => '22115901', 'nama' => 'Reza Pahlevi',       'prodi' => 'S1 Teknik Informatika',    'tagihan' => 4500000, 'skema' => '3x Angsuran', 'alasan' => 'Pengajuan keringanan UKT',      'dokumen' => 'Form_Keringanan.pdf',  'status' => 'pending',  'tanggal' => '2026-11-25', 'tenor' => 3],
            ['id' => 'CIC-16', 'nim' => '23115912', 'nama' => 'Novianti Putri',     'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Menunggu klaim asuransi',       'dokumen' => 'Klaim_BPJS.pdf',       'status' => 'pending',  'tanggal' => '2026-11-25', 'tenor' => 2],
            ['id' => 'CIC-17', 'nim' => '22115935', 'nama' => 'Daffa Maulana',      'prodi' => 'S1 Ilmu Komputer',         'tagihan' => 4800000, 'skema' => '3x Angsuran', 'alasan' => 'Magang belum menerima honor',   'dokumen' => 'Kontrak_Magang.pdf',   'status' => 'pending',  'tanggal' => '2026-11-24', 'tenor' => 3],
            ['id' => 'CIC-18', 'nim' => '23115944', 'nama' => 'Gita Permata',       'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Beasiswa Yayasan tertunda',     'dokumen' => 'Surat_Yayasan.pdf',    'status' => 'pending',  'tanggal' => '2026-11-24', 'tenor' => 2],
            ['id' => 'CIC-19', 'nim' => '24115950', 'nama' => 'Bima Sakti',         'prodi' => 'S1 Teknik Informatika',    'tagihan' => 5000000, 'skema' => '3x Angsuran', 'alasan' => 'Keterbatasan dana tunai',       'dokumen' => 'Surat_Permohonan.pdf', 'status' => 'pending',  'tanggal' => '2026-11-23', 'tenor' => 3],
            ['id' => 'CIC-20', 'nim' => '22115961', 'nama' => 'Zahra Amalia',       'prodi' => 'S1 Manajemen Informatika', 'tagihan' => 4200000, 'skema' => '2x Angsuran', 'alasan' => 'Cicilan UKT semester ganjil',   'dokumen' => 'Slip_Penghasilan.pdf', 'status' => 'pending',  'tanggal' => '2026-11-23', 'tenor' => 2],
            ['id' => 'CIC-21', 'nim' => '23115972', 'nama' => 'Raka Pradana',       'prodi' => 'S1 Teknik Informatika',    'tagihan' => 4500000, 'skema' => '3x Angsuran', 'alasan' => 'Keperluan biaya KKN & UKT',     'dokumen' => 'Surat_KKN.pdf',        'status' => 'pending',  'tanggal' => '2026-11-22', 'tenor' => 3],
            ['id' => 'CIC-22', 'nim' => '24115983', 'nama' => 'Vina Oktaviani',     'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Penghasilan keluarga menurun',  'dokumen' => 'SKTM_Desa.pdf',        'status' => 'pending',  'tanggal' => '2026-11-22', 'tenor' => 2],
            ['id' => 'CIC-23', 'nim' => '22115990', 'nama' => 'Taufik Hidayat',     'prodi' => 'S1 Ilmu Komputer',         'tagihan' => 4900000, 'skema' => '3x Angsuran', 'alasan' => 'Menunggu pencairan BUMN',       'dokumen' => 'Surat_Beasiswa.pdf',   'status' => 'pending',  'tanggal' => '2026-11-21', 'tenor' => 3],
            ['id' => 'CIC-24', 'nim' => '23115998', 'nama' => 'Laila Kartika',      'prodi' => 'S1 Sistem Informasi',      'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Masalah ekonomi sementara',     'dokumen' => 'Surat_Wali.pdf',       'status' => 'pending',  'tanggal' => '2026-11-21', 'tenor' => 2],
            ['id' => 'CIC-25', 'nim' => '22115891', 'nama' => 'Galih Permana',      'prodi' => 'S1 Teknik Informatika',    'tagihan' => 4500000, 'skema' => '2x Angsuran', 'alasan' => 'Cicilan disetujui tahap 1',     'dokumen' => 'Dokumen.pdf',          'status' => 'approved', 'tanggal' => '2026-11-15', 'tenor' => 2],
        ];

        $pembayaran = [
            ['id' => 'PAY-01', 'nim' => '22115041', 'nama' => 'Andi Saputra',     'prodi' => 'S1 Sistem Informasi',      'nominal' => 3500000, 'metode' => 'Mandiri Transfer',         'bank' => 'Bank Mandiri',           'rekening' => '137-00-0981234-5', 'ref' => 'TRX-MDR-20261202-01', 'filename' => 'Bukti_TF_Mandiri.jpg', 'tanggal' => '2026-12-02 09:15', 'catatan' => 'Pelunasan sisa UKT Semester Ganjil', 'status' => 'pending'],
            ['id' => 'PAY-02', 'nim' => '23115201', 'nama' => 'Siti Nurhaliza',   'prodi' => 'S1 Manajemen Informatika', 'nominal' => 1800000, 'metode' => 'BNI Transfer',             'bank' => 'Bank BNI',               'rekening' => '024-8812-7761',     'ref' => 'TRX-BNI-20261202-02', 'filename' => 'Bukti_TF_BNI.pdf',     'tanggal' => '2026-12-02 10:02', 'catatan' => 'Pembayaran angsuran ke-2 UKT',      'status' => 'pending'],
            ['id' => 'PAY-03', 'nim' => '22115088', 'nama' => 'Bagas Kurniawan',  'prodi' => 'S1 Teknik Informatika',    'nominal' => 2800000, 'metode' => 'BRI Transfer',             'bank' => 'Bank BRI',               'rekening' => '0012-01-044512-50', 'ref' => 'TRX-BRI-20261202-03', 'filename' => 'BRI_TF_22115088.jpg',  'tanggal' => '2026-12-02 10:34', 'catatan' => 'Pembayaran UKT + Praktikum',        'status' => 'pending'],
            ['id' => 'PAY-04', 'nim' => '23115109', 'nama' => 'Putri Maharani',   'prodi' => 'S1 Sistem Informasi',      'nominal' => 3000000, 'metode' => 'BCA Transfer',             'bank' => 'Bank BCA',               'rekening' => '524-0912-881',      'ref' => 'TRX-BCA-20261202-04', 'filename' => 'BCA_TF_23115109.jpg',  'tanggal' => '2026-12-02 11:10', 'catatan' => 'Transfer via m-BCA',                'status' => 'pending'],
            ['id' => 'PAY-05', 'nim' => '24115015', 'nama' => 'Rizky Ramadhan',   'prodi' => 'S1 Ilmu Komputer',         'nominal' => 1600000, 'metode' => 'Mandiri Transfer',         'bank' => 'Bank Mandiri',           'rekening' => '137-00-5519201-2', 'ref' => 'TRX-MDR-20261201-05', 'filename' => 'Mandiri_24115015.jpg', 'tanggal' => '2026-12-01 16:40', 'catatan' => 'Cicilan tahap 1 mahasiswa baru',    'status' => 'pending'],
            ['id' => 'PAY-06', 'nim' => '22115307', 'nama' => 'Aulia Rahman',     'prodi' => 'S1 Sistem Informasi',      'nominal' => 2250000, 'metode' => 'BNI Transfer',             'bank' => 'Bank BNI',               'rekening' => '024-7731-9012',     'ref' => 'TRX-BNI-20261201-06', 'filename' => 'BNI_ATM_22115307.jpg', 'tanggal' => '2026-12-01 15:22', 'catatan' => 'Transfer ATM BNI',                  'status' => 'pending'],
            ['id' => 'PAY-07', 'nim' => '23115412', 'nama' => 'Fajar Nugroho',    'prodi' => 'S1 Teknik Informatika',    'nominal' => 1750000, 'metode' => 'BSI Transfer',             'bank' => 'Bank Syariah Indonesia', 'rekening' => '712-9012-441',      'ref' => 'TRX-BSI-20261201-07', 'filename' => 'BSI_TF_23115412.jpg',  'tanggal' => '2026-12-01 14:05', 'catatan' => 'Angsuran biaya SKS & Lab',         'status' => 'pending'],
            ['id' => 'PAY-08', 'nim' => '22115519', 'nama' => 'Clara Salsabila',  'prodi' => 'S1 Sistem Informasi',      'nominal' => 2500000, 'metode' => 'BCA Transfer',             'bank' => 'Bank BCA',               'rekening' => '524-1189-330',      'ref' => 'TRX-BCA-20261201-08', 'filename' => 'BCA_TF_22115519.jpg',  'tanggal' => '2026-12-01 13:18', 'catatan' => 'Pelunasan tunggakan KRS',           'status' => 'pending'],
            ['id' => 'PAY-09', 'nim' => '22115891', 'nama' => 'Galih Permana',    'prodi' => 'S1 Teknik Informatika',    'nominal' => 4500000, 'metode' => 'Mandiri Virtual Account',  'bank' => 'Bank Mandiri',           'rekening' => '88908-22115891',    'ref' => 'TRX-MDR-20261120-09', 'filename' => 'Bukti_VA_Galih.jpg',   'tanggal' => '2026-11-20 08:45', 'catatan' => 'Lunas UKT Semester Ganjil',         'status' => 'verified'],
            ['id' => 'PAY-10', 'nim' => '23115905', 'nama' => 'Intan Lestari',    'prodi' => 'S1 Sistem Informasi',      'nominal' => 4500000, 'metode' => 'BNI Virtual Account',      'bank' => 'Bank BNI',               'rekening' => '88100-23115905',    'ref' => 'TRX-BNI-20261118-10', 'filename' => 'Bukti_VA_Intan.jpg',   'tanggal' => '2026-11-18 11:30', 'catatan' => 'Lunas UKT Semester Ganjil',         'status' => 'verified'],
        ];

        $tariffs = [
            ['id' => 'TRF-01', 'kode' => 'UKT-REG',   'nama' => 'Uang Kuliah Tunggal (UKT) - Reguler',       'kategori' => 'Wajib Semester', 'nominal' => 4500000, 'satuan' => 'Per Semester', 'prodi' => 'S1 - Semua Prodi',    'aktif' => true],
            ['id' => 'TRF-02', 'kode' => 'UKT-KRY',   'nama' => 'Uang Kuliah Tunggal (UKT) - Kelas Karyawan','kategori' => 'Wajib Semester', 'nominal' => 5250000, 'satuan' => 'Per Semester', 'prodi' => 'S1 - Kelas Malam',    'aktif' => true],
            ['id' => 'TRF-03', 'kode' => 'BIAYA-SKS', 'nama' => 'Biaya SKS Teoritis (per SKS)',              'kategori' => 'Variabel SKS',   'nominal' => 150000,  'satuan' => 'Per SKS',      'prodi' => 'S1 - Semua Prodi',    'aktif' => true],
            ['id' => 'TRF-04', 'kode' => 'SKS-PRK',   'nama' => 'Biaya SKS Praktikum / Lab (per SKS)',       'kategori' => 'Variabel SKS',   'nominal' => 200000,  'satuan' => 'Per SKS',      'prodi' => 'S1 - TI & SI',        'aktif' => true],
            ['id' => 'TRF-05', 'kode' => 'IUR-MHS',   'nama' => 'Iuran Kemahasiswaan & Almamater',           'kategori' => 'Wajib Tahunan',  'nominal' => 350000,  'satuan' => 'Per Tahun',    'prodi' => 'S1 - Mahasiswa Baru', 'aktif' => true],
            ['id' => 'TRF-06', 'kode' => 'BIAYA-UTS', 'nama' => 'Biaya Ujian Tengah Semester (UTS)',         'kategori' => 'Wajib Semester', 'nominal' => 250000,  'satuan' => 'Per Semester', 'prodi' => 'S1 - Semua Prodi',    'aktif' => true],
            ['id' => 'TRF-07', 'kode' => 'BIAYA-UAS', 'nama' => 'Biaya Ujian Akhir Semester (UAS)',          'kategori' => 'Wajib Semester', 'nominal' => 250000,  'satuan' => 'Per Semester', 'prodi' => 'S1 - Semua Prodi',    'aktif' => true],
            ['id' => 'TRF-08', 'kode' => 'LAB-KOM',   'nama' => 'Biaya Praktikum Lab Terpadu',               'kategori' => 'Fasilitas',      'nominal' => 400000,  'satuan' => 'Per Semester', 'prodi' => 'S1 - Sistem Informasi','aktif' => true],
        ];

        $agendas = [
            ['id' => 'AGD-01', 'judul' => 'Seminar Nasional SI',                      'waktu' => 'Desember 2026', 'periode' => '15 Des - 30 Des 2026', 'tanggal' => '2026-12-18', 'biaya' => 250000,  'sasaran' => 'S1 - Semester 5 & 7',       'status' => 'Terjadwal',      'kategori' => 'Seminar Wajib'],
            ['id' => 'AGD-02', 'judul' => 'Biaya Praktikum Terpadu Semester Genap',   'waktu' => 'Februari 2027', 'periode' => '01 Feb - 20 Feb 2027', 'tanggal' => '2027-02-20', 'biaya' => 400000,  'sasaran' => 'S1 - Angkatan 2025 & 2026', 'status' => 'Terjadwal',      'kategori' => 'Praktikum'],
            ['id' => 'AGD-03', 'judul' => 'Biaya Pendaftaran Wisuda Periode I 2027',  'waktu' => 'Januari 2027',  'periode' => '10 Jan - 31 Jan 2027', 'tanggal' => '2027-02-25', 'biaya' => 1250000, 'sasaran' => 'S1 - Mahasiswa Akhir',      'status' => 'Dipublikasikan', 'kategori' => 'Wisuda'],
            ['id' => 'AGD-04', 'judul' => 'Ujian Kompetensi & Sertifikasi BNSP',      'waktu' => 'Januari 2027',  'periode' => '05 Jan - 20 Jan 2027', 'tanggal' => '2027-02-12', 'biaya' => 600000,  'sasaran' => 'S1 - Sistem Informasi',     'status' => 'Dipublikasikan', 'kategori' => 'Sertifikasi'],
            ['id' => 'AGD-05', 'judul' => 'Kuliah Kerja Nyata (KKN) Tematik 2027',    'waktu' => 'Februari 2027', 'periode' => '15 Jan - 10 Feb 2027', 'tanggal' => '2027-06-15', 'biaya' => 850000,  'sasaran' => 'S1 - Semester 6',           'status' => 'Terjadwal',      'kategori' => 'KKN / Lapangan'],
            ['id' => 'AGD-06', 'judul' => 'LDKM & Orientasi Kepemimpinan',            'waktu' => 'Januari 2027',  'periode' => '10 Jan - 25 Jan 2027', 'tanggal' => '2027-02-05', 'biaya' => 150000,  'sasaran' => 'S1 - Mahasiswa Baru',       'status' => 'Dipublikasikan', 'kategori' => 'Kegiatan Mhs'],
        ];

        $scholarships = [
            ['id' => 'POT-01', 'nama' => 'Beasiswa Prestasi 50%',       'persen' => 50,  'nims' => ['22115012', '23115023'], 'sk' => 'SK Rektor No. 244/2026', 'totalPotongan' => 4500000, 'semester' => $semesterLabel, 'tanggal' => '2026-09-10'],
            ['id' => 'POT-02', 'nama' => 'Beasiswa KIP-Kuliah 100%',    'persen' => 100, 'nims' => [],                     'sk' => 'SK Kemendikbud 2026',    'totalPotongan' => 0,       'semester' => $semesterLabel, 'tanggal' => '2026-09-05'],
            ['id' => 'POT-03', 'nama' => 'Beasiswa Afiliasi Yayasan 25%','persen'=> 25,  'nims' => [],                     'sk' => 'SK Yayasan No. 112/2026','totalPotongan' => 0,       'semester' => $semesterLabel, 'tanggal' => '2026-09-05'],
            ['id' => 'POT-04', 'nama' => 'Beasiswa Bantuan UKT 30%',    'persen' => 30,  'nims' => [],                     'sk' => 'SK Dekan No. 088/2026',  'totalPotongan' => 0,       'semester' => $semesterLabel, 'tanggal' => '2026-09-05'],
        ];

        $history = [
            ['id' => 'HIS-01', 'tanggal' => '2026-11-20 08:45', 'ref' => 'TRX-MDR-20261120-09', 'kategori' => 'Pembayaran', 'nim' => '22115891',          'nama' => 'Galih Permana', 'prodi' => 'S1 Teknik Informatika', 'deskripsi' => 'Verifikasi pembayaran Galih Permana',  'nominal' => 4500000, 'metode' => 'Mandiri Virtual Account', 'status' => 'Terverifikasi'],
            ['id' => 'HIS-02', 'tanggal' => '2026-11-18 11:30', 'ref' => 'TRX-BNI-20261118-10', 'kategori' => 'Pembayaran', 'nim' => '23115905',          'nama' => 'Intan Lestari', 'prodi' => 'S1 Sistem Informasi',   'deskripsi' => 'Verifikasi pembayaran Intan Lestari',  'nominal' => 4500000, 'metode' => 'BNI Virtual Account',     'status' => 'Terverifikasi'],
            ['id' => 'HIS-03', 'tanggal' => '2026-11-15 14:12', 'ref' => 'CIC-25',              'kategori' => 'Cicilan',    'nim' => '22115891',          'nama' => 'Galih Permana', 'prodi' => 'S1 Teknik Informatika', 'deskripsi' => 'Persetujuan cicilan 2x Galih Permana', 'nominal' => 4500000, 'metode' => '2x Angsuran',             'status' => 'Disetujui'],
            ['id' => 'HIS-04', 'tanggal' => '2026-09-10 09:00', 'ref' => 'POT-01',              'kategori' => 'Beasiswa',   'nim' => '22115012, 23115023','nama' => 'Nadia & Dimas', 'prodi' => 'TI / SI',               'deskripsi' => 'Beasiswa Prestasi 50% diterapkan',     'nominal' => 4500000, 'metode' => 'Potongan 50%',            'status' => 'Aktif'],
        ];

        $notifications = [
            ['id' => 'NTF-01', 'title' => '8 Bukti Transfer Baru',     'message' => 'Andi Saputra, Siti Nurhaliza, dan 6 mahasiswa lainnya mengunggah bukti transfer.', 'time' => '5 menit lalu',  'read' => false, 'route' => '/bendahara/konfirmasi-pembayaran'],
            ['id' => 'NTF-02', 'title' => '24 Ajuan Cicilan Pending',  'message' => 'Aditya Pratama (22115924) & Rani Wijaya (22115112) menunggu persetujuan cicilan.', 'time' => '18 menit lalu', 'read' => false, 'route' => '/bendahara/cicilan'],
            ['id' => 'NTF-03', 'title' => '18 KRS Mahasiswa Terkunci', 'message' => 'Sistem menandai 18 mahasiswa dengan tunggakan > Rp 1.000.000.',                  'time' => '1 jam lalu',    'read' => false, 'route' => '/bendahara/kunci-krs'],
        ];

        return [
            'semester' => $semesterLabel,
            'profile'  => [
                'name'            => 'Bendahara',
                'authName'        => 'Bendahara Keuangan SI-AKAD',
                'unit'            => 'Bagian Keuangan & Bendahara',
                'nip'             => '19880412201501',
                'email'           => 'bendahara@siakad.ac.id',
                'phone'           => '+62 812-3456-7890',
                'googleConnected' => true,
                'googleEmail'     => 'bendahara.siakad@gmail.com',
            ],
            'cohortBase' => [
                'baseTagihan'          => 4250000000 - $managedTagihan,
                'baseTerverifikasi'    => 3120500000 - $managedTerbayar,
                'initialTagihanTotal'  => 4250000000,
                'initialVerifiedTotal' => 3120500000,
                'initialVerifiedPct'   => 92,
                'krsLockThreshold'     => 1000000,
                'autoLockBeforeKrs'    => true,
            ],
            'cohortPricing' => [
                ['angkatan' => '2026', 'nominal' => 4500000],
                ['angkatan' => '2025', 'nominal' => 4250000],
                ['angkatan' => '2024', 'nominal' => 4000000],
            ],
            'cicilanPolicy' => [
                'maxTenor'      => 3,
                'minDp'         => 1500000,
                'dueDay'        => 10,
                'deadlineLabel' => 'Minggu ke-4 awal semester',
            ],
            'securityLogs' => [
                ['time' => '02 Des 2026, 08:15', 'desc' => 'Login via Google | Chrome - Jakarta, ID'],
                ['time' => '01 Des 2026, 14:10', 'desc' => 'Verifikasi Transaksi Manual | IP 192.168.1.42'],
                ['time' => '30 Nov 2026, 09:30', 'desc' => 'Update Besaran Biaya Semester | IP 192.168.1.42'],
            ],
            'tariffs'       => $tariffs,
            'agendas'       => $agendas,
            'scholarships'  => $scholarships,
            'students'      => $students,
            'cicilan'       => $cicilan,
            'pembayaran'    => $pembayaran,
            'history'       => $history,
            'notifications' => $notifications,
        ];
    }
}
