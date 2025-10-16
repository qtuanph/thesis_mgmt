@extends('layouts.student_dashboard')

@section('page-title', 'Nộp bài mới - Sinh viên')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-file-earmark-arrow-up me-3"></i>NỘP BÀI MỚI
    </h1>
    <p class="lead text-muted">Nộp bài cho milestone: <strong>{{ $milestone->name }}</strong></p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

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

<!-- Milestone Info -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-flag me-2"></i>Thông tin Milestone
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-8">
                <h6 class="fw-bold text-primary mb-2">{{ $milestone->name }}</h6>
                <p class="text-muted mb-3">{{ $milestone->description }}</p>
                
                <div class="row g-3">
                    <div class="col-sm-6">
                        <small class="text-muted fw-bold">THỜI GIAN BẮT ĐẦU</small>
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted fw-bold">HẠN NỘP</small>
                        <div class="fw-semibold text-danger">{{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-clock text-primary" style="font-size: 2rem;"></i>
                    <div class="mt-2">
                        @php
                            $deadline = \Carbon\Carbon::parse($milestone->end_date);
                            $now = now();
                            $diffInDays = $now->diffInDays($deadline, false);
                        @endphp
                        @if($diffInDays > 0)
                            <div class="fw-bold text-primary">Còn {{ $diffInDays }} ngày</div>
                            <small class="text-muted">để nộp bài</small>
                        @elseif($diffInDays == 0)
                            <div class="fw-bold text-warning">Hôm nay là deadline!</div>
                        @else
                            <div class="fw-bold text-danger">Đã quá hạn {{ abs($diffInDays) }} ngày</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Existing Submission Warning - FIX: KIỂM TRA ISSET -->
@if(isset($existingSubmission) && $existingSubmission)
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
            Bạn đã nộp bài cho milestone này. Không thể nộp thêm bài mới.
        </p>
    </div>
@endif

<!-- Submission Form -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>Form nộp bài
        </h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('student.submissions.store', $milestone->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-4">
                <!-- Title Field -->
                <div class="col-12">
                    <label for="title" class="form-label fw-semibold">
                        <i class="bi bi-card-heading me-2 text-primary"></i>Tiêu đề bài nộp <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control form-control-lg @error('title') is-invalid @enderror" 
                           id="title" 
                           name="title" 
                           value="{{ old('title') }}" 
                           placeholder="VD: Đề cương đồ án - Hệ thống quản lý thư viện"
                           maxlength="255"
                           required>
                    <div class="form-text">
                        <i class="bi bi-info-circle me-1"></i>
                        Tên tiêu đề ngắn gọn, rõ ràng về nội dung bài nộp
                    </div>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description Field -->
                <div class="col-12">
                    <label for="description" class="form-label fw-semibold">
                        <i class="bi bi-card-text me-2 text-primary"></i>Mô tả (tùy chọn)
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="4" 
                              placeholder="Mô tả ngắn gọn về nội dung bài nộp, ghi chú đặc biệt (nếu có)..."
                              maxlength="1000">{{ old('description') }}</textarea>
                    <div class="form-text">
                        <i class="bi bi-lightbulb me-1"></i>
                        Ghi chú về nội dung, phiên bản, hoặc thông tin quan trọng khác
                    </div>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- File Upload -->
                <div class="col-12">
                    <label for="file" class="form-label fw-semibold">
                        <i class="bi bi-cloud-upload me-2 text-primary"></i>File nộp bài <span class="text-danger">*</span>
                    </label>
                    <input type="file" 
                           class="form-control form-control-lg @error('file') is-invalid @enderror" 
                           id="file" 
                           name="file" 
                           accept=".pdf,.doc,.docx,.zip,.rar"
                           required>
                    <div class="form-text">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Định dạng cho phép:</strong> PDF, DOC, DOCX, ZIP, RAR | <strong>Kích thước tối đa:</strong> 10MB
                        <br><i class="bi bi-file-earmark me-1 text-info"></i>
                        <strong>Tên file sẽ được đổi thành:</strong> 
                        <code id="fileNamePreview">{{ Auth::user()->username }}_{{ $milestone->batch->code ?? 'BATCH' }}_{{ $milestone->name == 'Nộp đề cương' ? 'De_Cuong' : ($milestone->name == 'Nộp báo cáo tiến độ' ? 'Bao_Cao_Tien_Do' : 'Do_An_Cuoi_Cung') }}.[đuôi_file]</code>
                    </div>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Submit Actions -->
            <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                <div>
                    <a href="{{ route('student.submissions.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-cloud-upload me-2"></i>Nộp bài
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Help Section -->
<div class="card border-0 shadow-sm mt-4" style="border-radius: 15px;">
    <div class="card-header bg-info bg-opacity-10 border-info">
        <h6 class="text-info mb-0">
            <i class="bi bi-question-circle me-2"></i>Hướng dẫn nộp bài
        </h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="fw-bold text-success">✅ Nên làm:</h6>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check text-success me-2"></i>Kiểm tra file trước khi nộp</li>
                    <li><i class="bi bi-check text-success me-2"></i>Đặt tên file rõ ràng</li>
                    <li><i class="bi bi-check text-success me-2"></i>Nộp trước deadline</li>
                    <li><i class="bi bi-check text-success me-2"></i>Backup file quan trọng</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold text-danger">❌ Tránh:</h6>
                <ul class="list-unstyled">
                    <li><i class="bi bi-x text-danger me-2"></i>File quá 10MB</li>
                    <li><i class="bi bi-x text-danger me-2"></i>Định dạng không hỗ trợ</li>
                    <li><i class="bi bi-x text-danger me-2"></i>Nộp trễ deadline</li>
                    <li><i class="bi bi-x text-danger me-2"></i>File bị lỗi/hỏng</li>
                </ul>
            </div>
        </div>
        
        <div class="alert alert-warning mt-3">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Lưu ý quan trọng:</strong> Sau khi nộp bài thành công, bạn không thể chỉnh sửa hoặc nộp lại. 
            Hãy kiểm tra kỹ trước khi nhấn "Nộp bài".
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // File upload validation và preview tên file
    const fileInput = document.getElementById('file');
    const fileNamePreview = document.getElementById('fileNamePreview');
    const maxSize = 10 * 1024 * 1024; // 10MB
    
    // Xác định loại tài liệu
    const milestoneName = @json($milestone->name);
    let documentType = 'Tai_Lieu_Khac';
    
    if (milestoneName.includes('đề cương')) {
        documentType = 'De_Cuong';
    } else if (milestoneName.includes('báo cáo tiến độ')) {
        documentType = 'Bao_Cao_Tien_Do';
    } else if (milestoneName.includes('đồ án cuối cùng')) {
        documentType = 'Do_An_Cuoi_Cung';
    }
    
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            // Check file size
            if (file.size > maxSize) {
                alert('❌ File quá lớn! Kích thước tối đa: 10MB');
                this.value = '';
                return;
            }
            
            // Check file type
            const allowedTypes = ['.pdf', '.doc', '.docx', '.zip', '.rar'];
            const fileName = file.name.toLowerCase();
            const isValidType = allowedTypes.some(type => fileName.endsWith(type));
            
            if (!isValidType) {
                alert('❌ File không đúng định dạng! Chỉ chấp nhận: PDF, DOC, DOCX, ZIP, RAR');
                this.value = '';
                return;
            }
            
            // Update preview tên file chuẩn
            const extension = file.name.split('.').pop();
            const username = @json(Auth::user()->username);
            const batchCode = @json($milestone->batch->code ?? 'BATCH');
            const standardFileName = `${username}_${batchCode}_${documentType}.${extension}`;
            
            fileNamePreview.textContent = standardFileName;
            fileNamePreview.style.color = '#28a745';
            fileNamePreview.style.fontWeight = 'bold';
            
            // Show file info
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            console.log(`✅ File hợp lệ: ${file.name} → ${standardFileName} (${fileSizeMB}MB)`);
        } else {
            // Reset preview
            fileNamePreview.textContent = `${@json(Auth::user()->username)}_${@json($milestone->batch->code ?? 'BATCH')}_${documentType}.[đuôi_file]`;
            fileNamePreview.style.color = '';
            fileNamePreview.style.fontWeight = '';
        }
    });
    
    // Form submission validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const file = document.getElementById('file').files[0];
        
        if (!title) {
            e.preventDefault();
            alert('❌ Vui lòng nhập tiêu đề bài nộp!');
            document.getElementById('title').focus();
            return;
        }
        
        if (!file) {
            e.preventDefault();
            alert('❌ Vui lòng chọn file để nộp!');
            document.getElementById('file').focus();
            return;
        }
        
        // Confirm submission
        if (!confirm('🚀 Xác nhận nộp bài?\n\nSau khi nộp, bạn không thể chỉnh sửa hoặc nộp lại.')) {
            e.preventDefault();
        }
    });
    
    // Character counter for title
    const titleInput = document.getElementById('title');
    const titleCounter = document.createElement('small');
    titleCounter.className = 'text-muted float-end';
    titleInput.parentNode.appendChild(titleCounter);
    
    function updateTitleCounter() {
        const current = titleInput.value.length;
        const max = 255;
        titleCounter.textContent = `${current}/${max} ký tự`;
        titleCounter.style.color = current > max * 0.9 ? '#dc3545' : '#6c757d';
    }
    
    titleInput.addEventListener('input', updateTitleCounter);
    updateTitleCounter();
    
    // Character counter for description
    const descInput = document.getElementById('description');
    const descCounter = document.createElement('small');
    descCounter.className = 'text-muted float-end';
    descInput.parentNode.appendChild(descCounter);
    
    function updateDescCounter() {
        const current = descInput.value.length;
        const max = 1000;
        descCounter.textContent = `${current}/${max} ký tự`;
        descCounter.style.color = current > max * 0.9 ? '#dc3545' : '#6c757d';
    }
    
    descInput.addEventListener('input', updateDescCounter);
    updateDescCounter();
});
</script>

@endsection
