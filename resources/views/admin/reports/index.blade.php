@extends('layouts.admin_dashboard')

@section('page-title', 'Báo cáo & Thống kê - Tổng quan')
@section('nav-reports-overview', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #0d6efd;">
        <i class="bi bi-speedometer2 me-3"></i>BÁO CÁO & THỐNG KÊ TỔNG QUAN
    </h1>
    <p class="lead text-muted">Dashboard tổng hợp các số liệu quan trọng</p>
</div>

<!-- Thống kê tổng quan -->
<div class="row g-4 mb-4">
    <!-- Total Projects -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white text-center">
                <i class="bi bi-folder2-open" style="font-size: 3rem; opacity: 0.8;"></i>
                <h2 class="display-4 fw-bold mt-3 mb-0">{{ $stats['total_projects'] }}</h2>
                <p class="mb-0">Tổng số đồ án</p>
            </div>
        </div>
    </div>

    <!-- Total Students -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body text-white text-center">
                <i class="bi bi-people" style="font-size: 3rem; opacity: 0.8;"></i>
                <h2 class="display-4 fw-bold mt-3 mb-0">{{ $stats['total_students'] }}</h2>
                <p class="mb-0">Tổng sinh viên</p>
            </div>
        </div>
    </div>

    <!-- Total Submissions -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body text-white text-center">
                <i class="bi bi-file-earmark-text" style="font-size: 3rem; opacity: 0.8;"></i>
                <h2 class="display-4 fw-bold mt-3 mb-0">{{ $stats['total_submissions'] }}</h2>
                <p class="mb-0">Tổng bài nộp</p>
            </div>
        </div>
    </div>

    <!-- Public Projects -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="card-body text-white text-center">
                <i class="bi bi-building" style="font-size: 3rem; opacity: 0.8;"></i>
                <h2 class="display-4 fw-bold mt-3 mb-0">{{ $stats['total_public_projects'] }}</h2>
                <p class="mb-0">Thư viện công khai</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Submissions this month -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <i class="bi bi-calendar-check text-success" style="font-size: 3rem;"></i>
                <h2 class="display-5 fw-bold mt-3 mb-0">{{ $stats['submissions_this_month'] }}</h2>
                <p class="text-muted mb-0">Bài nộp tháng này</p>
            </div>
        </div>
    </div>

    <!-- Average Grade -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <i class="bi bi-award text-warning" style="font-size: 3rem;"></i>
                <h2 class="display-5 fw-bold mt-3 mb-0">{{ number_format($stats['avg_grade'] ?? 0, 2) }}</h2>
                <p class="text-muted mb-0">Điểm trung bình</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2"></i>Truy cập nhanh</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.reports.submissions') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i>Báo cáo Nộp bài
                    </a>
                    <a href="{{ route('admin.reports.grades') }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-award me-1"></i>Báo cáo Điểm số
                    </a>
                    <a href="{{ route('admin.reports.students') }}" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-people me-1"></i>Báo cáo Sinh viên
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Thống kê theo trạng thái -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-pie-chart me-2"></i>Phân bố Đồ án theo Trạng thái
        </h5>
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
                        <i class="bi bi-{{ $config['icon'] }} text-{{ $config['color'] }}" style="font-size: 2rem;"></i>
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
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Biểu đồ Trạng thái Đồ án</h6>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Submissions Chart -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Xu hướng Nộp bài</h6>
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
