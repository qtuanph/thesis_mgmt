<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AllocationExport implements FromCollection, ShouldAutoSize, WithCustomStartCell, WithEvents, WithHeadings, WithMapping, WithStyles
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

    // Move table start to Row 3 (Headers will be on Row 3, Data on Row 4)
    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        // Row 3: Table Headers
        return [
            'STT',
            'Khóa',
            'MSV',
            'Họ',
            'Tên',
            'Lớp',
            'Ngành',
            'GVHD 1',
            'Email GVHD 1',
            'GVHD 2',
            'Email GVHD 2',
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
        $project = $student->projects;

        $gvhd1 = '';
        $emailGvhd1 = '';
        $gvhd2 = '';
        $emailGvhd2 = '';

        if ($project) {
            if ($project->supervisor1) {
                $gvhd1 = $project->supervisor1->display_name;
                $emailGvhd1 = $project->supervisor1->email;
            }
            if ($project->supervisor2) {
                $gvhd2 = $project->supervisor2->display_name;
                $emailGvhd2 = $project->supervisor2->email;
            }
        }

        // Extract Khoa (Cohort)
        $khoa = '';
        if ($student->class) {
            preg_match('/\d+/', $student->class, $matches);
            $khoa = $matches[0] ?? '';
        }

        // Get Major Name
        $majorMap = \App\Models\User::MAJORS;
        $majorName = $majorMap[$student->major] ?? $student->major;

        return [
            $this->count,
            // Removed 'Khoa' (CNTT) column
            $khoa,
            $student->username, // MSV
            $lastName,
            $firstName,
            $student->class,
            $majorName,
            $gvhd1,
            $emailGvhd1,
            $gvhd2,
            $emailGvhd2,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            3 => [ // Header Row
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
            // Apply borders to all data rows and ensure normal font
            'A4:K'.($this->count + 3) => [ // Reduced to K (11 columns)
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'font' => ['bold' => false], // Force normal font
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;

                // Row 1: Main Title
                $sheet->mergeCells('A1:K1'); // Reduced to K
                $sheet->setCellValue('A1', 'DANH SÁCH SINH VIÊN THỰC HIỆN HỌC PHẦN TỐT NGHIỆP, '.$this->batchCode);
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Row 2: Major Title
                $sheet->mergeCells('A2:K2'); // Reduced to K

                if ($this->major === 'all') {
                    $titleText = 'DANH SÁCH: TOÀN KHOA';
                } else {
                    $titleText = 'NGÀNH: '.mb_strtoupper($this->major, 'UTF-8');
                }

                $sheet->setCellValue('A2', $titleText);
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Set Column Widths
                $sheet->getColumnDimension('A')->setWidth(5);  // STT
                $sheet->getColumnDimension('B')->setWidth(8);  // Khóa (was C)
                $sheet->getColumnDimension('C')->setWidth(14); // MSV (was D)
                $sheet->getColumnDimension('D')->setWidth(20); // Họ (was E)
                $sheet->getColumnDimension('E')->setWidth(10); // Tên (was F)
                $sheet->getColumnDimension('F')->setWidth(10); // Lớp (was G)
                $sheet->getColumnDimension('G')->setWidth(30); // Ngành (was H)
                $sheet->getColumnDimension('H')->setWidth(25); // GVHD 1
                $sheet->getColumnDimension('I')->setWidth(25); // Email 1
                $sheet->getColumnDimension('J')->setWidth(25); // GVHD 2
                $sheet->getColumnDimension('K')->setWidth(25); // Email 2

                // Wrap text for header
                $sheet->getStyle('A3:K3')->getAlignment()->setWrapText(true);
            },
        ];
    }
}
