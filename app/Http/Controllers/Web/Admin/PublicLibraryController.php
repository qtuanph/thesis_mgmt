<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PublicProject;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PublicLibraryController extends Controller
{
    /**
     * Display a listing of public projects
     */
    public function index(Request $request)
    {
        $query = PublicProject::with('project.student');
        
        // Search by title, student name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Filter by year
        if ($request->has('year') && $request->year) {
            $query->where('year', 'like', "%{$request->year}%");
        }
        
        // Filter by grade range
        if ($request->has('min_grade') && $request->min_grade) {
            $query->where('final_grade', '>=', $request->min_grade);
        }
        
        // Sort
        $sortBy = $request->get('sort_by', 'added_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $publicProjects = $query->paginate(15);
        $years = PublicProject::distinct()->pluck('year')->sort()->values();
        
        return view('admin.public-library.index', compact('publicProjects', 'years'));
    }

    /**
     * Display the specified public project
     */
    public function show($id)
    {
        $publicProject = PublicProject::with('project.student', 'project.supervisor1', 'project.supervisor2')
                                      ->findOrFail($id);
        
        return view('admin.public-library.show', compact('publicProject'));
    }

    /**
     * Show the form for editing the specified public project
     */
    public function edit($id)
    {
        $publicProject = PublicProject::findOrFail($id);
        
        return view('admin.public-library.edit', compact('publicProject'));
    }

    /**
     * Update the specified public project in storage
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'description' => 'nullable|string',
            'student_name' => 'required|string|max:255',
            'supervisor1_name' => 'nullable|string|max:255',
            'supervisor2_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:100',
            'year' => 'nullable|string|max:50',
            'final_grade' => 'nullable|numeric|min:0|max:10',
        ]);

        $publicProject = PublicProject::findOrFail($id);
        $publicProject->update($validated);

        return redirect()->route('admin.public-library.show', $id)
                        ->with('success', '✅ Cập nhật thông tin dự án công khai thành công!');
    }

    /**
     * Remove the specified public project from storage
     */
    public function destroy($id)
    {
        try {
            $publicProject = PublicProject::findOrFail($id);
            
            // Xóa file ZIP nếu tồn tại
            if ($publicProject->file_path && Storage::disk('local')->exists($publicProject->file_path)) {
                Storage::disk('local')->delete($publicProject->file_path);
                Log::info("Deleted ZIP file: {$publicProject->file_path}");
            }
            
            // Cập nhật lại status của project gốc nếu cần (chuyển về graded thay vì completed)
            if ($publicProject->project) {
                $publicProject->project->update(['status' => 'graded']);
                Log::info("Updated project {$publicProject->project_id} status to graded");
            }
            
            $publicProject->delete();
            
            return redirect()->route('admin.public-library.index')
                            ->with('success', '✅ Đã xóa dự án khỏi thư viện công khai và xóa file ZIP!');
                            
        } catch (\Exception $e) {
            Log::error("Error deleting public project {$id}: " . $e->getMessage());
            return back()->with('error', '❌ Lỗi khi xóa: ' . $e->getMessage());
        }
    }

    /**
     * Download the ZIP file of a public project
     */
    public function download($id)
    {
        $publicProject = PublicProject::findOrFail($id);
        
        // File ZIP lưu ở storage/app/public/projects/, dùng disk 'public' hoặc check trực tiếp
        $fullPath = storage_path('app/' . $publicProject->file_path);
        
        if (!$publicProject->file_path || !file_exists($fullPath)) {
            Log::error("Public project file not found", [
                'id' => $id,
                'file_path' => $publicProject->file_path,
                'full_path' => $fullPath
            ]);
            return back()->with('error', '❌ File không tồn tại!');
        }
        
        // Tăng download count
        $publicProject->increment('downloads_count');
        
        $fileName = basename($publicProject->file_path);
        
        return response()->download($fullPath, $fileName);
    }
}
