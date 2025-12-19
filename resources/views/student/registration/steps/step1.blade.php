<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean mb-4">
            <div class="card-header-clean d-flex justify-content-between align-items-center">
                <div class="section-title">Bước 1: Chọn đợt đồ án & Thông tin cá nhân</div>
                <span class="badge bg-primary">Đang thực hiện</span>
            </div>
            <div class="card-body">
                <form action="{{ route('student.register.batch') }}" method="POST">
                    @csrf

                    {{-- Batch Selection --}}
                    <div class="mb-4">
                        <label for="batch_id" class="form-label fw-semibold">Đợt đồ án khả dụng <span
                                class="text-danger">*</span></label>
                        <select class="form-select form-select-lg" id="batch_id" name="batch_id" required>
                            <option value="">-- Chọn đợt đồ án phù hợp --</option>
                            @foreach($availableBatches as $batch)
                                <option value="{{ $batch->id }}" {{ (old('batch_id') ?? ($studentBatch->batch_id ?? '')) == $batch->id ? 'selected' : '' }}>
                                    {{ $batch->name }} ({{ $batch->semester->name }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i>Mỗi sinh viên chỉ được đăng ký một đợt đồ án duy nhất.
                        </div>
                        @if(isset($studentBatch) && $studentBatch)
                            <div class="alert alert-info mt-2 mb-0">
                                <i class="bi bi-check-circle me-1"></i>Bạn đang đăng ký đợt:
                                <strong>{{ $studentBatch->batch->name }}</strong>.
                            </div>
                        @endif
                    </div>

                    <hr class="my-4">

                    {{-- Student Info --}}
                    <div class="bg-soft-light p-4 rounded-3 border mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-square bg-primary text-white rounded-2 me-3 p-2 d-flex align-items-center justify-content-center"
                                style="width: 40px; height: 40px;">
                                <i class="bi bi-person-vcard-fill fs-5"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">Thông tin sinh viên</h5>
                        </div>

                        <div class="alert alert-warning border-0 d-flex align-items-center small mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <div>Vui lòng kiểm tra và cập nhật chính xác <strong>Số điện thoại</strong> và
                                <strong>Email</strong> để nhận thông báo từ hệ thống.</div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold small text-uppercase">Họ và tên</label>
                                <input type="text" class="form-control bg-white"
                                    value="{{ $user->display_name ?? $user->username }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold small text-uppercase">Mã sinh
                                    viên</label>
                                <input type="text" class="form-control bg-white" value="{{ $user->username }}" readonly>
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
                                    value="{{ old('email', $user->email) }}" required
                                    placeholder="Nhập email thường dùng">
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
                            <i class="bi bi-arrow-left me-2"></i>Dashboard
                        </a>

                        <button type="submit" class="btn btn-primary-clean btn-lg">
                            @if(isset($studentBatch) && $studentBatch)
                                Cập nhật & Tiếp tục <i class="bi bi-arrow-right ms-2"></i>
                            @else
                                Xác nhận & Tiếp tục <i class="bi bi-arrow-right ms-2"></i>
                            @endif
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>