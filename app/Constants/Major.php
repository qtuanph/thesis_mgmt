<?php

namespace App\Constants;

class Major
{
    // Unique List of Majors (For Dropdowns)
    public const ALL = [
        'Công nghệ Thông tin',
        'Kỹ thuật Phần mềm',
        'Hệ thống Thông tin',
        'An ninh Mạng',
        'Trí tuệ Nhân tạo và Khoa học Dữ liệu',
    ];

    public const ABBREVIATIONS = [
        'Công nghệ Thông tin' => 'CNTT',
        'Kỹ thuật Phần mềm' => 'KTPM',
        'Hệ thống Thông tin' => 'HTTT',
        'An ninh Mạng' => 'ANM',
        'Trí tuệ Nhân tạo và Khoa học Dữ liệu' => 'DS & AI',
    ];

    /**
     * Get all full major names (unique).
     */
    public static function getNames(): array
    {
        return self::ALL;
    }

    /**
     * Get abbreviation for a major name.
     */
    public static function getAbbreviation(?string $name): string
    {
        if (! $name) {
            return '';
        }

        return self::ABBREVIATIONS[$name] ?? $name;
    }
}
