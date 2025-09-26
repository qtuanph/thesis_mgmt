@extends('layouts.student_dashboard')

@section('page-title', 'Nộp Báo cáo Tiến độ - Sinh viên')
@section('nav-progress', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-graph-up-arrow me-3"></i>NỘP BÁO CÁO TIẾN ĐỘ
    </h1>
    <p class="lead text-muted">Nộp báo cáo tiến độ đồ án theo milestone</p>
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

    <!-- Progress Report Milestones -->
    <div class="row g-4 mb-4">
        @php
            $progressMilestones = $availableMilestones->filter(function($milestone) {
                return stripos($milestone->name, 'báo cáo tiến độ') !== false;
            });
        @endphp
        
        @if($progressMilestones->count() > 0)
            @foreach($progressMilestones as $milestone)
                @php
                    $isActive = true; // DEBUG MODE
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
                                        
                                        @if($existingSubmission)
                                            <div class="text-success small">
                                                <i class="bi bi-check-circle me-1"></i>Đã nộp thành công
                                            </div>
                                        @elseif($isExpired)
                                            @php
                                                $daysPast = floor(now()->diffInDays($milestone->end_date, false));
                                            @endphp
                                            <div class="text-danger small">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Đã quá hạn {{ $daysPast }} ngày
                                            </div>
                                        @else
                                            @php
                                                $daysLeft = floor(now()->diffInDays($milestone->end_date, false));
                                            @endphp
                                            <div class="small {{ $daysLeft <= 3 ? 'text-warning' : 'text-primary' }}">
                                                <i class="bi bi-clock me-1"></i>Còn {{ $daysLeft }} ngày
                                            </div>
                                        @endif
                                    </div>

                                    @if($existingSubmission)
                                        <div class="alert alert-info p-3 mb-3">
                                            <h6 class="alert-heading mb-2">
                                                <i class="bi bi-check-circle me-1"></i>Đã nộp báo cáo tiến độ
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
                                            <div class="mt-2">
                                                <small><strong>Đường dẫn:</strong> <code>{{ $existingSubmission->file_path }}</code></small>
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
                                    
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading">
                                            <i class="bi bi-info-circle me-1"></i>Hướng dẫn nộp báo cáo tiến độ
                                        </h6>
                                        <ul class="mb-0 small">
                                            <li>Báo cáo tiến độ thể hiện công việc đã hoàn thành</li>
                                            <li>Bao gồm: kết quả đạt được, khó khăn gặp phải, kế hoạch tiếp theo</li>
                                            <li>Định dạng: Word (.doc/.docx) hoặc PDF, tối đa 20MB</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="mb-3">
                                            <i class="bi bi-file-earmark-bar-graph text-warning" style="font-size: 4rem;"></i>
                                        </div>
                                        
                                        <div class="d-grid gap-2">
                                            @if($existingSubmission)
                                                <a href="{{ route('student.submissions.create', $milestone->id) }}" 
                                                   class="btn btn-outline-primary btn-lg">
                                                    <i class="bi bi-upload me-1"></i>Nộp lại báo cáo
                                                </a>
                                            @else
                                                <a href="{{ route('student.submissions.create', $milestone->id) }}" 
                                                   class="btn btn-primary btn-lg">
                                                    <i class="bi bi-upload me-1"></i>Nộp báo cáo
                                                </a>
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
                                                <!-- NÚT XÓA BÁO CÁO TIẾN ĐỘ -->
                                                <form action="{{ route('student.submissions.destroy', $existingSubmission->id) }}" 
                                                      method="POST" class="d-inline w-100"
                                                      onsubmit="return confirm('⚠️ BẠN CÓ CHẮC CHẮN MUỐN XÓA BÁO CÁO TIẾN ĐỘ?\n\n• File báo cáo sẽ bị xóa vĩnh viễn\n• Feedback từ giảng viên (nếu có) cũng sẽ mất\n• Bạn sẽ cần nộp lại từ đầu\n\nNhấn OK để xác nhận xóa')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger w-100">
                                                        <i class="bi bi-trash me-1"></i>Xóa báo cáo
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                        
                                        <div class="mt-3">
                                            <small class="text-muted">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Chấp nhận: .doc, .docx, .pdf (max 20MB)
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
                    <i class="bi bi-graph-up text-muted" style="font-size: 3rem;"></i>
                    <h5 class="text-muted mt-3">Chưa có milestone báo cáo tiến độ</h5>
                    <p class="text-muted">Milestone báo cáo tiến độ sẽ được mở khi đến thời gian.</p>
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
                        <a href="{{ route('student.submissions.index', ['type' => 'proposal']) }}" class="btn btn-outline-primary">
                            <i class="bi bi-file-earmark-word me-1"></i>Nộp Đề cương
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
