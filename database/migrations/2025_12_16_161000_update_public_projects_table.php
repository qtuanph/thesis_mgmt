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
        Schema::table('public_projects', function (Blueprint $table) {
            $table->string('major', 100)->nullable()->after('department');
            $table->string('student_class', 50)->nullable()->after('major');
        });

        // Migrate existing data: Copy department to major
        // Note: public_projects might have different department values than users, but we try best effort
        DB::table('public_projects')->update([
            'major' => DB::raw('department'),
        ]);

        Schema::table('public_projects', function (Blueprint $table) {
            $table->dropColumn('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('public_projects', function (Blueprint $table) {
            $table->string('department', 100)->nullable()->after('supervisor2_name');
        });

        DB::table('public_projects')->update([
            'department' => DB::raw('major'),
        ]);

        Schema::table('public_projects', function (Blueprint $table) {
            $table->dropColumn(['major', 'student_class']);
        });
    }
};
