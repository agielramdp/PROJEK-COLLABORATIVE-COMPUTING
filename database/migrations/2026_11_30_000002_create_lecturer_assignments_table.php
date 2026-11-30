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
        if (!Schema::hasTable('lecturer_assignments')) {
            Schema::create('lecturer_assignments', function (Blueprint $table) {
                $table->id();
                $table->string('nidn', 50);
                $table->string('dosen', 150);
                $table->string('matkul', 150);
                $table->string('kelas', 50);
                $table->integer('sks')->default(3);
                $table->string('semester', 50)->default('Ganjil 2024/2025');
                $table->unsignedBigInteger('lecturer_id')->nullable();
                $table->timestamps();

                $table->foreign('lecturer_id')->references('id')->on('users')->onDelete('set null');
            });

            $this->seedInitialAssignments();
        }
    }

    protected function seedInitialAssignments(): void
    {
        $assignments = [
            [
                'nidn' => '0412038701',
                'dosen' => 'Dr. Ir. Ahmad Yani, M.T.',
                'matkul' => 'Pemrograman Web',
                'kelas' => 'TI-A',
                'sks' => 3,
                'semester' => 'Ganjil 2024/2025',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '0415088202',
                'dosen' => 'Siti Nurhaliza, M.Kom.',
                'matkul' => 'Basis Data Lanjut',
                'kelas' => 'TI-B',
                'sks' => 3,
                'semester' => 'Ganjil 2024/2025',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '0422117903',
                'dosen' => 'Bambang Sudarsono, M.Cs.',
                'matkul' => 'Kecerdasan Buatan',
                'kelas' => 'IF-3A',
                'sks' => 3,
                'semester' => 'Ganjil 2024/2025',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '0408018504',
                'dosen' => 'Dewi Lestari, M.T.',
                'matkul' => 'Jaringan Komputer',
                'kelas' => 'SI-2A',
                'sks' => 3,
                'semester' => 'Ganjil 2024/2025',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '0430048805',
                'dosen' => 'Eko Prasetyo, M.Kom.',
                'matkul' => 'Algoritma dan Pemrograman',
                'kelas' => 'TI-1A',
                'sks' => 4,
                'semester' => 'Ganjil 2024/2025',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('lecturer_assignments')->insert($assignments);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecturer_assignments');
    }
};
