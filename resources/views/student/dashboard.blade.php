{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\student\dashboard.blade.php --}}
@extends('layouts.student_dashboard')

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

<!-- Show project info if exists - CẬP NHẬT HIỂN THỊ ĐIỂM VÀ XẾP LOẠI -->
@if($user->projects)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-folder-open me-2"></i>Thông tin dự án của bạn
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-8">
                    <h6 class="fw-bold text-primary mb-3">{{ $user->projects->title }}</h6>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <small class="text-muted">Mã dự án:</small>
                            <div><code class="bg-light p-1 rounded">{{ $user->projects->code }}</code></div>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted">Trạng thái:</small>
                            <div><span class="badge bg-{{ $user->projects->status_color }}">{{ $user->projects->status_display }}</span></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Giảng viên hướng dẫn:</small>
                        <div>{{ $user->projects->supervisors_display }}</div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Lớp - Ngành:</small>
                        <div>{{ $user->formatted_department }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    @if($user->projects->final_grade !== null)
                        <!-- HIỂN THỊ ĐIỂM VÀ XẾP LOẠI THEO DATABASE -->
                        <div class="text-center p-3 bg-light rounded-3">
                            <div class="display-4 fw-bold text-{{ $user->projects->grade_color }} mb-2">
                                {{ $user->projects->grade_letter }}
                            </div>
                            <div class="h5 mb-2">{{ number_format($user->projects->final_grade, 2) }}/10</div>
                            <div class="small text-muted mb-3">{{ $user->projects->grade_description }}</div>
                            
                            @if($user->projects->isPassingGrade())
                                <div class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>ĐẠT
                                </div>
                            @else
                                <div class="badge bg-danger">
                                    <i class="bi bi-x-circle me-1"></i>KHÔNG ĐẠT
                                </div>
                            @endif
                        </div>
                    @elseif($user->projects->status === 'completed')
                        <!-- CHƯA CÓ ĐIỂM NHƯNG ĐÃ HOÀN THÀNH -->
                        <div class="text-center p-3 bg-warning bg-opacity-10 rounded-3">
                            <div class="display-4 text-warning mb-2">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div class="h6 text-warning">Chờ chấm điểm</div>
                            <div class="small text-muted">Đã nộp đủ bài, chờ giảng viên chấm điểm</div>
                        </div>
                    @else
                        <!-- ĐANG THỰC HIỆN -->
                        <div class="text-center p-3 bg-info bg-opacity-10 rounded-3">
                            <div class="display-4 text-info mb-2">
                                <i class="bi bi-gear-fill"></i>
                            </div>
                            <div class="h6 text-info">Đang thực hiện</div>
                            <div class="small text-muted">
                                Tiến độ: {{ $stats['project_progress'] }}%
                                <br>Đã nộp: {{ $stats['completed_submissions'] }} bài
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="border-top pt-3 mt-3">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('student.project') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-eye me-1"></i>Xem chi tiết
                    </a>
                    
                    @if($user->projects->status === 'in_progress')
                        <a href="{{ route('student.submissions.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-upload me-1"></i>Nộp bài
                        </a>
                    @endif

                    @if($user->projects->final_grade && $user->projects->isPassingGrade())
                        <span class="badge bg-success align-self-center">
                            <i class="bi bi-trophy me-1"></i>Đã hoàn thành xuất sắc
                        </span>
                    @elseif($user->projects->final_grade && !$user->projects->isPassingGrade())
                        <span class="badge bg-danger align-self-center">
                            <i class="bi bi-exclamation-triangle me-1"></i>Cần cải thiện
                        </span>
                    @endif
                </div>
            </div>
        </div>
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
                        $isCurrentBatch = now()->between($batch->start_date, $batch->end_date);
                        $isUpcoming = now()->lt($batch->start_date);
                        $canRegister = $batch->milestones->where('name', 'Chọn đợt làm đồ án')->first() 
                                      && now()->lte($batch->milestones->where('name', 'Chọn đợt làm đồ án')->first()->end_date);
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
            $today = \Carbon\Carbon::now();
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
                
                // XÁC ĐỊNH TRẠNG THÁI DỰA TRÊN SUBMISSIONS THỰC TẾ
                $status = 'pending';
                $statusClass = 'status-pending';
                $statusText = 'Chưa thực hiện';
                
                // Logic cho từng milestone cụ thể
                switch($milestone->name) {
                    case 'Chọn đợt làm đồ án':
                        if ($user->projects && $user->projects->status !== 'draft') {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Đã hoàn thành';
                        }
                        break;
                        
                    case 'Phân công Giảng viên hướng dẫn':
                        if ($user->projects && $user->projects->supervisor1_id) {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Đã hoàn thành';
                        }
                        break;
                        
                    case 'Nộp đề cương':
                        if ($user->projects && $user->projects->hasSubmissionFor('Nộp đề cương')) {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Đã nộp';
                        } elseif ($today->between($startDate, $endDate)) {
                            $status = 'current';
                            $statusClass = 'status-current';
                            $statusText = 'Đang diễn ra';
                        }
                        break;
                        
                    case 'Nộp báo cáo tiến độ':
                        if ($user->projects && $user->projects->hasSubmissionFor('Nộp báo cáo tiến độ')) {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Đã nộp';
                        } elseif ($today->between($startDate, $endDate)) {
                            $status = 'current';
                            $statusClass = 'status-current';
                            $statusText = 'Đang diễn ra';
                        }
                        break;
                        
                    case 'Nộp đồ án cuối cùng':
                        if ($user->projects && $user->projects->hasSubmissionFor('Nộp đồ án cuối cùng')) {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Đã nộp';
                        } elseif ($today->between($startDate, $endDate)) {
                            $status = 'current';
                            $statusClass = 'status-current';
                            $statusText = 'Đang diễn ra';
                        }
                        break;
                        
                    case 'Cập nhật điểm từ Hội đồng':
                    case 'Cập nhật điểm từ hội đồng':
                        if ($user->projects && $user->projects->final_grade !== null) {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Đã chấm điểm';
                        } elseif ($today->between($startDate, $endDate)) {
                            $status = 'current';
                            $statusClass = 'status-current';
                            $statusText = 'Đang chấm điểm';
                        }
                        break;
                        
                    default:
                        // Fallback logic theo thời gian
                        if ($today->gt($endDate)) {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Hoàn thành';
                        } elseif ($today->between($startDate, $endDate)) {
                            $status = 'current';
                            $statusClass = 'status-current';
                            $statusText = 'Đang thực hiện';
                        }
                }
                
                // Icon cho milestone với fallback
                $icon = $timelineIcons[$milestone->name] ?? 'bi-circle';
            @endphp
            
            <div class="timeline-item">
                <div class="timeline-icon {{ $status }}">
                    <i class="{{ $icon }}"></i>
                </div>
                <div class="timeline-content">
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
                                Đã hoàn thành vào {{ $endDate->format('d/m/Y') }}
                            @elseif($status === 'current')
                                @php
                                    $daysLeft = floor($today->diffInDays($endDate, false));
                                @endphp
                                <i class="bi bi-clock text-warning me-1"></i>
                                Còn {{ $daysLeft }} ngày (đến {{ $endDate->format('d/m/Y') }})
                            @else
                                @php
                                    $daysToStart = floor($startDate->diffInDays($today, false));
                                @endphp
                                <i class="bi bi-hourglass text-muted me-1"></i>
                                Bắt đầu sau {{ $daysToStart }} ngày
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
                entry.target.style.transform = 'translateY(0)';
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
document.querySelector('.fab').addEventListener('click', function() {
    const notificationCount = {{ $stats['unread_notifications'] }};
    if (notificationCount > 0) {
        window.location.href = '{{ route("student.notifications.index") }}';
    } else {
        alert('Bạn không có thông báo mới!');
    }
});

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