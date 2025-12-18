@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Người dùng')
@section('nav-users-list', 'active')

@section('dashboard-content')


    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Quản lý người dùng</h1>
                <div class="breadcrumb-text">Quản trị / Người dùng</div>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary-clean">Tạo người dùng</a>
        </div>
        <div class="mt-3 pt-3 border-top-soft">
            <div class="row g-2">
                <div class="col-6 col-md-3">
                    <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                        <div class="fs-075 text-muted-600">Tổng</div>
                        <div class="fw-semibold text-danger">{{ $stats['total'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                        <div class="fs-075 text-muted-600">Sinh viên</div>
                        <div class="fw-semibold text-danger">{{ $stats['students'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                        <div class="fs-075 text-muted-600">Giảng viên</div>
                        <div class="fw-semibold text-danger">{{ $stats['lecturers'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                        <div class="fs-075 text-muted-600">Admin</div>
                        <div class="fw-semibold text-danger">{{ $stats['admins'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {!! nl2br(e(session('success'))) !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
            {!! nl2br(e(session('warning'))) !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Role Tabs -->
    <div class="mb-4">
        <ul class="nav nav-pills nav-fill bg-white p-1 rounded-3 shadow-sm border border-soft">
            <li class="nav-item">
                <a class="nav-link {{ request('role') == 'student' ? 'active bg-primary-clean text-white' : 'text-muted' }}"
                    href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['role' => 'student'])) }}">
                    <i class="bi bi-mortarboard me-2"></i>Sinh viên
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('role') == 'lecturer' ? 'active bg-primary-clean text-white' : 'text-muted' }}"
                    href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['role' => 'lecturer'])) }}">
                    <i class="bi bi-person-video3 me-2"></i>Giảng viên
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('role') == 'admin' ? 'active bg-primary-clean text-white' : 'text-muted' }}"
                    href="{{ route('admin.users.index', array_merge(request()->except(['page']), ['role' => 'admin'])) }}">
                    <i class="bi bi-shield-lock me-2"></i>Quản trị viên
                </a>
            </li>
        </ul>
    </div>

    <!-- Filters & Actions -->
    <div class="card-clean mb-3">
        <!-- Filters & Actions -->
        <div class="card-clean mb-3">
            <div class="card-header-clean d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                data-bs-target="#filterCollapse" aria-expanded="true" style="cursor: pointer;">
                <div class="section-title mb-0">Lọc và tìm kiếm</div>
                <i class="bi bi-chevron-down text-muted change-icon"></i>
            </div>
            <div class="collapse show" id="filterCollapse">
                <div class="card-body p-3">
                    <form method="GET" id="filterForm">
                        @if(request('role'))
                            <input type="hidden" name="role" value="{{ request('role') }}">
                        @endif
                        <div class="row g-2">
                            <!-- Row 1: Filters -->
                            <div class="col-md-2">
                                <label class="form-label fs-0875 fw-semibold text-muted text-uppercase">Ngành</label>
                                <select name="major" class="form-select form-select-sm">
                                    <option value="">Tất cả</option>
                                    @foreach(\App\Constants\Major::ALL as $major)
                                        <option value="{{ $major }}" {{ request('major') == $major ? 'selected' : '' }}>
                                            {{ $major }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fs-0875 fw-semibold text-muted text-uppercase">Năm học</label>
                                <select name="academic_year" class="form-select form-select-sm" id="academicYearSelect">
                                    <option value="">Tất cả</option>
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year }}" {{ request('academic_year') == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fs-0875 fw-semibold text-muted text-uppercase">Đợt ĐK</label>
                                <select name="batch" class="form-select form-select-sm" id="batchSelect">
                                    <option value="">Tất cả</option>
                                    @foreach($batches as $batch)
                                        <option value="{{ $batch->id }}" data-year="{{ $batch->semester->academic_year ?? '' }}"
                                            {{ request('batch') == $batch->id ? 'selected' : '' }}>
                                            {{ $batch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fs-0875 fw-semibold text-muted text-uppercase">Trạng thái</label>
                                <select name="active" class="form-select form-select-sm">
                                    <option value="">Tất cả</option>
                                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Hoạt động</option>
                                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Đã khóa</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fs-0875 fw-semibold text-muted text-uppercase">Hiển thị</label>
                                <select name="limit" class="form-select form-select-sm">
                                    <option value="15" {{ request('limit') == 15 ? 'selected' : '' }}>15 dòng</option>
                                    <option value="20" {{ request('limit') == 20 ? 'selected' : '' }}>20 dòng</option>
                                    <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50 dòng</option>
                                    <option value="100" {{ request('limit') == 100 ? 'selected' : '' }}>100 dòng</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mt-2">
                            <!-- Row 2: Search & Actions -->
                            <div class="col-md-10">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="bi bi-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control border-start-0 ps-0"
                                        value="{{ request('search') }}"
                                        placeholder="Tìm kiếm theo tên, email, số điện thoại, mã sinh viên...">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button type="submit" class="btn btn-primary-clean btn-sm flex-fill fw-bold">
                                    <i class="bi bi-funnel-fill me-1"></i> Lọc
                                </button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean btn-sm px-3"
                                    title="Xóa bộ lọc">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            </div>
                        </div>
                    </form>

                    @push('scripts')
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const yearSelect = document.getElementById('academicYearSelect');
                                const batchSelect = document.getElementById('batchSelect');
                                const defaultBatchOption = batchSelect.querySelector('option[value=""]');
                                const allBatchOptions = Array.from(batchSelect.querySelectorAll('option:not([value=""])'));

                                function filterBatches() {
                                    const selectedYear = yearSelect.value;
                                    const currentBatchValue = batchSelect.value;

                                    if (!selectedYear) {
                                        // Case 1: No Year selected -> Disable Batch
                                        batchSelect.disabled = true;
                                        batchSelect.value = ""; // Reset value
                                        defaultBatchOption.textContent = "← Chọn năm học trước";

                                        // Hide all options
                                        allBatchOptions.forEach(op => op.style.display = 'none');
                                    } else {
                                        // Case 2: Year selected -> Enable and Filter
                                        batchSelect.disabled = false;
                                        defaultBatchOption.textContent = "Tất cả đợt";

                                        let hasVisibleOptions = false;
                                        allBatchOptions.forEach(option => {
                                            const batchYear = option.getAttribute('data-year');
                                            if (batchYear === selectedYear) {
                                                option.style.display = '';
                                                hasVisibleOptions = true;
                                            } else {
                                                option.style.display = 'none';
                                            }
                                        });

                                        // If current selected batch is invalid (hidden), reset to All
                                        const currentOption = batchSelect.querySelector(`option[value="${currentBatchValue}"]`);
                                        if (currentBatchValue && (currentOption && currentOption.style.display === 'none')) {
                                            batchSelect.value = "";
                                        }
                                    }
                                }

                                yearSelect.addEventListener('change', filterBatches);

                                // Run initially to handle page reload with selected values
                                filterBatches();

                                // Toggle Filter Icon
                                const filterCollapse = document.getElementById('filterCollapse');
                                const changeIcon = document.querySelector('.change-icon');
                                if (filterCollapse && changeIcon) {
                                    filterCollapse.addEventListener('show.bs.collapse', () => {
                                        changeIcon.classList.remove('bi-chevron-down');
                                        changeIcon.classList.add('bi-chevron-up');
                                    });
                                    filterCollapse.addEventListener('hide.bs.collapse', () => {
                                        changeIcon.classList.remove('bi-chevron-up');
                                        changeIcon.classList.add('bi-chevron-down');
                                    });
                                }
                            });
                        </script>
                    @endpush
                </div>
            </div>

            <!-- Users Table -->
            <div class="card-clean">
                <div class="card-body p-0">
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom-soft">
                        <div class="text-muted fs-0875">{{ $users->total() }} kết quả</div>
                        <button type="button" class="btn btn-secondary-clean btn-sm" onclick="toggleBulkActions()"
                            id="bulkToggleBtn">Chọn nhiều</button>
                    </div>
                    @if($users->count() > 0)
                        <!-- Bulk Actions Bar -->
                        <div id="bulkActionsBar" class="p-3 bg-body-tertiary border-bottom-soft d-none">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="text-muted fs-0875">
                                    <span id="selectedCount">0</span> người dùng được chọn
                                </div>
                                <div class="d-flex gap-2 flex-wrap">
                                    {{-- Batch Registration (Students only) --}}
                                    @if(request('role') == 'student')
                                        <select class="form-select form-select-sm" id="batchSelector" style="width: auto;">
                                            <option value="">-- Chọn đợt --</option>
                                            @foreach($batches as $batch)
                                                <option value="{{ $batch->id }}">{{ $batch->code }} - {{ $batch->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" class="btn btn-success btn-sm" onclick="submitBulkRegister()">
                                            <i class="bi bi-person-plus me-1"></i>Đăng ký vào đợt
                                        </button>
                                    @endif

                                    {{-- Other Bulk Actions --}}
                                    <button type="button" class="btn btn-secondary-clean btn-sm"
                                        onclick="submitBulkActive(0)">Khóa</button>
                                    <button type="button" class="btn btn-primary-clean btn-sm" onclick="submitBulkActive(1)">Mở
                                        khóa</button>
                                    <button type="button" class="btn btn-danger-clean btn-sm"
                                        onclick="submitBulkDelete()">Xóa</button>
                                    <button type="button" class="btn btn-secondary-clean btn-sm" onclick="clearSelection()">Bỏ
                                        chọn</button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover mb-0 table-clean">
                                <thead>
                                    <tr>
                                        <th width="5%">
                                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="d-none">
                                            <span id="selectAllLabel">#</span>
                                        </th>
                                        <th>Người dùng</th>

                                        @if(request('role') == 'admin')
                                            <th>Vai trò</th>
                                        @endif

                                        @if(request('role') == 'student')
                                            <th>
                                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'major', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                                    class="text-decoration-none text-muted">
                                                    Ngành <i class="bi bi-arrow-down-up small ms-1"></i>
                                                </a>
                                            </th>
                                            <th>Đợt hiện tại</th>
                                        @endif

                                        @if(request('role') == 'lecturer')
                                            <th>Chuyên ngành</th>
                                            <th>Đợt hiện tại</th>
                                            <th>Số lượng hướng dẫn</th>
                                        @endif

                                        <th>Trạng thái</th>
                                        <th>Liên hệ</th>
                                        <th class="actions">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $currentPage = $users->currentPage();
                                        $perPage = $users->perPage();
                                        $startNumber = ($currentPage - 1) * $perPage;
                                    @endphp

                                    @foreach($users as $index => $user)
                                        <tr id="user-row-{{ $user->id }}">
                                            <td>
                                                <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                                                    class="user-checkbox d-none" onchange="updateSelectedCount()">
                                                <span class="row-number">{{ $startNumber + $index + 1 }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div
                                                        class="avatar-40 bg-brand rounded-2 d-flex align-items-center justify-content-center text-white fw-semibold fs-0875">
                                                        {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $user->display_name ?? $user->username }}</div>
                                                        <small class="text-muted">{{ '@' . $user->username }}</small>
                                                    </div>
                                                </div>
                                            </td>

                                            @if(request('role') == 'admin')
                                                <td>
                                                    @if($user->roles && $user->roles->count() > 0)
                                                        @foreach($user->roles as $role)
                                                            <span class="badge-simple me-1">{{ ucfirst($role->name) }}</span>
                                                        @endforeach
                                                    @else
                                                        <span class="badge-simple">Chưa có</span>
                                                    @endif
                                                </td>
                                            @endif

                                            @if(request('role') == 'student')
                                                <td>
                                                    <span title="{{ $user->major }}" data-bs-toggle="tooltip" class="small">
                                                        {{ \App\Constants\Major::getAbbreviation($user->major) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        // Find current batch for this student
                                                        $studentCurrentBatch = isset($currentBatch) ? $user->studentBatches->first(function($sb) use ($currentBatch) {
                                                            return $currentBatch && $sb->batch_id == $currentBatch->id;
                                                        }) : null;
                                                    @endphp
                                                    @if($studentCurrentBatch && $studentCurrentBatch->batch)
                                                        <div class="badge bg-success text-white"
                                                            title="{{ $studentCurrentBatch->batch->name }}" data-bs-toggle="tooltip">
                                                            {{ $studentCurrentBatch->batch->code }}
                                                        </div>
                                                    @else
                                                        <span class="text-muted small">Chưa đăng ký</span>
                                                    @endif
                                                </td>
                                            @endif

                                            @if(request('role') == 'lecturer')
                                                <td>
                                                    <span title="{{ $user->major }}" data-bs-toggle="tooltip" class="small">
                                                        {{ $user->major ?? '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        // Find current batch for this lecturer
                                                        $lecturerCurrentBatch = isset($currentBatch) ? $user->batches->first(function($batch) use ($currentBatch) {
                                                            return $currentBatch && $batch->id == $currentBatch->id;
                                                        }) : null;
                                                    @endphp
                                                    @if($lecturerCurrentBatch)
                                                        <div class="badge bg-info text-white"
                                                            title="{{ $lecturerCurrentBatch->name }}" data-bs-toggle="tooltip">
                                                            {{ $lecturerCurrentBatch->code }}
                                                        </div>
                                                    @else
                                                        <span class="text-muted small">Không tham gia</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $superviseCount = $user->superviseProjects1()->count() + $user->superviseProjects2()->count();
                                                    @endphp
                                                    <span class="badge bg-secondary">{{ $superviseCount }}</span>
                                                </td>
                                            @endif

                                            <td class="text-nowrap">
                                                <span
                                                    class="badge-simple {{ $user->active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                                    {{ $user->active ? 'Hoạt động' : 'Đã khóa' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fs-0875">
                                                    @if($user->email)
                                                        <div class="text-muted">{{ $user->email }}</div>
                                                    @endif
                                                    @if($user->phone)
                                                        <div class="text-muted">{{ $user->phone }}</div>
                                                    @endif
                                                    @if(!$user->email && !$user->phone)
                                                        <span class="text-muted">Chưa cập nhật</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fs-0875">
                                                    <div>{{ $user->created_at->format('d/m/Y') }}</div>
                                                    <div class="text-muted">{{ $user->created_at->format('H:i') }}</div>
                                                </div>
                                            </td>
                                            <td class="actions">
                                                <div class="d-flex flex-nowrap gap-1">
                                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                                        class="btn btn-outline-secondary btn-sm" title="Xem chi tiết">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-primary btn-sm" title="Sửa thông tin"
                                                        data-bs-toggle="modal" data-bs-target="#editUserModal"
                                                        onclick="openEditModal(
                                                            {{ $user->id }},
                                                            '{{ $user->username }}',
                                                            '{{ $user->email }}',
                                                            '{{ $user->display_name }}',
                                                            '{{ $user->phone }}',
                                                            '{{ $user->major }}',
                                                            '{{ $user->class }}',
                                                            {{ $user->active ? 1 : 0 }},
                                                            '{{ $user->roles->first()->name ?? 'student' }}'
                                                        )">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    @if($user->id !== auth()->id())
                                                        @if($user->active)
                                                            <form method="POST" action="{{ route('admin.users.deactivate', $user->id) }}"
                                                                class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-outline-warning btn-sm"
                                                                    onclick="return confirm('Khóa tài khoản {{ e($user->username) }}?')"
                                                                    title="Khóa tài khoản">
                                                                    <i class="bi bi-lock-fill"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form method="POST" action="{{ route('admin.users.activate', $user->id) }}"
                                                                class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-outline-success btn-sm"
                                                                    title="Mở khóa tài khoản">
                                                                    <i class="bi bi-unlock-fill"></i>
                                                                </button>
                                                            </form>
                                                        @endif

                                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                            onclick="deleteUser({{ $user->id }}, '{{ e($user->username) }}')"
                                                            title="Xóa người dùng">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @else
                                                        <button class="btn btn-outline-secondary btn-sm" disabled
                                                            title="Không thể thao tác">
                                                            <i class="bi bi-slash-circle"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <script>
                            function deleteUser(id, username) {
                                if (!confirm('Bạn có chắc muốn xóa người dùng ' + username + '?')) return;

                                fetch(`/admin/users/${id}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json'
                                    }
                                })
                                    .then(response => {
                                        if (response.ok) {
                                            // Determine if we need to parse JSON or just assume success if 200 OK
                                            return response.json();
                                        }
                                        return response.json().then(err => { throw err; });
                                    })
                                    .then(data => {
                                        // Success
                                        alert(data.success || 'Đã xóa người dùng thành công');
                                        // Remove row
                                        const row = document.getElementById(`user-row-${id}`);
                                        if (row) row.remove();
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        alert(error.error || 'Có lỗi xảy ra khi xóa người dùng.');
                                    });
                            }
                        </script>

                        <!-- Pagination -->
                        <div class="p-3 d-flex justify-content-between align-items-center border-top-soft">
                            <div class="text-muted fs-0875">
                                Hiển thị {{ $users->firstItem() }} - {{ $users->lastItem() }} trong tổng số
                                {{ $users->total() }} người
                                dùng
                            </div>
                            <div>
                                {{ $users->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="text-muted mb-2">Không tìm thấy người dùng nào</div>
                            <div class="text-muted fs-0875 mb-3">
                                @if(request('search') || request('role'))
                                    Thử thay đổi bộ lọc để tìm thấy kết quả phù hợp
                                @else
                                    Chưa có người dùng nào trong hệ thống
                                @endif
                            </div>
                            <div class="d-flex gap-2 justify-content-center">
                                @if(request('search') || request('role'))
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean btn-sm">Xóa bộ lọc</a>
                                @endif
                                <a href="{{ route('admin.users.create') }}" class="btn btn-primary-clean btn-sm">Tạo người dùng
                                    mới</a>
                            </div>
                        </div>
                    @endif
                    <!-- Hidden Bulk Forms -->
                    <form id="bulkDeleteForm" action="{{ route('admin.users.bulk-destroy') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    <form id="bulkLockForm" action="{{ route('admin.users.bulk-set-active') }}" method="POST"
                        class="d-none">
                        @csrf
                        <input type="hidden" name="active" value="0">
                    </form>
                    <form id="bulkUnlockForm" action="{{ route('admin.users.bulk-set-active') }}" method="POST"
                        class="d-none">
                        @csrf
                        <input type="hidden" name="active" value="1">
                    </form>

                </div>
            </div>

            <script>
                let bulkMode = false;

                function toggleBulkActions() {
                    bulkMode = !bulkMode;
                    const bulkActionsBar = document.getElementById('bulkActionsBar');
                    const bulkToggleBtn = document.getElementById('bulkToggleBtn');
                    const selectAll = document.getElementById('selectAll');
                    const selectAllLabel = document.getElementById('selectAllLabel');
                    const checkboxes = document.querySelectorAll('.user-checkbox');
                    const rowNumbers = document.querySelectorAll('.row-number');

                    if (bulkMode) {
                        bulkActionsBar.classList.remove('d-none');
                        bulkToggleBtn.textContent = 'Hủy chọn';

                        selectAll.classList.remove('d-none');
                        selectAllLabel.style.display = 'none';

                        checkboxes.forEach(cb => cb.classList.remove('d-none'));
                        rowNumbers.forEach(rn => rn.classList.add('d-none'));
                    } else {
                        bulkActionsBar.classList.add('d-none');
                        bulkToggleBtn.textContent = 'Chọn nhiều';

                        selectAll.classList.add('d-none');
                        selectAllLabel.style.display = 'inline';

                        checkboxes.forEach(cb => {
                            cb.classList.add('d-none');
                            cb.checked = false;
                        });
                        rowNumbers.forEach(rn => rn.classList.remove('d-none'));

                        updateSelectedCount();
                    }
                }

                function toggleSelectAll() {
                    const selectAll = document.getElementById('selectAll');
                    const checkboxes = document.querySelectorAll('.user-checkbox');

                    checkboxes.forEach(checkbox => {
                        checkbox.checked = selectAll.checked;
                    });

                    updateSelectedCount();
                }

                function updateSelectedCount() {
                    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
                    const selectedCount = document.getElementById('selectedCount');
                    selectedCount.textContent = checkboxes.length;

                    const forms = [
                        document.getElementById('bulkDeleteForm'),
                        document.getElementById('bulkLockForm'),
                        document.getElementById('bulkUnlockForm')
                    ];
                    forms.forEach(form => {
                        if (!form) return;
                        const existingInputs = form.querySelectorAll('input[name="user_ids[]"]');
                        existingInputs.forEach(input => input.remove());
                        checkboxes.forEach(checkbox => {
                            const hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            hiddenInput.name = 'user_ids[]';
                            hiddenInput.value = checkbox.value;
                            form.appendChild(hiddenInput);
                        });
                    });
                }

                function clearSelection() {
                    const checkboxes = document.querySelectorAll('.user-checkbox');
                    const selectAll = document.getElementById('selectAll');

                    checkboxes.forEach(checkbox => checkbox.checked = false);
                    selectAll.checked = false;
                    updateSelectedCount();
                }

                function submitBulkRegister() {
                    const batchId = document.getElementById('batchSelector').value;
                    const checkboxes = document.querySelectorAll('.user-checkbox:checked');

                    if (checkboxes.length === 0) {
                        alert('Vui lòng chọn ít nhất 1 sinh viên!');
                        return;
                    }

                    // If no batch selected, unregister students from all batches
                    if (!batchId) {
                        if (!confirm(`Bạn có chắc muốn HỦY ĐĂNG KÝ ${checkboxes.length} sinh viên khỏi tất cả các đợt?`)) {
                            return;
                        }
                        
                        // Create form for bulk unregister
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '/admin/batches/bulk-unregister';
                        
                        // CSRF token
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = '{{ csrf_token() }}';
                        form.appendChild(csrfInput);
                        
                        // Add student IDs
                        checkboxes.forEach(checkbox => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'student_ids[]';
                            input.value = checkbox.value;
                            form.appendChild(input);
                        });
                        
                        document.body.appendChild(form);
                        form.submit();
                        return;
                    }

                    // Create form and submit for registration
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/admin/batches/${batchId}/bulk-register`;

                    // CSRF token
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = '{{ csrf_token() }}';
                    form.appendChild(csrfInput);

                    // Add student IDs
                    checkboxes.forEach(checkbox => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'student_ids[]';
                        input.value = checkbox.value;
                        form.appendChild(input);
                    });

                    document.body.appendChild(form);
                    form.submit();
                }

                function submitBulkDelete() {
                    const form = document.getElementById('bulkDeleteForm');
                    if (!form) return;
                    if (confirm('Bạn có chắc chắn muốn xóa những người dùng đã chọn? Hành động này không thể hoàn tác!')) {
                        form.submit();
                    }
                }

                function submitBulkActive(active) {
                    const form = active ? document.getElementById('bulkUnlockForm') : document.getElementById('bulkLockForm');
                    if (!form) return;
                    form.submit();
                }
            </script>

    @include('admin.users.edit_modal')

@endsection