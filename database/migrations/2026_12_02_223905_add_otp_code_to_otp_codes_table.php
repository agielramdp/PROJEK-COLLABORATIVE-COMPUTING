<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('otp_codes') && ! Schema::hasColumn('otp_codes', 'otp_code')) {
            Schema::table('otp_codes', function (Blueprint $table) {
                $table->string('otp_code', 10)->after('user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('otp_codes') && Schema::hasColumn('otp_codes', 'otp_code')) {
            Schema::table('otp_codes', function (Blueprint $table) {
                $table->dropColumn('otp_code');
            });
        }
    }
};
