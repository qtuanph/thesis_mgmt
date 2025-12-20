<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PublicProject;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    /**
     * Public library for guests
     */
    public function library(Request $request)
    {
        $query = PublicProject::query();
        
        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('student_name', 'LIKE', "%{$search}%")
                  ->orWhere('supervisor1_name', 'LIKE', "%{$search}%");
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
        
        // Sort
        switch ($request->get('sort', 'newest')) {
            case 'grade_high':
                $query->orderBy('final_grade', 'desc');
                break;
            case 'popular':
                $query->orderBy('downloads_count', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('added_at', 'desc');
                break;
        }
        
        $projects = $query->paginate(12);
        
        // Statistics
        $stats = [
            'total' => PublicProject::count(),
            'excellent' => PublicProject::where('final_grade', '>=', 8.5)->count(),  // Giỏi >= 8.5
            'this_year' => PublicProject::where('year', date('Y'))->count(),
            'downloads' => PublicProject::sum('downloads_count')
        ];
        
        // Filter options
        $years = PublicProject::distinct('year')->orderBy('year', 'desc')->pluck('year');
        
        return view('guest.library', compact('projects', 'stats', 'years'));
    }

    /**
     * Project detail for guests
     */
    public function projectDetail($id)
    {
        $project = PublicProject::findOrFail($id);
        
        // Increment view count
        $project->increment('views_count');
        
        // Related projects - FIX: SỬA QUERY ĐỂ TRÁNH NULL
        $relatedProjects = PublicProject::where('id', '!=', $id)
                                      ->where(function($q) use ($project) {
                                          $q->where('supervisor1_name', $project->supervisor1_name)
                                            ->orWhere('year', $project->year);
                                      })
                                      ->whereNotNull('supervisor1_name') // FIX: BỎ NHỮNG RECORD THIẾU DATA
                                      ->whereNotNull('year')
                                      ->limit(4)
                                      ->get();
        
        return view('guest.project-detail', compact('project', 'relatedProjects'));
    }

    /**
     * Download a public project's file (thesis document)
     */
    public function downloadProject($id)
    {
        $project = PublicProject::findOrFail($id);
        
        if (!$project->file_path || !Storage::disk('local')->exists($project->file_path)) {
            return back()->with('error', '❌ File không tồn tại!');
        }
        
        // Increment download count
        $project->increment('downloads_count');
        
        // Lấy đường dẫn thực
        $fullPath = Storage::disk('local')->path($project->file_path);
        
        // Lấy tên file gốc hoặc tạo tên thân thiện
        $originalFileName = basename($project->file_path);
        $extension = pathinfo($originalFileName, PATHINFO_EXTENSION);
        $fileName = str_replace(['/', '\\', ':'], '_', $project->student_name) . "_{$project->year}.{$extension}";
        
        return response()->download($fullPath, $fileName);
    }

    /**
     * Contact page
     */
    public function contact()
    {
        return view('guest.contact');
    }

    /**
     * Submit contact form
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string',
            'message' => 'required|string|max:1000'
        ]);

        // TODO: Send email or save to database
        // For now, just return success
        
        return back()->with('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
    }
}
