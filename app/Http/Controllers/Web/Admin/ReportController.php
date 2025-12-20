<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Submission;
use App\Models\User;
use App\Models\Batch;
use App\Models\Semester;
use App\Models\PublicProject;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Dashboard tổng quan báo cáo
     */
    public function index()
    {
        // Thống kê tổng quan
        $stats = [
            'total_projects' => Project::count(),
            'total_submissions' => Submission::count(),
            'total_students' => User::whereHas('roles', function($q) {
                $q->where('name', 'student');
            })->count(),
            'total_public_projects' => PublicProject::count(),
            
            // Theo trạng thái
            'projects_by_status' => Project::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status'),
            
            // Điểm trung bình
            'avg_grade' => Project::whereNotNull('final_grade')->avg('final_grade'),
            
            // Submissions trong tháng này
            'submissions_this_month' => Submission::whereMonth('submitted_at', now()->month)
                ->whereYear('submitted_at', now()->year)
                ->count(),
        ];
        
        return view('admin.reports.index', compact('stats'));
    }
    
    /**
     * Báo cáo nộp bài
     */
    public function submissions(Request $request)
    {
        try {
            \Log::info('ReportController@submissions called');
            $query = Submission::with(['project.student', 'project.batch.semester', 'milestone']);
            
            // Filter by batch
            if ($request->filled('batch_id')) {
                $query->whereHas('project', function($q) use ($request) {
                    $q->where('batch_id', $request->batch_id);
                });
            }
            
            // Filter by milestone
            if ($request->filled('milestone_id')) {
                $query->where('milestone_id', $request->milestone_id);
            }
            
            // Filter by date range
            if ($request->filled('date_from')) {
                $query->where('submitted_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->where('submitted_at', '<=', $request->date_to . ' 23:59:59');
            }
            
            // Filter by feedback status
            if ($request->filled('feedback_status')) {
                if ($request->feedback_status === 'has_feedback') {
                    $query->whereNotNull('feedback');
                } else {
                    $query->whereNull('feedback');
                }
            }
            
            $submissions = $query->orderBy('submitted_at', 'desc')->paginate(20);
            
            // Thống kê
            $countQuery = clone $query; // Clone before count to avoid issues? No, count resets query builder? No.
            // Simplified Stats
             $stats = [
                'total' => Submission::count(), // Test with simple count first
                'with_feedback' => Submission::whereNotNull('feedback')->count(),
                'without_feedback' => Submission::whereNull('feedback')->count(),
            ];
            
            $batches = Batch::with('semester')->orderBy('created_at', 'desc')->get();
            
            return view('admin.reports.submissions', compact('submissions', 'stats', 'batches'));
        } catch (\Exception $e) {
            \Log::error('Error in ReportController@submissions: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return response('Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine(), 500);
        }
    }
    
    /**
     * Báo cáo điểm số
     */
    public function grades(Request $request)
    {
        try {
            $query = Project::with(['student', 'batch.semester', 'supervisor1'])
                ->whereNotNull('final_grade');
            
            // Filter by batch
            if ($request->filled('batch_id')) {
                $query->where('batch_id', $request->batch_id);
            }
            
            // Filter by grade range
            if ($request->filled('grade_from')) {
                $query->where('final_grade', '>=', $request->grade_from);
            }
            if ($request->filled('grade_to')) {
                $query->where('final_grade', '<=', $request->grade_to);
            }
            
            // Filter by classification
            if ($request->filled('classification')) {
                switch ($request->classification) {
                    case 'excellent': // Xuất sắc
                        $query->where('final_grade', '>=', 9.0);
                        break;
                    case 'good': // Giỏi
                        $query->whereBetween('final_grade', [8.0, 8.9]);
                        break;
                    case 'fair': // Khá
                        $query->whereBetween('final_grade', [7.0, 7.9]);
                        break;
                    case 'average': // Trung bình
                        $query->whereBetween('final_grade', [5.5, 6.9]);
                        break;
                    case 'weak': // Yếu
                        $query->where('final_grade', '<', 5.5);
                        break;
                }
            }
            
            $projects = $query->orderBy('final_grade', 'desc')->paginate(20);
            
            // Thống kê phân loại
            $classifications = [
                'excellent' => Project::whereNotNull('final_grade')->where('final_grade', '>=', 9.0)->count(),
                'good' => Project::whereNotNull('final_grade')->whereBetween('final_grade', [8.0, 8.9])->count(),
                'fair' => Project::whereNotNull('final_grade')->whereBetween('final_grade', [7.0, 7.9])->count(),
                'average' => Project::whereNotNull('final_grade')->whereBetween('final_grade', [5.5, 6.9])->count(),
                'weak' => Project::whereNotNull('final_grade')->where('final_grade', '<', 5.5)->count(),
            ];
            
            // Simplified Stats for safety
            $stats = [
                'total' => Project::whereNotNull('final_grade')->count(),
                'avg_grade' => Project::whereNotNull('final_grade')->avg('final_grade'),
                'max_grade' => Project::whereNotNull('final_grade')->max('final_grade'),
                'min_grade' => Project::whereNotNull('final_grade')->min('final_grade'),
                'classifications' => $classifications,
            ];
            
            $batches = Batch::with('semester')->orderBy('created_at', 'desc')->get();
            
            return view('admin.reports.grades', compact('projects', 'stats', 'batches'));
        } catch (\Exception $e) {
            \Log::error('Error in ReportController@grades: ' . $e->getMessage());
            return response('Error: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Báo cáo sinh viên
     */
    public function students(Request $request)
    {
        try {
            $query = User::whereHas('roles', function($q) {
                    $q->where('name', 'student');
                })
                ->with(['projects.batch.semester']);
            
            // Filter by status
            if ($request->filled('status')) {
                if ($request->status === 'has_project') {
                    $query->has('projects');
                } else {
                    $query->doesntHave('projects');
                }
            }
            
            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('username', 'LIKE', "%{$search}%")
                      ->orWhere('display_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }
            
            $students = $query->orderBy('username')->paginate(20);
            
            // Thống kê (Simplified for safety)
            $stats = [
                'total' => User::whereHas('roles', function($q) { $q->where('name', 'student'); })->count(),
                'with_project' => User::whereHas('roles', function($q) { $q->where('name', 'student'); })->has('projects')->count(),
                'without_project' => User::whereHas('roles', function($q) { $q->where('name', 'student'); })->doesntHave('projects')->count(),
            ];
            
            return view('admin.reports.students', compact('students', 'stats'));
        } catch (\Exception $e) {
            \Log::error('Error in ReportController@students: ' . $e->getMessage());
            return response('Error: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Báo cáo thư viện công khai
     */
    public function publicLibrary(Request $request)
    {
        try {
            $query = PublicProject::with(['project.student', 'project.batch.semester']);
            
            // Filter by year
            if ($request->filled('year')) {
                $query->where('year', $request->year);
            }
            
            // Filter by grade
            if ($request->filled('grade_from')) {
                $query->where('final_grade', '>=', $request->grade_from);
            }
            
            // Sort
            $sortBy = $request->get('sort_by', 'added_at');
            $sortDir = $request->get('sort_dir', 'desc');
            $query->orderBy($sortBy, $sortDir);
            
            $projects = $query->paginate(20);
            
            // Thống kê (Simplified)
            $stats = [
                'total' => PublicProject::count(),
                'total_downloads' => PublicProject::sum('downloads_count'),
                'total_views' => PublicProject::sum('views_count'),
                'avg_grade' => PublicProject::avg('final_grade'),
                'by_year' => PublicProject::select('year', DB::raw('count(*) as count'))
                    ->groupBy('year')
                    ->orderBy('year', 'desc')
                    ->pluck('count', 'year'),
            ];
            
            return view('admin.reports.public-library', compact('projects', 'stats'));
        } catch (\Exception $e) {
            \Log::error('Error in ReportController@publicLibrary: ' . $e->getMessage());
            return response('Error: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Export báo cáo ra Excel/CSV
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'submissions');
        
        // TODO: Implement Excel export using Laravel Excel package
        // For now, return CSV
        
        return back()->with('info', 'Tính năng export đang được phát triển.');
    }
}
