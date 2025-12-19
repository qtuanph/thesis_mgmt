{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\lecturer\dashboard.blade.php --}}
@extends('layouts.lecturer_layout')

@section('page-title', 'Dashboard - Giảng viên')
@section('nav-dashboard', 'active')

@section('dashboard-content')

    <!-- Page Header (minimal) -->
    <div class="page-header">
        <h1>
            <i class="bi bi-mortarboard me-2 text-brand"></i>Dashboard giảng viên
        </h1>
        <div class="breadcrumb-text">Quản lý và giám sát đồ án sinh viên được phân công</div>
    </div>

    <!-- Statistics Overview -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-3 mb-4">
        <div class="col">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <div class="icon-2rem text-brand mb-2"><i class="bi bi-diagram-3"></i></div>
                    <h5 class="fw-semibold mb-1">{{ $stats['supervised_projects'] }}</h5>
                    <small class="text-muted">Đồ án giám sát</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <div class="icon-2rem text-success mb-2"><i class="bi bi-check-circle"></i></div>
                    <h5 class="fw-semibold mb-1">{{ $stats['completed_projects'] }}</h5>
                    <small class="text-muted">Đồ án hoàn thành</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <div class="icon-2rem text-danger mb-2"><i class="bi bi-pencil-square"></i></div>
                    <h5 class="fw-semibold mb-1">{{ $stats['draft_projects'] }}</h5>
                    <small class="text-muted">Chưa đặt tên</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <div class="icon-2rem text-warning mb-2"><i class="bi bi-clock"></i></div>
                    <h5 class="fw-semibold mb-1">{{ $stats['pending_submissions'] }}</h5>
                    <small class="text-muted">Bài nộp chờ xử lý</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <div class="icon-2rem text-info mb-2"><i class="bi bi-bell"></i></div>
                    <h5 class="fw-semibold mb-1">{{ $stats['unread_notifications'] }}</h5>
                    <small class="text-muted">Thông báo mới</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Supervised Projects Card - FIX NULL ERROR -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-people me-2"></i>Sinh viên được giám sát</div>
                </div>
                <div class="card-body">
                    @if(isset($allSupervisedProjects) && $allSupervisedProjects->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-clean">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sinh viên</th>
                                        <th>Đề tài</th>
                                        <th>Loại GVHD</th>
                                        <th>Học kỳ</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($allSupervisedProjects as $project)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">
                                                    {{ $project->student->display_name ?? $project->student->username }}</div>
                                                <small class="text-muted">{{ $project->student->username }}</small>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ Str::limit($project->title, 40) }}</div>
                                                <small class="text-muted">{{ $project->code }}</small>
                                            </td>
                                            <td>
                                                @if($project->supervisor_id1 == $user->id)
                                                    <span class="badge bg-primary">GVHD Chính</span>
                                                @endif
                                                @if($project->supervisor_id2 == $user->id)
                                                    <span class="badge bg-success">GVHD Phụ</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small>{{ $project->batch->semester->name ?? 'N/A' }}</small>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $project->status === 'in_progress' ? 'primary' : 'secondary' }}">
                                                    {{ ucfirst($project->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a class="btn btn-secondary-clean"
                                                        href="{{ route('lecturer.projects.show', $project->id) }}"
                                                        title="Xem chi tiết">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a class="btn btn-secondary-clean"
                                                        href="{{ route('lecturer.projects.show', $project->id) }}"
                                                        title="Chi tiết/tiến độ">
                                                        <i class="bi bi-graph-up"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-people text-muted icon-3rem"></i>
                            <h6 class="mt-3 text-muted">Chưa có sinh viên được phân công</h6>
                            <p class="text-muted small">Bạn chưa được phân công giám sát sinh viên nào</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-lightning me-2"></i>Thao tác nhanh</div>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('lecturer.students') }}" class="btn btn-primary-clean">
                            <i class="bi bi-people me-2"></i>Quản lý sinh viên
                        </a>
                        <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-primary-clean">
                            <i class="bi bi-bell me-2"></i>Thông báo ({{ $stats['unread_notifications'] }})
                        </a>
                        <a href="{{ route('lecturer.profile') }}" class="btn btn-secondary-clean">
                            <i class="bi bi-person me-2"></i>Chỉnh sửa profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Notifications -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-bell me-2"></i>Thông báo gần đây</div>
                </div>
                <div class="card-body">
                    @if($user->notifications->count() > 0)
                        @foreach($user->notifications->take(3) as $notification)
                            <div class="d-flex align-items-start mb-3">
                                <div
                                    class="bg-brand-soft rounded-circle d-flex align-items-center justify-content-center me-3 avatar-40">
                                    <i class="bi bi-info text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-1 small">{{ $notification->message }}</p>
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                        <div class="text-center">
                            <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-sm btn-secondary-clean">
                                Xem tất cả
                            </a>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-bell-slash text-muted"></i>
                            <p class="text-muted small mb-0 mt-2">Không có thông báo mới</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Removed duplicate stats and duplicate students table to avoid repeated content --}}

    <!-- Quick Message Modal -->
    <div class="modal fade" id="quickMessageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="quickMessageForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-chat-text me-2"></i>Gửi thông báo nhanh
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Gửi đến sinh viên</label>
                            <input type="text" class="form-control" id="studentName" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tiêu đề</label>
                            <input type="text" name="title" class="form-control" placeholder="Nhập tiêu đề thông báo"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nội dung</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Nhập nội dung thông báo..."
                                required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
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
        function sendQuickMessage(studentId, studentName) {
            const modal = new bootstrap.Modal(document.getElementById('quickMessageModal'));
            const form = document.getElementById('quickMessageForm');
            const studentNameInput = document.getElementById('studentName');

            // Set form action and student name
            form.action = `/lecturer/students/${studentId}/send-message`;
            studentNameInput.value = studentName;

            modal.show();
        }

        // Handle form submission
        document.getElementById('quickMessageForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('quickMessageModal')).hide();

                        // Show success message
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-success alert-dismissible fade show';
                        alert.innerHTML = `
                    <i class="bi bi-check-circle me-2"></i>${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                        const container = document.querySelector('.app-dashboard-container') || document.body;
                        if (container.firstChild) {
                            container.insertBefore(alert, container.firstChild);
                        } else {
                            container.appendChild(alert);
                        }

                        // Reset form
                        this.reset();
                    } else {
                        alert('Lỗi gửi thông báo: ' + (data.message || 'Có lỗi xảy ra'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Có lỗi xảy ra khi gửi thông báo');
                });
        });
    </script>

@endsection

@section('dashboard-scripts')
    document.addEventListener('DOMContentLoaded', function() {
        // Optional: simple fade-in for stat cards (no custom classes needed)
    });
@endsection