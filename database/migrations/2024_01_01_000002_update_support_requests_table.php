<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('support_requests', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('support_requests', 'student_feedback')) {
                $table->text('student_feedback')->nullable();
            }
            
            if (!Schema::hasColumn('support_requests', 'satisfaction_rating')) {
                $table->tinyInteger('satisfaction_rating')->nullable();
            }
            
            if (!Schema::hasColumn('support_requests', 'last_activity_at')) {
                $table->timestamp('last_activity_at')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('support_requests', function (Blueprint $table) {
            $table->dropColumn(['student_feedback', 'satisfaction_rating', 'last_activity_at']);
        });
    }
};
