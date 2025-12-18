@extends('layouts.student_layout')

@section('page-title', 'Đăng ký đồ án')
@section('nav-register', 'active')

@section('dashboard-content')

<!-- Page header -->
<div class="page-header text-center mb-4">
    <h1 class="mb-2">Đăng ký Đồ án Tốt nghiệp</h1>
    <div class="breadcrumb-text">Hoàn thành 3 bước đơn giản để bắt đầu hành trình đồ án.</div>
</div>

<!-- Step indicators -->
<div class="card-clean mb-4">
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-4">
                <a href="{{ route('student.register.index', ['step' => 1]) }}" class="text-decoration-none text-dark">
                    <div class="p-3">
                        @php($s1 = $registrationStep === 'batch_selection' ? 'Đang chọn' : 'Hoàn thành')
                        @if($registrationStep === 'batch_selection')
                            <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                        @else
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                        @endif
                        <div class="mt-2 fw-semibold">Bước 1: Chọn đợt đồ án</div>
                        <span class="badge {{ $registrationStep === 'batch_selection' ? 'bg-primary' : 'bg-success' }} mt-1">{{ $s1 }}</span>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                @if(isset($studentBatch) || ($registrationStep === 'supervisor_selection' || $registrationStep === 'completed'))
                    <a href="{{ route('student.register.index', ['step' => 2]) }}" class="text-decoration-none text-dark">
                @else
                    <div class="text-muted">
                @endif
                    <div class="p-3">
                        @php($s2 = $registrationStep === 'supervisor_selection' ? 'Đang chọn' : ($registrationStep === 'completed' ? 'Hoàn thành' : 'Chờ'))
                        @if($registrationStep === 'supervisor_selection')
                            <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                        @elseif($registrationStep === 'completed')
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                        @else
                            <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                        @endif
                        <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                        <span class="badge {{ $registrationStep === 'supervisor_selection' ? 'bg-primary' : ($registrationStep === 'completed' ? 'bg-success' : 'bg-secondary') }} mt-1">{{ $s2 }}</span>
                    </div>
                @if(isset($studentBatch) || ($registrationStep === 'supervisor_selection' || $registrationStep === 'completed'))
                    </a>
                @else
                    </div>
                @endif
            </div>
            <div class="col-md-4">
                @if($user->projects)
                    <a href="{{ route('student.register.topic', $user->projects->id) }}" class="text-decoration-none text-dark">
                @else
                    <div class="text-muted">
                @endif
                    <div class="p-3">
                        <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                        <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                        <span class="badge bg-secondary mt-1">Chờ</span>
                    </div>
                @if($user->projects)
                    </a>
                @else
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ALERTS -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-x-circle-fill me-2"></i>
        <strong>Có lỗi xảy ra:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


@if($registrationStep === 'batch_selection')
    <!-- Bước 1: chọn đợt đồ án -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-clean mb-4">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <div class="section-title">Bước 1: Chọn đợt đồ án</div>
                    <span class="badge bg-primary">Đang chọn</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.register.batch') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="batch_id" class="form-label fw-semibold">Đợt đồ án khả dụng <span
                                    class="text-danger">*</span></label>
                            
                            <select class="form-select form-select-lg" id="batch_id" name="batch_id" required>
                                <option value="">-- Chọn đợt đồ án phù hợp --</option>
                                @foreach($availableBatches as $batch)
                                    <option value="{{ $batch->id }}" 
                                        {{ (old('batch_id') ?? ($studentBatch->batch_id ?? '')) == $batch->id ? 'selected' : '' }}>
                                        {{ $batch->name }} ({{ $batch->semester->name }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>Mỗi sinh viên chỉ được đăng ký một đợt đồ án duy nhất.
                            </div>
                            @if(isset($studentBatch) && $studentBatch)
                                <div class="form-text text-success">
                                    <i class="bi bi-check-circle me-1"></i>Bạn đang đăng ký đợt: <strong>{{ $studentBatch->batch->name }}</strong>. Chọn đợt khác để thay đổi.
                                </div>
                            @endif
                        </div>

                        <hr class="my-4">

                        <div class="bg-soft-light p-4 rounded-3 border mt-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-square bg-primary text-white rounded-2 me-3 p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-vcard-fill fs-5"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-0">Thông tin sinh viên</h5>
                            </div>
                            
                            <div class="alert alert-warning border-0 d-flex align-items-center small mb-4">
                                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                                <div>Vui lòng kiểm tra và cập nhật chính xác <strong>Số điện thoại</strong> và <strong>Email</strong> để nhận thông báo từ hệ thống.</div>
                            </div>
    
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="display_name" class="form-label text-muted fw-semibold small text-uppercase">Họ và tên</label>
                                    <input type="text" class="form-control bg-white" id="display_name"
                                        value="{{ $user->display_name ?? $user->username }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="username" class="form-label text-muted fw-semibold small text-uppercase">Mã sinh viên</label>
                                    <input type="text" class="form-control bg-white" id="username" value="{{ $user->username }}"
                                        readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-bold">Số điện thoại <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone" name="phone"
                                        value="{{ old('phone', $user->phone) }}" required
                                        placeholder="Nhập số điện thoại liên hệ">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-bold">Email liên hệ <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email', $user->email) }}" required placeholder="Nhập email thường dùng">
                                </div>
                                <div class="col-md-6">
                                    <label for="class" class="form-label fw-bold">Lớp sinh hoạt <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="class" name="class"
                                        value="{{ old('class', $user->class) }}" required placeholder="Ví dụ: 62TH2">
                                </div>
                                <div class="col-md-6">
                                    <label for="major" class="form-label fw-bold">Ngành học <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="major" name="major" required>
                                        <option value="">-- Chọn ngành học --</option>
                                        @foreach(\App\Models\User::getMajorNames() as $label)
                                            <option value="{{ $label }}" {{ (old('major', $user->major) == $label) ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-4">
                            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>Về Dashboard
                            </a>
                            
                            @if(isset($studentBatch) && $studentBatch)
                                <div>
                                    <button type="submit" class="btn btn-primary-clean btn-lg me-2">
                                        <i class="bi bi-save me-2"></i>Cập nhật thông tin
                                    </button>
                                    <a href="{{ route('student.register.index', ['step' => 2]) }}" class="btn btn-outline-primary btn-lg">
                                        Sang Bước 2 <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            @else
                                <button type="submit" class="btn btn-primary-clean btn-lg">
                                    Tiếp tục - Chọn GVHD <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@elseif($registrationStep === 'supervisor_selection')
    <!-- Bước 2: chọn giảng viên hướng dẫn -->
    <div class="card-clean mb-4">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title">Bước 2: Chọn giảng viên hướng dẫn</div>
            @if(isset($milestoneAccess) && $milestoneAccess['canAccess'])
                <span class="badge bg-primary">Đang chọn</span>
            @else
                <span class="badge bg-warning">Chưa đến thời gian</span>
            @endif
        </div>
        <div class="card-body">
            <div class="alert alert-success mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Đã hoàn thành:</strong> Đăng ký đợt "{{ $studentBatch->batch->name }}"
            </div>

            @if(isset($milestoneAccess) && !$milestoneAccess['canAccess'])
                <!-- Timeline chưa đến hoặc đã hết -->
                @if($milestoneAccess['status'] === 'not_started')
                    <div class="alert alert-warning">
                        <i class="bi bi-clock-history me-2"></i>
                        <strong>Chưa đến thời gian đăng ký GVHD</strong>
                        <p class="mb-0 mt-2">
                            Đăng ký giảng viên hướng dẫn sẽ mở từ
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
                    <div class="alert alert-danger border-0 bg-soft-danger mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="bi bi-exclamation-circle-fill fs-3"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading fw-bold mb-1">Đã hết thời gian đăng ký nguyện vọng</h5>
                                <p class="mb-0">
                                    Thời gian đăng ký đã kết thúc vào ngày
                                    <strong>{{ \Carbon\Carbon::parse($milestoneAccess['end_date'])->format('d/m/Y') }}</strong>.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(isset($canSkip) && $canSkip)
                        <div class="card border-warning border-2 border-start-0 border-end-0 border-top-0 shadow-sm">
                            <div class="card-body text-center p-5">
                                <div class="mb-4">
                                    <div class="avatar-lg bg-soft-warning rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
                                        style="width: 64px; height: 64px;">
                                        <i class="bi bi-skip-forward-fill text-warning fs-2"></i>
                                    </div>
                                    <h4 class="fw-bold">Tiếp tục đăng ký đề tài</h4>
                                    <p class="text-muted mx-auto" style="max-width: 600px;">
                                        Tuy đã hết hạn đăng ký nguyện vọng GVHD, bạn vẫn có thể tiếp tục quy trình làm đồ án.
                                        Giảng viên hướng dẫn sẽ được Khoa phân công sau.
                                    </p>
                                </div>

                                <form action="{{ route('student.register.supervisor.skip') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-lg px-5 fw-bold text-dark">
                                        Bỏ qua bước này & Tiếp tục <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-secondary">
                            Vui lòng liên hệ Văn phòng Khoa để được hỗ trợ.
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean">
                                <i class="bi bi-house-door"></i> Quay lại Dashboard
                            </a>
                        </div>
                    @endif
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
                <!-- Form đăng ký GVHD bình thường -->
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Lưu ý:</strong> Bước 2 và 3 nằm trong cùng thời gian "{{ \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT }}".
                    Sau khi hoàn tất, bạn sẽ không thể thay đổi GVHD hoặc đề tài.
                </div>

                <form action="{{ route('student.register.supervisor') }}" method="POST" id="supervisorForm">
                    @csrf

                    <div class="row g-4">
                        <!-- Giảng viên chính -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-5 mb-3">
                                Giảng viên hướng dẫn chính <span class="text-muted">(tùy chọn)</span>
                            </label>
                            <div class="list-group">
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3"
                                    for="supervisor1_none" style="cursor: pointer;">
                                    <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id1"
                                        id="supervisor1_none" value="" 
                                        {{ (old('supervisor_id1') ?? ($aspiration->lecturer_id_1 ?? '')) == '' ? 'checked' : '' }}
                                        style="width: 20px; height: 20px;">
                                    <div>
                                        <div class="fw-semibold fs-6">Chưa xác định / Mặc định</div>
                                        <div class="text-muted small">Để Khoa tự phân công</div>
                                    </div>
                                </label>
                                @foreach($lecturers as $lecturer)
                                    <label class="list-group-item list-group-item-action d-flex align-items-center p-3"
                                        for="supervisor1_{{ $lecturer->id }}" style="cursor: pointer;">
                                        <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id1"
                                            id="supervisor1_{{ $lecturer->id }}" value="{{ $lecturer->id }}"
                                            {{ (old('supervisor_id1') ?? ($aspiration->lecturer_id_1 ?? '')) == $lecturer->id ? 'checked' : '' }}
                                            style="width: 20px; height: 20px;">
                                        <div>
                                            <div class="fw-semibold fs-6">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                            <div class="text-muted small">{{ $lecturer->major ?? 'Khoa CNTT' }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Giảng viên phụ -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-5 mb-3">
                                Giảng viên hướng dẫn phụ <span class="text-muted">(tùy chọn)</span>
                            </label>
                            <div class="list-group">
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3"
                                    for="supervisor2_none" style="cursor: pointer;">
                                    <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id2"
                                        id="supervisor2_none" value="" 
                                        {{ (old('supervisor_id2') ?? ($aspiration->lecturer_id_2 ?? '')) == '' ? 'checked' : '' }}
                                        style="width: 20px; height: 20px;">
                                    <div>
                                        <div class="fw-semibold fs-6">Không chọn GVHD phụ</div>
                                        <div class="text-muted small">Chỉ có 1 giảng viên hướng dẫn</div>
                                    </div>
                                </label>
                                @foreach($lecturers as $lecturer)
                                    <label class="list-group-item list-group-item-action d-flex align-items-center p-3"
                                        for="supervisor2_{{ $lecturer->id }}" style="cursor: pointer;">
                                        <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id2"
                                            id="supervisor2_{{ $lecturer->id }}" value="{{ $lecturer->id }}"
                                            {{ (old('supervisor_id2') ?? ($aspiration->lecturer_id_2 ?? '')) == $lecturer->id ? 'checked' : '' }}
                                            style="width: 20px; height: 20px;">
                                        <div>
                                            <div class="fw-semibold fs-6">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                            <div class="text-muted small">{{ $lecturer->major ?? 'Khoa CNTT' }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <div class="form-text mt-2">
                                <i class="bi bi-lightbulb me-1"></i>GVHD phụ giúp hỗ trợ thêm chuyên môn cho đồ án của bạn
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
                        <a href="{{ route('student.register.index', ['step' => 1]) }}" class="btn btn-secondary-clean btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại Bước 1
                        </a>
                        <button type="submit" class="btn btn-primary-clean btn-lg">
                            Tiếp tục - Đăng ký đề tài <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endif

@endsection