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
        Schema::table('submissions', function (Blueprint $table) {
            // Check if column doesn't exist
            if (!Schema::hasColumn('submissions', 'original_file_name')) {
                $table->string('original_file_name')->nullable()->after('file_path')
                      ->comment('Tên file gốc do user upload, để hiển thị user-friendly');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn('original_file_name');
        });
    }
};
