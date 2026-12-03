<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['lecturers', 'students'] as $table) {
            if (Schema::hasTable($table)) {
                $col = DB::select("SHOW COLUMNS FROM `$table` WHERE Field = 'id'");
                if (!empty($col) && !str_contains(strtolower($col[0]->Extra ?? ''), 'auto_increment')) {
                    $hasPrimary = !empty(DB::select("SHOW INDEX FROM `$table` WHERE Key_name = 'PRIMARY'"));
                    if (!$hasPrimary) {
                        DB::statement("ALTER TABLE `$table` ADD PRIMARY KEY (`id`)");
                    }
                    DB::statement("ALTER TABLE `$table` MODIFY COLUMN `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT");
                }
            }
        }

        if (Schema::hasTable('advisor_reports') && Schema::hasTable('users')) {
            $userIdCol = DB::select("SHOW COLUMNS FROM `users` WHERE Field = 'id'");
            $userIdIsBigint = !empty($userIdCol) && str_contains(strtolower($userIdCol[0]->Type ?? ''), 'bigint');

            if (!$userIdIsBigint) {
                $col = DB::select("SHOW COLUMNS FROM `advisor_reports` WHERE Field = 'lecturer_id'");
                if (!empty($col) && str_contains(strtolower($col[0]->Type ?? ''), 'bigint')) {
                    DB::statement("ALTER TABLE `advisor_reports` MODIFY COLUMN `lecturer_id` INT(10) UNSIGNED NOT NULL");
                }
            }
        }
    }

    public function down(): void
    {
        //
    }
};
