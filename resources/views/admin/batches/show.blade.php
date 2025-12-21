@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết Đợt đồ án - Admin')
@section('nav-batches', 'active')

@section('dashboard-content')

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-0">Chi tiết đợt đồ án</h1>
                <div class="breadcrumb-text">Quản trị / Đợt đồ án / Chi tiết</div>
            </div>
            <a href="{{ route('admin.batches.index') }}" class="btn btn-secondary-clean">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>
        </div>
        <div class="mt-3 text-muted fs-0875">{{ $batch->name }} — Xem chi tiết đợt đồ án và các mốc thời gian</div>
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs nav-tabs-clean mb-4" id="batchTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button"
                role="tab">
                <i class="bi bi-info-circle me-2"></i>Thông tin chung
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="lecturers-tab" data-bs-toggle="tab" data-bs-target="#lecturers" type="button"
                role="tab">
                <i class="bi bi-people me-2"></i>Danh sách GVHD
                <span class="badge bg-secondary ms-2">{{ $batch->lecturers->count() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="batchTabsContent">
        <!-- INFO TAB -->
        <div class="tab-pane fade show active" id="info" role="tabpanel">
            <div class="row g-4 mb-4">
                <!-- Batch Info -->
                <div class="col-lg-8">
                    <div class="card-clean">
                        <div class="card-header-clean">
                            <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin đợt đồ án</div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Mã đợt:</strong> {{ $batch->code }}</p>
                                    <p><strong>Tên đợt:</strong> {{ $batch->name }}</p>
                                    <p><strong>Học kỳ:</strong> {{ $batch->semester->name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Năm học:</strong> {{ $batch->semester->academic_year }}</p>
                                    <p><strong>Thời gian:</strong>
                                        {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} -
                                        {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                                    </p>
                                    <p><strong>Số milestones:</strong> {{ $batch->milestones->count() }}</p>
                                </div>
                            </div>

                            @php
                                $today = \Carbon\Carbon::now()->startOfDay();
                                $startDate = \Carbon\Carbon::parse($batch->start_date)->startOfDay();
                                $endDate = \Carbon\Carbon::parse($batch->end_date)->startOfDay();

                                if ($today->gt($endDate)) {
                                    $status = 'Đã kết thúc';
                                    $statusClass = 'secondary';
                                } elseif ($today->between($startDate, $endDate)) {
                                    $status = 'Đang diễn ra';
                                    $statusClass = 'success';
                                } else {
                                    $status = 'Sắp tới';
                                    $statusClass = 'primary';
                                }
                            @endphp

                            <div class="mt-3">
                                <span class="badge bg-{{ $statusClass }} fs-6">{{ $status }}</span>
                                @if($status === 'Đang diễn ra')
                                    <small class="text-muted ms-2">
                                        Còn {{ $today->diffInDays($endDate, false) }} ngày
                                    </small>
                                @elseif($status === 'Sắp tới')
                                    <small class="text-muted ms-2">
                                        Bắt đầu sau {{ $startDate->diffInDays($today, false) }} ngày
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Milestones List -->
                    <div class="card-clean mt-4">
                        <div class="card-header-clean">
                            <div class="section-title"><i class="bi bi-flag me-2"></i>Danh sách Milestones
                                ({{ $batch->milestones->count() }})</div>
                        </div>
                        <div class="card-body p-0">
                            @if($batch->milestones->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 table-clean">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Tên Milestone</th>
                                                <th>Mô tả</th>
                                                <th>Thời gian</th>
                                                <th>Trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($batch->milestones->sortBy('start_date') as $index => $milestone)
                                                @php
                                                    $milestoneStart = \Carbon\Carbon::parse($milestone->start_date);
                                                    $milestoneEnd = \Carbon\Carbon::parse($milestone->end_date);

                                                    if ($today->gt($milestoneEnd)) {
                                                        $milestoneStatus = 'Hoàn thành';
                                                        $milestoneClass = 'success';
                                                    } elseif ($today->between($milestoneStart, $milestoneEnd)) {
                                                        $milestoneStatus = 'Đang diễn ra';
                                                        $milestoneClass = 'primary';
                                                    } else {
                                                        $milestoneStatus = 'Chưa bắt đầu';
                                                        $milestoneClass = 'secondary';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <div class="fw-semibold">{{ $milestone->name }}</div>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted text-prewrap">{{ $milestone->description }}</small>
                                                    </td>
                                                    <td>
                                                        <small>
                                                            {{ $milestoneStart->format('d/m/Y') }} -<br>
                                                            {{ $milestoneEnd->format('d/m/Y') }}
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $milestoneClass }}">{{ $milestoneStatus }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-flag text-muted icon-4rem"></i>
                                    <h5 class="text-muted mt-3">Chưa có milestone nào</h5>
                                    <p class="text-muted">Vui lòng truy cập Quản lý Milestones để thêm các mốc thời gian</p>
                                    <a href="{{ route('admin.milestones.index') }}?batch_id={{ $batch->id }}"
                                        class="btn btn-primary-clean">
                                        <i class="bi bi-plus-circle me-2"></i>Thêm Milestones
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="col-lg-4">
                    <div class="card-clean">
                        <div class="card-header-clean">
                            <div class="section-title"><i class="bi bi-lightning me-2"></i>Thao tác</div>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">

                                <a href="{{ route('admin.milestones.index') }}?batch_id={{ $batch->id }}"
                                    class="btn btn-primary">
                                    <i class="bi bi-flag me-2"></i>Quản lý Milestones
                                </a>

                                <!-- Nút Tạo lại thời gian Milestones -->
                                @if($batch->milestones->count() > 0)
                                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal"
                                        data-bs-target="#regenerateModal">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Tạo lại Milestones
                                    </button>
                                @endif

                                <hr class="my-2">

                                <!-- Nút Xóa đợt (chỉ hiện nếu chưa có sinh viên) -->
                                @php
                                    $studentCount = $batch->studentBatches()->count();
                                    $projectCount = $batch->projects()->count();
                                    $canDelete = $studentCount === 0 && $projectCount === 0;
                                @endphp

                                @if($canDelete)
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal">
                                        <i class="bi bi-trash me-2"></i>Xóa đợt đồ án
                                    </button>
                                @else
                                    <div class="alert alert-warning mb-0 py-2 px-3 small">
                                        <i class="bi bi-info-circle me-1"></i>
                                        <strong>Không thể xóa:</strong><br>
                                        {{ $studentCount }} sinh viên • {{ $projectCount }} đồ án
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LECTURERS TAB -->
        <div class="tab-pane fade" id="lecturers" role="tabpanel">
            <div class="card-clean">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <div class="section-title"><i class="bi bi-people me-2"></i>Danh sách Giảng viên hướng dẫn</div>
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#addLecturerModal">
                        <i class="bi bi-gear me-1"></i>Cài đặt danh sách
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 table-clean">
                            <thead>
                                <tr>
                                    <th width="5%">STT</th>
                                    <th>Giảng viên</th>
                                    <th>Email</th>
                                    <th>Ngành</th>
                                    <th class="text-center">GVHD Chính</th>
                                    <th class="text-center">GVHD Phụ</th>
                                    <th width="10%">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batch->lecturers as $index => $lecturer)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $lecturer->display_name }}</div>
                                            <div class="small text-muted">{{ $lecturer->username }}</div>
                                        </td>
                                        <td>{{ $lecturer->email }}</td>
                                        <td>{{ $lecturer->major ?? '--' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">
                                                {{ ($lecturer->count_1 ?? 0) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">
                                                {{ ($lecturer->count_2 ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            <form
                                                action="{{ route('admin.batches.remove-lecturer', ['id' => $batch->id, 'lecturerId' => $lecturer->id]) }}"
                                                method="POST" onsubmit="return confirm('Xóa giảng viên này khỏi đợt?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger" title="Xóa">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="bi bi-people icon-2rem mb-2"></i><br>
                                            Chưa có giảng viên nào được thêm vào đợt này.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Xác nhận Tạo lại Milestones -->
    <div class="modal fade" id="regenerateModal" tabindex="-1" aria-labelledby="regenerateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="regenerateModalLabel">
                        <i class="bi bi-arrow-clockwise me-2"></i>Tạo lại Milestones
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Cảnh báo:</strong> Thao tác này không thể hoàn tác!
                    </div>
                    <p class="mb-3"><strong>Đợt:</strong> {{ $batch->name }}</p>
                    <p class="mb-3"><strong>Thời gian:</strong>
                        {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} -
                        {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                    </p>

                    <h6 class="fw-bold mb-2">Thao tác sẽ thực hiện:</h6>
                    <ul class="mb-0">
                        <li>Xóa tất cả <strong>{{ $batch->milestones->count() }} mốc hiện tại</strong></li>
                        <li>Tạo lại <strong>7 mốc mới</strong> theo thứ tự chuẩn</li>
                        <li>Phân bổ đều thời gian trong khoảng đợt</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Hủy
                    </button>
                    <form action="{{ route('admin.batches.regenerate-milestones', $batch->id) }}" method="POST"
                        class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning text-dark">
                            <i class="bi bi-arrow-clockwise me-2"></i>Xác nhận tạo lại
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Xác nhận Xóa Đợt -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="bi bi-trash me-2"></i>Xóa đợt đồ án
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger mb-3">
                        <i class="bi bi-exclamation-octagon-fill me-2"></i>
                        <strong>NGUY HIỂM:</strong> Dữ liệu sẽ bị xóa vĩnh viễn!
                    </div>
                    <p class="mb-2"><strong>Đợt:</strong> {{ $batch->name }}</p>
                    <p class="mb-2"><strong>Mã:</strong> {{ $batch->code }}</p>
                    <p class="mb-3"><strong>Milestones:</strong> {{ $batch->milestones->count() }} mốc</p>

                    <h6 class="fw-bold text-danger mb-2">Thao tác sẽ xóa:</h6>
                    <ul class="mb-0 text-danger">
                        <li>Đợt đồ án: <strong>{{ $batch->name }}</strong></li>
                        <li>Tất cả <strong>{{ $batch->milestones->count() }} milestones</strong></li>
                        @if($batch->studentBatches()->count() > 0)
                            <li><strong>{{ $batch->studentBatches()->count() }} sinh viên</strong> sẽ bị xóa khỏi đợt</li>
                        @endif
                        @if($batch->lecturers()->count() > 0)
                            <li><strong>{{ $batch->lecturers()->count() }} giảng viên</strong> sẽ bị xóa khỏi đợt</li>
                        @endif
                        @if($batch->projects()->count() > 0)
                            <li><strong>{{ $batch->projects()->count() }} đồ án</strong> sẽ bị xóa</li>
                        @endif
                        <li><strong>KHÔNG THỂ KHÔI PHỤC</strong></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Hủy
                    </button>
                    <form action="{{ route('admin.batches.destroy', $batch->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Xác nhận xóa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Lecturer Modal -->
    <div class="modal fade" id="addLecturerModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.batches.add-lecturer', $batch->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Thêm giảng viên vào đợt</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Chọn giảng viên</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllLecturers">
                                    <label class="form-check-label fs-0875" for="selectAllLecturers">Chọn tất cả</label>
                                </div>
                            </div>

                            <div class="border rounded-2 p-2" style="max-height: 300px; overflow-y: auto;">
                                @if($availableLecturers->isEmpty())
                                    <div class="text-center text-muted py-3">
                                        <i class="bi bi-person-x display-6 d-block mb-2"></i>
                                        Không có giảng viên nào khả dụng
                                    </div>
                                @else
                                    @foreach($availableLecturers as $lecturer)
                                        <div class="form-check mb-2 pb-2 border-bottom-soft last-no-border">
                                            <input class="form-check-input lecturer-checkbox" type="checkbox" name="user_ids[]"
                                                value="{{ $lecturer->id }}" id="lec_{{ $lecturer->id }}">
                                            <label class="form-check-label w-100 pointer" for="lec_{{ $lecturer->id }}">
                                                <div class="fw-semibold">{{ $lecturer->display_name }}</div>
                                                <div class="text-muted fs-0875">{{ $lecturer->email }} |
                                                    {{ $lecturer->major ?? 'N/A' }}
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <script>
                                document.getElementById('selectAllLecturers')?.addEventListener('change', function () {
                                    const checkboxes = document.querySelectorAll('.lecturer-checkbox');
                                    checkboxes.forEach(cb => cb.checked = this.checked);
                                });
                            </script>
                            @if($availableLecturers->isEmpty())
                                <div class="form-text text-danger mt-2">
                                    <i class="bi bi-exclamation-circle me-1"></i>Hết giảng viên (tất cả đã được thêm).
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary" {{ $availableLecturers->isEmpty() ? 'disabled' : '' }}>Thêm</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection