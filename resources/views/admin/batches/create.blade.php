<!-- Create Batch Modal -->
<div class="modal fade" id="createBatchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tạo đợt đồ án mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.batches.store') }}" method="POST" id="createBatchForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="create_batch_semester" class="form-label">Học kỳ <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="create_batch_semester" name="semester_id" required>
                                <option value="">-- Chọn học kỳ --</option>
                                @foreach($semesters as $semester)
                                    <option value="{{ $semester->id }}"
                                        data-start="{{ $semester->start_date->format('Y-m-d') }}"
                                        data-end="{{ $semester->end_date->format('Y-m-d') }}">
                                        {{ $semester->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Thời gian học kỳ</label>
                            <div class="form-control bg-light" id="semester_date_range" readonly>
                                <span class="text-muted small">Chọn học kỳ để xem thời gian</span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="create_batch_number" class="form-label">Số đợt <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="create_batch_number" name="batch_number" required>
                                <option value="">-- Chọn số đợt --</option>
                                <option value="1">Đợt 1</option>
                                <option value="2">Đợt 2</option>
                                <option value="3">Đợt 3</option>
                            </select>
                            <small class="text-muted">Mỗi học kỳ có tối đa 3 đợt đồ án</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="create_batch_name" class="form-label">Tên đợt đồ án (tự động tạo)</label>
                            <input type="text" class="form-control bg-light" id="create_batch_name" readonly
                                placeholder="Tên sẽ được tự động tạo khi chọn học kỳ và số đợt">
                        </div>
                    </div>

                    <!-- Duplicate warning -->
                    <div id="createBatchAlert" class="mb-3" style="display:none;"></div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="create_batch_start" class="form-label">Ngày bắt đầu <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="create_batch_start" name="start_date" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="create_batch_end" class="form-label">Ngày kết thúc <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="create_batch_end" name="end_date" required>
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Lưu ý:</strong>
                        <ul class="mb-0 mt-1 small">
                            <li>Mã đợt: [Semester]_B[Số đợt] (ví dụ: HK1_2025_2026_B1)</li>
                            <li>Tên đợt được tạo tự động và không thể chỉnh sửa</li>
                            <li>Hệ thống sẽ tự động tạo 7 mốc thời gian chuẩn</li>
                            <li>Kiểm tra trùng lặp tự động khi chọn học kỳ và số đợt</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary-clean" id="submitCreateBatch">
                        <i class="bi bi-plus-circle me-1"></i>Tạo đợt đồ án
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>