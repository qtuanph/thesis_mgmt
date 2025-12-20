{{-- Modal Yêu cầu thay đổi GVHD --}}
<div class="modal fade" id="changeRequestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-person-fill-gear me-2"></i>Yêu cầu thay đổi GVHD</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('student.change-requests.store') }}" id="changeRequestForm">
                @csrf
                <div class="modal-body">
                    @if($user->projects && $user->projects->supervisor1)
                        {{-- Request Type Selection --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Loại yêu cầu <span class="text-danger">*</span></label>
                            <div class="list-group">
                                <label class="list-group-item d-flex align-items-start gap-2">
                                    <input class="form-check-input mt-1" type="radio" name="request_type" value="change_supervisor1" required>
                                    <div class="small">
                                        <div class="fw-semibold">Đổi GVHD chính</div>
                                        <div class="text-muted">Hiện tại: {{ $user->projects->supervisor1->display_name }}</div>
                                    </div>
                                </label>
                                @if($user->projects->supervisor2)
                                    <label class="list-group-item d-flex align-items-start gap-2">
                                        <input class="form-check-input mt-1" type="radio" name="request_type" value="change_supervisor2" required>
                                        <div class="small">
                                            <div class="fw-semibold">Đổi GVHD phụ</div>
                                            <div class="text-muted">Hiện tại: {{ $user->projects->supervisor2->display_name }}</div>
                                        </div>
                                    </label>
                                    <label class="list-group-item d-flex align-items-start gap-2">
                                        <input class="form-check-input mt-1" type="radio" name="request_type" value="remove_supervisor2" required>
                                        <div class="small">
                                            <div class="fw-semibold">Xóa GVHD phụ</div>
                                            <div class="text-danger">Sẽ xóa: {{ $user->projects->supervisor2->display_name }}</div>
                                        </div>
                                    </label>
                                @else
                                    <label class="list-group-item d-flex align-items-start gap-2">
                                        <input class="form-check-input mt-1" type="radio" name="request_type" value="add_supervisor2" required>
                                        <div class="small">
                                            <div class="fw-semibold">Thêm GVHD phụ</div>
                                            <div class="text-success">Hiện chưa có GVHD phụ</div>
                                        </div>
                                    </label>
                                @endif
                            </div>
                        </div>

                        {{-- Supervisor Selection --}}
                        <div class="mb-3" id="supervisorField">
                            <label for="requested_supervisor_id" class="form-label fw-bold">
                                Giảng viên mong muốn <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="requested_supervisor_id" name="requested_supervisor_id" required>
                                <option value="">-- Chọn giảng viên --</option>
                                @if(isset($lecturers))
                                    @foreach($lecturers as $lecturer)
                                        <option value="{{ $lecturer->id }}">{{ $lecturer->display_name ?? $lecturer->username }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        {{-- Reason --}}
                        <div class="mb-3">
                            <label for="reason" class="form-label fw-bold">Lý do <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="reason" name="reason" rows="4" required minlength="20" maxlength="1000" placeholder="Nhập lý do chi tiết (tối thiểu 20 ký tự)"></textarea>
                            <div class="text-end"><small id="charCount" class="text-muted">0 / 1000</small></div>
                        </div>

                        <div class="alert alert-warning small mb-0">
                            <i class="bi bi-info-circle me-1"></i>Yêu cầu sẽ được gửi đến admin để xem xét (1-2 ngày làm việc)
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>Bạn chưa được phân công GVHD
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    @if($user->projects && $user->projects->supervisor1)
                        <button type="submit" class="btn btn-primary">Gửi yêu cầu</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('changeRequestModal');
    if (!modal) return;

    const requestTypeInputs = modal.querySelectorAll('input[name="request_type"]');
    const supervisorField = modal.querySelector('#supervisorField');
    const supervisorSelect = modal.querySelector('#requested_supervisor_id');
    const reasonInput = modal.querySelector('#reason');
    const charCount = modal.querySelector('#charCount');

    // Handle request type change
    requestTypeInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.value === 'remove_supervisor2') {
                supervisorField.style.display = 'none';
                supervisorSelect.removeAttribute('required');
            } else {
                supervisorField.style.display = 'block';
                supervisorSelect.setAttribute('required', 'required');
            }
        });
    });

    // Character counter
    if (reasonInput && charCount) {
        reasonInput.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = `${count} / 1000`;
            charCount.style.color = count < 20 ? '#dc3545' : (count > 900 ? '#ffc107' : '#6c757d');
        });
    }

    // Reset form when modal closes
    modal.addEventListener('hidden.bs.modal', function() {
        modal.querySelector('form').reset();
        if (supervisorField) supervisorField.style.display = 'block';
        if (supervisorSelect) supervisorSelect.setAttribute('required', 'required');
        if (charCount) charCount.textContent = '0 / 1000';
    });
});
</script>
