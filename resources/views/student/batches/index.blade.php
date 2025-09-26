@extends('layouts.student_dashboard')

@section('page-title', 'Thông tin các đợt - Sinh viên')
@section('nav-batches', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-calendar-event me-3"></i>THÔNG TIN CÁC ĐỢT ĐỒ ÁN
    </h1>
    <p class="lead text-muted">Xem thông tin chi tiết và đăng ký các đợt đồ án khả dụng</p>
</div>

<!-- Current Batches -->
@if($currentBatches->count() > 0)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
            <h5 class="mb-0">
                <i class="bi bi-play-circle me-2"></i>Đợt đang diễn ra ({{ $currentBatches->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @foreach($currentBatches as $batch)
                <div class="border-bottom p-4 bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="fw-bold text-primary">{{ $batch->name }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                                {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                            </p>
                            <p class="text-muted small">
                                <i class="bi bi-book me-1"></i>{{ $batch->semester->name }}
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-primary mb-2">Đang diễn ra</span><br>
                            <a href="{{ route('student.batches.show', $batch->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Upcoming Batches -->
@if($upcomingBatches->count() > 0)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header bg-warning text-dark" style="border-radius: 15px 15px 0 0;">
            <h5 class="mb-0">
                <i class="bi bi-clock me-2"></i>Đợt sắp tới ({{ $upcomingBatches->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @foreach($upcomingBatches as $batch)
                <div class="border-bottom p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="fw-bold">{{ $batch->name }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                                {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                            </p>
                            <p class="text-muted small">
                                <i class="bi bi-book me-1"></i>{{ $batch->semester->name }}
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-warning mb-2">Sắp tới</span><br>
                            <a href="{{ route('student.batches.show', $batch->id) }}" class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Completed Batches -->
@if($completedBatches->count() > 0)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header bg-secondary text-white" style="border-radius: 15px 15px 0 0;">
            <h5 class="mb-0">
                <i class="bi bi-check-circle me-2"></i>Đợt đã hoàn thành ({{ $completedBatches->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            @foreach($completedBatches->take(5) as $batch)
                <div class="border-bottom p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="fw-bold text-muted">{{ $batch->name }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                                {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                            </p>
                            <p class="text-muted small">
                                <i class="bi bi-book me-1"></i>{{ $batch->semester->name }}
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-secondary mb-2">Đã hoàn thành</span><br>
                            <a href="{{ route('student.batches.show', $batch->id) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
            @if($completedBatches->count() > 5)
                <div class="p-3 text-center">
                    <small class="text-muted">Và {{ $completedBatches->count() - 5 }} đợt khác...</small>
                </div>
            @endif
        </div>
    </div>
@endif

@if($currentBatches->count() === 0 && $upcomingBatches->count() === 0 && $completedBatches->count() === 0)
    <div class="text-center py-5">
        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
        <h5 class="mt-3 text-muted">Không có đợt đồ án nào</h5>
        <p class="text-muted">Hiện tại chưa có đợt đồ án nào khả dụng</p>
    </div>
@endif

@endsection
