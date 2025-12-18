<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Semester, Batch};
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\View\View;

class SemesterController extends Controller
{
    /**
     * Display a listing of semesters
     */
    public function index()
    {
        $semesters = Semester::with('batches')
                            ->orderBy('start_date', 'asc') // CŨ TRƯỚC, MỚI SAU
                            ->paginate(15);
        
        return view('admin.semesters.index', compact('semesters'));
    }

    /**
     * Show the form for creating a new semester
     */
    public function create()
    {
        return view('admin.semesters.create');
    }

    /**
     * Store a newly created semester
     */
    public function store(Request $request)
    {
        $request->validate([
            'semester' => 'required|in:HK1,HK2,HK3',
            'academic_year' => [
                'required',
                'string',
                'regex:/^\d{4}-\d{4}$/',
                function ($attribute, $value, $fail) {
                    $years = explode('-', $value);
                    if (count($years) != 2) {
                        $fail('Năm học phải có định dạng yyyy-yyyy');
                        return;
                    }
                    $startYear = (int)$years[0];
                    $endYear = (int)$years[1];
                    if ($endYear != $startYear + 1) {
                        $fail('Năm kết thúc phải lớn hơn năm bắt đầu đúng 1 năm');
                        return;
                    }
                    if ($startYear < 2020 || $startYear > 2050) {
                        $fail('Năm học phải trong khoảng 2020-2050');
                    }
                }
            ],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ], [
            'academic_year.regex' => 'Năm học phải có định dạng yyyy-yyyy (ví dụ: 2025-2026)',
            'semester.required' => 'Vui lòng chọn học kỳ',
            'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu',
        ]);

        // Tự động tạo code và name
        $code = $request->semester . '_' . str_replace('-', '_', $request->academic_year);
        $name = $this->generateSemesterName($request->semester, $request->academic_year);

        // Kiểm tra trùng lặp
        $existingSemester = Semester::where('code', $code)->first();
        if ($existingSemester) {
            return back()->withInput()->withErrors([
                'semester' => 'Học kỳ này đã tồn tại trong hệ thống: ' . $existingSemester->name
            ]);
        }

        Semester::create([
            'code' => $code,
            'name' => $name,
            'semester' => $request->semester,
            'academic_year' => $request->academic_year,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.semesters.index')
                        ->with('success', 'Tạo học kỳ mới thành công: ' . $name);
    }

    /**
     * Display the specified semester
     */
    public function show(Semester $semester)
    {
        $semester->load(['batches.milestones']);
        return view('admin.semesters.show', compact('semester'));
    }

    /**
     * Show the form for editing the specified semester
     */
    public function edit(Semester $semester)
    {
        return view('admin.semesters.edit', compact('semester'));
    }

    /**
     * Update the specified semester
     */
    public function update(Request $request, Semester $semester)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        // Chỉ cho phép cập nhật dates, name được tự động tạo
        $semester->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.semesters.index')
                        ->with('success', 'Cập nhật học kỳ thành công!');
    }

    /**
     * Remove the specified semester (CASCADE DELETE)
     */
    public function destroy(Semester $semester)
    {
        // Check if any batch has registered students
        $totalStudents = 0;
        $totalProjects = 0;
        
        foreach ($semester->batches as $batch) {
            $studentCount = $batch->studentBatches()->count();
            $projectCount = $batch->projects()->count();
            $totalStudents += $studentCount;
            $totalProjects += $projectCount;
        }
        
        // Prevent deletion if there are registered students or projects
        if ($totalStudents > 0 || $totalProjects > 0) {
            return back()->withErrors([
                'error' => "Không thể xóa học kỳ này vì đã có {$totalStudents} sinh viên đăng ký và {$totalProjects} đồ án. Vui lòng xóa dữ liệu liên quan trước."
            ]);
        }
        
        $batchCount = $semester->batches()->count();
        
        // Cascade delete: Delete all related data
        foreach ($semester->batches as $batch) {
            // Delete milestones first
            $batch->milestones()->delete();
            
            // Delete batch
            $batch->delete();
        }
        
        // Delete semester
        $semester->delete();

        $message = $batchCount > 0 
            ? "Xóa học kỳ thành công! Đã xóa {$batchCount} đợt đồ án và tất cả dữ liệu liên quan."
            : 'Xóa học kỳ thành công!';

        return redirect()->route('admin.semesters.index')->with('success', $message);
    }

    /**
     * Check if semester exists - AJAX endpoint
     */
    public function checkExists(Request $request)
    {
        $semester = $request->get('semester');
        $academicYear = $request->get('academic_year');

        if (!$semester || !$academicYear) {
            return response()->json([
                'exists' => false,
                'message' => 'Thiếu tham số.'
            ]);
        }

        $code = $semester . '_' . str_replace('-', '_', $academicYear);
        $existing = Semester::where('code', $code)->first();

        if ($existing) {
            return response()->json([
                'exists' => true,
                'message' => "Học kỳ này đã tồn tại: {$existing->name}",
                'semester' => $existing
            ]);
        }

        return response()->json([
            'exists' => false,
            'message' => 'Học kỳ chưa tồn tại, có thể tạo mới.'
        ]);
    }

    /**
     * Generate semester name automatically
     */
    private function generateSemesterName($semester, $academicYear)
    {
        $semesterNames = [
            'HK1' => 'Học kỳ 1',
            'HK2' => 'Học kỳ 2', 
            'HK3' => 'Học kỳ 3 (Hè)'
        ];

        return $semesterNames[$semester] . ' - Năm học ' . $academicYear;
    }
}
