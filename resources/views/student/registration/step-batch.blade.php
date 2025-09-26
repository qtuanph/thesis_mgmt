<!-- Step Indicator -->
<div class="step-indicator">
    <div class="step active">
        <div class="step-number">1</div>
        <span>Chọn đợt đồ án</span>
    </div>
    <div class="step-divider"></div>
    <div class="step">
        <div class="step-number">2</div>
        <span>Chọn GVHD</span>
    </div>
</div>

<!-- BƯỚC 1: CHỌN ĐỢT ĐỒ ÁN -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-calendar-event me-2"></i>Chọn đợt đồ án
        </h5>
    </div>
    <div class="card-body">
        @if($availableBatches->count() > 0)
            <form action="{{ route('student.register.batch') }}" method="POST" id="batchForm">
                @csrf
                <div class="row">
                    @foreach($availableBatches as $batch)
                        @php
                            $registrationMilestone = $batch->milestones->where('name', 'Chọn đợt làm đồ án')->first();
                            $canRegister = $registrationMilestone && now()->lte($registrationMilestone->end_date);
                            $isCurrentBatch = now()->between($batch->start_date, $batch->end_date);
                        @endphp
                        
                        <div class="col-md-6 mb-4">
                            <div class="card batch-card h-100 {{ $canRegister ? '' : 'opacity-50' }}" 
                                 onclick="{{ $canRegister ? 'selectBatch(' . $batch->id . ')' : '' }}">
                                <div class="card-body">
                                    <div class="d-flex align-items-start mb-3">
                                        <input type="radio" name="batch_id" value="{{ $batch->id }}" 
                                               id="batch_{{ $batch->id }}" 
                                               class="form-check-input me-3 mt-1"
                                               {{ $canRegister ? '' : 'disabled' }}>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1">{{ $batch->name }}</h6>
                                            <p class="text-muted small mb-2">
                                                <i class="bi bi-calendar me-1"></i>
                                                {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                                                {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                                            </p>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-book me-1"></i>{{ $batch->semester->name }}
                                            </p>
                                        </div>
                                        @if($canRegister)
                                            <span class="badge bg-success">Mở đăng ký</span>
                                        @else
                                            <span class="badge bg-danger">Hết hạn</span>
                                        @endif
                                    </div>
                                    
                                    <!-- MILESTONES DETAIL -->
                                    <div class="border-top pt-3">
                                        <small class="fw-semibold text-muted">Các mốc thời gian:</small>
                                        @foreach($batch->milestones as $milestone)
                                            <div class="milestone-item">
                                                <div class="d-flex justify-content-between">
                                                    <span class="small fw-semibold">{{ $milestone->name }}</span>
                                                    <span class="small text-primary">
                                                        {{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m') }} - 
                                                        {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m') }}
                                                    </span>
                                                </div>
                                                <div class="small text-muted">{{ $milestone->description }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-5" id="submitBatchBtn" disabled>
                        <i class="bi bi-arrow-right me-2"></i>Tiếp tục - Chọn GVHD
                    </button>
                </div>
            </form>
        @else
            <div class="text-center py-5">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">Không có đợt nào khả dụng</h5>
                <p class="text-muted">Hiện tại chưa có đợt đồ án nào mở đăng ký.</p>
                <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
                </a>
            </div>
        @endif
    </div>
</div>

<script>
function selectBatch(batchId) {
    // Remove previous selection
    document.querySelectorAll('.batch-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selection to clicked card
    const selectedCard = document.querySelector(`input[value="${batchId}"]`).closest('.batch-card');
    selectedCard.classList.add('selected');
    
    // Check the radio button
    document.getElementById(`batch_${batchId}`).checked = true;
    
    // Enable submit button
    document.getElementById('submitBatchBtn').disabled = false;
}

// Auto-enable button if a batch is already selected
document.addEventListener('DOMContentLoaded', function() {
    const checkedRadio = document.querySelector('input[name="batch_id"]:checked');
    if (checkedRadio) {
        document.getElementById('submitBatchBtn').disabled = false;
        checkedRadio.closest('.batch-card').classList.add('selected');
    }
});
</script>
