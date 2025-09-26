@extends('layouts.student_dashboard')

@section('page-title', 'Yêu cầu thay đổi GVHD - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-arrow-left-right me-3"></i>YÊU CẦU THAY ĐỔI GVHD
    </h1>
    <p class="lead text-muted">Gửi yêu cầu thay đổi giảng viên hướng dẫn</p>
</div>

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('student.supervisors.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Current Project Info -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
        <h5 class="card-title mb-0">
            <i class="bi bi-diagram-3 me-2"></i>Thông tin dự án hiện tại
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-2"><strong>Đề tài:</strong> {{ $project->title }}</p>
                <p class="mb-2"><strong>Mã dự án:</strong> {{ $project->code }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-2"><strong>GVHD chính:</strong> {{ $project->supervisor1->display_name ?? 'Chưa có' }}</p>
                <p class="mb-2"><strong>GVHD phụ:</strong> {{ $project->supervisor2->display_name ?? 'Không có' }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Change Request Form -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-warning text-dark" style="border-radius: 15px 15px 0 0;">
        <h5 class="card-title mb-0">
            <i class="bi bi-pencil-square me-2"></i>Form yêu cầu thay đổi
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('student.supervisors.change-request.submit') }}" method="POST" id="changeRequestForm">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="supervisor_type" class="form-label fw-semibold">Chọn loại GVHD cần thay đổi <span class="text-danger">*</span></label>
                    <select class="form-select @error('supervisor_type') is-invalid @enderror" 
                            id="supervisor_type" name="supervisor_type" required>
                        <option value="">-- Chọn loại GVHD --</option>
                        @if($project->supervisor1)
                            <option value="supervisor1" {{ old('supervisor_type') === 'supervisor1' ? 'selected' : '' }}>
                                GVHD chính - {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                            </option>
                        @endif
                        @if($project->supervisor2)
                            <option value="supervisor2" {{ old('supervisor_type') === 'supervisor2' ? 'selected' : '' }}>
                                GVHD phụ - {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                            </option>
                        @endif
                    </select>
                    @error('supervisor_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="new_supervisor_id" class="form-label fw-semibold">Chọn giảng viên mới <span class="text-danger">*</span></label>
                    <select class="form-select @error('new_supervisor_id') is-invalid @enderror" 
                            id="new_supervisor_id" name="new_supervisor_id" required>
                        <option value="">-- Chọn giảng viên mới --</option>
                        @foreach($lecturers as $lecturer)
                            <option value="{{ $lecturer->id }}" {{ old('new_supervisor_id') == $lecturer->id ? 'selected' : '' }}>
                                {{ $lecturer->display_name ?? $lecturer->username }}
                                @if($lecturer->department)
                                    - {{ $lecturer->department }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('new_supervisor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="reason" class="form-label fw-semibold">Lý do thay đổi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('reason') is-invalid @enderror" 
                          id="reason" name="reason" rows="5" 
                          placeholder="Vui lòng mô tả rõ lý do cần thay đổi GVHD (ít nhất 20 ký tự)"
                          required>{{ old('reason') }}</textarea>
                <div class="form-text">
                    Lý do phải rõ ràng và có căn cứ. Admin sẽ xem xét dựa trên lý do này.
                </div>
                @error('reason')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-warning">
                <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Lưu ý quan trọng</h6>
                <ul class="mb-0">
                    <li>Yêu cầu thay đổi GVHD sẽ được gửi đến admin để xem xét</li>
                    <li>Quá trình xử lý có thể mất 1-3 ngày làm việc</li>
                    <li>Bạn chỉ có thể gửi 1 yêu cầu trong thời gian phân công GVHD</li>
                    <li>Admin có quyền từ chối yêu cầu nếu lý do không hợp lệ</li>
                </ul>
            </div>

            <div class="text-end">
                <a href="{{ route('student.supervisors.index') }}" class="btn btn-secondary me-2">
                    <i class="bi bi-x-circle me-1"></i>Hủy bỏ
                </a>
                <button type="submit" class="btn btn-warning" id="submitBtn">
                    <i class="bi bi-send me-1"></i>Gửi yêu cầu
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Add form submission feedback
document.getElementById('changeRequestForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Đang gửi...';
    
    // Re-enable after 10 seconds to prevent permanent disable if error
    setTimeout(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-send me-1"></i>Gửi yêu cầu';
    }, 10000);
});
</script>

@endsection
