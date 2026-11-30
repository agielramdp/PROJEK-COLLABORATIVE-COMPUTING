<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaDashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard Mahasiswa
     */
    public function index()
    {
        return view('mahasiswa.dashboard');
    }

    /**
     * Tampilkan halaman KRS Mahasiswa
     */
    public function krs()
    {
        return view('mahasiswa.krs.index');
    }

    /**
     * Tampilkan halaman Jadwal Kuliah Mahasiswa
     */
    public function jadwalKuliah()
    {
        return view('mahasiswa.jadwal-kuliah.index');
    }

    /**
     * Tampilkan halaman Nilai Mahasiswa
     */
    public function nilai()
    {
        return view('mahasiswa.nilai.index');
    }

    /**
     * Tampilkan halaman Kartu Hasil Studi (KHS) Mahasiswa
     */
    public function khs()
    {
        return view('mahasiswa.khs.index');
    }

    /**
     * Tampilkan halaman Data Akademik Mahasiswa
     */
    public function dataAkademik()
    {
        return view('mahasiswa.data-akademik.index');
    }

    /**
     * Tampilkan halaman Keuangan Mahasiswa
     */
    public function keuangan()
    {
        return view('mahasiswa.keuangan.index');
    }

    /**
     * Tampilkan halaman Presensi & Perizinan Mahasiswa
     */
    public function presensi()
    {
        return view('mahasiswa.presensi.index');
    }

    /**
     * Tampilkan halaman Pengaturan Mahasiswa
     */
    public function pengaturan()
    {
        return view('mahasiswa.pengaturan.index');
    }
}
