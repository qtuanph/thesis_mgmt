<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AllocationExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithStyles
{
    protected $students;

    protected $major;

    protected $batchCode;

    protected $count = 0;

    public function __construct($students, $major, $batchCode)
    {
        $this->students = $students;
        $this->major = $major;  // Tên chuyên ngành (VD: CÔNG NGHỆ THÔNG TIN)
        $this->batchCode = $batchCode;
    }

    public function collection()
    {
        return $this->students;
    }

    public function headings(): array
    {
        // Row 3: Table Headers
        return [
            'STT',
            'Khoa',
            'Khóa',
            'MSV',
            'Họ',
            'Tên',
            'Lớp',
            'GVHD',
            'Email GVHD',
        ];
    }

    public function map($student): array
    {
        $this->count++;

        // Split Name
        $fullName = trim($student->display_name ?? '');
        $parts = explode(' ', $fullName);
        $firstName = array_pop($parts);
        $lastName = implode(' ', $parts);

        // Get Project info
        $project = $student->projects; // Already eager loaded
        $gvhd = '';
        $emailGvhd = '';

        if ($project) {
            $supervisors = [];
            $emails = [];

            if ($project->supervisor1) {
                $supervisors[] = $project->supervisor1->display_name;
                $emails[] = $project->supervisor1->email;
            }
            if ($project->supervisor2) {
                $supervisors[] = $project->supervisor2->display_name;
                $emails[] = $project->supervisor2->email;
            }

            $gvhd = implode("\n", $supervisors);
            $emailGvhd = implode("\n", $emails);
        }

        // Extract Khoa (Cohort) from Class or MSV (Heuristic)
        // Adjust logic based on actual data. Assuming Class has cohort info (e.g., 59TH2 => 59)
        $khoa = '';
        if ($student->class) {
            preg_match('/\d+/', $student->class, $matches);
            $khoa = $matches[0] ?? '';
        }

        return [
            $this->count,
            'CNTT', // Hardcode Khoa CNTT per request
            $khoa,
            $student->username, // MSV
            $lastName,
            $firstName,
            $student->class,
            $gvhd,
            $emailGvhd,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            3 => [ // Header Row
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            // Apply borders to all data rows
            'A3:I'.($this->count + 3) => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;

                // 1. Insert Top Headers (Merged)
                $sheet->insertNewRowBefore(1, 2);

                // Row 1: Main Title
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'DANH SÁCH SINH VIÊN THỰC HIỆN HỌC PHẦN TỐT NGHIỆP, '.$this->batchCode);
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Row 2: Major Title
                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2', 'NGÀNH '.mb_strtoupper($this->major, 'UTF-8'));
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Center Align STT and other short columns
                $sheet->getStyle('A4:A'.($this->count + 3))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // STT
                $sheet->getStyle('C4:C'.($this->count + 3))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Khoa

                // Wrap text for GVHD column just in case
                $sheet->getStyle('H4:I'.($this->count + 3))->getAlignment()->setWrapText(true);
            },
        ];
    }
}
