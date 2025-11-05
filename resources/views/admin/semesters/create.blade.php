@extends('layouts.admin_layout')

@section('page-title', 'Tạo Học kỳ mới - Admin')
@section('nav-semesters', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Tạo học kỳ mới</h1>
            <div class="breadcrumb-text">Quản trị / Học kỳ / Tạo mới</div>
        </div>
        <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
    </div>
    <div class="mt-3 text-muted fs-0875">Tạo học kỳ mới để tổ chức các đợt đồ án</div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin học kỳ</div>
            </div>
            <div class="card-body">
                
                <form action="{{ route('admin.semesters.store') }}" method="POST" id="semesterForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="semester" class="form-label fw-semibold">Học kỳ <span class="text-danger">*</span></label>
                            <select class="form-select @error('semester') is-invalid @enderror" 
                                    id="semester" name="semester" required onchange="updateSemesterName()">
                                <option value="">Chọn học kỳ</option>
                                <option value="HK1" {{ old('semester') == 'HK1' ? 'selected' : '' }}>Học kỳ 1</option>
                                <option value="HK2" {{ old('semester') == 'HK2' ? 'selected' : '' }}>Học kỳ 2</option>
                                <option value="HK3" {{ old('semester') == 'HK3' ? 'selected' : '' }}>Học kỳ 3 (Hè)</option>
                            </select>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="academic_year" class="form-label fw-semibold">Năm học <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('academic_year') is-invalid @enderror" 
                                   id="academic_year" name="academic_year" 
                                   placeholder="2025-2026" 
                                   pattern="[0-9]{4}-[0-9]{4}"
                                   value="{{ old('academic_year') }}" 
                                   required onchange="updateSemesterName()" oninput="validateAcademicYear(this)">
                            <small class="text-muted">Định dạng: yyyy-yyyy (ví dụ: 2025-2026)</small>
                            @error('academic_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tên học kỳ (tự động tạo)</label>
                        <input type="text" class="form-control" id="semester_name_display" readonly 
                               placeholder="Tên học kỳ sẽ được tạo tự động">
                        <small class="text-muted">Tên học kỳ được tạo tự động dựa trên lựa chọn của bạn</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-semibold">Ngày bắt đầu <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                   id="start_date" name="start_date" 
                                   value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-semibold">Ngày kết thúc <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                   id="end_date" name="end_date" 
                                   value="{{ old('end_date') }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Lưu ý:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Mã học kỳ sẽ được tự động tạo theo định dạng: [HK]_[Năm học]</li>
                            <li>Tên học kỳ được tạo tự động và không thể chỉnh sửa</li>
                            <li>Năm học phải đúng định dạng yyyy-yyyy (năm sau = năm trước + 1)</li>
                            <li>Hệ thống sẽ kiểm tra và báo lỗi nếu học kỳ đã tồn tại</li>
                        </ul>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary-clean me-2">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-floppy me-1"></i>Tạo học kỳ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateSemesterName() {
    const semester = document.getElementById('semester').value;
    const academicYear = document.getElementById('academic_year').value;
    const display = document.getElementById('semester_name_display');
    
    if (semester && academicYear && /^\d{4}-\d{4}$/.test(academicYear)) {
        const semesterNames = {
            'HK1': 'Học kỳ 1',
            'HK2': 'Học kỳ 2',
            'HK3': 'Học kỳ 3 (Hè)'
        };
        display.value = `${semesterNames[semester]} - Năm học ${academicYear}`;
    // Keep neutral styles; no inline color/background to match baseline
    } else {
        display.value = '';
        display.style.background = '';
        display.style.color = '';
    }
}

function validateAcademicYear(input) {
    const value = input.value;
    const pattern = /^\d{4}-\d{4}$/;
    
    // Remove invalid feedback first
    input.classList.remove('is-invalid');
    let feedback = input.parentNode.querySelector('.invalid-feedback');
    if (feedback) feedback.remove();
    
    if (value && !pattern.test(value)) {
        input.classList.add('is-invalid');
        const invalidFeedback = document.createElement('div');
        invalidFeedback.className = 'invalid-feedback';
        invalidFeedback.textContent = 'Định dạng phải là yyyy-yyyy (ví dụ: 2025-2026)';
        input.parentNode.appendChild(invalidFeedback);
    } else if (value && pattern.test(value)) {
        const years = value.split('-');
        const startYear = parseInt(years[0]);
        const endYear = parseInt(years[1]);
        
        if (endYear !== startYear + 1) {
            input.classList.add('is-invalid');
            const invalidFeedback = document.createElement('div');
            invalidFeedback.className = 'invalid-feedback';
            invalidFeedback.textContent = 'Năm kết thúc phải lớn hơn năm bắt đầu đúng 1 năm';
            input.parentNode.appendChild(invalidFeedback);
        }
    }
    
    updateSemesterName();
}

// Auto-adjust end date when start date changes
document.getElementById('start_date').addEventListener('change', function() {
    const endDate = document.getElementById('end_date');
    if (this.value && (!endDate.value || endDate.value <= this.value)) {
        const start = new Date(this.value);
        start.setMonth(start.getMonth() + 4); // Default 4 months duration
        endDate.value = start.toISOString().split('T')[0];
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateSemesterName();
});
</script>

@endsection
