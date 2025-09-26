@extends('layouts.student_dashboard')

@section('page-title', 'Chi tiết bài nộp - Sinh viên')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-file-check me-3"></i>CHI TIẾT BÀI NỘP
    </h1>
    <p class="lead text-muted">{{ $submission->milestone->name }}</p>
</div>

<!-- Submission Details -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
        <h5 class="card-title mb-0">
            <i class="bi bi-info-circle me-2"></i>Thông tin bài nộp
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <strong>Milestone:</strong> {{ $submission->milestone->name }}
                </div>
                <div class="mb-3">
                    <strong>File:</strong> {{ $submission->file_name }}
                </div>
                <div class="mb-3">
                    <strong>Kích thước:</strong> {{ number_format($submission->file_size / 1024, 2) }} KB
                </div>
                <div class="mb-3">
                    <strong>Thời gian nộp:</strong> {{ $submission->submitted_at->format('d/m/Y H:i:s') }}
                </div>
                @if($submission->notes)
                    <div class="mb-3">
                        <strong>Ghi chú:</strong> {{ $submission->notes }}
                    </div>
                @endif
                
                @if($submission->feedback)
                    <div class="alert alert-info">
                        <h6><i class="bi bi-chat-text me-2"></i>Phản hồi từ GVHD:</h6>
                        <p class="mb-2">{{ $submission->feedback }}</p>
                        @if($submission->grade !== null)
                            <strong>Điểm: {{ number_format($submission->grade, 1) }}/10</strong>
                        @endif
                    </div>
                @endif
            </div>
            <div class="col-md-4 text-center">
                <div class="d-grid gap-2">
                    <a href="{{ route('student.submissions.download', $submission->id) }}" 
                       class="btn btn-primary">
                        <i class="bi bi-download me-1"></i>Tải file
                    </a>
                    <a href="{{ route('student.project') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại dự án
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 40px; height: 40px;">
                        <i class="bi bi-person text-white"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1">
                        {{ $submission->feedbackBy->display_name ?? $submission->feedbackBy->username ?? 'Giảng viên' }}
                    </h6>
                    <small class="text-muted">{{ $submission->feedback_at->format('d/m/Y H:i') }}</small>
                </div>
            </div>
            
            <div class="p-3 bg-light rounded-3">
                <p class="mb-0">{!! nl2br(e($submission->feedback)) !!}</p>
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-dark mb-0">
                <i class="bi bi-clock me-2"></i>Chờ phản hồi
            </h5>
        </div>
        <div class="card-body text-center py-4">
            <i class="bi bi-hourglass-split text-muted" style="font-size: 2rem;"></i>
            <h6 class="mt-3 text-muted">Chưa có phản hồi</h6>
            <p class="text-muted small mb-0">Giảng viên sẽ kiểm tra và phản hồi trong thời gian sớm nhất</p>
        </div>
    </div>
@endif

<!-- File Submission Section -->
@if($submission->file_path && \Storage::disk('local')->exists($submission->file_path))
    @php
        $fileInfo = pathinfo($submission->file_path);
        $extension = strtolower($fileInfo['extension'] ?? '');
        $fileName = basename($submission->file_path); // Lấy từ đường dẫn
        $fileSize = \Storage::disk('local')->size($submission->file_path);
        $fileSizeMB = number_format($fileSize / 1024 / 1024, 2);
    @endphp
    
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-file-earmark-check me-2"></i>Thông tin file đã nộp
            </h5>
        </div>
        <div class="card-body text-center">
            <div class="text-center mb-3">
                <i class="bi bi-file-earmark-check text-success" style="font-size: 4rem;"></i>
            </div>
            
            <div class="text-center">
                <h6 class="fw-bold text-success">{{ $fileName }}</h6>
                <p class="text-muted">
                    Định dạng: <span class="badge bg-secondary">{{ strtoupper($extension) }}</span>
                    • Kích thước: {{ $fileSizeMB }} MB
                </p>
                <p class="text-muted small">
                    <i class="bi bi-folder me-1"></i>{{ $submission->file_path }}
                </p>
                
                <a href="{{ route('student.submissions.download', $submission->id) }}" 
                   class="btn btn-success">
                    <i class="bi bi-download me-1"></i>Tải xuống file đã nộp
                </a>
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-exclamation-triangle me-2"></i>Cảnh báo
            </h5>
        </div>
        <div class="card-body text-center py-4">
            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
            <h6 class="mt-3">File không tồn tại</h6>
            <p class="text-muted">File đã bị xóa hoặc đường dẫn không hợp lệ</p>
            <small class="text-muted">Path: {{ $submission->file_path ?? 'Null' }}</small>
        </div>
    </div>
@endif

<!-- Actions -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body text-center">
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('student.submissions.download', $submission->id) }}" 
               class="btn btn-primary">
                <i class="bi bi-download me-2"></i>Tải xuống file
            </a>
            
            @php
                $milestone = $submission->milestone;
                $canResubmit = now()->between($milestone->start_date, $milestone->end_date);
            @endphp
            
            @if($canResubmit)
                <a href="{{ route('student.submissions.create', $milestone->id) }}" 
                   class="btn btn-success">
                    <i class="bi bi-upload me-2"></i>Nộp lại
                </a>
            @endif
            
            <a href="{{ route('student.submissions.index') }}" 
               class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Quay lại
            </a>
        </div>
        
        @if(!$canResubmit && !$submission->feedback)
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle me-2"></i>
                Thời hạn nộp bài đã hết. Bạn không thể nộp lại cho milestone này.
            </div>
        @endif
    </div>
</div>

<div class="mt-3">
    @if($submission->feedback)
        <div class="alert alert-info">
            <h6 class="alert-heading"><i class="bi bi-chat-text me-2"></i>Phfeedback từ giảng viên</h6>
            <p class="mb-2">{{ $submission->feedback }}</p>
            <small class="text-muted">
                <i class="bi bi-person me-1"></i>{{ $submission->feedbackBy->display_name ?? $submission->feedbackBy->username ?? 'Hệ thống' }}
                • <i class="bi bi-clock me-1"></i>{{ $submission->feedback_at ? $submission->feedback_at->format('d/m/Y H:i') : 'N/A' }}
            </small>
        </div>
        
        <!-- NỘP LẠI BUTTON KHI ĐÃ CÓ FEEDBACK -->
        <div class="alert alert-warning">
            <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Muốn nộp lại?</h6>
            <p class="mb-2">Bạn có thể nộp lại file mới nếu cần chỉnh sửa dựa trên feedback.</p>
            <a href="{{ route('student.submissions.create', $submission->milestone_id) }}" 
               class="btn btn-warning btn-sm"
               onclick="return confirm('⚠️ Nộp lại sẽ XÓA file cũ và XÓA feedback hiện tại. Bạn có chắc chắn?')">
                <i class="bi bi-arrow-repeat me-1"></i>Nộp lại (thay thế hoàn toàn)
            </a>
        </div>
    @else
        <div class="alert alert-secondary">
            <i class="bi bi-hourglass-split me-2"></i>Chưa có feedback từ giảng viên. 
            Bạn vẫn có thể nộp lại nếu cần.
            
            <div class="mt-2">
                <a href="{{ route('student.submissions.create', $submission->milestone_id) }}" 
                   class="btn btn-outline-secondary btn-sm"
                   onclick="return confirm('⚠️ Nộp lại sẽ XÓA file hiện tại. Bạn có chắc chắn?')">
                    <i class="bi bi-arrow-repeat me-1"></i>Nộp lại
                </a>
            </div>
        </div>
    @endif
</div>

@endsection
