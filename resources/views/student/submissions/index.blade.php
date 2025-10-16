@extends('layouts.student_dashboard')

@section('page-title', 'Quản lý Nộp bài - Sinh viên')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-file-earmark-arrow-up me-3"></i>QUẢN LÝ NỘP BÀI
    </h1>
    <p class="lead text-muted">Nộp bài và theo dõi tiến độ đồ án tốt nghiệp</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Stats Cards - FIX LABELS -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-file-earmark-text text-primary fs-1"></i>
                <h4 class="mt-2">{{ $stats['total_submissions'] }}</h4>
                <small class="text-muted">Tổng bài đã nộp</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-clock text-warning fs-1"></i>
                <h4 class="mt-2">{{ $stats['no_feedback'] }}</h4>
                <small class="text-muted">Chờ phản hồi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-check-circle text-success fs-1"></i>
                <h4 class="mt-2">{{ $stats['with_feedback'] }}</h4>
                <small class="text-muted">Đã có phản hồi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-star text-info fs-1"></i>
                <h4 class="mt-2">{{ $stats['project_grade'] ? number_format($stats['project_grade'], 1) : '--' }}</h4>
                <small class="text-muted">Điểm đồ án</small>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tabs - FIX: MÀU CHỮ TRẮNG -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link {{ !$submissionType ? 'active' : '' }} text-dark" 
                   href="{{ route('student.submissions.index') }}">
                    Tất cả bài nộp
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $submissionType === 'proposal' ? 'active' : '' }} text-dark" 
                   href="{{ route('student.submissions.index', ['type' => 'proposal']) }}">
                    Đề cương
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $submissionType === 'progress' ? 'active' : '' }} text-dark" 
                   href="{{ route('student.submissions.index', ['type' => 'progress']) }}">
                    Báo cáo tiến độ
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $submissionType === 'final' ? 'active' : '' }} text-dark" 
                   href="{{ route('student.submissions.index', ['type' => 'final']) }}">
                    Đồ án cuối cùng
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Available Milestones for New Submissions -->
@if($availableMilestones->count() > 0)
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-plus-circle me-2"></i>Nộp bài mới
        </h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($availableMilestones as $milestone)
                <div class="col-md-4">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h6 class="card-title">{{ $milestone->name }}</h6>
                            <p class="card-text small">{{ $milestone->description }}</p>
                            <p class="small text-muted">
                                Hạn nộp: {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y') }}
                            </p>
                            <a href="{{ route('student.submissions.create', $milestone->id) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-upload me-1"></i>Nộp bài
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Submissions List -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Danh sách bài đã nộp
            @if($submissionType)
                - {{ ucfirst($submissionType) }}
            @endif
        </h5>
    </div>
    <div class="card-body">
        @if($submissions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tiêu đề bài nộp</th>
                            <th>Milestone</th>
                            <th>Ngày nộp</th>
                            <th>Trạng thái</th>
                            <th>Điểm</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $submission)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $submission->title ?? 'Bài nộp ' . $submission->milestone->name }}</div>
                                    @if($submission->description)
                                        <small class="text-muted">{{ Str::limit($submission->description, 50) }}</small>
                                    @endif
                                    <br><small class="text-info">
                                        <i class="bi bi-file-earmark me-1"></i>
                                        File: {{ $submission->original_file_name ?? basename($submission->file_path) }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $submission->milestone->name }}</span>
                                </td>
                                <td>
                                    {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                    <br><small class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    @if($submission->feedback)
                                        <span class="badge bg-success">Đã có phản hồi</span>
                                    @else
                                        <span class="badge bg-warning">Chờ phản hồi</span>
                                    @endif
                                </td>
                                <td>
                                    @if($project->final_grade !== null)
                                        <span class="fw-bold text-primary">{{ $project->final_grade }}/10</span>
                                        <br><small class="text-muted">Điểm đồ án</small>
                                    @else
                                        <span class="text-muted">Chưa chấm điểm</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('student.submissions.show', $submission->id) }}" 
                                           class="btn btn-outline-primary btn-sm" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('student.submissions.download', $submission->id) }}" 
                                           class="btn btn-outline-success btn-sm" 
                                           title="Tải file: {{ $submission->original_file_name ?? $submission->file_name }}">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        @if($submission->grade === null && now()->lte($submission->milestone->end_date))
                                            <form method="POST" action="{{ route('student.submissions.destroy', $submission->id) }}" 
                                                  style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                        title="Xóa bài nộp"
                                                        onclick="return confirm('Bạn có chắc muốn xóa bài nộp này?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-x text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Chưa có bài nộp nào</h5>
                <p class="text-muted">
                    @if($availableMilestones->count() > 0)
                        Hãy nộp bài cho các milestone đang mở ở trên
                    @else
                        Hiện tại không có milestone nào mở để nộp bài
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

@endsection
