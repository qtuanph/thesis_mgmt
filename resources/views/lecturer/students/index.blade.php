@extends('layouts.lecturer_layout')

@section('page-title', 'Sinh viên được giám sát - Giảng viên')
@section('nav-students', 'active')

@section('dashboard-content')

    <div class="page-header">
        <h1>
            <i class="bi bi-people me-2 text-brand"></i>Sinh viên được giám sát
        </h1>
        <div class="breadcrumb-text">Danh sách sinh viên do bạn hướng dẫn</div>
    </div>

    @if($allSupervisedProjects->count() > 0)
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title">
                    <i class="bi bi-list me-2"></i>Danh sách sinh viên ({{ $allSupervisedProjects->count() }})
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-clean">
                        <thead class="table-light">
                            <tr>
                                <th width="20%">Sinh viên</th>
                                <th width="25%">Đề tài</th>
                                <th width="15%">Vai trò GVHD</th>
                                <th width="15%">Đợt đồ án</th>
                                <th width="10%">Trạng thái</th>
                                <th width="15%">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allSupervisedProjects as $project)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $project->student->display_name ?? $project->student->username }}</div>
                                        <small class="text-muted">{{ $project->student->username }}</small>
                                        @if($project->student->class)
                                            <br><small class="text-muted">Lớp: {{ $project->student->class }}</small>
                                        @endif
                                        @if($project->student->major)
                                            <br><small class="text-muted">Ngành: {{ $project->student->major }}</small>
                                        @endif
                                        @if($project->student->email)
                                            <br><small class="text-muted">{{ $project->student->email }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ Str::limit($project->title, 40) }}</div>
                                        <small class="text-muted">{{ $project->code }}</small>
                                    </td>
                                    <td>
                                        @if($project->supervisor_id1 === $user->id)
                                            <span class="badge bg-primary">GVHD Chính</span>
                                        @endif
                                        @if($project->supervisor_id2 === $user->id)
                                            <span class="badge bg-info">GVHD Phụ</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">{{ $project->batch->name ?? 'N/A' }}</div>
                                        @if($project->batch)
                                            <small class="text-muted">{{ $project->batch->semester->name ?? '' }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'draft' => 'secondary',
                                                'in_progress' => 'primary',
                                                'submitted' => 'warning',
                                                'graded' => 'success',
                                                'completed' => 'success'
                                            ];
                                            $statusColor = $statusColors[$project->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}">{{ ucfirst($project->status) }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('lecturer.projects.show', $project->id) }}"
                                                class="btn btn-sm btn-secondary-clean" title="Xem chi tiết đồ án">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('lecturer.students.contact', $project->student->id) }}"
                                                class="btn btn-sm btn-secondary-clean" title="Thông tin liên hệ">
                                                <i class="bi bi-telephone"></i>
                                            </a>
                                            <button class="btn btn-sm btn-secondary-clean"
                                                onclick="sendQuickReminder({{ $project->id }}, '{{ $project->student->display_name ?? $project->student->username }}')"
                                                title="Gửi nhắc nhở">
                                                <i class="bi bi-bell"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-people text-muted icon-4rem"></i>
            <h5 class="mt-3 text-muted">Chưa có sinh viên được phân công</h5>
            <p class="text-muted">Bạn chưa được phân công hướng dẫn sinh viên nào hoặc chưa có sinh viên đăng ký với bạn.</p>
            <a href="{{ route('lecturer.dashboard') }}" class="btn btn-secondary-clean mt-3">
                <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
            </a>
        </div>
    @endif

    <!-- Quick Reminder Modal -->
    <div class="modal fade" id="quickReminderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="quickReminderForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-bell me-2"></i>Gửi thông báo nhắc nhở
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gửi đến sinh viên</label>
                            <input type="text" class="form-control" id="reminderStudentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tiêu đề</label>
                            <input type="text" name="title" class="form-control" placeholder="Nhập tiêu đề thông báo"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nội dung</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Nhập nội dung nhắc nhở..."
                                required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-send me-1"></i>Gửi nhắc nhở
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function sendQuickReminder(projectId, studentName) {
            const modal = new bootstrap.Modal(document.getElementById('quickReminderModal'));
            const form = document.getElementById('quickReminderForm');
            const studentNameInput = document.getElementById('reminderStudentName');

            // Set form action and student name
            form.action = `/lecturer/projects/${projectId}/send-reminder`;
            studentNameInput.value = studentName;

            modal.show();
        }

        // Handle reminder form submission
        document.getElementById('quickReminderForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
                .then(response => {
                    if (response.ok) {
                        bootstrap.Modal.getInstance(document.getElementById('quickReminderModal')).hide();

                        // Show success message
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-success alert-dismissible fade show';
                        alert.innerHTML = `
                    <i class="bi bi-check-circle me-2"></i>Đã gửi thông báo nhắc nhở thành công!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                        const container = document.querySelector('.app-dashboard-container') || document.querySelector('.admin-dashboard-container') || document.body;
                        if (container.firstChild) {
                            container.insertBefore(alert, container.firstChild);
                        } else {
                            container.appendChild(alert);
                        }

                        // Reset form
                        this.reset();
                    } else {
                        alert('Có lỗi xảy ra khi gửi thông báo');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Có lỗi xảy ra khi gửi thông báo');
                });
        });
    </script>

@endsection