{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\student\dashboard.blade.php --}}
@extends('layouts.student_layout')

@section('page-title', 'Dashboard - Trang chủ')
@section('nav-dashboard', 'active')

@section('dashboard-content')

<style>
    .page-title {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-title h1 {
        color: var(--primary-blue);
        font-weight: bold;
        font-size: 2.2rem;
        margin-bottom: 10px;
    }

    .page-subtitle {
        color: #6c757d;
        font-size: 16px;
    }

    /* Timeline Container */
    .timeline-container {
        max-width: 1000px;
        margin: 0 auto;
        position: relative;
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 3px;
        background: #dee2e6;
        transform: translateX(-50%);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 40px;
        width: 100%;
    }

    .timeline-item:nth-child(odd) .timeline-content {
        margin-right: 55%;
        text-align: right;
    }

    .timeline-item:nth-child(even) .timeline-content {
        margin-left: 55%;
        text-align: left;
    }

    .timeline-content {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        position: relative;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .timeline-content:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .timeline-icon {
        position: absolute;
        left: 50%;
        top: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transform: translateX(-50%);
        font-size: 20px;
        color: white;
        z-index: 2;
    }

    .timeline-icon.completed {
        background: #28a745;
    }

    .timeline-icon.current {
        background: #007bff;
        animation: pulse 2s infinite;
    }

    .timeline-icon.pending {
        background: #6c757d;
    }

    /* Accent border by status */
    .timeline-content.completed { border-left-color: #28a745; }
    .timeline-content.current { border-left-color: #007bff; }
    .timeline-content.pending { border-left-color: #6c757d; }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(0, 123, 255, 0); }
        100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
    }

    .timeline-date {
        display: inline-block;
        background: var(--primary-blue);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .timeline-title {
        font-size: 18px;
        font-weight: bold;
        color: var(--primary-blue);
        margin-bottom: 8px;
    }

    .timeline-description {
        color: #6c757d;
        font-size: 14px;
        line-height: 1.5;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        margin-top: 8px;
    }

    .status-completed {
        background: #d4edda;
        color: #155724;
    }

    .status-current {
        background: #cce7ff;
        color: #004085;
    }

    .status-pending {
        background: #f8f9fa;
        color: #6c757d;
    }

    /* FIX: THÊM STYLES CHO ĐIỂM SỐ */
    .grade-row {
        font-weight: 600;
        border-top: 1px solid rgba(0,0,0,0.1);
        padding-top: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .grade-display {
        font-size: 1.1rem;
        font-weight: 700;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .grade-display.grade-success {
        background: #d4edda;
        color: #155724;
    }
    
    .grade-display.grade-info {
        background: #cce7ff;
        color: #004085;
    }
    
    .grade-display.grade-primary {
        background: #cce0ff;
        color: #003087;
    }
    
    .grade-display.grade-warning {
        background: #fff3cd;
        color: #856404;
    }
    
    .grade-display.grade-danger {
        background: #f8d7da;
        color: #721c24;
    }
    
    .grade-display.grade-secondary {
        background: #e2e3e5;
        color: #383d41;
    }
    
    .grade-letter {
        font-size: 0.8rem;
        opacity: 0.8;
    }
    
    .grade-description {
        font-size: 0.875rem;
        color: #6c757d;
        font-style: italic;
        margin-top: 0.25rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .timeline::before {
            left: 30px;
        }

        .timeline-item:nth-child(odd) .timeline-content,
        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 80px;
            margin-right: 0;
            text-align: left;
        }

        .timeline-icon {
            left: 30px;
            transform: translateX(-50%);
        }

        .page-title h1 {
            font-size: 1.8rem;
        }
    }
</style>

<div class="page-title">
    <h1>LỘ TRÌNH ĐỒ ÁN TỐT NGHIỆP</h1>
    <p class="page-subtitle">Theo dõi tiến độ và các mốc quan trọng trong quá trình thực hiện đồ án của bạn</p>
    
    <!-- User stats info -->
    <div class="row g-3 mt-3 mb-4">
        <div class="col-md-3">
            <div class="bg-white rounded-3 p-3 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-diagram-3 text-primary fs-4 me-3"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['current_project'] }}</div>
                        <small class="text-muted">Dự án hiện tại</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white rounded-3 p-3 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-percent text-success fs-4 me-3"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['project_progress'] }}%</div>
                        <small class="text-muted">Tiến độ</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white rounded-3 p-3 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-file-text text-warning fs-4 me-3"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['completed_submissions'] }}</div>
                        <small class="text-muted">Bài đã nộp</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white rounded-3 p-3 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-bell text-info fs-4 me-3"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['unread_notifications'] }}</div>
                        <small class="text-muted">Thông báo mới</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Show project info if exists -->
@if($user->projects)
    <div class="alert alert-info mb-4">
        <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Thông tin dự án của bạn</h6>
        <p class="mb-2"><strong>Đề tài:</strong> {{ $user->projects->title }}</p>
        <p class="mb-2"><strong>Mã dự án:</strong> {{ $user->projects->code }}</p>
        <p class="mb-2"><strong>GVHD:</strong> {{ $user->projects->supervisors_display }}</p>
        <p class="mb-0"><strong>Lớp - Ngành:</strong> {{ $user->formatted_department }}</p>
    </div>
@else
    <!-- HIỂN THỊ THÔNG TIN CÁC ĐỢT ĐỒ ÁN -->
    <div class="alert alert-warning mb-4">
        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Chưa có dự án</h6>
        <p class="mb-3">Bạn chưa đăng ký đợt đồ án nào. Hãy xem thông tin các đợt bên dưới và đăng ký.</p>
        <a href="{{ route('student.register.index') }}" class="btn btn-warning">
            <i class="bi bi-pen me-1"></i>Đăng ký đợt đồ án ngay
        </a>
    </div>

    <!-- HIỂN THỊ THÔNG TIN TẤT CẢ ĐỢT ĐỒ ÁN -->
    @if($availableBatches->count() > 0)
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-calendar-event me-2"></i>Các đợt đồ án khả dụng
                </h5>
            </div>
            <div class="card-body p-0">
                @foreach($availableBatches as $batch)
                    @php
                        // DATE-only comparisons for batches
                        $today = \Carbon\Carbon::today();
                        $bStart = \Carbon\Carbon::parse($batch->start_date);
                        $bEnd   = \Carbon\Carbon::parse($batch->end_date);
                        $isCurrentBatch = $today->gte($bStart) && $today->lte($bEnd);
                        $isUpcoming = $today->lt($bStart);
                        $registerMilestone = $batch->milestones->where('name', 'Chọn đợt làm đồ án')->first();
                        $canRegister = $registerMilestone && $today->lte(\Carbon\Carbon::parse($registerMilestone->end_date));
                    @endphp
                    
                    <div class="border-bottom p-4 {{ $isCurrentBatch ? 'bg-light' : '' }}">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="fw-bold {{ $isCurrentBatch ? 'text-primary' : '' }}">
                                    {{ $batch->name }}
                                    @if($isCurrentBatch)
                                        <span class="badge bg-primary ms-2">Đang diễn ra</span>
                                    @elseif($isUpcoming)
                                        <span class="badge bg-warning ms-2">Sắp tới</span>
                                    @endif
                                </h6>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                                </p>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-book me-1"></i>{{ $batch->semester->name }}
                                </p>
                                
                                <!-- MILESTONES PREVIEW -->
                                <div class="mt-2">
                                    <small class="text-muted fw-semibold">Các mốc thời gian:</small>
                                    <div class="row g-2 mt-1">
                                        @foreach($batch->milestones->take(3) as $milestone)
                                            <div class="col-md-4">
                                                <div class="small text-muted">
                                                    <i class="bi bi-dot"></i>{{ $milestone->name }}
                                                    <br><span class="text-primary small">
                                                        {{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m') }} - 
                                                        {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m') }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($batch->milestones->count() > 3)
                                            <div class="col-md-4">
                                                <small class="text-muted">
                                                    ... và {{ $batch->milestones->count() - 3 }} mốc khác
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                @if($canRegister)
                                    <span class="badge bg-success mb-2">Đang mở đăng ký</span><br>
                                    <a href="{{ route('student.register.index') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pen me-1"></i>Đăng ký ngay
                                    </a>
                                @elseif($isUpcoming)
                                    <span class="badge bg-secondary mb-2">Chưa mở đăng ký</span>
                                @else
                                    <span class="badge bg-danger mb-2">Hết hạn đăng ký</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Hiện tại chưa có đợt đồ án nào khả dụng. Vui lòng chờ thông báo từ khoa.
        </div>
    @endif
@endif

<!-- TIMELINE CHỈ HIỂN THỊ KHI ĐÃ CÓ PROJECT -->
@if($user->projects && $milestones->count() > 0)
<div class="timeline-container">
    <div class="timeline">
        @php
            $today = \Carbon\Carbon::today();
            $timelineIcons = [
                'Chọn đợt làm đồ án' => 'bi-calendar-check',
                'Phân công Giảng viên hướng dẫn' => 'bi-person-plus',
                'Nộp đề cương' => 'bi-file-earmark-text',
                'Nộp báo cáo tiến độ' => 'bi-graph-up',
                'Nộp đồ án cuối cùng' => 'bi-file-earmark-check',
                'Cập nhật điểm từ Hội đồng' => 'bi-award'
            ];
        @endphp
        
        @foreach($milestones as $index => $milestone)
            @php
                $startDate = \Carbon\Carbon::parse($milestone->start_date);
                $endDate = \Carbon\Carbon::parse($milestone->end_date);
                
                // Xác định trạng thái dựa trên ngày hiện tại (DATE-only)
                if ($today->gt($endDate)) {
                    $status = 'completed';
                    $statusClass = 'status-completed';
                    $statusText = 'Đã xong';
                } elseif ($today->gte($startDate) && $today->lte($endDate)) {
                    $status = 'current';
                    $statusClass = 'status-current';
                    $statusText = 'Đang diễn ra';
                } else {
                    $status = 'pending';
                    $statusClass = 'status-pending';
                    $statusText = 'Chưa bắt đầu';
                }
                
                // Icon cho milestone với fallback
                $icon = $timelineIcons[$milestone->name] ?? 'bi-circle';
            @endphp
            
            <div class="timeline-item">
                <div class="timeline-icon {{ $status }}">
                    <i class="{{ $icon }}"></i>
                </div>
                <div class="timeline-content {{ $status }}">
                    <div class="timeline-date">
                        {{ $startDate->format('d/m') }} - {{ $endDate->format('d/m') }}
                    </div>
                    <h4 class="timeline-title">{{ $milestone->name }}</h4>
                    <p class="timeline-description">
                        {{ $milestone->description ?? 'Mô tả sẽ được cập nhật' }}
                    </p>
                    
                    <div class="mt-3">
                        <div class="text-muted small">
                            <i class="bi bi-calendar me-1"></i> 
                            Từ {{ $startDate->format('d/m/Y') }} đến {{ $endDate->format('d/m/Y') }}<br>
                            
                            @if($status === 'completed')
                                <i class="bi bi-check-circle-fill text-success me-1"></i>
                                Đã xong vào {{ $endDate->format('d/m/Y') }}
                            @elseif($status === 'current')
                                @php
                                    $daysLeft = $today->diffInDays($endDate, false);
                                @endphp
                                <i class="bi bi-clock text-warning me-1"></i>
                                Còn {{ max(0, $daysLeft) }} ngày (đến {{ $endDate->format('d/m/Y') }})
                            @else
                                @php
                                    // days until start should never be negative
                                    $daysToStart = $today->diffInDays($startDate, false);
                                @endphp
                                <i class="bi bi-hourglass text-muted me-1"></i>
                                Bắt đầu sau {{ max(0, $daysToStart) }} ngày
                            @endif
                        </div>
                        
                        @if($milestone->name === 'Phân công Giảng viên hướng dẫn' && $user->projects && ($user->projects->supervisor1 || $user->projects->supervisor2))
                            <div class="mt-2 text-muted small">
                                @if($user->projects->supervisor1)
                                    <i class="bi bi-person me-1"></i> GVHD 1: {{ $user->projects->supervisor1->display_name ?? $user->projects->supervisor1->username }}<br>
                                @endif
                                @if($user->projects->supervisor2)
                                    <i class="bi bi-person me-1"></i> GVHD 2: {{ $user->projects->supervisor2->display_name ?? $user->projects->supervisor2->username }}<br>
                                @endif
                                <i class="bi bi-bookmark me-1"></i> Đề tài: {{ $user->projects->title }}
                            </div>
                        @endif
                        
                        @if($milestone->name === 'Nộp đồ án cuối cùng')
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $stats['project_progress'] }}%; background: #007bff;" 
                                     aria-valuenow="{{ $stats['project_progress'] }}" 
                                     aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="text-muted small mt-1">
                                <i class="bi bi-graph-up me-1"></i> Tiến độ tổng thể: {{ $stats['project_progress'] }}%
                            </div>
                        @endif
                    </div>
                    
                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                    
                    @if($status === 'current' && $milestone->name !== 'Phân công Giảng viên hướng dẫn' && $milestone->name !== 'Chọn đợt làm đồ án')
                        <div class="mt-2">
                            @php
                                // Xác định link nộp bài dựa trên loại milestone
                                $submissionRoute = '#';
                                if (stripos($milestone->name, 'đề cương') !== false) {
                                    $submissionRoute = route('student.submissions.index', ['type' => 'proposal']);
                                } elseif (stripos($milestone->name, 'báo cáo tiến độ') !== false) {
                                    $submissionRoute = route('student.submissions.index', ['type' => 'progress']);
                                } elseif (stripos($milestone->name, 'đồ án cuối cùng') !== false) {
                                    $submissionRoute = route('student.submissions.index', ['type' => 'final']);
                                }
                            @endphp
                            <a href="{{ $submissionRoute }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-upload me-1"></i>Nộp bài
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

@endsection

@section('show-fab', 'true')
@section('fab-title', 'Thông báo mới ({{ $stats["unread_notifications"] }})')
@section('fab-icon', 'bi bi-bell')

@section('dashboard-scripts')
// Smooth scrolling for timeline items
document.addEventListener('DOMContentLoaded', function() {
    const timelineItems = document.querySelectorAll('.timeline-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    timelineItems.forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        item.style.transition = 'all 0.6s ease';
        observer.observe(item);
    });
});

// FAB click handler với real data
const fabEl = document.querySelector('.app-fab');
if (fabEl) {
document.querySelector('.app-fab').addEventListener('click', function() {
    const notificationCount = {{ $stats['unread_notifications'] }};
    if (notificationCount > 0) {
        window.location.href = '{{ route("student.notifications.index") }}';
    } else {
        alert('Bạn không có thông báo mới!');
    }
});
}

// Auto scroll to current milestone
document.addEventListener('DOMContentLoaded', function() {
    const currentMilestone = document.querySelector('.timeline-icon.current');
    if (currentMilestone) {
        setTimeout(() => {
            currentMilestone.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        }, 1000);
    }
});
@endsection