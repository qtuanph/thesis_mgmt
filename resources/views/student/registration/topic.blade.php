@extends('layouts.student_layout')

@section('page-title', 'Đăng ký đề tài')
@section('nav-register', 'active')

@section('dashboard-content')

    <!-- Page header -->
    <div class="page-header text-center mb-4">
        <h1 class="mb-2">Đăng ký Đề tài Đồ án</h1>
        <div class="breadcrumb-text">Bước cuối: Hoàn thiện thông tin đề tài của bạn.</div>
    </div>

    <!-- Step indicators -->
    <div class="card-clean mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4">
                    <a href="{{ route('student.register.index', ['step' => 1]) }}" class="text-decoration-none text-dark">
                        <div class="p-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 1: Chọn đợt đồ án</div>
                            <span class="badge bg-success mt-1">Hoàn thành</span>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('student.register.index', ['step' => 2]) }}" class="text-decoration-none text-dark">
                        <div class="p-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                            <span class="badge bg-success mt-1">Hoàn thành</span>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <div class="p-3">
                        <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                        <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                        <span class="badge bg-primary mt-1">Đang điền</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

    <!-- THÔNG TIN GIẢNG VIÊN ĐÃ CHỌN -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title">Giảng viên hướng dẫn đã chọn</div>
        </div>
        <div class="card-body">
            <div class="row g-4">
                @if($project->supervisor1)
                    <div class="col-md-6">
                        <div class="card-clean h-100">
                            <div class="card-body">
                                <h6 class="fw-bold text-primary mb-2">GVHD chính</h6>
                                <div class="fs-5 fw-semibold mb-1">
                                    {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}</div>
                                <div class="text-muted">{{ $project->supervisor1->email ?? 'Email chưa cập nhật' }}</div>
                            </div>
                        </div>
                    </div>
                @elseif(isset($aspiration) && $aspiration->lecturer1)
                    <div class="col-md-6">
                        <div class="card-clean h-100 border border-info border-opacity-25 bg-soft-info">
                            <div class="card-body">
                                <h6 class="fw-bold text-info mb-2">GVHD chính (Nguyện vọng)</h6>
                                <div class="fs-5 fw-semibold mb-1">
                                    {{ $aspiration->lecturer1->display_name ?? $aspiration->lecturer1->username }}</div>
                                <div class="text-muted">{{ $aspiration->lecturer1->email ?? 'Email chưa cập nhật' }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($project->supervisor2)
                    <div class="col-md-6">
                        <div class="card-clean h-100">
                            <div class="card-body">
                                <h6 class="fw-bold text-primary mb-2">GVHD phụ</h6>
                                <div class="fs-5 fw-semibold mb-1">
                                    {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}</div>
                                <div class="text-muted">{{ $project->supervisor2->email ?? 'Email chưa cập nhật' }}</div>
                            </div>
                        </div>
                    </div>
                @elseif(isset($aspiration) && $aspiration->lecturer2)
                    <div class="col-md-6">
                        <div class="card-clean h-100 border border-info border-opacity-25 bg-soft-info">
                            <div class="card-body">
                                <h6 class="fw-bold text-info mb-2">GVHD phụ (Nguyện vọng)</h6>
                                <div class="fs-5 fw-semibold mb-1">
                                    {{ $aspiration->lecturer2->display_name ?? $aspiration->lecturer2->username }}</div>
                                <div class="text-muted">{{ $aspiration->lecturer2->email ?? 'Email chưa cập nhật' }}</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- PROJECT SUMMARY -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title">Thông tin đồ án của bạn</div>
        </div>
        <div class="card-body">
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="text-muted small mb-1">Mã đồ án</div>
                        <div class="fw-bold text-primary fs-5">{{ $project->code }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="text-muted small mb-1">Đợt đồ án</div>
                        <div class="fw-semibold">{{ $project->batch->name }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="text-muted small mb-1">GVHD chính</div>
                        <div class="fw-semibold">
                            @if($project->supervisor1)
                                {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                            @elseif(isset($aspiration) && $aspiration->lecturer1)
                                <span class="text-info">{{ $aspiration->lecturer1->display_name ?? $aspiration->lecturer1->username }}</span>
                            @else
                                <span class="text-danger">Chưa có</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <div class="text-muted small mb-1">GVHD phụ</div>
                        <div class="fw-semibold">
                            @if($project->supervisor2)
                                {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                            @elseif(isset($aspiration) && $aspiration->lecturer2)
                                <span class="text-info">{{ $aspiration->lecturer2->display_name ?? $aspiration->lecturer2->username }}</span>
                            @else
                                <span class="text-muted">Không có</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="card-clean mb-4">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title">Bước 3: Thông tin đề tài đồ án</div>
            @if(isset($milestoneAccess) && $milestoneAccess['canAccess'])
                <span class="badge bg-primary">Đang điền</span>
            @else
                <span class="badge bg-warning">Chưa đến thời gian</span>
            @endif
        </div>
        <div class="card-body">
            @if(isset($milestoneAccess) && !$milestoneAccess['canAccess'])
                <!-- Timeline chưa đến hoặc đã hết -->
                @if($milestoneAccess['status'] === 'not_started')
                    <div class="alert alert-warning">
                        <i class="bi bi-clock-history me-2"></i>
                        <strong>Chưa đến thời gian đăng ký đề tài</strong>
                        <p class="mb-0 mt-2">
                            Đăng ký đề tài sẽ mở từ
                            <strong>{{ \Carbon\Carbon::parse($milestoneAccess['start_date'])->format('d/m/Y') }}</strong>
                            đến
                            <strong>{{ \Carbon\Carbon::parse($milestoneAccess['end_date'])->format('d/m/Y') }}</strong>
                        </p>
                        <p class="mb-0 mt-2">
                            <i class="bi bi-hourglass-split"></i> Còn <strong>{{ abs($milestoneAccess['days_until']) }}</strong>
                            ngày nữa
                        </p>
                    </div>
                @elseif($milestoneAccess['status'] === 'ended')
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        <strong>Đã hết thời gian đăng ký đề tài</strong>
                        <p class="mb-0 mt-2">
                            Thời gian đăng ký đã kết thúc vào
                            {{ \Carbon\Carbon::parse($milestoneAccess['end_date'])->format('d/m/Y') }}.
                            Bạn không thể thay đổi GVHD hoặc đề tài sau thời gian này.
                            Vui lòng liên hệ phòng đào tạo nếu cần hỗ trợ.
                        </p>
                    </div>
                @else
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ $milestoneAccess['message'] }}
                    </div>
                @endif

                <div class="text-center mt-4">
                    <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean">
                        <i class="bi bi-house-door"></i> Quay lại Dashboard
                    </a>
                </div>
            @else
                <!-- Form đăng ký đề tài bình thường -->
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Lưu ý quan trọng:</strong> Sau khi hoàn tất bước này và hết thời gian "Phân công Giảng viên hướng
                    dẫn",
                    bạn sẽ không thể thay đổi GVHD hoặc tên đề tài nữa.
                </div>

                <!-- FORM -->
                <form action="{{ route('student.register.topic.submit', $project->id) }}" method="POST" id="topicForm">
                    @csrf

                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold fs-5">
                                    Tên đề tài <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror"
                                    id="title" name="title"
                                    value="{{ old('title', $project->title === 'Đang cập nhật đề tài' ? '' : $project->title) }}"
                                    placeholder="Nhập tên đề tài đồ án của bạn" required maxlength="500" minlength="10">
                                @error('title')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="bi bi-lightbulb me-1"></i>Tên đề tài nên rõ ràng, cụ thể và phản ánh đúng nội dung
                                    nghiên cứu
                                </div>
                                <div class="character-counter text-end small mt-1" id="titleCounter">0/500 ký tự</div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold fs-5">
                                    Mô tả đề tài <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                    name="description" rows="10"
                                    placeholder="Mô tả chi tiết về mục tiêu, phạm vi, phương pháp và kết quả mong đợi của đề tài..."
                                    required
                                    minlength="20">{{ old('description', $project->description === 'Đề tài sẽ được cập nhật sau khi sinh viên điền thông tin' ? '' : $project->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>Mô tả ngắn gọn về mục tiêu, phạm vi, phương pháp và
                                    kết quả mong đợi của đề tài
                                </div>
                                <div class="character-counter text-end small mt-1" id="descCounter">0/1000 ký tự</div>
                            </div>

                            <div class="mb-4">
                                <div class="card-clean border border-primary">
                                    <div class="card-body">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_public" name="is_public"
                                                value="1" {{ old('is_public', $project->is_public) ? 'checked' : '' }}
                                                style="width: 20px; height: 20px;">
                                            <label class="form-check-label ms-2 fw-semibold" for="is_public">
                                                Cài đặt quyền riêng tư
                                            </label>
                                        </div>
                                        <div class="ms-5 mt-2">
                                            <div class="mb-1"><strong>Cho phép công khai đồ án (nếu đạt điểm B trở lên)</strong>
                                            </div>
                                            <div class="text-success mb-1">
                                                <i class="bi bi-info-circle me-1"></i>Đồ án điểm B+ sẽ tự động được thêm vào thư
                                                viện công khai
                                            </div>
                                            <div class="text-muted small">
                                                Admin có thể chuyển các đồ án chất lượng cao vào thư viện để tham khảo.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="status" value="in_progress">

                            <div class="d-flex justify-content-between align-items-center border-top pt-4">
                                <a href="{{ route('student.register.index', ['step' => 2]) }}" class="btn btn-secondary-clean btn-lg">
                                    <i class="bi bi-arrow-left me-2"></i>Quay lại Bước 2
                                </a>
                                <button type="submit" class="btn btn-primary-clean btn-lg" id="submitBtn">
                                    <i class="bi bi-check-circle me-2"></i>Hoàn tất đăng ký đồ án
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const titleInput = document.getElementById('title');
            const descriptionInput = document.getElementById('description');
            const titleCounter = document.getElementById('titleCounter');
            const descCounter = document.getElementById('descCounter');
            const form = document.getElementById('topicForm');
            const submitBtn = document.getElementById('submitBtn');
            const checkbox = document.getElementById('is_public');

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
            form.addEventListener('submit', function (e) {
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
                const publicText = checkbox && checkbox.checked ? 'có đồng ý' : 'không đồng ý';
                if (!confirm(`Bạn có chắc chắn muốn hoàn tất đăng ký đề tài này?\n\nThông tin xác nhận:\n- Tên đề tài: "${title}"\n- Công khai đồ án: ${publicText}\n\nSau khi hoàn tất, trạng thái đồ án sẽ chuyển thành "Đang thực hiện".`)) {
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