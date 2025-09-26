@extends('layouts.student_dashboard')

@section('page-title', 'Đăng ký đề tài')
@section('nav-register', 'active')

@section('dashboard-content')

<!-- SỬ DỤNG CHUNG CSS TỪ INDEX -->
<style>
    /* ...existing code from index.blade.php... */
    :root {
        --reg-primary: #003087;
        --reg-secondary: #0047b3;
        --reg-success: #28a745;
        --reg-warning: #ffc107;
        --reg-light: #f8f9ff;
        --reg-border: #e6f0ff;
    }

    .registration-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .reg-header {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
        padding-bottom: 2rem;
    }

    .reg-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
        border-radius: 2px;
    }

    .reg-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--reg-primary);
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
    }

    .reg-subtitle {
        font-size: 1.1rem;
        color: #6c757d;
        font-weight: 400;
        line-height: 1.6;
    }

    /* STEP PROGRESS BAR */
    .step-progress {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .step-progress::before {
        content: '';
        position: absolute;
        top: 25px;
        left: 20%;
        right: 20%;
        height: 3px;
        background: var(--reg-success);
        z-index: 1;
    }

    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        min-width: 120px;
    }

    .step-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
        border: 3px solid transparent;
        transition: all 0.3s ease;
    }

    .step-circle.completed {
        background: var(--reg-success);
        color: white;
        box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2);
    }

    .step-circle.active {
        background: var(--reg-primary);
        color: white;
        box-shadow: 0 0 0 4px rgba(0, 48, 135, 0.2);
        animation: pulse-step 2s infinite;
    }

    @keyframes pulse-step {
        0% { box-shadow: 0 0 0 4px rgba(0, 48, 135, 0.2); }
        50% { box-shadow: 0 0 0 8px rgba(0, 48, 135, 0.1); }
        100% { box-shadow: 0 0 0 4px rgba(0, 48, 135, 0.2); }
    }

    .step-label {
        font-size: 0.85rem;
        font-weight: 600;
        text-align: center;
        color: #495057;
        line-height: 1.3;
    }

    .step-item.active .step-label {
        color: var(--reg-primary);
    }

    .step-item.completed .step-label {
        color: var(--reg-success);
    }

    /* MAIN CONTENT CARD */
    .reg-main-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0, 48, 135, 0.08);
        border: 1px solid var(--reg-border);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .reg-card-header {
        background: linear-gradient(135deg, var(--reg-success) 0%, #20c997 100%);
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .reg-card-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20px;
        width: 100px;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(15deg);
    }

    .reg-card-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .reg-card-subtitle {
        opacity: 0.9;
        font-size: 1rem;
        margin: 0;
    }

    .reg-card-body {
        padding: 2.5rem;
    }

    /* PROJECT INFO SUMMARY */
    .project-summary {
        background: linear-gradient(135deg, var(--reg-light) 0%, var(--reg-border) 100%);
        border: 2px solid var(--reg-primary);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .summary-title {
        color: var(--reg-primary);
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .summary-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .summary-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
    }

    .summary-value {
        color: var(--reg-primary);
        font-weight: 600;
        font-size: 1rem;
    }

    /* FORM STYLES */
    .reg-form-group {
        margin-bottom: 2rem;
    }

    .reg-form-label {
        font-weight: 600;
        color: var(--reg-primary);
        margin-bottom: 0.75rem;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .reg-form-control {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fafbfc;
        width: 100%;
        resize: vertical;
    }

    .reg-form-control:focus {
        border-color: var(--reg-success);
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.15);
        background: white;
        outline: none;
    }

    .reg-form-control.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15);
    }

    .reg-form-text {
        margin-top: 0.5rem;
        font-size: 0.875rem;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .character-counter {
        font-size: 0.8rem;
        color: #6c757d;
        text-align: right;
        margin-top: 0.25rem;
    }

    .character-counter.warning {
        color: var(--reg-warning);
    }

    .character-counter.danger {
        color: #dc3545;
    }

    /* CHECKBOX STYLE */
    .reg-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .reg-checkbox:has(input:checked) {
        background: rgba(40, 167, 69, 0.1);
        border-color: var(--reg-success);
    }

    .reg-checkbox input[type="checkbox"] {
        width: 20px;
        height: 20px;
        margin: 0;
        cursor: pointer;
    }

    .reg-checkbox-content {
        flex: 1;
    }

    .reg-checkbox-label {
        font-weight: 600;
        color: #212529;
        margin-bottom: 0.25rem;
        cursor: pointer;
    }

    .reg-checkbox-desc {
        font-size: 0.875rem;
        color: #6c757d;
        line-height: 1.4;
    }

    /* ACTION BUTTONS */
    .reg-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e9ecef;
    }

    .reg-btn {
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .reg-btn-success {
        background: linear-gradient(135deg, var(--reg-success) 0%, #20c997 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .reg-btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        color: white;
    }

    .reg-btn-secondary {
        background: #f8f9fa;
        color: #6c757d;
        border: 2px solid #e9ecef;
    }

    .reg-btn-secondary:hover {
        background: #e9ecef;
        color: #495057;
        text-decoration: none;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .registration-container {
            margin: 0 1rem;
        }

        .reg-title {
            font-size: 2rem;
        }

        .step-progress {
            margin-bottom: 2rem;
        }

        .step-item {
            min-width: 80px;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }

        .reg-card-body {
            padding: 1.5rem;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .reg-actions {
            flex-direction: column;
            gap: 1rem;
        }

        .reg-btn {
            width: 100%;
        }
    }
</style>

<div class="registration-container">
    <!-- HEADER -->
    <div class="reg-header">
        <h1 class="reg-title">
            <i class="bi bi-file-text-fill me-3"></i>
            Đăng ký Đề tài Đồ án
        </h1>
        <p class="reg-subtitle">
            Bước cuối cùng - Hoàn thiện thông tin đề tài của bạn.<br>
            Hãy mô tả rõ ràng và chi tiết về đề tài bạn muốn thực hiện.
        </p>
    </div>

    <!-- STEP PROGRESS -->
    <div class="step-progress">
        <div class="step-item completed">
            <div class="step-circle completed">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="step-label">Chọn đợt<br>đồ án</div>
        </div>

        <div class="step-item completed">
            <div class="step-circle completed">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="step-label">Chọn giảng viên<br>hướng dẫn</div>
        </div>

        <div class="step-item active">
            <div class="step-circle active">3</div>
            <div class="step-label">Đăng ký<br>đề tài</div>
        </div>
    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- THÔNG TIN GIẢNG VIÊN ĐÃ CHỌN -->
    <div class="alert alert-info mb-4">
        <h6 class="alert-heading">
            <i class="bi bi-person-check me-2"></i>Giảng viên hướng dẫn đã chọn
        </h6>
        <div class="row">
            @if($project->supervisor1)
                <div class="col-md-6">
                    <strong>GVHD chính:</strong> {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                    <br><small class="text-muted">{{ $project->supervisor1->email ?? 'Email chưa cập nhật' }}</small>
                </div>
            @endif
            
            @if($project->supervisor2)
                <div class="col-md-6">
                    <strong>GVHD phụ:</strong> {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                    <br><small class="text-muted">{{ $project->supervisor2->email ?? 'Email chưa cập nhật' }}</small>
                </div>
            @endif
        </div>
        
        <small class="text-muted mt-2 d-block">
            <i class="bi bi-lightbulb me-1"></i>
            Giảng viên hướng dẫn đã được phân công cho dự án của bạn. Hãy tiếp tục đăng ký đề tài.
        </small>
    </div>

    <!-- MAIN CONTENT -->
    <div class="reg-main-card">
        <div class="reg-card-header">
            <h2 class="reg-card-title">
                <i class="bi bi-pencil-square"></i>
                Bước 3: Thông tin đề tài đồ án
            </h2>
            <p class="reg-card-subtitle">Hoàn thiện thông tin đề tài để kết thúc quá trình đăng ký</p>
        </div>
        <div class="reg-card-body">
            <!-- PROJECT SUMMARY -->
            <div class="project-summary">
                <h5 class="summary-title">
                    <i class="bi bi-info-circle-fill"></i>
                    Thông tin dự án của bạn
                </h5>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Mã dự án</div>
                        <div class="summary-value">{{ $project->code }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Đợt đồ án</div>
                        <div class="summary-value">{{ $project->batch->name }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">GVHD chính</div>
                        <div class="summary-value">
                            @if($project->supervisor1)
                                {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                            @else
                                <span style="color: #dc3545;">Chưa có GVHD chính</span>
                            @endif
                        </div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">GVHD phụ</div>
                        <div class="summary-value">
                            @if($project->supervisor2)
                                {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                            @else
                                <span style="color: #6c757d;">Không có</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM -->
            <form action="{{ route('student.register.topic.submit', $project->id) }}" method="POST" id="topicForm">
                @csrf
                
                <div class="reg-form-group">
                    <label for="title" class="reg-form-label">
                        <i class="bi bi-card-heading"></i>
                        Tên đề tài <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="reg-form-control" 
                           id="title" 
                           name="title" 
                           value="{{ old('title', $project->title === 'Đang cập nhật đề tài' ? '' : $project->title) }}" 
                           placeholder="Nhập tên đề tài đồ án của bạn"
                           required
                           maxlength="500"
                           minlength="10">
                    <div class="reg-form-text">
                        <i class="bi bi-lightbulb"></i>
                        Tên đề tài nên rõ ràng, cụ thể và phản ánh đúng nội dung nghiên cứu
                    </div>
                    <div class="character-counter" id="titleCounter">0/500 ký tự</div>
                </div>

                <div class="reg-form-group">
                    <label for="description" class="reg-form-label">
                        <i class="bi bi-card-text"></i>
                        Mô tả đề tài <span class="text-danger">*</span>
                    </label>
                    <textarea class="reg-form-control" 
                              id="description" 
                              name="description" 
                              rows="8"
                              placeholder="Mô tả chi tiết về mục tiêu, phạm vi, phương pháp và kết quả mong đợi của đề tài..."
                              required
                              minlength="20">{{ old('description', $project->description === 'Đề tài sẽ được cập nhật sau khi sinh viên điền thông tin' ? '' : $project->description) }}</textarea>
                    <div class="reg-form-text">
                        <i class="bi bi-info-circle"></i>
                        Mô tả ngắn gọn về mục tiêu, phạm vi, phương pháp và kết quả mong đợi của đề tài
                    </div>
                    <div class="character-counter" id="descCounter">0/1000 ký tự</div>
                </div>

                <div class="reg-form-group">
                    <div class="reg-checkbox">
                        <input type="checkbox" 
                               id="is_public" 
                               name="is_public" 
                               value="1"
                               {{ old('is_public', $project->is_public) ? 'checked' : '' }}>
                        <div class="reg-checkbox-content">
                            <label for="is_public" class="reg-checkbox-label">
                                <i class="bi bi-globe me-2"></i>
                                <strong>Cài đặt quyền riêng tư</strong>
                            </label>
                            <div class="reg-checkbox-desc">
                                <strong>☑️ Cho phép công khai đồ án (nếu đạt điểm B trở lên)</strong><br>
                                <span class="text-success">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Đồ án điểm B+ sẽ tự động được thêm vào thư viện công khai
                                </span><br>
                                <small class="text-muted">
                                    Admin sẽ xem xét và chuyển thủ công những đồ án chất lượng cao vào thư viện để sinh viên khóa sau tham khảo.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="status" value="in_progress">

                <div class="reg-actions">
                    <a href="{{ route('student.register.index') }}" class="reg-btn reg-btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại
                    </a>
                    <button type="submit" class="reg-btn reg-btn-success" id="submitBtn">
                        <i class="bi bi-check-circle me-2"></i>Hoàn tất đăng ký đồ án
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const descriptionInput = document.getElementById('description');
    const titleCounter = document.getElementById('titleCounter');
    const descCounter = document.getElementById('descCounter');
    const form = document.getElementById('topicForm');
    const submitBtn = document.getElementById('submitBtn');

    // Character counters
    function updateCounter(input, counter, max) {
        const current = input.value.length;
        counter.textContent = `${current}/${max} ký tự`;
        
        if (current > max * 0.9) {
            counter.className = 'character-counter warning';
        } else if (current > max) {
            counter.className = 'character-counter danger';
        } else {
            counter.className = 'character-counter';
        }
    }

    titleInput.addEventListener('input', () => updateCounter(titleInput, titleCounter, 500));
    descriptionInput.addEventListener('input', () => updateCounter(descriptionInput, descCounter, 1000));

    // Initial counter update
    updateCounter(titleInput, titleCounter, 500);
    updateCounter(descriptionInput, descCounter, 1000);

    // Form validation
    form.addEventListener('submit', function(e) {
        const title = titleInput.value.trim();
        const description = descriptionInput.value.trim();
        
        if (title.length < 10) {
            e.preventDefault();
            alert('Tên đề tài phải có ít nhất 10 ký tự!');
            titleInput.focus();
            return;
        }
        
        if (title.length > 500) {
            e.preventDefault();
            alert('Tên đề tài không được quá 500 ký tự!');
            titleInput.focus();
            return;
        }
        
        if (description.length < 20) {
            e.preventDefault();
            alert('Mô tả đề tài phải có ít nhất 20 ký tự!');
            descriptionInput.focus();
            return;
        }
        
        
        // Confirm before submit
        const publicText = checkbox.checked ? 'có đồng ý' : 'không đồng ý';
        if (!confirm(`Bạn có chắc chắn muốn hoàn tất đăng ký đề tài này?\n\nThông tin xác nhận:\n- Tên đề tài: "${title}"\n- Công khai đồ án: ${publicText}\n\nSau khi hoàn tất, trạng thái dự án sẽ chuyển thành "Đang thực hiện".`)) {
            e.preventDefault();
            return;
        }
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang xử lý...';
    });

    // Focus on first input
    titleInput.focus();
});
</script>

@endsection
