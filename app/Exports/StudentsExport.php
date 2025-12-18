<?php

namespace App\Exports;

use App\Models\StudentBatch;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $batchId;

    public function __construct($batchId)
    {
        $this->batchId = $batchId;
    }

    public function collection()
    {
        return StudentBatch::with(['student'])
            ->where('batch_id', $this->batchId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'MSSV',
            'Họ tên',
            'Email',
            'Ngành',
            'Lớp',
            'Ngày đăng ký',
        ];
    }

    public function map($studentBatch): array
    {
        return [
            $studentBatch->student->username ?? 'N/A',
            $studentBatch->student->display_name ?? 'N/A',
            $studentBatch->student->email ?? 'N/A',
            $studentBatch->student->major ?? 'N/A',
            $studentBatch->student->class ?? 'N/A',
            $studentBatch->created_at ? $studentBatch->created_at->format('d/m/Y H:i') : 'N/A',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
