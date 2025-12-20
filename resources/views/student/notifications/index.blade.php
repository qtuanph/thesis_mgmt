@extends('layouts.student_layout')

@section('page-title', 'Thông báo')
@section('nav-notifications', 'active')

@section('dashboard-content')

    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between">
        <div>
            <h2 class="mb-1 fw-bold fs-3">Thông báo</h2>
            <div class="text-muted small">
                Bạn có <span class="fw-bold text-primary">{{ $stats['unread'] ?? 0 }}</span> thông báo chưa đọc.
            </div>
        </div>
        @if($stats['unread'] > 0)
            <form method="POST" action="{{ route('student.notifications.mark-all-read') }}">
                @csrf
                <button type="submit" class="btn btn-outline-primary btn-sm bg-white">
                    <i class="bi bi-check-all me-1"></i> Đánh dấu tất cả đã đọc
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Content -->
    <div class="card-clean">
        <!-- Filter Toolbar -->
        <div class="card-header-clean py-3">
            <form method="GET" action="{{ route('student.notifications.index') }}" class="row g-3 align-items-center">
                <div class="col-md-auto">
                    <div class="btn-group" role="group">
                        <a href="{{ route('student.notifications.index') }}"
                            class="btn {{ !request('status') && !request('type') ? 'btn-primary-clean' : 'btn-secondary-clean' }}">
                            Tất cả
                        </a>
                        <a href="{{ route('student.notifications.index', array_merge(request()->all(), ['status' => 'unread'])) }}"
                            class="btn {{ request('status') == 'unread' ? 'btn-primary-clean' : 'btn-secondary-clean' }}">
                            Chưa đọc
                        </a>
                    </div>
                </div>

                <div class="col-md-auto">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()"
                        style="min-width: 150px;">
                        <option value="">-- Tất cả loại --</option>
                        <option value="success" {{ request('type') == 'success' ? 'selected' : '' }}>Thành công
                        </option>
                        <option value="warning" {{ request('type') == 'warning' ? 'selected' : '' }}>Cảnh báo</option>
                        <option value="error" {{ request('type') == 'error' ? 'selected' : '' }}>Lỗi</option>
                        <option value="info" {{ request('type') == 'info' ? 'selected' : '' }}>Thông tin</option>
                    </select>
                </div>

                <div class="col">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                            placeholder="Tìm kiếm thông báo..." value="{{ request('search') }}">
                    </div>
                </div>

                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
            </form>
        </div>

        <!-- List -->
        <div class="list-group list-group-flush">
            @forelse($notifications as $notification)
                @php
                    $bgClass = !$notification->is_read ? 'bg-indigo-50' : ''; // Light indigo for unread if available, otherwise bg-light handled by css
                    // Fallback to project standard if bg-indigo-50 is not defined (using inline style for subtle effect if needed, but let's stick to simple classes)
                    $bgClass = !$notification->is_read ? 'bg-light' : '';

                    $iconColor = match ($notification->type) {
                        'success' => 'text-success',
                        'error' => 'text-danger',
                        'warning' => 'text-warning',
                        'danger' => 'text-danger',
                        default => 'text-primary'
                    };
                    $iconClass = match ($notification->type) {
                        'success' => 'bi-check-circle-fill',
                        'error' => 'bi-x-circle-fill',
                        'warning' => 'bi-exclamation-triangle-fill',
                        'danger' => 'bi-x-octagon-fill',
                        default => 'bi-info-circle-fill'
                    };
                @endphp

                <div class="list-group-item list-group-item-action p-3 {{ $bgClass }}">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="fs-4 {{ $iconColor }}">
                                <i class="bi {{ $iconClass }}"></i>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold {{ !$notification->is_read ? 'text-dark' : 'text-muted' }}">
                                    {{ $notification->title }}
                                </h6>
                                <small
                                    class="text-muted text-nowrap ms-2">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1 text-muted small"
                                style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $notification->message }}
                            </p>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex gap-1">
                                <a href="{{ route('student.notifications.show', $notification->id) }}"
                                    class="btn btn-sm btn-light text-secondary rounded-circle" title="Xem chi tiết"
                                    style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('student.notifications.destroy', $notification->id) }}"
                                    onsubmit="return confirm('Xóa thông báo này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle" title="Xóa"
                                        style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <div class="mb-3">
                        <span class="bg-light rounded-circle p-4 d-inline-block">
                            <i class="bi bi-bell-slash text-muted fs-1 opacity-50"></i>
                        </span>
                    </div>
                    <h5 class="text-muted fw-bold">Không có thông báo nào</h5>
                    <p class="text-muted text-secondary mb-4">Danh sách thông báo của bạn hiện đang trống.</p>
                    @if(request()->has('status') || request()->has('search'))
                        <a href="{{ route('student.notifications.index') }}" class="btn btn-primary-clean">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Xóa bộ lọc
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($notifications->hasPages())
            <div class="card-footer-clean py-3 border-top">
                {{ $notifications->withQueryString()->links() }}
            </div>
        @endif
    </div>

    <!-- Notification Detail Modal -->
    <div class="modal fade" id="notificationDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="notificationLabel">Chi tiết thông báo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @if(isset($notification))
                        <div class="d-flex align-items-center mb-3">
                            @php
                                $modalIconColor = match ($notification->type) {
                                    'success' => 'text-success',
                                    'error' => 'text-danger',
                                    'warning' => 'text-warning',
                                    'danger' => 'text-danger',
                                    default => 'text-primary'
                                };
                                $modalIconClass = match ($notification->type) {
                                    'success' => 'bi-check-circle-fill',
                                    'error' => 'bi-x-circle-fill',
                                    'warning' => 'bi-exclamation-triangle-fill',
                                    'danger' => 'bi-x-octagon-fill',
                                    default => 'bi-info-circle-fill'
                                };
                            @endphp
                            <div class="fs-4 me-2 {{ $modalIconColor }}">
                                <i class="bi {{ $modalIconClass }}"></i>
                            </div>
                            <h5 class="mb-0 fw-bold">{{ $notification->title }}</h5>
                        </div>
                        <div class="text-muted small mb-3">
                            <i class="bi bi-clock me-1"></i> {{ $notification->created_at->format('d/m/Y H:i') }}
                            ({{ $notification->created_at->diffForHumans() }})
                        </div>
                        <div class="bg-light p-3 rounded-3 text-secondary" style="white-space: pre-wrap;">
                            {{ $notification->message }}
                        </div>
                    @endif
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Đóng</button>
                    @if(isset($notification) && $notification->related_id && $notification->related_type)
                        <!-- Optional: Add direct link button if needed, but usually controller handles redirection -->
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(isset($notification))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var myModal = new bootstrap.Modal(document.getElementById('notificationDetailModal'));
                myModal.show();

                // Clean url when closing modal to avoid reopening on refresh
                var myModalEl = document.getElementById('notificationDetailModal');
                myModalEl.addEventListener('hidden.bs.modal', function (event) {
                    const url = new URL(window.location);
                    url.pathname = '{{ route('student.notifications.index') }}';
                    window.history.pushState({}, '', url);
                });
            });
        </script>
    @endif
@endsection