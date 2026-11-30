<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom category pada tabel announcements jika belum ada
        if (Schema::hasTable('announcements') && !Schema::hasColumn('announcements', 'category')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->string('category', 50)->default('Akademik')->after('title');
            });
        }

        // 2. Tabel krs_khs untuk pengelolaan KRS & KHS mahasiswa
        if (!Schema::hasTable('krs_khs')) {
            Schema::create('krs_khs', function (Blueprint $table) {
                $table->id();
                $table->enum('type', ['KRS', 'KHS'])->default('KRS');
                $table->unsignedBigInteger('student_id')->nullable();
                $table->string('nim', 30);
                $table->string('nama', 150);
                $table->string('prodi', 100)->default('Teknik Informatika');
                $table->string('semester', 30)->default('Semester 1');
                $table->integer('sks')->default(20);
                $table->string('ipk', 30)->nullable()->default('3.50 / 3.50');
                $table->string('status', 50)->default('Menunggu'); // Disetujui, Menunggu, Draf, Diterbitkan
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 3. Seed data awal KRS & KHS
        $this->seedKrsKhsData();
    }

    protected function seedKrsKhsData(): void
    {
        if (DB::table('krs_khs')->count() === 0) {
            $records = [
                // Data KRS
                [
                    'type'     => 'KRS',
                    'nim'      => '2201010142',
                    'nama'     => 'Agiel Ramadhan Pratama',
                    'prodi'    => 'Teknik Informatika',
                    'semester' => 'Semester 5',
                    'sks'      => 24,
                    'ipk'      => null,
                    'status'   => 'Disetujui',
                ],
                [
                    'type'     => 'KRS',
                    'nim'      => '2201010048',
                    'nama'     => 'Rian Hidayat',
                    'prodi'    => 'Teknik Informatika',
                    'semester' => 'Semester 5',
                    'sks'      => 21,
                    'ipk'      => null,
                    'status'   => 'Menunggu',
                ],
                [
                    'type'     => 'KRS',
                    'nim'      => '2201010099',
                    'nama'     => 'Nadia Putri',
                    'prodi'    => 'Sistem Informasi',
                    'semester' => 'Semester 3',
                    'sks'      => 20,
                    'ipk'      => null,
                    'status'   => 'Draf',
                ],
                // Data KHS
                [
                    'type'     => 'KHS',
                    'nim'      => '2201010142',
                    'nama'     => 'Agiel Ramadhan Pratama',
                    'prodi'    => 'Teknik Informatika',
                    'semester' => 'Semester 4',
                    'sks'      => 22,
                    'ipk'      => '3.82 / 3.75',
                    'status'   => 'Diterbitkan',
                ],
                [
                    'type'     => 'KHS',
                    'nim'      => '2201010048',
                    'nama'     => 'Rian Hidayat',
                    'prodi'    => 'Teknik Informatika',
                    'semester' => 'Semester 4',
                    'sks'      => 20,
                    'ipk'      => '3.45 / 3.40',
                    'status'   => 'Menunggu',
                ],
            ];

            foreach ($records as $r) {
                DB::table('krs_khs')->insert(array_merge($r, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krs_khs');
        if (Schema::hasTable('announcements') && Schema::hasColumn('announcements', 'category')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
