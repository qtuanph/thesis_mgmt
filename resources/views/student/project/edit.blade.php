@extends('layouts.student_layout')

@section('page-title', 'Chỉnh sửa đồ án - Sinh viên')
@section('nav-project', 'active')

@section('dashboard-content')

    <div class="page-header">
        <h1><i class="bi bi-pencil-square me-2"></i>Chỉnh sửa thông tin đồ án</h1>
        <p class="text-muted mb-0">Cập nhật tên đề tài, mô tả và cài đặt công khai</p>
        <div class="page-actions">
            <a href="{{ route('student.project') }}" class="btn btn-secondary-clean">
                <i class="bi bi-arrow-left me-1"></i> Quay lại xem đồ án
            </a>
        </div>
        <hr>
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

    <!-- Edit Form -->
    <div class="card-clean">
        <div class="card-header-clean">
            <i class="bi bi-file-earmark-text me-2"></i>Chỉnh sửa thông tin đồ án
        </div>
        <div class="card-body">
            <!-- Project Info Display -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted small">MÃ ĐỒ ÁN</label>
                    <div class="p-2 bg-light rounded">
                        <code class="text-primary">{{ $project->code }}</code>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-muted small">TRẠNG THÁI</label>
                    <div class="p-2 bg-light rounded">
                        <span class="badge bg-warning">{{ ucfirst($project->status) }}</span>
                        <small class="text-muted ms-2">Chỉ có thể chỉnh sửa khi ở trạng thái Draft</small>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <form action="{{ route('student.project.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Title Field -->
                    <div class="col-12">
                        <label for="title" class="form-label fw-semibold">
                            <i class="bi bi-card-heading me-2 text-primary"></i>Tên đề tài <span
                                class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror"
                            id="title" name="title" value="{{ old('title', $project->title) }}"
                            placeholder="Nhập tên đề tài đồ án tốt nghiệp" maxlength="500" required>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>
                            Tên đề tài nên ngắn gọn, rõ ràng và thể hiện được nội dung chính của đồ án
                        </div>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description Field -->
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">
                            <i class="bi bi-card-text me-2 text-primary"></i>Mô tả chi tiết đề tài <span
                                class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                            name="description" rows="8"
                            placeholder="Mô tả chi tiết về mục tiêu, phạm vi, phương pháp thực hiện của đồ án..."
                            required>{{ old('description', $project->description) }}</textarea>
                        <div class="form-text">
                            <i class="bi bi-lightbulb me-1"></i>
                            <strong>Gợi ý nội dung:</strong> Mục tiêu đồ án, phạm vi thực hiện, công nghệ sử dụng, kết quả
                            mong đợi
                        </div>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Public Setting -->
                    <div class="col-12">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_public"
                                        name="is_public" value="1" {{ old('is_public', $project->is_public) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_public">
                                        <i class="bi bi-globe me-2 text-info"></i>
                                        Cho phép công khai đồ án sau khi hoàn thành
                                    </label>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Nếu được chọn, đồ án của bạn có thể được đưa vào thư viện công khai để các sinh viên
                                    khác tham khảo
                                    (chỉ khi đạt điểm cao và được phê duyệt)
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Current Supervisor Info -->
                <div class="mt-4 p-3 bg-info bg-opacity-10 rounded border">
                    <h6 class="text-info mb-3">
                        <i class="bi bi-person-check me-2"></i>Giảng viên hướng dẫn hiện tại
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <strong>GVHD chính:</strong>
                            {{ $project->supervisor1->display_name ?? $project->supervisor1->username ?? 'Chưa phân công' }}
                        </div>
                        @if($project->supervisor2)
                            <div class="col-md-6">
                                <strong>GVHD phụ:</strong>
                                {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                            </div>
                        @endif
                    </div>
                    <small class="text-muted">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Để thay đổi giảng viên hướng dẫn, vui lòng sử dụng chức năng "Yêu cầu đổi GVHD" trong menu Giảng
                        viên hướng dẫn
                    </small>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                    <div>
                        <a href="{{ route('student.project') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Hủy bỏ
                        </a>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-floppy me-2"></i> Lưu thay đổi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Help Section -->
    <div class="card-clean mt-4">
        <div class="card-header-clean">
            <i class="bi bi-lightbulb me-2"></i>Lưu ý quan trọng
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li><strong>Chỉ có thể chỉnh sửa khi đồ án ở trạng thái "Draft"</strong> - Sau khi chuyển sang "In Progress"
                    sẽ không thể chỉnh sửa</li>
                <li><strong>Tên đề tài:</strong> Nên ngắn gọn, rõ ràng, không quá 500 ký tự</li>
                <li><strong>Mô tả đề tài:</strong> Cần chi tiết, ít nhất 20 ký tự để giảng viên có thể hiểu rõ nội dung</li>
                <li><strong>Công khai đồ án:</strong> Tùy chọn này chỉ có hiệu lực khi đồ án đạt điểm cao và được phê duyệt
                </li>
                <li><strong>Thay đổi GVHD:</strong> Cần thông qua quy trình yêu cầu chính thức, không thể tự thay đổi</li>
            </ul>
        </div>
    </div>

    <!-- Character Counter Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Title character counter
            const titleInput = document.getElementById('title');
            const titleCounter = document.createElement('small');
            titleCounter.className = 'text-muted float-end';
            titleInput.parentNode.appendChild(titleCounter);

            function updateTitleCounter() {
                const current = titleInput.value.length;
                const max = 500;
                titleCounter.textContent = `${current}/${max} ký tự`;
                titleCounter.style.color = current > max * 0.9 ? '#dc3545' : '#6c757d';
            }

            titleInput.addEventListener('input', updateTitleCounter);
            updateTitleCounter();

            // Description character counter
            const descInput = document.getElementById('description');
            const descCounter = document.createElement('small');
            descCounter.className = 'text-muted float-end';
            descInput.parentNode.appendChild(descCounter);

            function updateDescCounter() {
                const current = descInput.value.length;
                const min = 20;
                descCounter.textContent = `${current} ký tự (tối thiểu ${min})`;
                descCounter.style.color = current < min ? '#dc3545' : '#6c757d';
            }

            descInput.addEventListener('input', updateDescCounter);
            updateDescCounter();

            // Auto-resize textarea
            descInput.addEventListener('input', function () {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // Form validation enhancement
            const form = document.querySelector('form');
            form.addEventListener('submit', function (e) {
                const title = titleInput.value.trim();
                const description = descInput.value.trim();

                if (title.length < 10) {
                    e.preventDefault();
                    alert('Tên đề tài phải có ít nhất 10 ký tự!');
                    titleInput.focus();
                    return;
                }

                if (description.length < 20) {
                    e.preventDefault();
                    alert('Mô tả đề tài phải có ít nhất 20 ký tự!');
                    descInput.focus();
                    return;
                }

                // Confirm before save
                if (!confirm('Bạn có chắc muốn lưu các thay đổi này?')) {
                    e.preventDefault();
                }
            });
        });
    </script>

@endsection