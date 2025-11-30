@extends('layouts.student_layout')

@section('page-title', 'Quản lý Nộp bài - Sinh viên')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1><i class="bi bi-file-earmark-arrow-up me-2"></i>Quản lý nộp bài</h1>
    <p class="text-muted mb-0">Nộp bài và theo dõi tiến độ đồ án tốt nghiệp</p>
    <hr>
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

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card text-center h-100">
            <div class="icon-2rem text-primary mb-1"><i class="bi bi-file-earmark-text"></i></div>
            <div class="stat-value">{{ $stats['total_submissions'] }}</div>
            <div class="stat-label">Tổng bài đã nộp</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center h-100">
            <div class="icon-2rem text-warning mb-1"><i class="bi bi-clock"></i></div>
            <div class="stat-value">{{ $stats['no_feedback'] }}</div>
            <div class="stat-label">Chờ phản hồi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center h-100">
            <div class="icon-2rem text-success mb-1"><i class="bi bi-check-circle"></i></div>
            <div class="stat-value">{{ $stats['with_feedback'] }}</div>
            <div class="stat-label">Đã có phản hồi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center h-100">
            <div class="icon-2rem text-info mb-1"><i class="bi bi-star"></i></div>
            <div class="stat-value">{{ $stats['project_grade'] ? number_format($stats['project_grade'], 1) : '--' }}</div>
            <div class="stat-label">Điểm đồ án</div>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="card-clean mb-4">
    <div class="card-body p-3">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link {{ !$submissionType ? 'active' : '' }}" 
                   href="{{ route('student.submissions.index') }}">
                    Tất cả bài nộp
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $submissionType === 'proposal' ? 'active' : '' }}" 
                   href="{{ route('student.submissions.index', ['type' => 'proposal']) }}">
                    Đề cương
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $submissionType === 'progress' ? 'active' : '' }}" 
                   href="{{ route('student.submissions.index', ['type' => 'progress']) }}">
                    Báo cáo tiến độ
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $submissionType === 'final' ? 'active' : '' }}" 
                   href="{{ route('student.submissions.index', ['type' => 'final']) }}">
                    Đồ án cuối cùng
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Available Milestones for New Submissions -->
@if($availableMilestones->count() > 0)
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <i class="bi bi-plus-circle me-2"></i>Nộp bài mới
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($availableMilestones as $milestone)
                @php
                    $today = \Carbon\Carbon::today();
                    $startDate = \Carbon\Carbon::parse($milestone->start_date);
                    $endDate = \Carbon\Carbon::parse($milestone->end_date);

                    if ($today->gt($endDate)) {
                        $status = 'completed';
                    } elseif ($today->gte($startDate) && $today->lte($endDate)) {
                        $status = 'current';
                    } else {
                        $status = 'pending';
                    }

                    $totalDays = max(1, $startDate->diffInDays($endDate) + 1);
                    if ($status === 'completed') {
                        $percent = 100;
                    } elseif ($status === 'current') {
                        $elapsedDays = $startDate->diffInDays($today) + 1; // tính cả ngày hiện tại
                        $percent = min(100, round(100 * $elapsedDays / $totalDays));
                    } else {
                        $percent = 0;
                    }

                    $alreadySubmitted = $project && $project->hasSubmissionFor($milestone->name);
                @endphp
                <div class="col-md-4">
                    <div class="card-clean h-100">
                        <div class="card-body text-center">
                            <h6 class="mb-1">{{ $milestone->name }}</h6>
                            <p class="small text-muted text-prewrap">{{ $milestone->description }}</p>
                            <p class="small text-muted mb-1">
                                <i class="bi bi-calendar me-1"></i>{{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}
                            </p>

                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar {{ $status === 'completed' ? 'bg-success' : ($status === 'current' ? 'bg-primary' : 'bg-secondary') }}" role="progressbar" style="width: {{ $percent }}%" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="text-muted small mt-1">Thời gian đã trôi qua: {{ $percent }}%</div>

                            <div class="mt-3">
                                @if($alreadySubmitted)
                                    <span class="badge badge-simple bg-success"><i class="bi bi-check2-circle me-1"></i>Đã nộp</span>
                                @else
                                    <a href="{{ route('student.submissions.create', $milestone->id) }}" 
                                       class="btn btn-primary-clean btn-sm">
                                        <i class="bi bi-upload me-1"></i> Nộp bài
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Submissions List -->
<div class="card-clean">
    <div class="card-header-clean">
        <i class="bi bi-list-ul me-2"></i>
        Danh sách bài đã nộp @if($submissionType) - {{ ucfirst($submissionType) }} @endif
    </div>
    <div class="card-body">
        @if($submissions->count() > 0)
            <div class="table-responsive">
                <table class="table-clean table-hover">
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
                                    <span class="badge-simple bg-info">{{ $submission->milestone->name }}</span>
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
                                           class="btn btn-secondary-clean btn-sm" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('student.submissions.download', $submission->id) }}" 
                                           class="btn btn-secondary-clean btn-sm" 
                                           title="Tải file: {{ $submission->original_file_name ?? $submission->file_name }}">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        @if($submission->grade === null && now()->lte($submission->milestone->end_date))
                                            <form method="POST" action="{{ route('student.submissions.destroy', $submission->id) }}" 
                                                  style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger-clean btn-sm" 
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
                <i class="bi bi-file-earmark-x text-muted icon-3rem"></i>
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
