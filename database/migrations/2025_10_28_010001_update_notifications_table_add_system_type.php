<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Sửa ENUM type column để thêm 'system' và 'danger'
        DB::statement("ALTER TABLE `notifications` MODIFY COLUMN `type` ENUM('info', 'success', 'warning', 'error', 'danger', 'system') NOT NULL DEFAULT 'info'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback về ENUM cũ
        DB::statement("ALTER TABLE `notifications` MODIFY COLUMN `type` ENUM('info', 'success', 'warning', 'error') NOT NULL DEFAULT 'info'");
    }
};
