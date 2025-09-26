@extends('layouts.student_dashboard')

@section('page-title', 'Nộp bài - Sinh viên')

@php
    // FIX NAVIGATION HIGHLIGHTING - Map type to correct section
    $navSections = [
        'proposal' => 'nav-proposals',
        'progress' => 'nav-progress', 
        'final' => 'nav-final'
    ];
    $currentNavSection = $navSections[$type] ?? 'nav-submissions';
@endphp

@section($currentNavSection, 'active')

@section('dashboard-content')

@php
    $typeNames = [
        'proposal' => 'Đề cương',
        'progress' => 'Báo cáo tiến độ', 
        'final' => 'Đồ án cuối cùng'
    ];
    $typeName = $typeNames[$type] ?? 'Bài nộp';
    $typeColors = [
        'proposal' => 'primary',
        'progress' => 'warning',
        'final' => 'success'
    ];
    $typeColor = $typeColors[$type] ?? 'primary';
@endphp

<div class="text-center mb-4">
    <!-- FIX: CHỮ HOA VỚI FONT FAMILY PROPER -->
    <h1 class="display-6 fw-bold" style="color: #003087; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
        <i class="bi bi-file-earmark-arrow-up me-3"></i>Nộp {{ $typeName }}
    </h1>
    <p class="lead text-muted">{{ $milestone->name }} - {{ $project->title }}</p>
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

<!-- Milestone Info Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-{{ $typeColor }} text-white" style="border-radius: 15px 15px 0 0;">
        <h5 class="card-title mb-0">
            <i class="bi bi-info-circle me-2"></i>{{ $milestone->name }}
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <p class="mb-3">{{ $milestone->description }}</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <strong>Thời gian:</strong>
                        {{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m/Y') }} - 
                        {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y') }}
                    </div>
                    <div class="col-sm-6">
                        <strong>Trạng thái:</strong>
                        @if($existingSubmission)
                            <span class="badge bg-success">Đã nộp</span>
                        @elseif($isOverdue)
                            <span class="badge bg-danger">Quá hạn</span>
                        @elseif($canSubmit)
                            <span class="badge bg-warning">Có thể nộp</span>
                        @else
                            <span class="badge bg-secondary">Chưa mở</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center">
                @if($existingSubmission)
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                    <h6 class="text-success mt-2">ĐÃ NỘP</h6>
                @elseif($isOverdue)
                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                    <h6 class="text-danger mt-2">QUÁ HẠN</h6>
                @elseif($canSubmit)
                    <i class="bi bi-clock-fill text-warning" style="font-size: 3rem;"></i>
                    <h6 class="text-warning mt-2">CÓ THỂ NỘP</h6>
                @else
                    <i class="bi bi-hourglass-split text-secondary" style="font-size: 3rem;"></i>
                    <h6 class="text-secondary mt-2">CHƯA MỞ</h6>
                @endif
            </div>
        </div>
    </div>
</div>

@if($existingSubmission)
    <!-- Existing Submission -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
            <h5 class="card-title mb-0">
                <i class="bi bi-file-check me-2"></i>{{ $typeName }} đã nộp
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <strong>File:</strong> {{ $existingSubmission->file_name }}
                    </div>
                    <div class="mb-3">
                        <strong>Thời gian nộp:</strong> 
                        {{ $existingSubmission->submitted_at->format('d/m/Y H:i:s') }}
                        @if($existingSubmission->submitted_at->gt($milestone->end_date))
                            <span class="badge bg-warning ms-2">Nộp trễ</span>
                        @else
                            <span class="badge bg-success ms-2">Đúng hạn</span>
                        @endif
                    </div>
                    @if($existingSubmission->notes)
                        <div class="mb-3">
                            <strong>Ghi chú:</strong> {{ $existingSubmission->notes }}
                        </div>
                    @endif
                    @if($existingSubmission->feedback)
                        <div class="alert alert-info">
                            <h6><i class="bi bi-chat-text me-2"></i>Phản hồi từ GVHD:</h6>
                            <p class="mb-2">{{ $existingSubmission->feedback }}</p>
                            @if($existingSubmission->grade)
                                <strong>Điểm: {{ number_format($existingSubmission->grade, 1) }}/10</strong>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-md-4 text-center">
                    <a href="{{ route('student.submissions.download', $existingSubmission->id) }}" 
                       class="btn btn-primary mb-2">
                        <i class="bi bi-download me-1"></i>Tải file
                    </a>
                    <br>
                    <a href="{{ route('student.project') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>

@elseif($canSubmit)
    <!-- Upload Form -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-{{ $typeColor }} text-white" style="border-radius: 15px 15px 0 0;">
            <h5 class="card-title mb-0">
                <i class="bi bi-upload me-2"></i>Nộp {{ $typeName }}
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('student.submissions.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="milestone_id" value="{{ $milestone->id }}">
                
                <div class="mb-4">
                    <label for="submission_file" class="form-label fw-semibold">
                        Chọn file {{ strtolower($typeName) }} <span class="text-danger">*</span>
                    </label>
                    <input type="file" class="form-control form-control-lg @error('submission_file') is-invalid @enderror" 
                           id="submission_file" name="submission_file" accept=".pdf,.doc,.docx,.zip" required>
                    <div class="form-text">Chấp nhận: PDF, DOC, DOCX, ZIP. Tối đa 10MB.</div>
                    @error('submission_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="notes" class="form-label fw-semibold">Ghi chú (tùy chọn)</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" name="notes" rows="3" maxlength="500"
                              placeholder="Ghi chú về {{ strtolower($typeName) }} của bạn...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Lưu ý:</strong> Sau khi nộp, bạn không thể thay đổi. Hãy kiểm tra kỹ file trước khi nộp.
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-{{ $typeColor }} btn-lg">
                        <i class="bi bi-upload me-2"></i>Nộp {{ $typeName }}
                    </button>
                    <a href="{{ route('student.project') }}" class="btn btn-secondary btn-lg">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>

@else
    <!-- Cannot Submit -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body text-center py-5">
            <i class="bi bi-clock text-muted" style="font-size: 4rem;"></i>
            <h5 class="mt-3 text-muted">
                @if($isOverdue)
                    Đã hết hạn nộp {{ strtolower($typeName) }}
                @else
                    Chưa đến thời gian nộp {{ strtolower($typeName) }}
                @endif
            </h5>
            <p class="text-muted">
                @if($isOverdue)
                    Thời gian nộp đã kết thúc vào {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y H:i') }}.
                @else
                    Thời gian nộp từ {{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m/Y H:i') }} 
                    đến {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y H:i') }}.
                @endif
            </p>
            <a href="{{ route('student.project') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i>Quay lại dự án
            </a>
        </div>
    </div>
@endif

@endsection
