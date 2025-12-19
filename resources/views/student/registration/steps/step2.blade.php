<div class="card-clean mb-4">
    <div class="card-header-clean d-flex justify-content-between align-items-center">
        <div class="section-title">Bước 2: Chọn giảng viên hướng dẫn</div>
        @if(isset($milestoneAccess) && $milestoneAccess['canAccess'])
            <span class="badge bg-primary">Đang mở</span>
        @else
            <span class="badge bg-warning">Chưa khả dụng</span>
        @endif
    </div>
    <div class="card-body">
        
        @if(isset($milestoneAccess) && !$milestoneAccess['canAccess'])
            {{-- Milestone Alert Logic --}}
            @if($milestoneAccess['status'] === 'not_started')
                <div class="alert alert-warning">
                    <i class="bi bi-clock-history me-2"></i>
                    <strong>Chưa đến thời gian đăng ký GVHD</strong>
                    <p class="mb-0 mt-2">
                        Thời gian mở: <strong>{{ \Carbon\Carbon::parse($milestoneAccess['start_date'])->format('d/m/Y') }}</strong> - 
                        <strong>{{ \Carbon\Carbon::parse($milestoneAccess['end_date'])->format('d/m/Y') }}</strong>
                    </p>
                </div>
            @elseif($milestoneAccess['status'] === 'ended')
                <div class="alert alert-danger">
                    <h5 class="alert-heading fw-bold mb-1">Đã hết thời gian đăng ký nguyện vọng</h5>
                    <p class="mb-0">Kết thúc vào: <strong>{{ \Carbon\Carbon::parse($milestoneAccess['end_date'])->format('d/m/Y') }}</strong></p>
                </div>
                
                @if(isset($canSkip) && $canSkip)
                     <div class="card border-warning border-2 border-start-0 border-end-0 border-top-0 shadow-sm mt-3">
                        <div class="card-body text-center p-4">
                            <h5 class="fw-bold">Tiếp tục đăng ký đề tài</h5>
                            <p class="text-muted">Bạn có thể bỏ qua bước chọn GVHD để tiếp tục. GVHD sẽ được Khoa phân công sau.</p>
                            <form action="{{ route('student.register.supervisor.skip') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark">
                                    Bỏ qua bước này <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endif

            <div class="text-center mt-3">
                <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean">Quay lại Dashboard</a>
            </div>

        @else
            {{-- Supervisor Selection Form --}}
            <div class="alert alert-info mb-4">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Lưu ý:</strong> Sau khi hoàn tất đăng ký đề tài ở Bước 3, bạn sẽ không thể thay đổi nguyện vọng GVHD.
            </div>

            <form action="{{ route('student.register.supervisor') }}" method="POST">
                @csrf
                <div class="row g-4">
                    {{-- Supervisor 1 --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-5 mb-3">Giảng viên hướng dẫn chính <span class="text-muted">(tùy chọn)</span></label>
                        <div class="list-group">
                            <label class="list-group-item list-group-item-action d-flex align-items-center p-3 cursor-pointer">
                                <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id1" value="" 
                                    {{ (old('supervisor_id1') ?? ($aspiration->lecturer_id_1 ?? '')) == '' ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-semibold">Chưa xác định / Mặc định</div>
                                    <div class="text-muted small">Khoa sẽ tự phân công</div>
                                </div>
                            </label>
                            @foreach($lecturers as $lecturer)
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3 cursor-pointer">
                                    <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id1" value="{{ $lecturer->id }}"
                                        {{ (old('supervisor_id1') ?? ($aspiration->lecturer_id_1 ?? '')) == $lecturer->id ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                        <div class="text-muted small">{{ $lecturer->major ?? 'Khoa CNTT' }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Supervisor 2 --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-5 mb-3">Giảng viên hướng dẫn phụ <span class="text-muted">(tùy chọn)</span></label>
                         <div class="list-group">
                            <label class="list-group-item list-group-item-action d-flex align-items-center p-3 cursor-pointer">
                                <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id2" value="" 
                                    {{ (old('supervisor_id2') ?? ($aspiration->lecturer_id_2 ?? '')) == '' ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-semibold">Không chọn GVHD phụ</div>
                                    <div class="text-muted small">Chỉ có 1 GVHD</div>
                                </div>
                            </label>
                            @foreach($lecturers as $lecturer)
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3 cursor-pointer">
                                    <input class="form-check-input me-3 flex-shrink-0" type="radio" name="supervisor_id2" value="{{ $lecturer->id }}"
                                        {{ (old('supervisor_id2') ?? ($aspiration->lecturer_id_2 ?? '')) == $lecturer->id ? 'checked' : '' }}>
                                    <div>
                                        <div class="fw-semibold">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                        <div class="text-muted small">{{ $lecturer->major ?? 'Khoa CNTT' }}</div>
                                    </div>
                                </label>
                            @endforeach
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sup1Radios = document.querySelectorAll('input[name="supervisor_id1"]');
        const sup2Radios = document.querySelectorAll('input[name="supervisor_id2"]');

        function updateAvailability() {
            const selected1 = document.querySelector('input[name="supervisor_id1"]:checked')?.value;
            const selected2 = document.querySelector('input[name="supervisor_id2"]:checked')?.value;

            // Reset Disabled State
            sup1Radios.forEach(r => {
                if (r.value !== '') r.disabled = false;
                r.closest('.list-group-item').classList.remove('opacity-50', 'bg-light');
            });
            sup2Radios.forEach(r => {
                if (r.value !== '') r.disabled = false;
                r.closest('.list-group-item').classList.remove('opacity-50', 'bg-light');
            });

            // If Sup1 selected, disable that option in Sup2
            if (selected1 && selected1 !== '') {
                sup2Radios.forEach(r => {
                    if (r.value === selected1) {
                        r.disabled = true;
                        r.checked = false; // Uncheck if previously selected
                        r.closest('.list-group-item').classList.add('opacity-50', 'bg-light');
                    }
                });
            }

            // If Sup2 selected, disable that option in Sup1
            if (selected2 && selected2 !== '') {
                sup1Radios.forEach(r => {
                    if (r.value === selected2) {
                        r.disabled = true;
                        r.checked = false; // Uncheck if previously selected
                        r.closest('.list-group-item').classList.add('opacity-50', 'bg-light');
                    }
                });
            }
        }

        // Add Listeners
        sup1Radios.forEach(r => r.addEventListener('change', updateAvailability));
        sup2Radios.forEach(r => r.addEventListener('change', updateAvailability));

        // Initial Run
        updateAvailability();
    });
</script>
