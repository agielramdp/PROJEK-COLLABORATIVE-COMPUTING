<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('advisor_reports')) {
            Schema::create('advisor_reports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lecturer_id');
                $table->unsignedBigInteger('academic_year_id')->nullable();
                $table->string('title', 200);
                $table->string('academic_year_label', 60)->nullable();
                $table->string('angkatan', 20)->nullable();
                $table->integer('evaluated_count')->default(0);
                $table->longText('notes')->nullable();
                $table->enum('status', ['Draf', 'Terkirim'])->default('Draf');
                $table->dateTime('submitted_at')->nullable();
                $table->timestamps();

                $table->foreign('lecturer_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('advisor_preferences')) {
            Schema::create('advisor_preferences', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lecturer_id')->unique();
                $table->integer('student_quota')->default(24);
                $table->string('advising_room', 150)->nullable();
                $table->boolean('online_consultation')->default(true);
                $table->boolean('krs_submission_notif')->default(true);
                $table->boolean('allow_student_message')->default(true);
                $table->boolean('monthly_email_report')->default(false);
                $table->string('avatar_path')->nullable();
                $table->timestamps();

                $table->foreign('lecturer_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('advisor_preferences');
        Schema::dropIfExists('advisor_reports');
    }
};
