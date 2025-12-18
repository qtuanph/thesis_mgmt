<!-- Create Semester Modal -->
<div class="modal fade" id="createSemesterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tạo học kỳ mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.semesters.store') }}" method="POST" id="createSemesterForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="create_semester" class="form-label">Học kỳ <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="create_semester" name="semester" required>
                                <option value="">Chọn học kỳ</option>
                                <option value="HK1">Học kỳ 1</option>
                                <option value="HK2">Học kỳ 2</option>
                                <option value="HK3">Học kỳ 3 (Hè)</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="create_academic_year" class="form-label">Năm học <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="create_academic_year" name="academic_year"
                                placeholder="2025-2026" pattern="[0-9]{4}-[0-9]{4}" required>
                            <small class="text-muted">Định dạng: yyyy-yyyy (ví dụ: 2025-2026)</small>
                        </div>
                    </div>

                    <!-- Duplicate warning alert -->
                    <div id="duplicateWarning" class="mb-3" style="display:none;"></div>

                    <div class="mb-3">
                        <label class="form-label">Tên học kỳ (tự động tạo)</label>
                        <input type="text" class="form-control bg-light" id="create_semester_name" readonly
                            placeholder="Tên học kỳ sẽ được tạo tự động">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="create_start_date" class="form-label">Ngày bắt đầu <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="create_start_date" name="start_date" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="create_end_date" class="form-label">Ngày kết thúc <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="create_end_date" name="end_date" required>
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Lưu ý:</strong>
                        <ul class="mb-0 mt-1 small">
                            <li>Mã học kỳ: [HK]_[Năm học] (ví dụ: HK1_2025_2026)</li>
                            <li>Tên học kỳ được tạo tự động và không thể chỉnh sửa</li>
                            <li>Năm học phải đúng định dạng yyyy-yyyy (năm sau = năm trước + 1)</li>
                            <li>Hệ thống sẽ kiểm tra và báo lỗi nếu học kỳ đã tồn tại</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary-clean" id="submitCreateSemester">
                        <i class="bi bi-floppy me-1"></i>Tạo học kỳ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>