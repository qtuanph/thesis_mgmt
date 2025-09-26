@extends('layouts.lecturer_dashboard')

@section('page-title', 'Chi tiết đồ án - Giảng viên')
@section('nav-students', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #28a745;">
        <i class="bi bi-file-earmark-text-fill me-3"></i>CHI TIẾT ĐỒ ÁN
    </h1>
    <p class="lead text-muted">Theo dõi tiến độ và quản lý bài nộp của sinh viên</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Project Header -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>{{ $project->title }}
                </h5>
                <small class="text-white opacity-75">Mã dự án: {{ $project->code }}</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-white text-dark fs-6">
                    {{ $project->status_display }}
                </span>
            </div>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <!-- Student Info -->
            <div class="col-md-6">
                <h6 class="fw-bold text-success mb-3">
                    <i class="bi bi-person me-2"></i>Thông tin sinh viên
                </h6>
                <div class="mb-2">
                    <strong>Tên:</strong> {{ $project->student->display_name ?? $project->student->username }}
                </div>
                <div class="mb-2">
                    <strong>MSSV:</strong> {{ $project->student->username }}
                </div>
                <div class="mb-2">
                    <strong>Email:</strong> {{ $project->student->email ?? 'Chưa cập nhật' }}
                </div>
                <div class="mb-3">
                    <strong>SĐT:</strong> {{ $project->student->phone ?? 'Chưa cập nhật' }}
                </div>
                <a href="{{ route('lecturer.students.contact', $project->student->id) }}" 
                   class="btn btn-outline-success btn-sm">
                    <i class="bi bi-telephone me-1"></i>Thông tin liên hệ
                </a>
            </div>
            
            <!-- Project Info -->
            <div class="col-md-6">
                <h6 class="fw-bold text-success mb-3">
                    <i class="bi bi-folder me-2"></i>Thông tin dự án
                </h6>
                <div class="mb-2">
                    <strong>Đợt:</strong> {{ $project->batch->name }}
                </div>
                <div class="mb-2">
                    <strong>Học kỳ:</strong> {{ $project->batch->semester->name }}
                </div>
                <div class="mb-2">
                    <strong>GVHD chính:</strong> {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                </div>
                @if($project->supervisor2)
                    <div class="mb-2">
                        <strong>GVHD phụ:</strong> {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                    </div>
                @endif
                <div class="mb-3">
                    <strong>Điểm cuối:</strong> 
                    @if($project->final_grade)
                        <span class="badge bg-{{ $project->grade_color }} fs-6">
                            {{ number_format($project->final_grade, 2) }}/10
                        </span>
                    @else
                        <span class="text-muted">Chưa chấm</span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Project Description -->
        <div class="mt-4 pt-3 border-top">
            <h6 class="fw-bold text-success mb-2">
                <i class="bi bi-card-text me-2"></i>Mô tả đề tài
            </h6>
            <p class="text-muted">{{ $project->description }}</p>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-primary mb-2">
                    <i class="bi bi-percent"></i>
                </div>
                <h3 class="fw-bold">{{ $projectStats['completion_rate'] }}%</h3>
                <p class="text-muted mb-0">Tiến độ hoàn thành</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-success mb-2">
                    <i class="bi bi-file-check"></i>
                </div>
                <h3 class="fw-bold">{{ $projectStats['total_submissions'] }}</h3>
                <p class="text-muted mb-0">Tổng bài nộp</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-warning mb-2">
                    <i class="bi bi-star"></i>
                </div>
                <h3 class="fw-bold">
                    {{ $projectStats['average_grade'] ? number_format($projectStats['average_grade'], 1) : 'N/A' }}
                </h3>
                <p class="text-muted mb-0">Điểm TB bài nộp</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-info mb-2">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <h3 class="fw-bold">{{ $projectStats['missing_submissions']->count() }}</h3>
                <p class="text-muted mb-0">Bài chưa nộp</p>
            </div>
        </div>
    </div>
</div>

<!-- Timeline & Submissions -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-clock-history me-2"></i>Timeline và Bài nộp
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="25%">Milestone</th>
                        <th width="15%">Thời hạn</th>
                        <th width="15%">Trạng thái</th>
                        <th width="20%">Bài nộp</th>
                        <th width="10%">Điểm</th>
                        <th width="15%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($milestones as $milestoneData)
                        @php
                            $milestone = $milestoneData['milestone'];
                            $submission = $milestoneData['submission'];
                            $status = $milestoneData['status'];
                            $isOverdue = $milestoneData['is_overdue'];
                        @endphp
                        <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                            <td>
                                <strong>{{ $milestone->name }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($milestone->description, 50) }}</small>
                            </td>
                            <td>
                                <small>
                                    {{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m/Y') }}<br>
                                    đến<br>
                                    {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>
                                @switch($status)
                                    @case('completed_on_time')
                                        <span class="badge bg-success">Hoàn thành đúng hạn</span>
                                        @break
                                    @case('completed_late')
                                        <span class="badge bg-warning">Hoàn thành trễ</span>
                                        @break
                                    @case('overdue')
                                        <span class="badge bg-danger">Quá hạn</span>
                                        @break
                                    @case('in_progress')
                                        <span class="badge bg-primary">Đang thực hiện</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">Chưa bắt đầu</span>
                                @endswitch
                            </td>
                            <td>
                                @if($submission)
                                    <div class="small">
                                        <strong>{{ basename($submission->file_path) }}</strong><br>
                                        <span class="text-muted">
                                            Nộp: {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-muted">Chưa nộp</span>
                                @endif
                            </td>
                            <td>
                                @if($submission && $submission->grade !== null)
                                    <span class="badge bg-info">{{ number_format($submission->grade, 1) }}/10</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($submission)
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ Storage::url($submission->file_path) }}" 
                                           class="btn btn-outline-primary" target="_blank" title="Tải file">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <button class="btn btn-outline-success" 
                                                onclick="showFeedbackModal({{ $submission->id }}, '{{ $submission->feedback }}', {{ $submission->grade }})"
                                                title="Phản hồi">
                                            <i class="bi bi-chat-text"></i>
                                        </button>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="fw-bold text-success mb-3">
                    <i class="bi bi-send me-2"></i>Gửi thông báo nhắc nhở
                </h6>
                <form method="POST" action="{{ route('lecturer.projects.send-reminder', $project->id) }}">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="title" class="form-control" 
                               placeholder="Tiêu đề thông báo" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="3" 
                                  placeholder="Nội dung thông báo..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm w-100">
                        <i class="bi bi-send me-1"></i>Gửi thông báo
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="fw-bold text-success mb-3">
                    <i class="bi bi-info-circle me-2"></i>Thông tin bổ sung
                </h6>
                <div class="small text-muted">
                    <div class="mb-2">
                        <strong>Lần nộp gần nhất:</strong> 
                        {{ $projectStats['latest_submission'] ? $projectStats['latest_submission']->format('d/m/Y H:i') : 'Chưa có' }}
                    </div>
                    <div class="mb-2">
                        <strong>Bài đã chấm:</strong> {{ $projectStats['graded_submissions'] }}/{{ $projectStats['total_submissions'] }}
                    </div>
                    <div class="mb-3">
                        <strong>Tình trạng:</strong>
                        @if($projectStats['missing_submissions']->count() === 0)
                            <span class="text-success">Đã nộp đủ bài</span>
                        @else
                            <span class="text-danger">Còn thiếu {{ $projectStats['missing_submissions']->count() }} bài</span>
                        @endif
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('lecturer.students') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại
                    </a>
                    <a href="{{ route('lecturer.students.contact', $project->student->id) }}" 
                       class="btn btn-outline-success btn-sm">
                        <i class="bi bi-person me-1"></i>Liên hệ SV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="feedbackForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-chat-text me-2"></i>Phản hồi bài nộp
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Điểm số (0-10)</label>
                        <input type="number" name="grade" class="form-control" 
                               min="0" max="10" step="0.1" id="gradeInput">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phản hồi chi tiết</label>
                        <textarea name="feedback" class="form-control" rows="4" 
                                  placeholder="Nhập phản hồi cho sinh viên..." 
                                  required id="feedbackInput"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check me-1"></i>Lưu phản hồi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showFeedbackModal(submissionId, currentFeedback, currentGrade) {
    const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
    const form = document.getElementById('feedbackForm');
    const feedbackInput = document.getElementById('feedbackInput');
    const gradeInput = document.getElementById('gradeInput');
    
    // Set form action
    form.action = `/lecturer/projects/submissions/${submissionId}/feedback`;
    
    // Set current values
    feedbackInput.value = currentFeedback || '';
    gradeInput.value = currentGrade || '';
    
    modal.show();
}
</script>

@endsection
