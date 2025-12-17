<?php

namespace App\Imports;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Row;

class StudentImport implements OnEachRow, WithHeadingRow
{
    public function headingRow(): int
    {
        return 4;
    }

    public function onRow(Row $row)
    {
        $data = $row->toArray();
        // $data keys are slugified headers: msv, ho_va_ten, lop, du_chua_du_dk, khoa, ...

        // 1. Filter: Check condition "Đủ/Chưa đủ đk"
        // The slug might vary, usually 'duchua_du_dk' or similar.
        // Let's check common possibilities or just dump headers if it fails.
        // Assuming 'duchua_du_dk' based on "Đủ/Chưa đủ đk".
        $condition = $data['duchua_du_dk'] ?? ($data['duchua_du_dieu_kien'] ?? '');

        // If empty or contains "Chưa", skip
        if (empty($condition) || str_contains(mb_strtolower($condition), 'chưa')) {
            return;
        }

        // 2. Ensure MSV exists
        if (empty($data['msv'])) {
            return;
        }

        $msv = trim($data['msv']);

        // 3. Create/Update User
        $user = User::firstOrCreate(
            ['username' => $msv],
            [
                'email' => $msv.'@e.tlu.edu.vn', // Format: msv@e.tlu.edu.vn
                'password' => Hash::make($msv.'cntt'),
                'display_name' => $data['ho_va_ten'] ?? $msv,
                'active' => true,
            ]
        );

        // 4. Update additional info & Map Major
        if (isset($data['lop'])) {
            $user->class = trim($data['lop']);
            // Try to detect major from class code (e.g. 63CNTT -> Công nghệ Thông tin)
            $detectedMajor = $this->parseMajorFromClass($user->class);
            if ($detectedMajor) {
                $user->major = $detectedMajor;
            }
        }

        // Fallback: if 'khoa' column exists and major was not detected
        if (empty($user->major) && isset($data['khoa'])) {
            $majorCode = $data['khoa'];
            $user->major = $this->parseMajorFromClass($majorCode) ?? 'Công nghệ Thông tin';
        }
        
        // Final fallback
        if (empty($user->major)) {
             $user->major = 'Công nghệ Thông tin';
        }

        $user->save();

        // 5. Assign Role
        $studentRole = Role::where('name', 'student')->first();
        if ($studentRole && ! $user->roles()->where('name', 'student')->exists()) {
            $user->roles()->attach($studentRole);
        }
    }

    private function parseMajorFromClass($classString)
    {
        $classString = strtoupper($classString);
        
        // Internal mapping for Import logic only
        $map = [
            'CNTT' => 'Công nghệ Thông tin',
            'KTPM' => 'Kỹ thuật Phần mềm',
            'HTTT' => 'Hệ thống Thông tin',
            'ANM'  => 'An ninh Mạng',
            'TTNT' => 'Trí tuệ Nhân tạo và Khoa học Dữ liệu',
            // Legacy Values
            'PM'   => 'Kỹ thuật Phần mềm',
            'TH'   => 'Công nghệ Thông tin',
            'HT'   => 'Hệ thống Thông tin',
        ];

        foreach ($map as $code => $name) {
            if (str_contains($classString, $code)) {
                return $name;
            }
        }

        return null;
    }
}
