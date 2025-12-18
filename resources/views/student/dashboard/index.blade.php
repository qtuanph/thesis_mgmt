{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\student\dashboard.blade.php --}}
@extends('layouts.student_layout')

@section('page-title', 'Dashboard - Trang chủ')
@section('nav-dashboard', 'active')

@section('dashboard-content')

    <div class="page-header d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1"><i class="bi bi-speedometer2 me-2"></i>Trang chủ</h1>
            <div class="breadcrumb-text">Theo dõi tiến độ và các mốc quan trọng của đồ án</div>
        </div>
    </div>

    <!-- User stats info -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card-clean h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-diagram-3 fs-3 text-primary"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['current_project'] }}</div>
                        <div class="text-muted small">Đồ án hiện tại</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-percent fs-3 text-success"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['project_progress'] }}%</div>
                        <div class="text-muted small">Tiến độ</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-file-text fs-3 text-warning"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['completed_submissions'] }}</div>
                        <div class="text-muted small">Bài đã nộp</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-bell fs-3 text-info"></i>
                    <div>
                        <div class="fw-bold">{{ $stats['unread_notifications'] }}</div>
                        <div class="text-muted small">Thông báo mới</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Show project info if exists -->
    @if($user->projects)
        <div class="alert alert-info mb-4">
            <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Thông tin đồ án của bạn</h6>
            <p class="mb-2"><strong>Đề tài:</strong> {{ $user->projects->title }}</p>
            <p class="mb-2"><strong>Mã đồ án:</strong> {{ $user->projects->code }}</p>
            <p class="mb-2"><strong>GVHD:</strong> {{ $user->projects->supervisors_display }}</p>
            <p class="mb-0"><strong>Lớp - Ngành:</strong> {{ $user->formatted_department }}</p>
        </div>
    @else
        @php
            $latestBatch = $user->studentBatches->first();
        @endphp

        @if($latestBatch)
            <div class="alert alert-success mb-4 border-success border-opacity-25 bg-success bg-opacity-10 text-success-emphasis">
                <h6 class="alert-heading fw-bold"><i class="bi bi-check-circle-fill me-2"></i>Đã đăng ký đợt đồ án</h6>
                <p class="mb-2">Bạn đã đăng ký tham gia đợt: <strong>{{ $latestBatch->batch->name }}</strong>
                    ({{ $latestBatch->batch->semester->name }})</p>
                <p class="mb-3">Hiện tại bạn chưa có đề tài chính thức. Vui lòng hoàn tất các bước đăng ký nguyện vọng hoặc đăng ký
                    đề tài.</p>

                <a href="{{ route('student.register.index') }}" class="btn btn-success fw-semibold">
                    <i class="bi bi-arrow-right-circle me-2"></i>Tiếp tục quy trình đăng ký
                </a>
            </div>
        @else
            <!-- HIỂN THỊ THÔNG TIN CÁC ĐỢT ĐỒ ÁN -->
            <div class="alert alert-warning mb-4">
                <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Chưa có đồ án</h6>
                <p class="mb-3">Bạn chưa đăng ký đợt đồ án nào. Hãy xem thông tin các đợt bên dưới và đăng ký.</p>
                <a href="{{ route('student.register.index') }}" class="btn btn-primary-clean">
                    <i class="bi bi-pen me-1"></i>Đăng ký đợt đồ án ngay
                </a>
            </div>
        @endif

        <!-- HIỂN THỊ THÔNG TIN TẤT CẢ ĐỢT ĐỒ ÁN -->
        @if($availableBatches->count() > 0)
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-calendar-event me-2"></i>Các đợt đồ án khả dụng</div>
                </div>
                <div class="card-body p-0">
                    @foreach($availableBatches as $batch)
                        @php
                            // DATE-only comparisons for batches
                            $today = \Carbon\Carbon::today();
                            $bStart = \Carbon\Carbon::parse($batch->start_date);
                            $bEnd = \Carbon\Carbon::parse($batch->end_date);
                            $isCurrentBatch = $today->gte($bStart) && $today->lte($bEnd);
                            $isUpcoming = $today->lt($bStart);
                            $registerMilestone = $batch->milestones->where('name', \App\Constants\MilestoneName::REGISTRATION)->first();
                            $canRegister = $registerMilestone && $today->lte(\Carbon\Carbon::parse($registerMilestone->end_date));
                        @endphp

                        <div class="border-bottom p-3 {{ $isCurrentBatch ? 'bg-light' : '' }}">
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
                                        <span class="badge badge-simple bg-success mb-2">Đang mở đăng ký</span><br>
                                        <a href="{{ route('student.register.index') }}" class="btn btn-primary-clean btn-sm">
                                            <i class="bi bi-pen me-1"></i>Đăng ký ngay
                                        </a>
                                    @elseif($isUpcoming)
                                        <span class="badge badge-simple bg-secondary mb-2">Chưa mở đăng ký</span>
                                    @else
                                        <span class="badge badge-simple bg-danger mb-2">Hết hạn đăng ký</span>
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

    <!-- TIMELINE HIỂN THỊ KHI ĐÃ CÓ PROJECT HOẶC BATCH -->
@if(($user->projects || $user->studentBatches->isNotEmpty()) && $milestones->count() > 0)
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-flag me-2"></i>Lộ trình đồ án của bạn</div>
            </div>
            <div class="card-body">
                <style>
                    /* Minimal Bootstrap-friendly vertical timeline */
                    .timeline {
                        position: relative;
                    }

                    .timeline:before {
                        content: "";
                        position: absolute;
                        left: 14px;
                        top: 0;
                        bottom: 0;
                        width: 2px;
                        background: var(--bs-border-color);
                    }

                    .timeline-item {
                        position: relative;
                        padding-left: 2.5rem;
                        margin-bottom: 1rem;
                    }

                    .timeline-dot {
                        position: absolute;
                        left: 6px;
                        top: .65rem;
                        width: 16px;
                        height: 16px;
                        border-radius: 50%;
                        background: var(--bs-body-bg);
                        border: 2px solid var(--bs-secondary);
                    }

                    .timeline-item.current .timeline-dot {
                        border-color: var(--bs-primary);
                        background-color: var(--bs-primary);
                    }

                    .timeline-item.completed .timeline-dot {
                        border-color: var(--bs-success);
                    }

                    .timeline-item.pending .timeline-dot {
                        border-color: var(--bs-secondary);
                    }
                </style>
                @php
                    $today = \Carbon\Carbon::today();
                    $timelineIcons = [
                        \App\Constants\MilestoneName::REGISTRATION => 'bi-calendar-check',
                        \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT => 'bi-person-plus',
                        \App\Constants\MilestoneName::PROPOSAL_SUBMISSION => 'bi-file-earmark-text',
                        'Nộp báo cáo tiến độ' => 'bi-graph-up',
                        \App\Constants\MilestoneName::THESIS_SUBMISSION => 'bi-file-earmark-check',
                        \App\Constants\MilestoneName::THESIS_DEFENSE => 'bi-award',
                        \App\Constants\MilestoneName::DEFENSE_REVIEW => 'bi-眼镜'
                    ];
                @endphp

                <div class="timeline">
                    @foreach($milestones as $index => $milestone)
                        @php
                            $startDate = \Carbon\Carbon::parse($milestone->start_date);
                            $endDate = \Carbon\Carbon::parse($milestone->end_date);

                            // Kiểm tra xem sinh viên đã hoàn thành milestone chưa
                            $milestoneCompleted = false;

                            // Kiểm tra hoàn thành cho từng loại milestone
                if ($milestone->name === \App\Constants\MilestoneName::REGISTRATION) {
                    // Đã hoàn thành nếu sinh viên có project HOẶC đã đăng ký batch
                    $milestoneCompleted = ($user->projects !== null) || ($user->studentBatches->isNotEmpty());
                } elseif ($milestone->name === \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT) {
                                // Đã hoàn thành nếu có ít nhất 1 GVHD
                                $milestoneCompleted = $user->projects && ($user->projects->supervisor1_id !== null || $user->projects->supervisor2_id !== null);
                            } else {
                                // Các milestone nộp bài: kiểm tra đã nộp chưa
                                $milestoneCompleted = $user->projects && $user->projects->hasSubmissionFor($milestone->name);
                            }

                            // Xác định trạng thái dựa trên việc hoàn thành và thời gian
                            if ($milestoneCompleted) {
                                // Nếu đã hoàn thành milestone, luôn hiển thị "Hoàn thành"
                                $status = 'completed';
                                $statusClass = 'completed';
                                $statusText = 'Hoàn thành';
                            } elseif ($today->gt($endDate)) {
                                // Quá hạn nhưng chưa hoàn thành
                                $status = 'completed';
                                $statusClass = 'completed';
                                $statusText = 'Đã xong';
                            } elseif ($today->gte($startDate) && $today->lte($endDate)) {
                                $status = 'current';
                                $statusClass = 'current';
                                $statusText = 'Đang diễn ra';
                            } else {
                                $status = 'pending';
                                $statusClass = 'pending';
                                $statusText = 'Chưa bắt đầu';
                            }

                            // Icon cho milestone với fallback
                            $icon = $timelineIcons[$milestone->name] ?? 'bi-circle';

                            // Tính toán tiến độ theo thời gian (elapsed-based) cho mỗi mốc
                            $totalDays = max(1, $startDate->diffInDays($endDate) + 1);
                            if ($milestoneCompleted || $status === 'completed') {
                                $elapsedDays = $totalDays;
                                $percent = 100;
                            } elseif ($status === 'current') {
                                $elapsedDays = $startDate->diffInDays($today) + 1; // tính cả ngày hiện tại
                                $percent = min(100, round(100 * $elapsedDays / $totalDays));
                            } else {
                                $elapsedDays = 0;
                                $percent = 0;
                            }

                            // Kiểm tra đã nộp bài cho mốc này chưa (áp dụng cho các mốc có chữ "Nộp")
                            $alreadySubmitted = $milestoneCompleted && in_array($milestone->name, [\App\Constants\MilestoneName::PROPOSAL_SUBMISSION, 'Nộp báo cáo tiến độ', \App\Constants\MilestoneName::THESIS_SUBMISSION]);
                        @endphp
                        <div class="timeline-item {{ $statusClass }}">
                            <div class="timeline-dot"></div>
                            <div class="bg-white rounded border p-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="{{ $icon }} text-muted"></i>
                                        <div class="fw-semibold">{{ $milestone->name }}</div>
                                    </div>
                                    <span
                                        class="badge badge-simple {{ $status === 'completed' ? 'bg-success' : ($status === 'current' ? 'bg-primary' : 'bg-secondary') }}">{{ $statusText }}</span>
                                </div>
                                <div class="text-muted small mt-1"><i
                                        class="bi bi-calendar me-1"></i>{{ $startDate->format('d/m/Y') }} -
                                    {{ $endDate->format('d/m/Y') }}</div>
                                <div class="text-muted mt-2 text-prewrap">{{ $milestone->description ?? 'Mô tả sẽ được cập nhật' }}
                                </div>

                                <div class="mt-2 text-muted small">
                                    @if($status === 'completed')
                                        <i class="bi bi-check-circle-fill text-success me-1"></i> Đã xong vào
                                        {{ $endDate->format('d/m/Y') }}
                                    @elseif($status === 'current')
                                        @php $daysLeft = $today->diffInDays($endDate, false); @endphp
                                        <i class="bi bi-clock text-warning me-1"></i> Còn {{ max(0, $daysLeft) }} ngày (đến
                                        {{ $endDate->format('d/m/Y') }})
                                    @else
                                        @php $daysToStart = $today->diffInDays($startDate, false); @endphp
                                        <i class="bi bi-hourglass text-muted me-1"></i> Bắt đầu sau {{ max(0, $daysToStart) }} ngày
                                    @endif
                                </div>

                                <!-- Progress theo thời gian cho từng mốc -->
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar {{ $status === 'completed' ? 'bg-success' : ($status === 'current' ? 'bg-primary' : 'bg-secondary') }}"
                                        role="progressbar" style="width: {{ $percent }}%" aria-valuenow="{{ $percent }}"
                                        aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="text-muted small mt-1"><i class="bi bi-hourglass-split me-1"></i> Thời gian đã trôi qua:
                                    {{ $percent }}%</div>

                                @if($milestone->name === \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT && $user->projects && ($user->projects->supervisor1 || $user->projects->supervisor2))
                                    <div class="mt-2 text-muted small">
                                        @if($user->projects->supervisor1)
                                            <i class="bi bi-person me-1"></i> GVHD 1:
                                            {{ $user->projects->supervisor1->display_name ?? $user->projects->supervisor1->username }}<br>
                                        @endif
                                        @if($user->projects->supervisor2)
                                            <i class="bi bi-person me-1"></i> GVHD 2:
                                            {{ $user->projects->supervisor2->display_name ?? $user->projects->supervisor2->username }}<br>
                                        @endif
                                        <i class="bi bi-bookmark me-1"></i> Đề tài: {{ $user->projects->title }}
                                    </div>
                                @endif



                                @if($alreadySubmitted)
                                    <div class="mt-2">
                                        <span class="badge badge-simple bg-success"><i class="bi bi-check2-circle me-1"></i>Đã
                                            nộp</span>
                                    </div>
                                @endif

                                {{-- Chỉ hiển thị nút "Nộp bài" cho 3 milestone cụ thể --}}
                                @php
                                    $submissionMilestones = [\App\Constants\MilestoneName::PROPOSAL_SUBMISSION, 'Nộp báo cáo tiến độ', \App\Constants\MilestoneName::THESIS_SUBMISSION];
                                    $canSubmit = in_array($milestone->name, $submissionMilestones);
                                @endphp

                                @if($status === 'current' && !$alreadySubmitted && $canSubmit)
                                    <div class="mt-2">
                                        @php
                                            // Xác định link nộp bài dựa trên loại milestone
                                            $submissionRoute = '#';
                                            // Điều hướng về trang Quản lý Đồ án hợp nhất
                                            $submissionRoute = route('student.submissions.index');
                                        @endphp
                                        <a href="{{ $submissionRoute }}" class="btn btn-sm btn-secondary-clean">
                                            <i class="bi bi-upload me-1"></i>Nộp bài
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

@endsection

@section('show-fab')
@endsection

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

    // (FAB disabled on this page)

    // Auto scroll to current milestone
    document.addEventListener('DOMContentLoaded', function() {
    const currentMilestone = document.querySelector('.timeline-item.current');
    if (currentMilestone) {
    setTimeout(() => {
    currentMilestone.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 600);
    }
    });
@endsection