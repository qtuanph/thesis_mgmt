<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PublicProject;
use Illuminate\Support\Facades\Storage;

class SearchController extends Controller
{
    /**
     * Hiển thị danh sách đồ án công khai
     */
    public function topics(Request $request)
    {
        $query = PublicProject::query();
        
        // Search by title, description, student name, supervisor
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('student_name', 'LIKE', "%{$search}%")
                  ->orWhere('supervisor1_name', 'LIKE', "%{$search}%")
                  ->orWhere('supervisor2_name', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by year
        if ($request->year) {
            $query->where('year', $request->year);
        }
        
        // Filter by grade
        if ($request->min_grade) {
            $query->where('final_grade', '>=', $request->min_grade);
        }
        
        // Filter by department
        if ($request->department) {
            $query->where('department', $request->department);
        }
        
        // Sort
        switch ($request->get('sort', 'newest')) {
            case 'oldest':
                $query->orderBy('added_at', 'asc');
                break;
            case 'grade_high':
                $query->orderBy('final_grade', 'desc');
                break;
            case 'grade_low':
                $query->orderBy('final_grade', 'asc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('added_at', 'desc');
                break;
        }
        
        $projects = $query->paginate(12);
        
        // Filter options
        $years = PublicProject::distinct('year')->orderBy('year', 'desc')->pluck('year');
        $departments = PublicProject::distinct('department')->whereNotNull('department')->orderBy('department')->pluck('department');
        
        return view('student.search.topics', compact('projects', 'years', 'departments'));
    }

    /**
     * Hiển thị chi tiết đồ án công khai
     */
    public function topicDetail($id)
    {
        $project = PublicProject::findOrFail($id);
        
        // Tăng view count
        $project->increment('views_count');
        
        // Lấy các đồ án liên quan (cùng supervisor hoặc cùng năm)
        $relatedProjects = PublicProject::where('id', '!=', $id)
                                      ->where(function($q) use ($project) {
                                          $q->where('supervisor1_name', $project->supervisor1_name)
                                            ->orWhere('year', $project->year);
                                      })
                                      ->limit(4)
                                      ->get();
        
        return view('student.search.topic-detail', compact('project', 'relatedProjects'));
    }

    /**
     * Download file đồ án (nếu có)
     */
    public function downloadTopic($id)
    {
        $project = PublicProject::findOrFail($id);
        
        if (!$project->file_path || !Storage::disk('local')->exists($project->file_path)) {
            return back()->withErrors(['error' => 'File không tồn tại hoặc đã bị xóa.']);
        }
        
        // Tăng download count
        $project->increment('downloads_count');
        
        $fileName = "{$project->student_name}_{$project->title}.zip";
        
    $fullPath = Storage::disk('local')->path($project->file_path);
    return response()->download($fullPath, $fileName);
    }
}
