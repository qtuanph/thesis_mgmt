@extends('layouts.student_layout')

@section('page-title', 'Thêm GVHD 2 - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

    <div class="page-header">
        <h1><i class="bi bi-person-plus me-2"></i>Thêm giảng viên hướng dẫn phụ</h1>
        <p class="text-muted mb-0">Chọn giảng viên hướng dẫn thứ 2 cho đồ án của bạn</p>
        <hr>
    </div>

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('student.supervisors.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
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
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <i class="bi bi-diagram-3 me-2"></i>Thông tin đồ án hiện tại
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-2"><strong>Đề tài:</strong> {{ $project->title }}</p>
                    <p class="mb-2"><strong>Mã đồ án:</strong> {{ $project->code }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-2"><strong>GVHD chính:</strong> {{ $project->supervisor1->display_name ?? 'Chưa có' }}</p>
                    <p class="mb-2"><strong>GVHD phụ:</strong> {{ $project->supervisor2->display_name ?? 'Chưa có' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Supervisor 2 Form -->
    <div class="card-clean">
        <div class="card-header-clean">
            <i class="bi bi-person-plus me-2"></i>Chọn giảng viên hướng dẫn phụ
        </div>
        <div class="card-body">
            <form action="{{ route('student.supervisors.add-supervisor2.submit') }}" method="POST" id="addSupervisor2Form">
                @csrf

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="supervisor_id2" class="form-label fw-semibold">Chọn giảng viên hướng dẫn phụ <span
                                class="text-danger">*</span></label>
                        <select class="form-select @error('supervisor_id2') is-invalid @enderror" id="supervisor_id2"
                            name="supervisor_id2" required>
                            <option value="">-- Chọn giảng viên hướng dẫn phụ --</option>
                            @foreach($lecturers as $lecturer)
                                <option value="{{ $lecturer->id }}" {{ old('supervisor_id2') == $lecturer->id ? 'selected' : '' }}>
                                    {{ $lecturer->display_name ?? $lecturer->username }}
                                    @if($lecturer->major)
                                        - {{ $lecturer->major }}
                                    @endif
                                    @if($lecturer->email)
                                        ({{ $lecturer->email }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('supervisor_id2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Chọn giảng viên sẽ hỗ trợ bạn trong quá trình thực hiện đồ án (không bắt buộc)
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Thông tin preview</label>
                        <div id="lecturerPreview" class="border rounded p-3 bg-light" style="min-height: 120px;">
                            <div class="text-muted text-center">
                                <i class="bi bi-person icon-3rem"></i>
                                <p class="mt-2 mb-0">Chọn giảng viên để xem thông tin</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Thông tin về GVHD 2</h6>
                    <ul class="mb-0">
                        <li>GVHD 2 là tùy chọn, không bắt buộc phải có</li>
                        <li>GVHD 2 sẽ hỗ trợ GVHD chính trong việc hướng dẫn đồ án</li>
                        <li>Bạn có thể thêm GVHD 2 trong thời gian
                            "{{ \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT }}"</li>
                        <li>GVHD 2 phải khác với GVHD chính đã chọn</li>
                        <li>Sau khi thêm, bạn có thể yêu cầu thay đổi GVHD 2 nếu cần thiết</li>
                    </ul>
                </div>

                <div class="text-end">
                    <a href="{{ route('student.supervisors.index') }}" class="btn btn-secondary-clean me-2">
                        <i class="bi bi-x-circle me-1"></i> Hủy bỏ
                    </a>
                    <button type="submit" class="btn btn-primary-clean" id="submitBtn">
                        <i class="bi bi-person-plus me-1"></i> Thêm GVHD 2
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Lecturer preview functionality
        document.getElementById('supervisor_id2').addEventListener('change', function () {
            const lecturerId = this.value;
            const preview = document.getElementById('lecturerPreview');

            if (!lecturerId) {
                preview.innerHTML = `
                <div class="text-muted text-center">
                    <i class="bi bi-person icon-3rem"></i>
                    <p class="mt-2 mb-0">Chọn giảng viên để xem thông tin</p>
                </div>
            `;
                return;
            }

            // Get selected option text and parse info
            const selectedOption = this.options[this.selectedIndex];
            const lecturerName = selectedOption.text.split(' - ')[0];
            const lecturerDept = selectedOption.text.includes(' - ') ? selectedOption.text.split(' - ')[1].split(' (')[0] : 'Không xác định';
            const lecturerEmail = selectedOption.text.includes('(') ? selectedOption.text.split('(')[1].replace(')', '') : 'Không có email';

            preview.innerHTML = `
            <div class="text-center">
                <i class="bi bi-person-fill text-success icon-3rem d-block mb-2"></i>
                <h6 class="mb-1">${lecturerName}</h6>
                <p class="text-muted small mb-1">${lecturerDept}</p>
                <p class="text-muted small mb-0">${lecturerEmail}</p>
            </div>
        `;
        });

        // Form submission feedback
        document.getElementById('addSupervisor2Form').addEventListener('submit', function (e) {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Đang thêm GVHD 2...';

            // Re-enable after 10 seconds to prevent permanent disable if error
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-person-plus me-1"></i>Thêm GVHD 2';
            }, 10000);
        });
    </script>

@endsection