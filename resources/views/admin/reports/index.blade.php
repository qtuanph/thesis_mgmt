@extends('layouts.admin_layout')

@section('page-title', 'Báo cáo & Thống kê - Tổng quan')
@section('nav-reports-overview', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-1"><i class="bi bi-speedometer2 me-2 text-primary"></i>Báo cáo & Thống kê tổng quan</h1>
                <div class="breadcrumb-text">Dashboard tổng hợp các số liệu quan trọng</div>
            </div>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row g-4 mb-4">
        <!-- Total Projects -->
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="icon-3rem text-primary"><i class="bi bi-folder2-open"></i></div>
                <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total_projects'] }}</div>
                <div class="text-muted">Tổng số đồ án</div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="icon-3rem text-danger"><i class="bi bi-people"></i></div>
                <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total_students'] }}</div>
                <div class="text-muted">Tổng sinh viên</div>
            </div>
        </div>

        <!-- Total Submissions -->
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="icon-3rem text-info"><i class="bi bi-file-earmark-text"></i></div>
                <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total_submissions'] }}</div>
                <div class="text-muted">Tổng bài nộp</div>
            </div>
        </div>

        <!-- Public Projects -->
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="icon-3rem text-success"><i class="bi bi-building"></i></div>
                <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total_public_projects'] }}</div>
                <div class="text-muted">Thư viện công khai</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Submissions this month -->
        <div class="col-md-4">
            <div class="card-clean h-100">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-check text-success icon-3rem"></i>
                    <div class="h4 fw-bold mt-3 mb-0">{{ $stats['submissions_this_month'] }}</div>
                    <p class="text-muted mb-0">Bài nộp tháng này</p>
                </div>
            </div>
        </div>

        <!-- Average Grade -->
        <div class="col-md-4">
            <div class="card-clean h-100">
                <div class="card-body text-center">
                    <i class="bi bi-award text-warning icon-3rem"></i>
                    <div class="h4 fw-bold mt-3 mb-0">{{ number_format($stats['avg_grade'] ?? 0, 2) }}</div>
                    <p class="text-muted mb-0">Điểm trung bình</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card-clean h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2"></i>Truy cập nhanh</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.reports.submissions') }}" class="btn btn-secondary-clean btn-sm">
                            <i class="bi bi-file-earmark-bar-graph me-1"></i>Báo cáo Nộp bài
                        </a>
                        <a href="{{ route('admin.reports.grades') }}" class="btn btn-secondary-clean btn-sm">
                            <i class="bi bi-award me-1"></i>Báo cáo Điểm số
                        </a>
                        <a href="{{ route('admin.reports.students') }}" class="btn btn-secondary-clean btn-sm">
                            <i class="bi bi-people me-1"></i>Báo cáo Sinh viên
                        </a>
                        <a href="{{ route('admin.reports.public-library') }}" class="btn btn-secondary-clean btn-sm">
                            <i class="bi bi-building me-1"></i>Báo cáo Thư viện
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê theo trạng thái -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-pie-chart me-2"></i>Phân bố Đồ án theo Trạng thái</div>
        </div>
        <div class="card-body">
            <div class="row">
                @php
                    $statusConfig = [
                        'draft' => ['name' => 'Nháp', 'color' => 'secondary', 'icon' => 'file-earmark'],
                        'in_progress' => ['name' => 'Đang thực hiện', 'color' => 'primary', 'icon' => 'hourglass-split'],
                        'submitted' => ['name' => 'Đã nộp', 'color' => 'info', 'icon' => 'check-circle'],
                        'graded' => ['name' => 'Đã chấm điểm', 'color' => 'success', 'icon' => 'award'],
                        'archived' => ['name' => 'Đã lưu trữ', 'color' => 'dark', 'icon' => 'archive'],
                    ];
                @endphp

                @foreach($statusConfig as $status => $config)
                    <div class="col-md-2">
                        <div class="text-center p-3">
                            <i class="bi bi-{{ $config['icon'] }} text-{{ $config['color'] }} icon-2rem"></i>
                            <h3 class="fw-bold mt-2 mb-0">{{ $stats['projects_by_status'][$status] ?? 0 }}</h3>
                            <small class="text-muted">{{ $config['name'] }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4">
        <!-- Project Status Chart -->
        <div class="col-md-6">
            <div class="card-clean h-100">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Biểu đồ Trạng thái Đồ án</div>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Monthly Submissions Chart -->
        <div class="col-md-6">
            <div class="card-clean h-100">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-graph-up me-2"></i>Xu hướng Nộp bài</div>
                </div>
                <div class="card-body">
                    <canvas id="submissionsChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Nháp', 'Đang thực hiện', 'Đã nộp', 'Đã chấm điểm', 'Đã lưu trữ'],
                datasets: [{
                    data: [
                    {{ $stats['projects_by_status']['draft'] ?? 0 }},
                    {{ $stats['projects_by_status']['in_progress'] ?? 0 }},
                    {{ $stats['projects_by_status']['submitted'] ?? 0 }},
                    {{ $stats['projects_by_status']['graded'] ?? 0 }},
                        {{ $stats['projects_by_status']['archived'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#6c757d',
                        '#0d6efd',
                        '#0dcaf0',
                        '#198754',
                        '#212529'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Submissions Trend Chart
        const submissionsCtx = document.getElementById('submissionsChart').getContext('2d');
        new Chart(submissionsCtx, {
            type: 'line',
            data: {
                labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6'],
                datasets: [{
                    label: 'Số bài nộp',
                    data: [12, 19, 15, 25, {{ $stats['submissions_this_month'] }}, 22],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush