<?php

namespace App\Constants;

/**
 * Thang điểm theo quy định của trường
 * A (8.5-10): Giỏi
 * B (7.0-8.4): Khá  
 * C (5.5-6.9): Trung bình
 * D (4.0-5.4): Trung bình yếu
 * F (<4.0): Kém
 */
class GradeScale
{
    // Ngưỡng điểm
    public const GRADE_A_MIN = 8.5;
    public const GRADE_B_MIN = 7.0;
    public const GRADE_C_MIN = 5.5;
    public const GRADE_D_MIN = 4.0;

    // Màu hiển thị
    public const COLORS = [
        'A' => 'success',
        'B' => 'info',
        'C' => 'primary',
        'D' => 'warning',
        'F' => 'danger',
        'none' => 'secondary',
    ];

    // Mô tả xếp loại
    public const DESCRIPTIONS = [
        'A' => 'Giỏi',
        'B' => 'Khá',
        'C' => 'Trung bình',
        'D' => 'Trung bình yếu',
        'F' => 'Kém',
        'none' => 'Chưa chấm điểm',
    ];

    /**
     * Lấy điểm chữ từ điểm số
     */
    public static function getLetter(?float $grade): string
    {
        if ($grade === null) {
            return '-';
        }
        if ($grade >= self::GRADE_A_MIN) {
            return 'A';
        }
        if ($grade >= self::GRADE_B_MIN) {
            return 'B';
        }
        if ($grade >= self::GRADE_C_MIN) {
            return 'C';
        }
        if ($grade >= self::GRADE_D_MIN) {
            return 'D';
        }
        return 'F';
    }

    /**
     * Lấy màu từ điểm số
     */
    public static function getColor(?float $grade): string
    {
        if ($grade === null) {
            return self::COLORS['none'];
        }
        $letter = self::getLetter($grade);
        return self::COLORS[$letter] ?? self::COLORS['none'];
    }

    /**
     * Lấy mô tả xếp loại từ điểm số
     */
    public static function getDescription(?float $grade): string
    {
        if ($grade === null) {
            return self::DESCRIPTIONS['none'];
        }
        $letter = self::getLetter($grade);
        return self::DESCRIPTIONS[$letter] ?? self::DESCRIPTIONS['none'];
    }
}
