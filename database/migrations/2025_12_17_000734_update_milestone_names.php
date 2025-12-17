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
        $map = [
            'Chọn đợt làm đồ án' => 'Đăng ký nguyện vọng làm đồ án',
            'Phân công Giảng viên hướng dẫn' => 'Phân công giảng viên hướng dẫn',
            'Nộp đề cương' => 'Nộp đề cương',
            'Nộp báo cáo tiến độ' => 'Nộp đồ án',
            'Nộp đồ án cuối cùng' => 'Phản biện',
            'Cập nhật điểm từ hội đồng' => 'Bảo vệ đồ án',
        ];

        foreach ($map as $old => $new) {
            \App\Models\Milestone::where('name', $old)->update(['name' => $new]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert logic if needed, but simple reversal might be ambiguous
        $map = [
            'Đăng ký nguyện vọng làm đồ án' => 'Chọn đợt làm đồ án',
            'Phân công giảng viên hướng dẫn' => 'Phân công Giảng viên hướng dẫn',
            'Nộp đồ án' => 'Nộp báo cáo tiến độ',
            'Phản biện' => 'Nộp đồ án cuối cùng',
            'Bảo vệ đồ án' => 'Cập nhật điểm từ hội đồng',
        ];

        foreach ($map as $new => $old) {
            \App\Models\Milestone::where('name', $new)->update(['name' => $old]);
        }
    }
};
