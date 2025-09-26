@extends('layouts.student_dashboard')

@section('page-title', 'Tạo yêu cầu hỗ trợ - Sinh viên')
@section('nav-support', 'active')

@section('dashboard-content')

<style>
    .support-form-card {
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        color: white;
        padding: 2rem;
    }

    .form-control:focus {
        border-color: #003087;
        box-shadow: 0 0 0 0.2rem rgba(0, 48, 135, 0.15);
    }

    .btn-submit {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 48, 135, 0.3);
    }

    .target-type-card {
        border: 2px solid #e9ecef;
        border-radius: 15px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .target-type-card:hover {
        border-color: #003087;
        background: #f8f9ff;
        transform: translateY(-5px);
    }

    .target-type-card.selected {
        border-color: #003087;
        background: #e6f0ff;
    }

    .target-type-card input[type="radio"] {
        display: none;
    }

    .target-type-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-plus-circle-fill me-3"></i>TẠO YÊU CẦU HỖ TRỢ MỚI
    </h1>
    <p class="lead text-muted">Gửi yêu cầu hỗ trợ đến giảng viên hoặc quản trị viên</p>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Có lỗi xảy ra</h6>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card support-form-card border-0">
            <div class="form-header">
                <h4 class="mb-2"><i class="bi bi-headset me-2"></i>Tạo yêu cầu hỗ trợ</h4>
                <p class="mb-0 opacity-90">Điền thông tin chi tiết để nhận được hỗ trợ nhanh nhất</p>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('student.support.store') }}" method="POST">
                    @csrf

                    <!-- Target Type Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Gửi yêu cầu đến</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="target-type-card" onclick="selectTargetType('admin')">
                                    <input type="radio" name="target_type" value="admin" 
                                           id="target_admin" {{ old('target_type') === 'admin' ? 'checked' : '' }}>
                                    <div class="target-type-icon">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Quản trị viên</h6>
                                    <p class="text-muted small mb-0">
                                        Vấn đề về hệ thống, tài khoản, lỗi kỹ thuật
                                    </p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="target-type-card" onclick="selectTargetType('lecturer')">
                                    <input type="radio" name="target_type" value="lecturer" 
                                           id="target_lecturer" {{ old('target_type') === 'lecturer' ? 'checked' : '' }}>
                                    <div class="target-type-icon">
                                        <i class="bi bi-person-video2"></i>
                                    </div>
                                    <h6 class="fw-bold mb-2">Giảng viên</h6>
                                    <p class="text-muted small mb-0">
                                        Hướng dẫn đồ án, học tập, tư vấn chuyên môn
                                    </p>
                                </div>
                            </div>
                        </div>
                        @error('target_type')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Lecturer Selection -->
                    <div class="mb-3" id="lecturerSelection" style="display: none;">
                        <label for="target_id" class="form-label fw-semibold">Chọn giảng viên</label>
                        <select class="form-select @error('target_id') is-invalid @enderror" id="target_id" name="target_id">
                            <option value="">-- Chọn giảng viên --</option>
                            @if(isset($lecturers))
                                @foreach($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}" {{ old('target_id') == $lecturer->id ? 'selected' : '' }}>
                                        {{ $lecturer->display_name ?? $lecturer->username }}
                                        @if($lecturer->department)
                                            ({{ $lecturer->department }})
                                        @endif
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        
                        <div class="alert alert-info mt-2">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Mẹo:</strong> Nếu bạn đã có GVHD, hãy chọn GVHD để được hỗ trợ nhanh nhất.
                        </div>
                        @error('target_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Tiêu đề yêu cầu</label>
                        <input type="text" 
                               class="form-control @error('title') is-invalid @enderror" 
                               id="title" 
                               name="title" 
                               value="{{ old('title') }}"
                               placeholder="Nhập tiêu đề ngắn gọn, rõ ràng"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="category" class="form-label fw-semibold">Danh mục</label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="">-- Chọn danh mục --</option>
                            <option value="technical" {{ old('category') === 'technical' ? 'selected' : '' }}>
                                🔧 Hỗ trợ kỹ thuật
                            </option>
                            <option value="academic" {{ old('category') === 'academic' ? 'selected' : '' }}>
                                📚 Hướng dẫn học tập
                            </option>
                            <option value="project" {{ old('category') === 'project' ? 'selected' : '' }}>
                                📝 Về đồ án tốt nghiệp
                            </option>
                            <option value="administrative" {{ old('category') === 'administrative' ? 'selected' : '' }}>
                                📋 Thủ tục hành chính
                            </option>
                            <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>
                                ❓ Khác
                            </option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div class="mb-3">
                        <label for="priority" class="form-label fw-semibold">Độ ưu tiên</label>
                        <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                            <option value="">-- Chọn độ ưu tiên --</option>
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>
                                🟢 Thấp - Không gấp
                            </option>
                            <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>
                                🟡 Trung bình - Bình thường
                            </option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>
                                🟠 Cao - Cần sớm
                            </option>
                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>
                                🔴 Khẩn cấp - Rất gấp
                            </option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Mô tả chi tiết</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="6" 
                                  placeholder="Mô tả chi tiết vấn đề bạn gặp phải. Bao gồm:
• Vấn đề cụ thể là gì?
• Bạn đã thử làm gì?
• Kết quả mong muốn?
• Thông tin bổ sung khác..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="bi bi-lightbulb me-1"></i>
                            <strong>Mẹo:</strong> Mô tả càng chi tiết, bạn càng nhận được hỗ trợ chính xác và nhanh chóng!
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('student.support.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-clockwise me-1"></i>Làm lại
                            </button>
                            <button type="submit" class="btn btn-submit text-white">
                                <i class="bi bi-send-fill me-1"></i>Gửi yêu cầu hỗ trợ
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function selectTargetType(type) {
    // Clear all selections
    document.querySelectorAll('.target-type-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Mark selected
    const selectedCard = document.querySelector(`input[value="${type}"]`).closest('.target-type-card');
    selectedCard.classList.add('selected');
    
    // Check radio button
    document.getElementById(`target_${type}`).checked = true;
    
    // Show/hide lecturer selection
    const lecturerSelection = document.getElementById('lecturerSelection');
    if (type === 'lecturer') {
        lecturerSelection.style.display = 'block';
        document.getElementById('target_id').required = true;
    } else {
        lecturerSelection.style.display = 'none';
        document.getElementById('target_id').required = false;
        document.getElementById('target_id').value = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const checkedInput = document.querySelector('input[name="target_type"]:checked');
    if (checkedInput) {
        selectTargetType(checkedInput.value);
    }
    
    // Auto-select supervisor if exists
    @if($project && $project->supervisor1_id)
        const supervisorOption = document.querySelector(`option[value="{{ $project->supervisor1_id }}"]`);
        if (supervisorOption) {
            supervisorOption.textContent += ' ⭐ (GVHD của bạn)';
            supervisorOption.style.background = '#e6f0ff';
        }
    @endif
});
</script>

@endsection
