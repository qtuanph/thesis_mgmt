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
        // Bước 1: Migrate dữ liệu từ department sang major và class
        $users = DB::table('users')->get();
        
        foreach ($users as $user) {
            if (!$user->department) {
                continue;
            }
            
            $department = $user->department;
            $major = null;
            $class = null;
            
            // Parse department string
            // Format 1: "63CNTT.NB - Công nghệ thông tin" (Sinh viên)
            // Format 2: "K67 - CNTT" (Sinh viên)
            // Format 3: "Khoa Công nghệ thông tin" (Giảng viên)
            // Format 4: "Bộ môn XXX" (Giảng viên)
            
            if (strpos($department, ' - ') !== false) {
                // Có dấu " - " => format sinh viên
                $parts = explode(' - ', $department, 2);
                $class = trim($parts[0]);
                $major = trim($parts[1]);
                
                // Chuẩn hóa major
                $major = str_replace('Ngành ', '', $major);
            } else {
                // Không có " - " => giảng viên
                // Extract major từ department
                if (strpos($department, 'Khoa ') === 0) {
                    $major = str_replace('Khoa ', '', $department);
                } elseif (strpos($department, 'Bộ môn ') === 0) {
                    // Bộ môn => lấy tên bộ môn làm major
                    $major = str_replace('Bộ môn ', '', $department);
                } else {
                    // Trường hợp khác, lấy nguyên department làm major
                    $major = $department;
                }
            }
            
            // Update user
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'major' => $major,
                    'class' => $class,
                ]);
        }
        
        // Bước 2: Xóa cột department
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Thêm lại cột department
        Schema::table('users', function (Blueprint $table) {
            $table->string('department', 100)->nullable()->after('phone');
        });
        
        // Restore dữ liệu từ major và class về department
        $users = DB::table('users')->get();
        
        foreach ($users as $user) {
            $department = null;
            
            if ($user->class && $user->major) {
                // Sinh viên: "Class - Major"
                $department = $user->class . ' - ' . $user->major;
            } elseif ($user->major) {
                // Giảng viên: "Khoa Major"
                $department = 'Khoa ' . $user->major;
            }
            
            if ($department) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['department' => $department]);
            }
        }
    }
};
