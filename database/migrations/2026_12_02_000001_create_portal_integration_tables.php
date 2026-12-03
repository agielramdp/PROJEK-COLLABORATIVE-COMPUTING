<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('portal_states')) {
            Schema::create('portal_states', function (Blueprint $table) {
                $table->id();
                $table->string('portal_key', 100)->unique();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->longText('state_json');
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('student_enrollments')) {
            Schema::create('student_enrollments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->unsignedBigInteger('course_class_id')->nullable();
                $table->unsignedBigInteger('academic_year_id')->nullable();
                $table->string('semester_label', 60)->default('Ganjil 2026/2027');
                $table->string('kode_mk', 30);
                $table->string('nama_mk', 150);
                $table->integer('sks')->default(3);
                $table->string('kelas', 30)->default('Kelas A');
                $table->string('dosen_name', 150)->nullable();
                $table->string('hari', 20)->nullable();
                $table->string('jam_mulai', 10)->nullable();
                $table->string('jam_selesai', 10)->nullable();
                $table->string('ruangan', 80)->nullable();
                $table->string('schedule_type', 20)->default('teori');
                $table->string('krs_status', 30)->default('Disetujui');
                $table->decimal('nilai_angka', 4, 2)->nullable();
                $table->string('nilai_huruf', 5)->nullable();
                $table->decimal('keaktifan_score', 5, 2)->nullable();
                $table->decimal('tugas_score', 5, 2)->nullable();
                $table->decimal('uts_score', 5, 2)->nullable();
                $table->decimal('uas_score', 5, 2)->nullable();
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('course_class_id')->references('id')->on('course_classes')->onDelete('set null');
                $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('student_attendances')) {
            Schema::create('student_attendances', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->unsignedBigInteger('course_class_id')->nullable();
                $table->string('semester_label', 60)->default('Ganjil 2026/2027');
                $table->string('nama_mk', 150);
                $table->integer('meeting_number')->default(1);
                $table->date('date');
                $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa'])->default('Hadir');
                $table->string('note', 255)->nullable();
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('course_class_id')->references('id')->on('course_classes')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('student_leave_requests')) {
            Schema::create('student_leave_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->unsignedBigInteger('enrollment_id')->nullable();
                $table->string('course_name', 150);
                $table->date('tanggal');
                $table->enum('jenis', ['Izin', 'Sakit'])->default('Izin');
                $table->text('keterangan')->nullable();
                $table->string('bukti_path', 255)->nullable();
                $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('enrollment_id')->references('id')->on('student_enrollments')->onDelete('set null');
                $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('student_invoices')) {
            Schema::create('student_invoices', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->string('invoice_no', 50)->unique();
                $table->string('title', 150);
                $table->string('semester', 60)->default('Ganjil 2026/2027');
                $table->date('due_date')->nullable();
                $table->bigInteger('original_amount')->default(0);
                $table->bigInteger('discount_amount')->default(0);
                $table->bigInteger('penalty_amount')->default(0);
                $table->bigInteger('paid_amount')->default(0);
                $table->bigInteger('total_amount')->default(0);
                $table->string('status', 50)->default('Belum Lunas');
                $table->boolean('krs_locked')->default(false);
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('student_payments')) {
            Schema::create('student_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->unsignedBigInteger('invoice_id')->nullable();
                $table->string('payment_no', 60)->unique();
                $table->bigInteger('amount')->default(0);
                $table->string('method', 100)->default('Transfer Bank');
                $table->string('bank', 100)->nullable();
                $table->string('reference_code', 100)->nullable();
                $table->string('description', 255)->nullable();
                $table->dateTime('paid_at')->nullable();
                $table->string('status', 30)->default('verified');
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('invoice_id')->references('id')->on('student_invoices')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('student_preferences')) {
            Schema::create('student_preferences', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id')->unique();
                $table->string('phone', 30)->nullable();
                $table->boolean('notif_email')->default(true);
                $table->boolean('notif_pengumuman')->default(true);
                $table->boolean('notif_jadwal')->default(true);
                $table->string('tema', 20)->default('terang');
                $table->string('ukuran_teks', 20)->default('sedang');
                $table->boolean('verifikasi_login')->default(false);
                $table->bigInteger('saldo')->default(5000000);
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('student_tasks')) {
            Schema::create('student_tasks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->string('jenis', 50)->default('Tugas');
                $table->string('nama_mk', 150);
                $table->string('title', 200);
                $table->string('deadline', 80);
                $table->boolean('is_submitted')->default(false);
                $table->timestamps();

                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_tasks');
        Schema::dropIfExists('student_preferences');
        Schema::dropIfExists('student_payments');
        Schema::dropIfExists('student_invoices');
        Schema::dropIfExists('student_leave_requests');
        Schema::dropIfExists('student_attendances');
        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('portal_states');
    }
};
