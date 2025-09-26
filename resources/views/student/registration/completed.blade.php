@extends('layouts.student_dashboard')

@section('page-title', 'Hoàn tất đăng ký')
@section('nav-register', 'active')

@section('dashboard-content')

<!-- SỬ DỤNG CHUNG CSS SYSTEM -->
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

    .reg-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--reg-success);
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
    }

    .reg-subtitle {
        font-size: 1.1rem;
        color: #6c757d;
        font-weight: 400;
        line-height: 1.6;
    }

    /* SUCCESS ANIMATION */
    .success-animation {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .success-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--reg-success) 0%, #20c997 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        animation: successPulse 2s infinite;
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
    }

    @keyframes successPulse {
        0% { 
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
        }
        70% { 
            transform: scale(1.05);
            box-shadow: 0 0 0 20px rgba(40, 167, 69, 0);
        }
        100% { 
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
    }

    /* STEP PROGRESS - ALL COMPLETED */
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
        background: var(--reg-success);
        color: white;
        box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2);
    }

    .step-label {
        font-size: 0.85rem;
        font-weight: 600;
        text-align: center;
        color: var(--reg-success);
        line-height: 1.3;
    }

    /* PROJECT INFO CARD */
    .reg-main-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(40, 167, 69, 0.08);
        border: 1px solid rgba(40, 167, 69, 0.2);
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

    /* PROJECT DETAILS */
    .project-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .detail-item {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
        border-left: 4px solid var(--reg-success);
    }

    .detail-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }

    .detail-value {
        color: #212529;
        font-weight: 600;
        font-size: 1rem;
    }

    .detail-value.code {
        font-family: 'Courier New', monospace;
        background: var(--reg-success);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        display: inline-block;
    }

    .detail-value.status {
        background: var(--reg-success);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        display: inline-block;
    }

    /* NEXT STEPS */
    .next-steps {
        background: linear-gradient(135deg, #f8f9ff 0%, #e6f0ff 100%);
        border: 2px solid var(--reg-primary);
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .next-steps-title {
        color: var(--reg-primary);
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .next-steps-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .next-step-item {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .next-step-item:hover {
        border-color: var(--reg-primary);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 48, 135, 0.15);
    }

    .next-step-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        margin: 0 auto 1rem;
    }

    .next-step-title {
        font-weight: 600;
        color: #212529;
        margin-bottom: 0.5rem;
    }

    .next-step-desc {
        font-size: 0.875rem;
        color: #6c757d;
        line-height: 1.4;
    }

    /* ACTION BUTTONS */
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-top: 2rem;
    }

    .action-btn {
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 180px;
    }

    .action-btn-primary {
        background: linear-gradient(135deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(0, 48, 135, 0.3);
    }

    .action-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 48, 135, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-btn-success {
        background: linear-gradient(135deg, var(--reg-success) 0%, #20c997 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .action-btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-btn-info {
        background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
    }

    .action-btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(23, 162, 184, 0.4);
        color: white;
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

        .project-details {
            grid-template-columns: 1fr;
        }

        .next-steps-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
            gap: 1rem;
        }

        .action-btn {
            width: 100%;
        }
    }
</style>

<div class="registration-container">
    <!-- SUCCESS ANIMATION -->
    <div class="success-animation">
        <div class="success-circle">
            <i class="bi bi-check-lg"></i>
        </div>
    </div>

    <!-- HEADER -->
    <div class="reg-header">
        <h1 class="reg-title">
            🎉 CHÚC MỪNG!
        </h1>
        <p class="reg-subtitle">
            Bạn đã hoàn tất đăng ký đồ án tốt nghiệp thành công!<br>
            Dự án của bạn đã sẵn sàng để bắt đầu thực hiện.
        </p>
    </div>

    <!-- STEP PROGRESS - ALL COMPLETED -->
    <div class="step-progress">
        <div class="step-item">
            <div class="step-circle">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="step-label">Chọn đợt<br>đồ án</div>
        </div>

        <div class="step-item">
            <div class="step-circle">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="step-label">Chọn giảng viên<br>hướng dẫn</div>
        </div>

        <div class="step-item">
            <div class="step-circle">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="step-label">Đăng ký<br>đề tài</div>
        </div>
    </div>

    <!-- PROJECT INFO CARD -->
    <div class="reg-main-card">
        <div class="reg-card-header">
            <h2 class="reg-card-title">
                <i class="bi bi-trophy"></i>
                Hoàn tất đăng ký đồ án tốt nghiệp
            </h2>
            <p class="reg-card-subtitle">Thông tin chi tiết về dự án của bạn</p>
        </div>
        <div class="reg-card-body">
            <!-- PROJECT DETAILS -->
            <div class="project-details">
                <div class="detail-item">
                    <div class="detail-label">Mã dự án</div>
                    <div class="detail-value code">{{ $project->code }}</div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Trạng thái</div>
                    <div class="detail-value status">{{ $project->status_display }}</div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Đợt đồ án</div>
                    <div class="detail-value">{{ $studentBatch->batch->name }}</div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Học kỳ</div>
                    <div class="detail-value">{{ $studentBatch->batch->semester->name }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <h6 class="fw-bold">Đề tài đồ án:</h6>
                    <p class="text-primary fw-bold fs-5">{{ $project->title }}</p>
                    
                    <h6 class="fw-bold mt-3">Mô tả đề tài:</h6>
                    <p class="text-muted">{{ $project->description }}</p>
                    
                    <h6 class="fw-bold mt-3">Thông tin giảng viên hướng dẫn:</h6>
                    <ul class="list-unstyled">
                        <li><strong>GVHD chính:</strong> {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}</li>
                        @if($project->supervisor2)
                            <li><strong>GVHD phụ:</strong> {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}</li>
                        @endif
                    </ul>
                </div>
                <div class="col-md-4 text-center">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3 mb-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                        <h6 class="text-success mt-2">ĐĂNG KÝ THÀNH CÔNG</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NEXT STEPS -->
    <div class="next-steps">
        <h5 class="next-steps-title">
            <i class="bi bi-arrow-right-circle"></i>
            Các bước tiếp theo của bạn
        </h5>
        <div class="next-steps-grid">
            <div class="next-step-item">
                <div class="next-step-icon">
                    <i class="bi bi-person-video2"></i>
                </div>
                <div class="next-step-title">Liên hệ GVHD</div>
                <div class="next-step-desc">Liên hệ với giảng viên hướng dẫn để thảo luận về đề tài và lập kế hoạch thực hiện</div>
            </div>
            
            <div class="next-step-item">
                <div class="next-step-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="next-step-title">Chuẩn bị đề cương</div>
                <div class="next-step-desc">Soạn thảo và hoàn thiện đề cương đồ án theo hướng dẫn của GVHD</div>
            </div>
            
            <div class="next-step-item">
                <div class="next-step-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="next-step-title">Theo dõi timeline</div>
                <div class="next-step-desc">Theo dõi các mốc thời gian quan trọng trong quá trình thực hiện đồ án</div>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="action-buttons">
        <a href="{{ route('student.project') }}" class="action-btn action-btn-primary">
            <i class="bi bi-eye me-2"></i>Xem chi tiết dự án
        </a>
        <a href="{{ route('student.submissions.index') }}" class="action-btn action-btn-success">
            <i class="bi bi-upload me-2"></i>Chuẩn bị nộp bài
        </a>
        <a href="{{ route('student.notifications.index') }}" class="action-btn action-btn-info">
            <i class="bi bi-bell me-2"></i>Xem thông báo
        </a>
    </div>
    
    <div class="text-center mt-4">
        <div class="alert alert-success">
            <i class="bi bi-lightbulb me-2"></i>
            <strong>Lưu ý:</strong> Hãy lưu lại thông tin này và bắt đầu liên hệ với GVHD để thảo luận về đề tài. 
            Chúc bạn thành công với đồ án tốt nghiệp!
        </div>
        
        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-primary mt-3">
            <i class="bi bi-house me-2"></i>Về trang chủ Dashboard
        </a>
    </div>

</div>

@endsection
