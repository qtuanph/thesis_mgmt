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
        Schema::table('users', function (Blueprint $table) {
            // Thêm cột major (ngành) - cho cả sinh viên và giảng viên
            $table->string('major', 100)->nullable()->after('department');

            // Thêm cột class (lớp quản lý) - chỉ cho sinh viên
            $table->string('class', 50)->nullable()->after('major');

            // Thêm index để tìm kiếm nhanh
            $table->index('major');
            $table->index('class');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['major']);
            $table->dropIndex(['class']);
            $table->dropColumn(['major', 'class']);
        });
    }
};
