@extends('layouts.student_dashboard')

@section('page-title', 'Nộp bài - Sinh viên')
@section('nav-all-submissions', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-upload me-3"></i>NỘP BÀI CHO MILESTONE
    </h1>
    <p class="lead text-muted">{{ $milestone->name }}</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <h6 class="alert-heading">Lỗi validation:</h6>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Milestone Info -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-info-circle me-2"></i>Thông tin milestone
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h6 class="fw-bold text-primary">{{ $milestone->name }}</h6>
                <p class="mb-2">{{ $milestone->description }}</p>
                <p class="mb-0">
                    <strong>Thời hạn:</strong> 
                    {{ $milestone->start_date->format('d/m/Y') }} - 
                    <span class="text-danger">{{ $milestone->end_date->format('d/m/Y H:i') }}</span>
                </p>
            </div>
            <div class="col-md-4 text-end">
                @php
                    $timeLeft = $milestone->end_date->diffInHours(now(), false);
                    $isOverdue = now()->gt($milestone->end_date);
                    $daysLeft = $isOverdue ? 0 : floor($milestone->end_date->diffInDays(now(), false));
                    $hoursLeft = $isOverdue ? 0 : floor($milestone->end_date->diffInHours(now(), false));
                @endphp
                @if($isOverdue)
                    @php
                        $daysPast = floor(now()->diffInDays($milestone->end_date, false));
                    @endphp
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <strong>Đã quá hạn {{ $daysPast }} ngày</strong>
                    </div>
                    <div class="alert alert-warning mt-2 small">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>DEBUG MODE:</strong> Vẫn cho phép nộp để test
                    </div>
                @else
                    <div class="{{ $daysLeft <= 3 ? 'text-warning' : 'text-primary' }}">
                        <i class="bi bi-clock me-1"></i>
                        <strong>Còn {{ $daysLeft }} ngày</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Existing Submission Warning - CẬP NHẬT THÔNG BÁO -->
@if($existingSubmission)
    <div class="alert alert-warning">
        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Đã có bài nộp trước đó</h6>
        <p class="mb-2">
            <strong>Ngày nộp:</strong> {{ $existingSubmission->submitted_at->format('d/m/Y H:i') }}<br>
            <strong>File:</strong> {{ basename($existingSubmission->file_path) }}
            @if($existingSubmission->feedback)
                <br><strong>Đã có feedback:</strong> <span class="text-success">Có</span>
            @endif
        </p>
        <p class="mb-0 text-danger">
            <i class="bi bi-warning me-1"></i>
            <strong>⚠️ Lưu ý quan trọng:</strong> Nộp file mới sẽ:
        </p>
        <ul class="text-danger small mt-2 mb-0">
            <li><strong>Xóa hoàn toàn file cũ</strong> khỏi hệ thống</li>
            <li><strong>Xóa tất cả feedback</strong> đã có (nếu có)</li>
            <li><strong>Reset trạng thái</strong> về "chờ đánh giá"</li>
            <li>Giảng viên sẽ phải <strong>đánh giá lại từ đầu</strong></li>
        </ul>
        <div class="mt-2">
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Hãy chắc chắn file mới là phiên bản cuối cùng bạn muốn nộp.
            </small>
        </div>
    </div>
@endif

<!-- Upload Form -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-cloud-upload me-2"></i>Tải lên tệp tin
        </h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('student.submissions.store', $milestone->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label for="file" class="form-label fw-semibold">
                    Chọn file để nộp <span class="text-danger">*</span>
                </label>
                
                @php
                    $isProposal = stripos($milestone->name, 'đề cương') !== false;
                    $isProgress = stripos($milestone->name, 'báo cáo tiến độ') !== false;
                    $isFinal = stripos($milestone->name, 'đồ án cuối cùng') !== false;
                @endphp
                
                @if($isProposal)
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Đề cương:</strong> Chỉ chấp nhận file Word (.doc, .docx) hoặc PDF. Tối đa 10MB.
                    </div>
                    <input type="file" class="form-control form-control-lg" id="file" name="file" 
                           accept=".doc,.docx,.pdf" required>
                @elseif($isProgress)
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Báo cáo tiến độ:</strong> Chấp nhận file Word (.doc, .docx) hoặc PDF. Tối đa 20MB.
                    </div>
                    <input type="file" class="form-control form-control-lg" id="file" name="file" 
                           accept=".doc,.docx,.pdf" required>
                @elseif($isFinal)
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Đồ án cuối:</strong> CHỈ chấp nhận file nén (.zip, .rar, .7z) chứa toàn bộ đồ án + source code. Tối đa 1GB.
                        <br><small class="text-muted mt-1 d-block">💡 <strong>Gợi ý:</strong> Nén thành .zip để đảm bảo tương thích tốt nhất</small>
                    </div>
                    <input type="file" class="form-control form-control-lg" id="file" name="file" 
                           accept=".zip,.rar,.7z" required>
                @else
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>File tài liệu:</strong> Tối đa 50MB.
                    </div>
                    <input type="file" class="form-control form-control-lg" id="file" name="file" required>
                @endif
                
                <div class="form-text">
                    <i class="bi bi-shield-check me-1"></i>
                    File sẽ được mã hóa và lưu trữ an toàn trên hệ thống.
                </div>
            </div>

            <!-- File Preview -->
            <div id="filePreview" class="mb-4" style="display: none;">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="card-title text-success">
                            <i class="bi bi-file-earmark-check me-2"></i>File đã chọn
                        </h6>
                        <div id="fileInfo"></div>
                    </div>
                </div>
            </div>

            <!-- Terms -->
            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                    <label class="form-check-label" for="agreeTerms">
                        Tôi xác nhận rằng file nộp là bài làm của chính mình và đồng ý với 
                        <a href="#" class="text-decoration-none">điều khoản sử dụng</a>
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary btn-lg">
                    @if($existingSubmission)
                        <i class="bi bi-arrow-repeat me-2"></i>Nộp lại (thay thế file cũ)
                    @else
                        <i class="bi bi-upload me-2"></i>Nộp bài
                    @endif
                </button>
                <a href="{{ route('student.submissions.index') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-left me-1"></i>Hủy
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file');
    const filePreview = document.getElementById('filePreview');
    const fileInfo = document.getElementById('fileInfo');
    const agreeTerms = document.getElementById('agreeTerms');
    const submitBtn = document.getElementById('submitBtn');

    // File input change handler
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        
        if (file) {
            // Show file info
            const fileSize = (file.size / (1024 * 1024)).toFixed(2);
            const fileName = file.name;
            const fileType = file.type || 'Unknown';
            
            fileInfo.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <strong>Tên file:</strong> ${fileName}<br>
                        <strong>Kích thước:</strong> ${fileSize} MB
                    </div>
                    <div class="col-md-6">
                        <strong>Loại file:</strong> ${fileType}<br>
                        <strong>Ngày tải:</strong> ${new Date().toLocaleString('vi-VN')}
                    </div>
                </div>
            `;
            
            filePreview.style.display = 'block';
            
            // Validate file size
            // Validate file size với REAL LIMITS
            const maxSize = {{ $isProposal ? 10 : ($isProgress ? 20 : ($isFinal ? 1024 : 50)) }};
            if (fileSize > maxSize) {
                const unit = maxSize >= 1024 ? 'GB' : 'MB';
                const displaySize = maxSize >= 1024 ? (maxSize / 1024).toFixed(1) : maxSize;
                alert(`File quá lớn! Kích thước tối đa cho phép: ${displaySize}${unit}`);
                this.value = '';
                filePreview.style.display = 'none';
                return;
            }
        } else {
            filePreview.style.display = 'none';
        }
        
        updateSubmitButton();
    });

    // Terms checkbox handler
    agreeTerms.addEventListener('change', updateSubmitButton);

    function updateSubmitButton() {
        const hasFile = fileInput.files.length > 0;
        const agreedTerms = agreeTerms.checked;
        
        submitBtn.disabled = !(hasFile && agreedTerms);
    }

    // Form submit confirmation
    document.querySelector('form').addEventListener('submit', function(e) {
        const isResubmit = {{ $existingSubmission ? 'true' : 'false' }};
        
        if (isResubmit) {
            if (!confirm('Bạn có chắc chắn muốn nộp lại? File cũ sẽ bị thay thế và feedback sẽ bị xóa.')) {
                e.preventDefault();
                return false;
            }
        }
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang tải lên...';
    });
});
</script>

@endsection
