@extends('layouts.student_layout')

@section('page-title', 'Đồ án của tôi - Sinh viên')
@section('nav-project', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1><i class="bi bi-folder-open me-2"></i>Đồ án của tôi</h1>
    <p class="text-muted mb-0">Theo dõi chi tiết tiến độ và thông tin đồ án tốt nghiệp</p>
    <div class="page-actions">

        @if($project->status === 'draft')
            <a href="{{ route('student.project.edit', $project->id) }}" class="btn btn-secondary-clean">
                <i class="bi bi-pencil me-1"></i> Chỉnh sửa thông tin
            </a>
        @elseif(isset($canEditTopic) && $canEditTopic)
             <button type="button" class="btn btn-secondary-clean" data-bs-toggle="modal" data-bs-target="#editTopicModal">
                <i class="bi bi-pencil-square me-1"></i> Sửa tên đề tài
            </button>
        @elseif(isset($canEditTopic) && !$canEditTopic)
             <span class="d-inline-flex align-items-center px-3 py-2 bg-soft-danger text-danger rounded fw-semibold border border-danger border-opacity-25">
                <i class="bi bi-lock-fill me-2"></i> Đã hết thời gian sửa tên đề tài
            </span>
        @endif
    </div>
    <hr>
</div>

<!-- Project Header -->
<div class="card-clean mb-4">
    <div class="card-header-clean d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-info-circle me-2"></i>{{ $project->title }}
            <div class="small text-muted">Mã đồ án: {{ $project->code }}</div>
        </div>
        <span class="badge badge-simple bg-primary">{{ $project->status_display }}</span>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-8">
                <h6 class="mb-3">Thông tin chi tiết</h6>
                <div class="mb-3">
                    <strong>Mô tả đề tài:</strong>
                    <p class="text-muted mt-2 text-prewrap">{{ $project->description }}</p>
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
                        <div class="h1 fw-bold text-{{ $project->grade_color }} mb-2">{{ $project->grade_letter }}</div>
                        <div class="small text-muted mb-2">{{ number_format($project->final_grade, 2) }}/10</div>
                        <div class="small text-muted mb-3">{{ $project->grade_description }}</div>
                        @if($project->isPassingGrade())
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Đạt</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Không đạt</span>
                        @endif
                    </div>
                @else
                    <div class="text-center p-3 bg-light rounded-3">
                        @if($project->status === 'draft' || $project->status === 'pending')
                            <div class="h1 text-secondary mb-2"><i class="bi bi-hourglass"></i></div>
                            <div class="small text-muted">Chờ phân công GVHD</div>
                        @else
                            <div class="h1 text-primary mb-2"><i class="bi bi-hourglass-split"></i></div>
                            <div class="small text-muted">Đang thực hiện • Tiến độ: {{ $projectStats['completion_rate'] }}%</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 text-center">
            <div class="icon-2rem text-primary mb-1"><i class="bi bi-percent"></i></div>
            <div class="stat-value">{{ $projectStats['completion_rate'] }}%</div>
            <div class="stat-label">Tiến độ hoàn thành</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 text-center">
            <div class="icon-2rem text-success mb-1"><i class="bi bi-calendar-event"></i></div>
            <div class="stat-value">{{ $projectStats['next_deadline'] ? \Carbon\Carbon::parse($projectStats['next_deadline']['date'])->format('d/m') : '--' }}</div>
            <div class="stat-label">{{ $projectStats['next_deadline'] ? 'Hạn chót: ' . $projectStats['next_deadline']['name'] : 'Đã hoàn tất' }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 text-center">
            <div class="icon-2rem text-warning mb-1"><i class="bi bi-star"></i></div>
            <div class="stat-value">{{ $projectStats['average_grade'] ? number_format($projectStats['average_grade'], 1) : 'N/A' }}</div>
            <div class="stat-label">Điểm thống kê</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card h-100 text-center">
            <div class="icon-2rem text-danger mb-1"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-value">{{ $projectStats['missing_submissions']->count() }}</div>
            <div class="stat-label">Bài chưa nộp</div>
        </div>
    </div>
</div>


    <div class="card-header-clean">
        <h5 class="mb-0 fw-bold"><i class="bi bi-flag me-2"></i>Tiến độ & Nộp bài</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4" style="width: 25%">Giai đoạn</th>
                    <th style="width: 20%">Thời hạn</th>
                    <th style="width: 25%">Bài nộp</th>
                    <th style="width: 15%">Trạng thái</th>
                    <th class="text-end pe-4" style="width: 15%">Thao tác</th>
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
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $milestone->name }}</div>
                            <div class="small text-muted">{{ Str::limit($milestone->description, 40) }}</div>
                        </td>
                        <td>
                            <div class="small text-dark">
                                <i class="bi bi-clock me-1 text-muted"></i>
                                {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td>
                            @if($submission)
                                <div class="d-flex align-items-center">
                                    @php
                                        $ext = strtolower(pathinfo($submission->file_path, PATHINFO_EXTENSION));
                                        $iconClass = 'bi-file-earmark-fill text-secondary';
                                        if (in_array($ext, ['doc', 'docx'])) {
                                            $iconClass = 'bi-file-earmark-word-fill text-primary';
                                        } elseif ($ext === 'pdf') {
                                            $iconClass = 'bi-file-earmark-pdf-fill text-danger';
                                        }
                                    @endphp
                                    <i class="bi {{ $iconClass }} fs-4 me-2"></i>
                                    <div>
                                        <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="fw-semibold text-decoration-none text-dark">
                                            {{ basename($submission->file_path) }}
                                        </a>
                                        <div class="small text-muted">
                                            {{ $submission->submitted_at->format('H:i d/m/Y') }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small">-- Chưa có bài nộp --</span>
                            @endif
                        </td>
                        <td>
                            @switch($status)
                                @case('completed_on_time')
                                    <span class="badge bg-soft-success text-success border border-success border-opacity-25">Đúng hạn</span>
                                    @break
                                @case('completed_late')
                                    <span class="badge bg-soft-warning text-warning border border-warning border-opacity-25">Nộp trễ</span>
                                    @break
                                @case('overdue')
                                    <span class="badge bg-soft-danger text-danger border border-danger border-opacity-25">Quá hạn</span>
                                    @break
                                @case('in_progress')
                                    <span class="badge bg-soft-primary text-primary border border-primary border-opacity-25">Đang mở</span>
                                    @break
                                @default
                                    <span class="badge bg-light text-secondary border">Chưa mở</span>
                            @endswitch
                        </td>
                        <td class="text-end pe-4">
                            @if($submission)
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li>
                                            <a class="dropdown-item" href="{{ Storage::url($submission->file_path) }}" target="_blank">
                                                <i class="bi bi-download me-2 text-primary"></i>Tải xuống
                                            </a>
                                        </li>
                                        @if($submission->feedback)
                                            <li>
                                                <button class="dropdown-item text-info" 
                                                        data-submission-id="{{ $submission->id }}"
                                                        onclick="showFeedback('{{ str_replace(["\r", "\n"], ' ', addslashes($submission->feedback)) }}', '{{ $submission->grade }}')">
                                                    <i class="bi bi-chat-text me-2"></i>Xem phản hồi
                                                </button>
                                            </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('student.submissions.destroy', $submission->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài nộp này không?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i>Xóa bài nộp
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @elseif($canSubmit)
                                <button class="btn btn-primary btn-sm px-3" onclick="openUploadModal({{ $milestone->id }}, '{{ $milestone->name }}')">
                                    <i class="bi bi-upload me-1"></i> Nộp ngay
                                </button>
                            @else
                                <button class="btn btn-light btn-sm text-muted" disabled>
                                    <i class="bi bi-lock me-1"></i> Khóa
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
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
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-2">Nội dung phản hồi:</h6>
                        <div id="feedbackContent"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Đóng</button>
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
        gradeElement.innerHTML = `<div class="alert alert-info d-flex align-items-center"><i class="bi bi-star-fill me-2 text-warning"></i><strong>Điểm số:</strong> <span class="ms-2 fs-5 fw-bold">${grade}/10</span></div>`;
    } else {
        gradeElement.innerHTML = '';
    }
    
    contentElement.innerText = feedback; // Use innerText for safety
    
    modal.show();
}

function openUploadModal(milestoneId, milestoneName) {
    const modal = new bootstrap.Modal(document.getElementById('uploadModal'));
    document.getElementById('milestone_id_input').value = milestoneId;
    document.getElementById('milestone_name_display').textContent = milestoneName;
    modal.show();
}

// Auto-open feedback modal if requested via session (e.g. from notification)
document.addEventListener('DOMContentLoaded', function() {
    @if(session('open_feedback'))
        const submissionId = "{{ session('open_feedback') }}";
        const feedbackBtn = document.querySelector(`button[data-submission-id="${submissionId}"]`);
        if (feedbackBtn) {
            feedbackBtn.click();
        }
    @endif
});
</script>

@endsection

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Nộp bài: <span id="milestone_name_display"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('student.submissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <input type="hidden" name="milestone_id" id="milestone_id_input">
                    
                    <div class="text-center mb-4">
                        <i class="bi bi-cloud-arrow-up display-1 text-primary opacity-25"></i>
                        <p class="text-muted mt-2">Chọn file báo cáo hoặc đồ án để tải lên</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">File đính kèm <span class="text-danger">*</span></label>
                        <input type="file" class="form-control form-control-lg" name="file" accept=".pdf,.doc,.docx" required>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Chấp nhận PDF, Word. Tối đa 10MB</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-link text-muted text-decoration-none" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill">
                        <i class="bi bi-send-fill me-2"></i> Xác nhận nộp
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Topic Modal -->
<div class="modal fade" id="editTopicModal" tabindex="-1">

    <div class="modal-dialog modal-lg">
        <form action="{{ route('student.project.update-title') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Chỉnh sửa Đề tài</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning border-0 bg-soft-warning mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Lưu ý: Bạn chỉ có thể chỉnh sửa tên đề tài trước khi hết hạn nộp "Đề cương chi tiết".
                    </div>
                
                    <div class="mb-3">
                        <label for="edit_title" class="form-label fw-bold">Tên đề tài <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_title" name="title" rows="2" required>{{ $project->title }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_description" class="form-label fw-bold">Mô tả/Yêu cầu <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_description" name="description" rows="5" required>{{ $project->description }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary-clean">Lưu thay đổi</button>
                </div>
            </div>
        </form>
    </div>
</div>
