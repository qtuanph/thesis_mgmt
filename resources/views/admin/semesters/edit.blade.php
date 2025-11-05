@extends('layouts.admin_layout')

@section('page-title', 'Chỉnh sửa Học kỳ - Admin')
@section('nav-semesters', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Chỉnh sửa học kỳ</h1>
            <div class="breadcrumb-text">Quản trị / Học kỳ / Chỉnh sửa</div>
        </div>
        <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
    </div>
    <div class="mt-3 text-muted fs-0875">Cập nhật thông tin học kỳ: {{ $semester->name }}</div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-info-circle me-2"></i>Cập nhật thông tin</div>
            </div>
            <div class="card-body">
                
                <form action="{{ route('admin.semesters.update', $semester) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mã học kỳ</label>
                            <input type="text" class="form-control" value="{{ $semester->code }}" readonly>
                            <small class="text-muted">Mã học kỳ không thể thay đổi</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Học kỳ</label>
                            <input type="text" class="form-control" value="{{ $semester->semester }}" readonly>
                            <small class="text-muted">Loại học kỳ không thể thay đổi</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên học kỳ</label>
                        <input type="text" class="form-control" value="{{ $semester->name }}" readonly>
                        <small class="text-muted">Tên học kỳ được tạo tự động và không thể thay đổi</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Năm học</label>
                        <input type="text" class="form-control" value="{{ $semester->academic_year }}" readonly>
                        <small class="text-muted">Năm học không thể thay đổi</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-semibold">Ngày bắt đầu <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                   id="start_date" name="start_date" 
                                   value="{{ old('start_date', $semester->start_date?->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-semibold">Ngày kết thúc <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                   id="end_date" name="end_date" 
                                   value="{{ old('end_date', $semester->end_date?->format('Y-m-d')) }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if($semester->batches->count() > 0)
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Lưu ý:</strong> Học kỳ này có {{ $semester->batches->count() }} đợt đồ án. 
                            Việc thay đổi thời gian có thể ảnh hưởng đến các đợt đồ án và milestones.
                        </div>
                    @endif

                    <div class="text-end">
                        <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary-clean me-2">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-floppy me-1"></i>Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
