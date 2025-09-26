<!-- Step Indicator -->
<div class="step-indicator">
    <div class="step completed">
        <div class="step-number">
            <i class="bi bi-check"></i>
        </div>
        <span>Đã chọn đợt</span>
    </div>
    <div class="step-divider completed"></div>
    <div class="step active">
        <div class="step-number">2</div>
        <span>Chọn GVHD</span>
    </div>
</div>

<!-- THÔNG TIN ĐỢT ĐÃ CHỌN -->
<div class="alert alert-info mb-4">
    <h6 class="alert-heading">
        <i class="bi bi-check-circle me-2"></i>Đã đăng ký đợt thành công!
    </h6>
    <p class="mb-2">
        <strong>Đợt đồ án:</strong> {{ $studentBatch->batch->name }}
    </p>
    <p class="mb-2">
        <strong>Thời gian:</strong> 
        {{ \Carbon\Carbon::parse($studentBatch->batch->start_date)->format('d/m/Y') }} - 
        {{ \Carbon\Carbon::parse($studentBatch->batch->end_date)->format('d/m/Y') }}
    </p>
    <p class="mb-0">
        <strong>Học kỳ:</strong> {{ $studentBatch->batch->semester->name }}
    </p>
</div>

<!-- CHỌN GVHD -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-person-workspace me-2"></i>Chọn giảng viên hướng dẫn
        </h5>
    </div>
    <div class="card-body">
        <div class="alert alert-warning">
            <i class="bi bi-lightbulb me-2"></i>
            <strong>Hướng dẫn:</strong> Bạn có thể chọn 1-2 giảng viên hướng dẫn. GVHD 1 là bắt buộc, GVHD 2 là tùy chọn.
        </div>
        
        <form action="{{ route('student.register.supervisor') }}" method="POST" id="supervisorForm">
            @csrf
            
            <!-- GVHD 1 (Bắt buộc) -->
            <div class="mb-4">
                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-person-badge me-2 text-primary"></i>Giảng viên hướng dẫn chính (GVHD 1) 
                    <span class="text-danger">*</span>
                </h6>
                <div class="row" id="supervisor1Container">
                    @foreach($lecturers as $lecturer)
                        <div class="col-md-6 mb-3">
                            <div class="card supervisor-card" onclick="selectSupervisor(1, {{ $lecturer->id }})">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <input type="radio" name="supervisor_id1" value="{{ $lecturer->id }}" 
                                               id="supervisor1_{{ $lecturer->id }}" 
                                               class="form-check-input me-3">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $lecturer->display_name ?? $lecturer->username }}</h6>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-envelope me-1"></i>{{ $lecturer->email }}
                                            </p>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-building me-1"></i>{{ $lecturer->department ?? 'Khoa CNTT' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- GVHD 2 (Tùy chọn) -->
            <div class="mb-4">
                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-person-plus me-2 text-success"></i>Giảng viên hướng dẫn phụ (GVHD 2) 
                    <span class="text-muted">(Tùy chọn)</span>
                </h6>
                <div class="row" id="supervisor2Container">
                    <div class="col-md-6 mb-3">
                        <div class="card supervisor-card" onclick="selectSupervisor(2, null)">
                            <div class="card-body text-center">
                                <input type="radio" name="supervisor_id2" value="" 
                                       id="supervisor2_none" 
                                       class="form-check-input me-2" checked>
                                <span class="text-muted">Không chọn GVHD 2</span>
                            </div>
                        </div>
                    </div>
                    @foreach($lecturers as $lecturer)
                        <div class="col-md-6 mb-3">
                            <div class="card supervisor-card" onclick="selectSupervisor(2, {{ $lecturer->id }})">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <input type="radio" name="supervisor_id2" value="{{ $lecturer->id }}" 
                                               id="supervisor2_{{ $lecturer->id }}" 
                                               class="form-check-input me-3">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $lecturer->display_name ?? $lecturer->username }}</h6>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-envelope me-1"></i>{{ $lecturer->email }}
                                            </p>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-building me-1"></i>{{ $lecturer->department ?? 'Khoa CNTT' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="text-center">
                <a href="{{ route('student.dashboard') }}" class="btn btn-secondary me-3">
                    <i class="bi bi-arrow-left me-1"></i>Để sau
                </a>
                <button type="submit" class="btn btn-success btn-lg px-5" id="submitSupervisorBtn" disabled>
                    <i class="bi bi-arrow-right me-2"></i>Tiếp tục - Đăng ký đề tài
                </button>
                <div class="mt-3">
                    <small class="text-muted">
                        Sau khi chọn GVHD, bạn sẽ đăng ký thông tin đề tài đồ án
                    </small>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function selectSupervisor(type, supervisorId) {
    // Remove previous selection for this type
    document.querySelectorAll(`#supervisor${type}Container .supervisor-card`).forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selection to clicked card
    const radioId = supervisorId ? `supervisor${type}_${supervisorId}` : `supervisor${type}_none`;
    const selectedCard = document.getElementById(radioId).closest('.supervisor-card');
    selectedCard.classList.add('selected');
    
    // Check the radio button
    document.getElementById(radioId).checked = true;
    
    // Enable submit button if supervisor1 is selected
    const supervisor1Selected = document.querySelector('input[name="supervisor_id1"]:checked');
    document.getElementById('submitSupervisorBtn').disabled = !supervisor1Selected;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Mark default selection
    const noneOption = document.getElementById('supervisor2_none');
    if (noneOption) {
        noneOption.closest('.supervisor-card').classList.add('selected');
    }
    
    // Check if supervisor1 is already selected
    const supervisor1Selected = document.querySelector('input[name="supervisor_id1"]:checked');
    if (supervisor1Selected) {
        document.getElementById('submitSupervisorBtn').disabled = false;
        supervisor1Selected.closest('.supervisor-card').classList.add('selected');
    }
});
</script>
