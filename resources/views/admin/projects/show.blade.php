@extends('layouts.admin_dashboard')

@section('page-title', 'Chi tiết Dự án - Admin')
@section('nav-projects', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-folder-open me-3"></i>{{ $project->title }}
    </h1>
    <p class="lead text-muted">Mã dự án: <code>{{ $project->code }}</code></p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Project Details -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>Thông tin dự án
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <strong>Sinh viên:</strong> {{ $project->student->display_name ?? $project->student->username }}
                        <br><small class="text-muted">MSSV: {{ $project->student->username }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Trạng thái:</strong> 
                        <span class="badge bg-{{ $project->status_color }}">{{ $project->status_display }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Đợt đồ án:</strong> {{ $project->batch->name }}
                        <br><small class="text-muted">{{ $project->batch->semester->name }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Công khai:</strong> 
                        <span class="badge bg-{{ $project->is_public ? 'info' : 'secondary' }}">
                            {{ $project->is_public ? 'Public' : 'Private' }}
                        </span>
                    </div>
                </div>
                
                <div class="mt-3">
                    <strong>Mô tả:</strong>
                    <p class="text-muted mt-2">{{ $project->description }}</p>
                </div>
                
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <strong>GVHD chính:</strong> {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                    </div>
                    @if($project->supervisor2)
                        <div class="col-md-6">
                            <strong>GVHD phụ:</strong> {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Submissions -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-file-earmark-arrow-up me-2"></i>Bài nộp ({{ $project->submissions->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                @if($project->submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Milestone</th>
                                    <th>Thời gian nộp</th>
                                    <th>File</th>
                                    <th>Điểm</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($project->submissions as $submission)
                                    <tr>
                                        <td>
                                            <strong>{{ $submission->milestone->name }}</strong>
                                            <br><small class="text-muted">{{ $submission->milestone->description }}</small>
                                        </td>
                                        <td>
                                            {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                            <br><small class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <i class="bi bi-file-earmark me-1"></i>{{ basename($submission->file_path) }}
                                        </td>
                                        <td>
                                            @if($submission->grade !== null)
                                                <span class="badge bg-info">{{ number_format($submission->grade, 1) }}/10</span>
                                            @else
                                                <span class="text-muted">Chưa chấm</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.submissions.download', $submission->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-file-x text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">Chưa có bài nộp nào</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Stats & Actions -->
    <div class="col-lg-4">
        <!-- Grade Card -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-award me-2"></i>Điểm số
                </h6>
            </div>
            <div class="card-body text-center">
                @if($project->final_grade !== null)
                    <div class="display-4 fw-bold text-{{ $project->grade_color }} mb-2">
                        {{ $project->grade_letter }}
                    </div>
                    <div class="h4 mb-2">{{ number_format($project->final_grade, 2) }}/10</div>
                    <div class="small text-muted">{{ $project->grade_description }}</div>
                @else
                    <div class="display-4 text-muted mb-2">
                        <i class="bi bi-dash-circle"></i>
                    </div>
                    <div class="h6 text-muted">Chưa chấm điểm</div>
                @endif
                
                @if($project->canBeGraded())
                    <form method="POST" action="{{ route('admin.projects.update-grade', $project->id) }}" class="mt-3">
                        @csrf
                        @method('PUT')
                        <div class="input-group mb-2">
                            <input type="number" name="final_grade" class="form-control" 
                                   min="0" max="10" step="0.01" placeholder="0.00"
                                   value="{{ $project->final_grade }}">
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-bar-chart me-2"></i>Thống kê
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Bài nộp:</span>
                    <strong>{{ $projectStats['total_submissions'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tiến độ:</span>
                    <strong>{{ $projectStats['completion_rate'] }}%</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Điểm TB:</span>
                    <strong>{{ $projectStats['average_grade'] ? number_format($projectStats['average_grade'], 1) : 'N/A' }}</strong>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-gear me-2"></i>Thao tác
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                    </a>
                    
                    @if($project->canMoveToPublic())
                        <form method="POST" action="{{ route('admin.projects.move-to-public', $project->id) }}" 
                              onsubmit="return confirm('Chuyển dự án này sang thư viện công khai?')">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-globe me-1"></i>Chuyển sang Public
                            </button>
                        </form>
                    @endif
                    
                    @if(!$project->canBeGraded())
                        <form method="POST" action="{{ route('admin.projects.send-warning', $project->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-exclamation-triangle me-1"></i>Gửi cảnh báo
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection