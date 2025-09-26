@extends('layouts.student_dashboard')

@section('page-title', 'Đồ án của tôi - Sinh viên')
@section('nav-project', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <!-- FIX: TITLE KHÔNG BỊ LỖI FONT -->
    <h1 class="display-6 fw-bold" style="color: #003087; font-family: inherit;">
        <i class="bi bi-folder-open me-3"></i>Đồ án của tôi
    </h1>
    <p class="lead text-muted">Theo dõi chi tiết tiến độ và thông tin đồ án tốt nghiệp</p>
</div>

<!-- Project Header -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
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
            <div class="col-md-8">
                <h6 class="fw-bold text-primary mb-3">Thông tin chi tiết</h6>
                <div class="mb-3">
                    <strong>Mô tả đề tài:</strong>
                    <p class="text-muted mt-2">{{ $project->description }}</p>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <strong>Đợt đồ án:</strong> {{ $project->batch->name }}
                    </div>
                    <div class="col-sm-6">
                        <strong>Học kỳ:</strong> {{ $project->batch->semester->name }}
                    </div>
                    <div class="col-sm-6">
                        <strong>GVHD chính:</strong> 
                        {{ $project->supervisor1->display_name ?? $project->supervisor1->username ?? 'Chưa phân công' }}
                    </div>
                    @if($project->supervisor2)
                        <div class="col-sm-6">
                            <strong>GVHD phụ:</strong> 
                            {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                @if($project->final_grade !== null)
                    <div class="text-center p-3 bg-light rounded-3">
                        <div class="display-4 fw-bold text-{{ $project->grade_color }} mb-2">
                            {{ $project->grade_letter }}
                        </div>
                        <div class="h5 mb-2">{{ number_format($project->final_grade, 2) }}/10</div>
                        <div class="small text-muted mb-3">{{ $project->grade_description }}</div>
                        
                        @if($project->isPassingGrade())
                            <div class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>ĐẠT
                            </div>
                        @else
                            <div class="badge bg-danger">
                                <i class="bi bi-x-circle me-1"></i>KHÔNG ĐẠT
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center p-3 bg-primary bg-opacity-10 rounded-3">
                        <div class="display-4 text-primary mb-2">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="h6 text-primary">Đang thực hiện</div>
                        <div class="small text-muted">
                            Tiến độ: {{ $projectStats['completion_rate'] }}%
                        </div>
                    </div>
                @endif
            </div>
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
                <p class="text-muted mb-0">Điểm TB</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-danger mb-2">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h3 class="fw-bold">{{ $projectStats['missing_submissions']->count() }}</h3>
                <p class="text-muted mb-0">Bài chưa nộp</p>
            </div>
        </div>
    </div>
</div>

<!-- Milestones & Submissions -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-flag me-2"></i>Timeline và Bài nộp
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Milestone</th>
                        <th>Thời hạn</th>
                        <th>Trạng thái</th>
                        <th>Bài nộp</th>
                        <th>Điểm</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($milestones as $milestoneData)
                        @php
                            $milestone = $milestoneData['milestone'];
                            $submission = $milestoneData['submission'];
                            $status = $milestoneData['status'];
                            $canSubmit = $milestoneData['can_submit'];
                        @endphp
                        <tr>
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
                                        @if($submission->feedback)
                                            <br><span class="text-info">Có phản hồi từ GVHD</span>
                                        @endif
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
                                        @if($submission->feedback)
                                            <button class="btn btn-outline-info" 
                                                    onclick="showFeedback('{{ $submission->feedback }}', {{ $submission->grade }})"
                                                    title="Xem phản hồi">
                                                <i class="bi bi-chat-text"></i>
                                            </button>
                                        @endif
                                    </div>
                                @elseif($canSubmit)
                                    @php
                                        $submitRoute = route('student.submissions.index');
                                        if (stripos($milestone->name, 'đề cương') !== false) {
                                            $submitRoute = route('student.submissions.index', ['type' => 'proposal']);
                                        } elseif (stripos($milestone->name, 'báo cáo tiến độ') !== false) {
                                            $submitRoute = route('student.submissions.index', ['type' => 'progress']);
                                        } elseif (stripos($milestone->name, 'đồ án cuối cùng') !== false) {
                                            $submitRoute = route('student.submissions.index', ['type' => 'final']);
                                        }
                                    @endphp
                                    <a href="{{ $submitRoute }}" class="btn btn-sm btn-success">
                                        <i class="bi bi-upload"></i> Nộp bài
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-chat-text me-2"></i>Phản hồi từ GVHD
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="feedbackGrade" class="mb-3"></div>
                <div id="feedbackContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
function showFeedback(feedback, grade) {
    const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
    const gradeElement = document.getElementById('feedbackGrade');
    const contentElement = document.getElementById('feedbackContent');
    
    if (grade) {
        gradeElement.innerHTML = `<div class="alert alert-info"><strong>Điểm:</strong> ${grade}/10</div>`;
    } else {
        gradeElement.innerHTML = '';
    }
    
    contentElement.innerHTML = `<div class="alert alert-light">${feedback}</div>`;
    
    modal.show();
}
</script>

@endsection
