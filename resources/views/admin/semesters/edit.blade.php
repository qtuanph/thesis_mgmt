@extends('layouts.admin_dashboard')

@section('page-title', 'Chỉnh sửa Học kỳ - Admin')
@section('nav-semesters', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-pencil-square me-3"></i>CHỈNH SỬA HỌC KỲ
    </h1>
    <p class="lead text-muted">Cập nhật thông tin học kỳ: {{ $semester->name }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-form me-2"></i>Cập nhật thông tin
                </h5>
            </div>
            <div class="card-body p-4">
                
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
                        <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary me-2">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-floppy me-1"></i>Cập nhật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
