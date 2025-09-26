@extends('layouts.admin_dashboard')

@section('page-title', 'Chỉnh sửa đợt đồ án - Admin')
@section('nav-batches', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-pencil-square me-3"></i>CHỈNH SỬA ĐỢT ĐỒ ÁN
    </h1>
    <p class="lead text-muted">Cập nhật thông tin và thời gian đợt đồ án</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Có lỗi xảy ra!</h6>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>Thông tin đợt đồ án: {{ $batch->code }}
                </h5>
            </div>
            <div class="card-body p-4">
                
                <!-- Thông tin hiện tại -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="bg-light p-3 rounded">
                            <strong>Mã đợt:</strong> {{ $batch->code }}<br>
                            <strong>Học kỳ:</strong> {{ $batch->semester->name }}<br>
                            <strong>Năm học:</strong> {{ $batch->semester->academic_year }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light p-3 rounded">
                            <strong>Hiện tại:</strong><br>
                            {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                            {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}<br>
                            <strong>Số milestones:</strong> {{ $batch->milestones->count() }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.batches.update', $batch->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label fw-semibold text-danger">Tên đợt đồ án</label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $batch->name) }}" 
                                   required
                                   placeholder="VD: Đợt 1 HK1 năm học 2025-2026">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-semibold text-danger">Ngày bắt đầu</label>
                            <input type="date" 
                                   class="form-control form-control-lg @error('start_date') is-invalid @enderror" 
                                   id="start_date" 
                                   name="start_date" 
                                   value="{{ old('start_date', $batch->start_date->format('Y-m-d')) }}" 
                                   required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="end_date" class="form-label fw-semibold text-danger">Ngày kết thúc</label>
                            <input type="date" 
                                   class="form-control form-control-lg @error('end_date') is-invalid @enderror" 
                                   id="end_date" 
                                   name="end_date" 
                                   value="{{ old('end_date', $batch->end_date->format('Y-m-d')) }}" 
                                   required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Warning về milestones -->
                    @if($batch->milestones->count() > 0)
                        <div class="alert alert-warning mt-4">
                            <h6 class="alert-heading">
                                <i class="bi bi-exclamation-triangle me-2"></i>Lưu ý về Milestones
                            </h6>
                            <p class="mb-2">
                                Đợt này có <strong>{{ $batch->milestones->count() }} milestones</strong>. 
                                Khi bạn thay đổi thời gian đợt, hệ thống sẽ tự động điều chỉnh thời gian các milestones theo tỷ lệ.
                            </p>
                            <small class="text-muted">
                                Các milestones hiện tại: 
                                @foreach($batch->milestones as $milestone)
                                    <span class="badge bg-secondary">{{ $milestone->name }}</span>
                                @endforeach
                            </small>
                        </div>
                    @endif

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="bi bi-check-circle me-2"></i>Cập nhật đợt đồ án
                        </button>
                        <a href="{{ route('admin.batches.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
