@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Đợt đồ án - Admin')
@section('nav-batches', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Quản lý đợt đồ án</h1>
            <div class="breadcrumb-text">Quản trị / Đợt đồ án</div>
        </div>
        <a href="{{ route('admin.batches.create') }}" class="btn btn-primary-clean">
            <i class="bi bi-plus-circle me-1"></i>Tạo đợt đồ án mới
        </a>
    </div>
    <div class="mt-3 text-muted fs-0875">Tạo và quản lý các đợt đồ án tốt nghiệp</div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card-clean">
    <div class="card-header-clean d-flex justify-content-between align-items-center">
        <div class="section-title"><i class="bi bi-list-ul me-2"></i>Danh sách Đợt đồ án ({{ $paginatedBatches->total() }})</div>
        <div class="text-muted fs-0875">{{ $paginatedBatches->total() }} kết quả</div>
    </div>
    <div class="card-body p-0">
        @if($paginatedBatches->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-clean">
                    <thead>
                        <tr>
                            <th>Mã đợt</th>
                            <th>Tên đợt</th>
                            <th>Học kỳ</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                            <th>Milestones</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $currentSection = null;
                        @endphp
                        
                        @foreach($paginatedBatches as $batch)
                            @php
                                // Xác định section hiện tại
                                $batchStatus = '';
                                if ($batch->isCurrent()) {
                                    $batchStatus = 'current';
                                } elseif ($batch->isUpcoming()) {
                                    $batchStatus = 'upcoming';
                                } else {
                                    $batchStatus = 'completed';
                                }
                                
                                // Hiển thị header section nếu khác section trước
                                $showSectionHeader = $currentSection !== $batchStatus;
                                $currentSection = $batchStatus;
                            @endphp
                            
                            @if($showSectionHeader)
                                <tr>
                                    <td colspan="7" class="p-0">
                                        <div class="section-header 
                                            @if($batchStatus === 'current') bg-primary 
                                            @elseif($batchStatus === 'upcoming') bg-warning 
                                            @else bg-secondary @endif 
                                            text-white text-center py-2 fw-bold">
                                            @if($batchStatus === 'current')
                                                <i class="bi bi-play-circle me-2"></i>ĐANG DIỄN RA
                                            @elseif($batchStatus === 'upcoming')
                                                <i class="bi bi-clock me-2"></i>SẮP TỚI
                                            @else
                                                <i class="bi bi-check-circle me-2"></i>ĐÃ HOÀN THÀNH
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endif
                            
                            <tr class="@if($batch->isCurrent()) table-info @endif">
                                <td>
                                    <span class="badge 
                                        @if($batch->isCurrent()) bg-primary 
                                        @elseif($batch->isUpcoming()) bg-warning 
                                        @else bg-secondary @endif">
                                        {{ $batch->code }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="@if($batch->isCurrent()) text-primary @endif">
                                        {{ $batch->name }}
                                    </strong>
                                    @if($batch->isCurrent())
                                        <br><small class="badge bg-primary">Đang diễn ra</small>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $batch->semester->name }}</div>
                                    <small class="text-muted">{{ $batch->semester->academic_year }}</small>
                                </td>
                                <td>
                                    <div>{{ $batch->start_date->format('d/m/Y') }} - {{ $batch->end_date->format('d/m/Y') }}</div>
                                    <small class="text-muted">
                                        @php
                                            $duration = $batch->start_date->diffInDays($batch->end_date);
                                        @endphp
                                        ({{ $duration }} ngày)
                                    </small>
                                </td>
                                <td>
                                    @if($batch->isCurrent())
                                        <span class="badge bg-success">
                                            <i class="bi bi-play-circle me-1"></i>Đang diễn ra
                                        </span>
                                    @elseif($batch->isUpcoming())
                                        <span class="badge bg-info">
                                            <i class="bi bi-clock me-1"></i>Sắp tới
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-check-circle me-1"></i>Đã kết thúc
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ $batch->milestones->count() }} milestones</span>
                                    @if($batch->milestones->count() > 0)
                                        <br><small class="text-success">Đã thiết lập</small>
                                    @else
                                        <br><small class="text-danger">Chưa thiết lập</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.batches.show', $batch->id) }}" 
                                           class="btn btn-secondary-clean btn-sm" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.batches.edit', $batch->id) }}" 
                                           class="btn btn-secondary-clean btn-sm" title="Chỉnh sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="{{ route('admin.milestones.index') }}?batch={{ $batch->id }}" 
                                           class="btn btn-secondary-clean btn-sm" title="Quản lý Milestones">
                                            <i class="bi bi-flag"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $paginatedBatches->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-diagram-3 text-muted icon-4rem"></i>
                <h5 class="text-muted mt-3">Chưa có đợt đồ án nào</h5>
                <p class="text-muted">Hãy tạo đợt đồ án đầu tiên để bắt đầu quản lý</p>
                <a href="{{ route('admin.batches.create') }}" class="btn btn-primary-clean">
                    <i class="bi bi-plus-circle me-2"></i>Tạo đợt đồ án mới
                </a>
            </div>
        @endif
    </div>
</div>

{{-- Inline styles removed for consistency with global admin.css --}}

@endsection

