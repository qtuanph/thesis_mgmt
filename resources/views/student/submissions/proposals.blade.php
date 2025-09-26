@extends('layouts.student_dashboard')

@section('page-title', 'Nộp Đề cương - Sinh viên')
@section('nav-proposals', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-file-earmark-word-fill me-3"></i>NỘP ĐỀ CƯƠNG
    </h1>
    <p class="lead text-muted">Nộp đề cương đồ án tốt nghiệp theo milestone</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(!$project)
    <div class="alert alert-warning">
        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Chưa có dự án</h5>
        <p class="mb-0">Bạn chưa được phân công dự án nào. Vui lòng liên hệ khoa để được hỗ trợ.</p>
        <div class="mt-3">
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-warning">
                <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
            </a>
        </div>
    </div>
@else
    <!-- Project Info -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-info-circle me-2"></i>Thông tin dự án
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h6 class="fw-bold text-primary">{{ $project->title }}</h6>
                    <p class="mb-2"><strong>Mã dự án:</strong> {{ $project->code }}</p>
                    @if($project->supervisor)
                        <p class="mb-0"><strong>GVHD:</strong> {{ $project->supervisor->display_name ?? $project->supervisor->username }}</p>
                    @endif
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-primary p-2">{{ ucfirst($project->status) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Proposal Milestones Only -->
    <div class="row g-4 mb-4">
        @php
            $proposalMilestones = $availableMilestones->filter(function($milestone) {
                return stripos($milestone->name, 'đề cương') !== false;
            });
        @endphp
        
        @if($proposalMilestones->count() > 0)
            @foreach($proposalMilestones as $milestone)
                @php
                    // DEBUG MODE: Always active but show real time info
                    $isActive = now()->between($milestone->start_date, $milestone->end_date);
                    $isExpired = now()->gt($milestone->end_date);
                    $isUpcoming = now()->lt($milestone->start_date);
                    
                    $existingSubmission = $submissions->where('milestone_id', $milestone->id)->first();
                    
                    // SỬA: Thống nhất màu theo theme student VỚI VIỀN ĐẬM
                    if ($existingSubmission) {
                        $cardClass = 'border-success'; // Xanh lá khi đã nộp
                        $headerClass = 'bg-success';
                        $borderStyle = 'border-width: 3px;'; // VIỀN DÀY HƠN
                    } else {
                        $daysLeft = $isActive ? floor(now()->diffInDays($milestone->end_date, false)) : 0;
                        if ($isExpired) {
                            $cardClass = 'border-secondary';
                            $headerClass = 'bg-secondary';
                            $borderStyle = 'border-width: 2px;';
                        } elseif ($isActive && $daysLeft <= 3) {
                            $cardClass = 'border-warning'; // Vàng khi gần hết hạn
                            $headerClass = 'bg-warning text-dark';
                            $borderStyle = 'border-width: 3px;'; // VIỀN DÀY HƠN
                        } else {
                            $cardClass = 'border-primary'; // XANH PRIMARY ĐẬM
                            $headerClass = 'bg-primary';
                            $borderStyle = 'border-width: 3px; border-color: #003087 !important;'; // XANH ĐẬM
                        }
                    }
                @endphp
                
                <div class="col-lg-12">
                    <div class="card {{ $cardClass }}" style="border-radius: 15px; {{ $borderStyle }}">
                        <div class="card-header {{ $headerClass }} text-white" style="border-radius: 15px 15px 0 0;">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-file-earmark-word me-2"></i>{{ $milestone->name }}
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <p class="card-text mb-3">{{ $milestone->description }}</p>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="fw-semibold">Thời gian nộp:</span>
                                            <span class="fw-semibold">
                                                {{ $milestone->start_date->format('d/m/Y H:i') }} - {{ $milestone->end_date->format('d/m/Y H:i') }}
                                            </span>
                                        </div>
                                        
                                        @if($isExpired)
                                            <div class="text-danger">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Đã quá hạn {{ $milestone->end_date->diffForHumans() }}
                                            </div>
                                            <div class="text-info small">
                                                <i class="bi bi-info-circle me-1"></i>
                                                <strong>DEBUG MODE:</strong> Vẫn cho phép nộp để test
                                            </div>
                                        @else
                                            <div class="text-success">
                                                <i class="bi bi-clock me-1"></i>Còn {{ $milestone->end_date->diffForHumans() }}
                                            </div>
                                        @endif
                                    </div>

                                    @if($existingSubmission)
                                        <div class="alert alert-info p-3 mb-3">
                                            <h6 class="alert-heading mb-2">
                                                <i class="bi bi-check-circle me-1"></i>Đã nộp đề cương
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <small><strong>Ngày nộp:</strong> {{ $existingSubmission->submitted_at->format('d/m/Y H:i') }}</small>
                                                </div>
                                                <div class="col-md-6">
                                                    @php
                                                        $extension = strtoupper(pathinfo($existingSubmission->file_path, PATHINFO_EXTENSION));
                                                    @endphp
                                                    <small><strong>File:</strong> <span class="badge bg-secondary">{{ $extension }}</span> ({{ $existingSubmission->getFileSizeMB() }} MB)</small>
                                                </div>
                                            </div>
                                            @if($existingSubmission->feedback)
                                                <div class="mt-2 p-2 bg-light rounded">
                                                    <small class="text-success">
                                                        <i class="bi bi-chat-dots me-1"></i><strong>Phản hồi từ giảng viên:</strong>
                                                    </small>
                                                    <div class="mt-1">{{ $existingSubmission->feedback }}</div>
                                                    <small class="text-muted">{{ $existingSubmission->feedback_at?->format('d/m/Y H:i') }}</small>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="mb-3">
                                            <i class="bi bi-file-earmark-word text-primary" style="font-size: 4rem;"></i>
                                        </div>
                                        
                                        <div class="d-grid gap-2">
                                            @if($isActive)
                                                @if($existingSubmission)
                                                    <a href="{{ route('student.submissions.create', $milestone->id) }}" 
                                                       class="btn btn-outline-primary btn-lg">
                                                        <i class="bi bi-upload me-1"></i>Nộp lại đề cương
                                                    </a>
                                                @else
                                                    <a href="{{ route('student.submissions.create', $milestone->id) }}" 
                                                       class="btn btn-primary btn-lg">
                                                        <i class="bi bi-upload me-1"></i>Nộp đề cương
                                                    </a>
                                                @endif
                                            @else
                                                <button class="btn btn-secondary btn-lg" disabled>
                                                    <i class="bi bi-lock me-1"></i>
                                                    {{ $isExpired ? 'Đã hết hạn' : 'Chưa mở' }}
                                                </button>
                                            @endif
                                            
                                            @if($existingSubmission)
                                                <a href="{{ route('student.submissions.show', $existingSubmission->id) }}" 
                                                   class="btn btn-outline-primary">
                                                    <i class="bi bi-eye me-1"></i>Xem chi tiết
                                                </a>
                                                <a href="{{ route('student.submissions.download', $existingSubmission->id) }}" 
                                                   class="btn btn-outline-secondary">
                                                    <i class="bi bi-download me-1"></i>Tải xuống
                                                </a>
                                                <!-- NÚT XÓA ĐỀ CƯƠNG -->
                                                <form action="{{ route('student.submissions.destroy', $existingSubmission->id) }}" 
                                                      method="POST" class="d-inline w-100"
                                                      onsubmit="return confirm('⚠️ BẠN CÓ CHẮC CHẮN MUỐN XÓA ĐỀ CƯƠNG?\n\n• File đề cương sẽ bị xóa vĩnh viễn\n• Bạn sẽ cần nộp lại từ đầu\n• Feedback từ giảng viên (nếu có) cũng sẽ mất\n\nNhấn OK để xác nhận xóa')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger w-100">
                                                        <i class="bi bi-trash me-1"></i>Xóa đề cương
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                        
                                        <div class="mt-3">
                                            <small class="text-muted">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Chấp nhận: .doc, .docx, .pdf (max 10MB)
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-word text-muted" style="font-size: 3rem;"></i>
                    <h5 class="text-muted mt-3">Chưa có milestone nộp đề cương</h5>
                    <p class="text-muted">Milestone nộp đề cương sẽ được mở khi đến thời gian.</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Navigation Links - BỎ LINK "TẤT CẢ BÀI NỘP" -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body text-center p-4">
                    <h6 class="mb-3">Chuyển đến</h6>
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        <a href="{{ route('student.submissions.index', ['type' => 'progress']) }}" class="btn btn-outline-warning">
                            <i class="bi bi-graph-up me-1"></i>Báo cáo Tiến độ
                        </a>
                        <a href="{{ route('student.submissions.index', ['type' => 'final']) }}" class="btn btn-outline-success">
                            <i class="bi bi-file-earmark-arrow-up me-1"></i>Nộp Đồ án
                        </a>
                        <a href="{{ route('student.project') }}" class="btn btn-outline-info">
                            <i class="bi bi-diagram-3 me-1"></i>Đồ án của tôi
                        </a>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-house me-1"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection
