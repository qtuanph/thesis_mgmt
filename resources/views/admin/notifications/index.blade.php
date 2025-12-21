@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Thông báo - Admin')
@section('nav-notifications', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-0">Quản lý thông báo</h1>
                <div class="breadcrumb-text">Quản trị / Thông báo</div>
            </div>
            <button type="button" class="btn btn-primary-clean" data-bs-toggle="modal" data-bs-target="#bulkSendModal">
                <i class="bi bi-plus-circle me-1"></i>Tạo thông báo mới
            </button>
        </div>
        <div class="mt-3 text-muted fs-0875">Quản lý tất cả thông báo trong hệ thống và gửi thông báo mới</div>

    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center h-100">
                <div class="text-primary mb-1"><i class="bi bi-bell icon-4rem"></i></div>
                <div class="h4 mb-0">{{ number_format($stats['total']) }}</div>
                <div class="text-muted fs-0875">Tổng thông báo</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center h-100">
                <div class="text-warning mb-1"><i class="bi bi-bell-slash icon-4rem"></i></div>
                <div class="h4 mb-0">{{ number_format($stats['unread']) }}</div>
                <div class="text-muted fs-0875">Chưa đọc</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center h-100">
                <div class="text-success mb-1"><i class="bi bi-check-circle icon-4rem"></i></div>
                <div class="h4 mb-0">{{ number_format($stats['read']) }}</div>
                <div class="text-muted fs-0875">Đã đọc</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center h-100">
                <div class="text-info mb-1"><i class="bi bi-calendar-day icon-4rem"></i></div>
                <div class="h4 mb-0">{{ number_format($stats['today']) }}</div>
                <div class="text-muted fs-0875">Hôm nay</div>
            </div>
        </div>
    </div>

    <!-- Filter and Actions -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-funnel me-2"></i>Bộ lọc và Thao tác</div>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Chưa đọc</option>
                        <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Đã đọc</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả loại</option>
                        @foreach($notificationTypes as $value => $label)
                            <option value="{{ $value }}" {{ request('type') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="user_role" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả vai trò</option>
                        @foreach($userRoles as $value => $label)
                            <option value="{{ $value }}" {{ request('user_role') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm..."
                            value="{{ request('search') }}">
                        <button class="btn btn-secondary-clean" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Action Buttons -->
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-primary-clean" data-bs-toggle="modal" data-bs-target="#bulkSendModal">
                    <i class="bi bi-plus-circle me-1"></i>Tạo thông báo mới
                </button>
                <button type="button" class="btn btn-secondary-clean" onclick="bulkAction('mark_read')" id="markReadBtn"
                    disabled>
                    <i class="bi bi-check-all me-1"></i>Đánh dấu đã đọc
                </button>
                <button type="button" class="btn btn-danger-clean" onclick="bulkAction('delete')" id="deleteBtn" disabled>
                    <i class="bi bi-trash me-1"></i>Xóa được chọn
                </button>
            </div>
        </div>
    </div>

    <!-- Notifications Table -->
    <div class="card-clean">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-list-ul me-2"></i>Danh sách thông báo ({{ $notifications->total() }})
            </div>
        </div>
        <div class="card-body p-0">
            @if($notifications->count() > 0)
                <div class="table-responsive table-clean">
                    <table class="table table-hover mb-0 table-clean">
                        <thead class="table-light">
                            <tr>
                                <th width="3%">
                                    <input type="checkbox" class="form-check-input" id="selectAll">
                                </th>
                                <th width="5%">Trạng thái</th>
                                <th width="20%">Tiêu đề</th>
                                <th width="25%">Nội dung</th>
                                <th width="12%">Người nhận</th>
                                <th width="10%">Loại</th>
                                <th width="15%">Thời gian</th>
                                <th width="10%">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notifications as $notification)
                                <tr class="{{ !$notification->is_read ? 'table-warning' : '' }}">
                                    <td>
                                        <input type="checkbox" class="form-check-input notification-checkbox"
                                            value="{{ $notification->id }}">
                                    </td>
                                    <td class="text-center">
                                        @if($notification->is_read)
                                            <i class="bi bi-check-circle-fill text-success" title="Đã đọc"></i>
                                        @else
                                            <i class="bi bi-circle text-warning" title="Chưa đọc"></i>
                                        @endif
                                    </td>
                                    <td>
                                        <strong class="{{ !$notification->is_read ? 'text-primary' : '' }}">
                                            {{ Str::limit($notification->title, 40) }}
                                        </strong>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ Str::limit($notification->message, 60) }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <strong>{{ $notification->user->display_name ?? $notification->user->username }}</strong>
                                            <br>
                                            <span
                                                class="badge bg-{{ $notification->user->roles->first()->name === 'student' ? 'info' : ($notification->user->roles->first()->name === 'lecturer' ? 'success' : 'danger') }}">
                                                {{ ucfirst($notification->user->roles->first()->name) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $notification->type === 'success' ? 'success' : ($notification->type === 'error' || $notification->type === 'danger' ? 'danger' : ($notification->type === 'warning' ? 'warning' : 'info')) }}">
                                            {{ $notificationTypes[$notification->type] ?? ucfirst($notification->type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $notification->created_at->format('d/m/Y H:i') }}
                                            <br>
                                            <em>{{ $notification->created_at->diffForHumans() }}</em>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.notifications.show', $notification->id) }}"
                                                class="btn btn-sm btn-secondary-clean">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.notifications.edit', $notification->id) }}"
                                                class="btn btn-sm btn-secondary-clean">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST"
                                                action="{{ route('admin.notifications.destroy', $notification->id) }}"
                                                class="d-inline" onsubmit="return confirm('Chắc chắn xóa thông báo này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger-clean">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-body-tertiary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Hiển thị {{ $notifications->firstItem() }} - {{ $notifications->lastItem() }}
                            trong tổng số {{ $notifications->total() }} thông báo
                        </div>
                        <div>
                            {{ $notifications->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-bell-slash text-muted icon-4rem"></i>
                    <h5 class="mt-3 text-muted">Không có thông báo nào</h5>
                    <p class="text-muted">Hãy tạo thông báo mới để bắt đầu</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Bulk Send Modal -->
    <div class="modal fade" id="bulkSendModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content modal-accent">
                <form method="POST" action="{{ route('admin.notifications.bulk-send') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-send me-2"></i>Gửi thông báo hàng loạt
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tiêu đề <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required
                                placeholder="Nhập tiêu đề thông báo...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nội dung <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="4" required
                                placeholder="Nhập nội dung chi tiết..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Loại thông báo <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                @foreach($notificationTypes as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3"><i class="bi bi-people me-2"></i>Đối tượng nhận thông báo</h6>
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">1. Gửi cá nhân (Tùy
                                chọn)</label>
                            <input type="text" name="specific_username" class="form-control"
                                placeholder="Nhập Username chính xác (VD: 20211234)...">
                            <div class="form-text">Để trống nếu muốn gửi cho cả nhóm.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">2. Gửi theo nhóm (Chọn
                                nhiều)</label>
                            <div class="card p-3 bg-light border-0">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="send_to_students" value="1"
                                        id="sendStudents">
                                    <label class="form-check-label" for="sendStudents">Tất cả sinh viên</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="send_to_lecturers" value="1"
                                        id="sendLecturers">
                                    <label class="form-check-label" for="sendLecturers">Tất cả giảng viên</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="send_to_admins" value="1"
                                        id="sendAdmins">
                                    <label class="form-check-label" for="sendAdmins">Tất cả quản trị viên</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-soft">
                        <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-send me-1"></i>Gửi thông báo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Checkbox selection handling
        document.getElementById('selectAll').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.notification-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateActionButtons();
        });

        document.querySelectorAll('.notification-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateActionButtons);
        });

        function updateActionButtons() {
            const checkedBoxes = document.querySelectorAll('.notification-checkbox:checked');
            const hasSelection = checkedBoxes.length > 0;

            document.getElementById('markReadBtn').disabled = !hasSelection;
            document.getElementById('deleteBtn').disabled = !hasSelection;
        }

        // Bulk actions
        function bulkAction(action) {
            const checkedBoxes = document.querySelectorAll('.notification-checkbox:checked');
            if (checkedBoxes.length === 0) {
                alert('Vui lòng chọn ít nhất một thông báo!');
                return;
            }

            const ids = Array.from(checkedBoxes).map(cb => cb.value);

            if (action === 'delete' && !confirm(`Chắc chắn xóa ${ids.length} thông báo được chọn?`)) {
                return;
            }

            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.notifications.bulk-action") }}';

            // CSRF token
            const csrfField = document.createElement('input');
            csrfField.type = 'hidden';
            csrfField.name = '_token';
            csrfField.value = '{{ csrf_token() }}';
            form.appendChild(csrfField);

            // Action field
            const actionField = document.createElement('input');
            actionField.type = 'hidden';
            actionField.name = 'action';
            actionField.value = action;
            form.appendChild(actionField);

            // IDs
            ids.forEach(id => {
                const idField = document.createElement('input');
                idField.type = 'hidden';
                idField.name = 'notification_ids[]';
                idField.value = id;
                form.appendChild(idField);
            });

            document.body.appendChild(form);
            form.submit();
        }
    </script>

@endsection