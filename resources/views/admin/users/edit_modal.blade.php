<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Chỉnh sửa người dùng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="edit_user_id" name="user_id">
                    <input type="hidden" id="edit_user_role" name="user_role">

                    <!-- Basic Information -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="edit_username" class="form-label" id="edit_username_label">Tên đăng nhập <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_username" name="username" required
                                pattern="[a-zA-Z0-9_]+" minlength="3" maxlength="50">
                            <small class="text-muted">Chỉ chứa chữ cái, số và dấu gạch dưới</small>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="edit_display_name" class="form-label">Tên hiển thị</label>
                            <input type="text" class="form-control" id="edit_display_name" name="display_name">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_phone" class="form-label">Số điện thoại</label>
                            <input type="tel" class="form-control" id="edit_phone" name="phone">
                        </div>
                    </div>

                    <!-- Student-specific fields -->
                    <div id="studentFields" class="row g-3 mb-3" style="display:none;">
                        <div class="col-md-6">
                            <label for="edit_major" class="form-label">Ngành</label>
                            <select class="form-select" id="edit_major" name="major">
                                <option value="">-- Chọn ngành --</option>
                                @foreach(\App\Constants\Major::getNames() as $majorName)
                                    <option value="{{ $majorName }}">{{ $majorName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_class" class="form-label">Lớp</label>
                            <input type="text" class="form-control" id="edit_class" name="class"
                                placeholder="VD: DHKTPM16A">
                        </div>
                    </div>

                    <!-- Lecturer-specific fields -->
                    <div id="lecturerFields" class="row g-3 mb-3" style="display:none;">
                        <div class="col-md-6">
                            <label for="edit_lecturer_major" class="form-label">Lĩnh vực nghiên cứu</label>
                            <input type="text" class="form-control" id="edit_lecturer_major" name="major"
                                placeholder="VD: Trí tuệ nhân tạo">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_lecturer_class" class="form-label">Bộ môn</label>
                            <input type="text" class="form-control" id="edit_lecturer_class" name="class"
                                placeholder="VD: Công nghệ phần mềm">
                        </div>
                    </div>

                    <!-- Hidden role field -->
                    <input type="hidden" id="edit_role" name="role">

                    <!-- Password Change (Optional) -->
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Để trống mật khẩu nếu không muốn thay đổi
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="edit_password" class="form-label">Mật khẩu mới</label>
                            <input type="password" class="form-control" id="edit_password" name="password"
                                minlength="6">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                            <input type="password" class="form-control" id="edit_password_confirmation"
                                name="password_confirmation">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="edit_active" name="active" value="1">
                            <label class="form-check-label" for="edit_active">Tài khoản hoạt động</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary-clean">
                        <i class="bi bi-check-circle me-1"></i>Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(userId, username, email, displayName, phone, major, classValue, active, role) {
        // Set form action
        document.getElementById('editUserForm').action = `/admin/users/${userId}`;

        // Set hidden fields
        document.getElementById('edit_user_id').value = userId;
        document.getElementById('edit_user_role').value = role;
        document.getElementById('edit_role').value = role; // For controller validation

        // Set basic fields
        document.getElementById('edit_username').value = username || '';
        document.getElementById('edit_email').value = email || '';
        document.getElementById('edit_display_name').value = displayName || '';
        document.getElementById('edit_phone').value = phone || '';
        document.getElementById('edit_active').checked = active == 1;

        // Clear password fields
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_password_confirmation').value = '';

        // Update username label based on role
        const usernameLabel = document.getElementById('edit_username_label');
        if (role === 'student') {
            usernameLabel.innerHTML = 'Mã sinh viên <span class="text-danger">*</span>';
        } else if (role === 'lecturer') {
            usernameLabel.innerHTML = 'Mã giảng viên <span class="text-danger">*</span>';
        } else {
            usernameLabel.innerHTML = 'Tên đăng nhập <span class="text-danger">*</span>';
        }

        // Get field containers
        const studentFields = document.getElementById('studentFields');
        const lecturerFields = document.getElementById('lecturerFields');

        // Get all inputs in each container
        const studentInputs = studentFields.querySelectorAll('input, select');
        const lecturerInputs = lecturerFields.querySelectorAll('input, select');

        if (role === 'student') {
            // Show student fields, hide lecturer fields
            studentFields.style.display = 'block';
            lecturerFields.style.display = 'none';

            // Enable student inputs, disable lecturer inputs
            studentInputs.forEach(input => input.disabled = false);
            lecturerInputs.forEach(input => input.disabled = true);

            // Set student values
            document.getElementById('edit_major').value = major || '';
            document.getElementById('edit_class').value = classValue || '';
        } else if (role === 'lecturer') {
            // Show lecturer fields, hide student fields
            studentFields.style.display = 'none';
            lecturerFields.style.display = 'block';

            // Disable student inputs, enable lecturer inputs
            studentInputs.forEach(input => input.disabled = true);
            lecturerInputs.forEach(input => input.disabled = false);

            // Set lecturer values
            document.getElementById('edit_lecturer_major').value = major || '';
            document.getElementById('edit_lecturer_class').value = classValue || '';
        } else {
            // Admin - hide both
            studentFields.style.display = 'none';
            lecturerFields.style.display = 'none';

            // Disable all role-specific inputs
            studentInputs.forEach(input => input.disabled = true);
            lecturerInputs.forEach(input => input.disabled = true);
        }
    }

    // Handle form submission - reload page on success
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('editUserForm');
        if (editForm) {
            editForm.addEventListener('submit', function (e) {
                // Let the form submit normally, Laravel will handle redirect
                // The page will reload automatically after redirect
            });
        }
    });
</script>