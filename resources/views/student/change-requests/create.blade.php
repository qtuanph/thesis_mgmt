@extends('layouts.student_dashboard')

@section('page-title', 'Tạo yêu cầu đổi GVHD - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

<style>
    .form-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
    }
    
    .form-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        padding: 2rem;
        color: white;
    }
    
    .supervisor-option {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .supervisor-option:hover {
        border-color: #003087;
        background: #f8f9ff;
    }
    
    .supervisor-option.selected {
        border-color: #003087;
        background: #e6f0ff;
    }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-plus-circle me-3"></i>TẠO YÊU CẦU ĐỔI GVHD
    </h1>
    <p class="lead text-muted">Gửi yêu cầu thay đổi giảng viên hướng dẫn đến admin</p>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Có lỗi xảy ra:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('student.change-requests.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
    </a>
</div>

<!-- Form -->
<div class="card form-card shadow-lg">
    <div class="form-header">
        <h4 class="mb-2"><i class="bi bi-file-earmark-text me-2"></i>Form yêu cầu đổi GVHD</h4>
        <p class="mb-0 opacity-75">Vui lòng điền đầy đủ và chính xác thông tin</p>
    </div>
    
    <div class="card-body p-4">
        <form method="POST" action="{{ route('student.change-requests.store') }}">
            @csrf
            
            <!-- Current Project Info -->
            <div class="alert alert-info mb-4">
                <h6 class="alert-heading">
                    <i class="bi bi-info-circle me-2"></i>Thông tin dự án hiện tại
                </h6>
                <div class="row g-2 small">
                    <div class="col-md-6">
                        <strong>Tên dự án:</strong> {{ $user->projects->title }}
                    </div>
                    <div class="col-md-6">
                        <strong>Mã dự án:</strong> {{ $user->projects->code }}
                    </div>
                    @if($user->projects->supervisor1)
                        <div class="col-md-6">
                            <strong>GVHD chính:</strong> {{ $user->projects->supervisor1->display_name ?? $user->projects->supervisor1->username }}
                        </div>
                    @endif
                    @if($user->projects->supervisor2)
                        <div class="col-md-6">
                            <strong>GVHD phụ:</strong> {{ $user->projects->supervisor2->display_name ?? $user->projects->supervisor2->username }}
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Request Type Selection -->
            <div class="mb-4">
                <label class="form-label fw-bold">
                    <i class="bi bi-ui-radios me-2 text-primary"></i>Loại yêu cầu <span class="text-danger">*</span>
                </label>
                
                <div class="row g-3">
                    @if($user->projects->supervisor_id1)
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="request_type" id="type1" value="change_supervisor1" required>
                            <label class="supervisor-option w-100" for="type1">
                                <div class="d-flex align-items-start">
                                    <div class="form-check-input mt-1 me-3"></div>
                                    <div>
                                        <h6 class="mb-2">Đổi GVHD chính</h6>
                                        <p class="text-muted small mb-0">
                                            Thay đổi giảng viên hướng dẫn chính của dự án
                                        </p>
                                        <div class="small text-info mt-2">
                                            Hiện tại: {{ $user->projects->supervisor1->display_name ?? $user->projects->supervisor1->username }}
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    @endif
                    
                    @if($user->projects->supervisor_id2)
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="request_type" id="type2" value="change_supervisor2" required>
                            <label class="supervisor-option w-100" for="type2">
                                <div class="d-flex align-items-start">
                                    <div class="form-check-input mt-1 me-3"></div>
                                    <div>
                                        <h6 class="mb-2">Đổi GVHD phụ</h6>
                                        <p class="text-muted small mb-0">
                                            Thay đổi giảng viên hướng dẫn phụ của dự án
                                        </p>
                                        <div class="small text-info mt-2">
                                            Hiện tại: {{ $user->projects->supervisor2->display_name ?? $user->projects->supervisor2->username }}
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    @endif
                    
                    @if(!$user->projects->supervisor_id2)
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="request_type" id="type3" value="add_supervisor2" required>
                            <label class="supervisor-option w-100" for="type3">
                                <div class="d-flex align-items-start">
                                    <div class="form-check-input mt-1 me-3"></div>
                                    <div>
                                        <h6 class="mb-2">Thêm GVHD phụ</h6>
                                        <p class="text-muted small mb-0">
                                            Thêm giảng viên hướng dẫn phụ mới cho dự án
                                        </p>
                                        <div class="small text-success mt-2">
                                            <i class="bi bi-plus-circle me-1"></i>Hiện chưa có GVHD phụ
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- New Supervisor Selection -->
            <div class="mb-4">
                <label for="requested_supervisor_id" class="form-label fw-bold">
                    <i class="bi bi-person-check me-2 text-primary"></i>Giảng viên mong muốn <span class="text-danger">*</span>
                </label>
                <select class="form-select form-select-lg" id="requested_supervisor_id" name="requested_supervisor_id" required>
                    <option value="">-- Chọn giảng viên --</option>
                    @foreach($lecturers as $lecturer)
                        <option value="{{ $lecturer->id }}" {{ old('requested_supervisor_id') == $lecturer->id ? 'selected' : '' }}>
                            {{ $lecturer->display_name ?? $lecturer->username }}
                            @if($lecturer->department)
                                - {{ $lecturer->department }}
                            @endif
                        </option>
                    @endforeach
                </select>
                <div class="form-text">
                    <i class="bi bi-info-circle me-1"></i>
                    Chọn giảng viên bạn muốn làm GVHD mới
                </div>
            </div>
            
            <!-- Reason -->
            <div class="mb-4">
                <label for="reason" class="form-label fw-bold">
                    <i class="bi bi-chat-text me-2 text-primary"></i>Lý do đổi GVHD <span class="text-danger">*</span>
                </label>
                <textarea class="form-control" id="reason" name="reason" rows="6" 
                          placeholder="Nhập lý do chi tiết tại sao bạn muốn đổi giảng viên hướng dẫn..."
                          required minlength="20" maxlength="1000">{{ old('reason') }}</textarea>
                <div class="form-text">
                    <i class="bi bi-lightbulb me-1"></i>
                    Lý do cần rõ ràng, chính đáng (tối thiểu 20 ký tự, tối đa 1000 ký tự)
                </div>
                <div class="text-end">
                    <small id="charCount" class="text-muted">0 / 1000 ký tự</small>
                </div>
            </div>
            
            <!-- Important Notes -->
            <div class="alert alert-warning mb-4">
                <h6 class="alert-heading">
                    <i class="bi bi-exclamation-triangle me-2"></i>Lưu ý quan trọng
                </h6>
                <ul class="mb-0 small">
                    <li>Yêu cầu sẽ được gửi đến admin để xem xét</li>
                    <li>Thời gian xử lý: 1-2 ngày làm việc</li>
                    <li>Nếu được duyệt, GVHD trong dự án sẽ tự động cập nhật</li>
                    <li>Chỉ có thể có 1 yêu cầu đang chờ xử lý tại một thời điểm</li>
                    <li>Bạn có thể hủy yêu cầu nếu còn ở trạng thái "Chờ xử lý"</li>
                </ul>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                <a href="{{ route('student.change-requests.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Hủy bỏ
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-send me-2"></i>Gửi yêu cầu
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter
    const reasonInput = document.getElementById('reason');
    const charCount = document.getElementById('charCount');
    
    reasonInput.addEventListener('input', function() {
        const count = this.value.length;
        charCount.textContent = `${count} / 1000 ký tự`;
        
        if (count < 20) {
            charCount.style.color = '#dc3545';
        } else if (count > 900) {
            charCount.style.color = '#ffc107';
        } else {
            charCount.style.color = '#6c757d';
        }
    });
    
    // Radio button styling
    document.querySelectorAll('.btn-check').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.supervisor-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            if (this.checked) {
                this.nextElementSibling.classList.add('selected');
            }
        });
    });
    
    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const reason = document.getElementById('reason').value.trim();
        const requestType = document.querySelector('input[name="request_type"]:checked');
        const supervisor = document.getElementById('requested_supervisor_id').value;
        
        if (!requestType) {
            e.preventDefault();
            alert('Vui lòng chọn loại yêu cầu!');
            return;
        }
        
        if (!supervisor) {
            e.preventDefault();
            alert('Vui lòng chọn giảng viên mong muốn!');
            return;
        }
        
        if (reason.length < 20) {
            e.preventDefault();
            alert('Lý do phải có ít nhất 20 ký tự!');
            document.getElementById('reason').focus();
            return;
        }
        
        if (!confirm('Bạn có chắc muốn gửi yêu cầu đổi GVHD này?')) {
            e.preventDefault();
        }
    });
});
</script>

@endsection
