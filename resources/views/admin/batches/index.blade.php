@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Đợt đồ án - Admin')
@section('nav-batches', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-0">Quản lý đợt đồ án</h1>
                <div class="breadcrumb-text">Quản trị / Đợt đồ án</div>
            </div>
            <button type="button" class="btn btn-primary-clean" data-bs-toggle="modal" data-bs-target="#createBatchModal">
                <i class="bi bi-plus-circle me-1"></i>Tạo đợt đồ án mới
            </button>
        </div>
        <div class="mt-3 text-muted fs-0875">Tạo và quản lý các đợt đồ án tốt nghiệp</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card-clean">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title"><i class="bi bi-list-ul me-2"></i>Danh sách Đợt đồ án
                ({{ $paginatedBatches->total() }})</div>
            <div class="text-muted fs-0875">{{ $paginatedBatches->total() }} kết quả</div>
        </div>
        <div class="card-body p-0">
            @if($paginatedBatches->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-clean">
                        <thead>
                            <tr>
                                <th>Mã đợt</th>
                                <th>Tên đợt</th>
                                <th>Học kỳ</th>
                                <th>Thời gian</th>
                                <th>Trạng thái</th>
                                <th>Milestones</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $currentSection = null;
                            @endphp

                            @foreach($paginatedBatches as $batch)
                                @php
                                    // Xác định section hiện tại
                                    $batchStatus = '';
                                    if ($batch->isCurrent()) {
                                        $batchStatus = 'current';
                                    } elseif ($batch->isUpcoming()) {
                                        $batchStatus = 'upcoming';
                                    } else {
                                        $batchStatus = 'completed';
                                    }

                                    // Hiển thị header section nếu khác section trước
                                    $showSectionHeader = $currentSection !== $batchStatus;
                                    $currentSection = $batchStatus;
                                @endphp

                                @if($showSectionHeader)
                                    <tr>
                                        <td colspan="7" class="p-0">
                                            <div
                                                class="section-header @if($batchStatus === 'current') bg-primary @elseif($batchStatus === 'upcoming') bg-warning @else bg-secondary @endif text-white text-center py-2 fw-bold">
                                                @if($batchStatus === 'current')
                                                    <i class="bi bi-play-circle me-2"></i>ĐANG DIỄN RA
                                                @elseif($batchStatus === 'upcoming')
                                                    <i class="bi bi-clock me-2"></i>SẮP TỚI
                                                @else
                                                    <i class="bi bi-check-circle me-2"></i>ĐÃ HOÀN THÀNH
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endif

                                <tr class="@if($batch->isCurrent()) table-info @endif">
                                    <td>
                                        <span
                                            class="badge @if($batch->isCurrent()) bg-primary @elseif($batch->isUpcoming()) bg-warning @else bg-secondary @endif">
                                            {{ $batch->code }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="@if($batch->isCurrent()) text-primary @endif">
                                            {{ $batch->name }}
                                        </strong>
                                        @if($batch->isCurrent())
                                            <br><small class="badge bg-primary">Đang diễn ra</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $batch->semester->name }}</div>
                                        <small class="text-muted">{{ $batch->semester->academic_year }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $batch->start_date->format('d/m/Y') }} - {{ $batch->end_date->format('d/m/Y') }}
                                        </div>
                                        <small class="text-muted">
                                            @php
                                                $duration = $batch->start_date->diffInDays($batch->end_date);
                                            @endphp
                                            ({{ $duration }} ngày)
                                        </small>
                                    </td>
                                    <td>
                                        @if($batch->isCurrent())
                                            <span class="badge bg-success">
                                                <i class="bi bi-play-circle me-1"></i>Đang diễn ra
                                            </span>
                                        @elseif($batch->isUpcoming())
                                            <span class="badge bg-info">
                                                <i class="bi bi-clock me-1"></i>Sắp tới
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-check-circle me-1"></i>Đã kết thúc
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">{{ $batch->milestones->count() }} milestones</span>
                                        @if($batch->milestones->count() > 0)
                                            <br><small class="text-success">Đã thiết lập</small>
                                        @else
                                            <br><small class="text-danger">Chưa thiết lập</small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.batches.show', $batch->id) }}"
                                                class="btn btn-secondary-clean btn-sm" title="Xem chi tiết">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-secondary-clean btn-sm" title="Chỉnh sửa thời gian"
                                                data-bs-toggle="modal" data-bs-target="#editBatchModal" data-id="{{ $batch->id }}"
                                                data-name="{{ $batch->name }}"
                                                data-start="{{ $batch->start_date->format('Y-m-d') }}"
                                                data-end="{{ $batch->end_date->format('Y-m-d') }}"
                                                data-sem-start="{{ $batch->semester->start_date->format('Y-m-d') }}"
                                                data-sem-end="{{ $batch->semester->end_date->format('Y-m-d') }}">
                                                <i class="bi bi-calendar-range"></i>
                                            </button>
                                            <a href="{{ route('admin.batches.export-students', $batch->id) }}"
                                                class="btn btn-secondary-clean btn-sm" title="Tải xuống danh sách">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <a href="{{ route('admin.milestones.index') }}?batch={{ $batch->id }}"
                                                class="btn btn-secondary-clean btn-sm" title="Quản lý Milestones">
                                                <i class="bi bi-flag"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $paginatedBatches->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-diagram-3 text-muted icon-4rem"></i>
                    <h5 class="text-muted mt-3">Chưa có đợt đồ án nào</h5>
                    <p class="text-muted">Hãy tạo đợt đồ án đầu tiên để bắt đầu quản lý</p>
                </div>
            @endif
        </div>
    </div>

    @section('dashboard-scripts')
        document.addEventListener('DOMContentLoaded', function () {
        // Edit Modal
        var editBatchModal = document.getElementById('editBatchModal');
        if (editBatchModal) {
        editBatchModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        var name = button.getAttribute('data-name');
        var start = button.getAttribute('data-start');
        var end = button.getAttribute('data-end');
        var semStart = button.getAttribute('data-sem-start');
        var semEnd = button.getAttribute('data-sem-end');

        // Update form action
        var form = editBatchModal.querySelector('form');
        form.action = '/admin/batches/' + id;

        // Update date fields
        const startInput = form.querySelector('[name="start_date"]');
        const endInput = form.querySelector('[name="end_date"]');

        startInput.value = start;
        endInput.value = end;

        // Set min/max based on semester
        if (semStart && semEnd) {
        startInput.min = semStart;
        startInput.max = semEnd;
        endInput.min = semStart;
        endInput.max = semEnd;

        document.getElementById('edit_semester_range_text').innerHTML =
        `<strong>${formatDateVN(semStart)}</strong> - <strong>${formatDateVN(semEnd)}</strong>`;
        }
        });
        }

        // Create Batch Modal - AJAX validation
        const createSemester = document.getElementById('create_batch_semester');
        const createBatchNumber = document.getElementById('create_batch_number');
        const createBatchAlert = document.getElementById('createBatchAlert');
        const submitBatchBtn = document.getElementById('submitCreateBatch');
        const semesterDateRange = document.getElementById('semester_date_range');
        const batchStartInput = document.getElementById('create_batch_start');
        const batchEndInput = document.getElementById('create_batch_end');

        function formatDateVN(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        return d.toLocaleDateString('vi-VN');
        }

        function updateBatchName() {
        const semesterSelect = createSemester;
        const batchNumber = createBatchNumber.value;
        const batchNameInput = document.getElementById('create_batch_name');

        if (semesterSelect && semesterSelect.value) {
        const selectedOption = semesterSelect.options[semesterSelect.selectedIndex];
        const semesterText = selectedOption.textContent;

        // Update semester date range display
        const start = selectedOption.getAttribute('data-start');
        const end = selectedOption.getAttribute('data-end');

        if (start && end) {
        semesterDateRange.innerHTML = `<strong>${formatDateVN(start)}</strong> - <strong>${formatDateVN(end)}</strong>`;
        semesterDateRange.classList.remove('text-muted');

        // Set min/max for date inputs
        batchStartInput.min = start;
        batchStartInput.max = end;
        batchEndInput.min = start;
        batchEndInput.max = end;
        }

        if (batchNumber) {
        // Parse "Học kỳ 1 - Năm học 2025-2026"
        const parts = semesterText.split(' - ');
        if (parts.length >= 2) {
        const semesterPart = parts[0].trim();
        const yearPart = parts[1].replace('Năm học ', '').trim();
        batchNameInput.value = `Đợt ${batchNumber} ${semesterPart} ${yearPart}`;
        }

        checkBatchDuplicate();
        validateBatchDates();
        }
        } else {
        semesterDateRange.innerHTML = '<span class="text-muted small">Chọn học kỳ để xem thời gian</span>';
        batchStartInput.removeAttribute('min');
        batchStartInput.removeAttribute('max');
        batchEndInput.removeAttribute('min');
        batchEndInput.removeAttribute('max');
        }
        }

        function validateBatchDates() {
        const semesterSelect = createSemester;
        if (!semesterSelect.value) return;

        const selectedOption = semesterSelect.options[semesterSelect.selectedIndex];
        const semStart = new Date(selectedOption.getAttribute('data-start'));
        const semEnd = new Date(selectedOption.getAttribute('data-end'));

        const startVal = batchStartInput.value ? new Date(batchStartInput.value) : null;
        const endVal = batchEndInput.value ? new Date(batchEndInput.value) : null;

        let isValid = true;
        let errorMsg = '';

        if (startVal) {
        if (startVal < semStart || startVal> semEnd) {
            isValid = false;
            errorMsg = 'Ngày bắt đầu phải nằm trong thời gian của học kỳ.';
            }
            }

            if (endVal) {
            if (endVal < semStart || endVal> semEnd) {
                isValid = false;
                errorMsg = 'Ngày kết thúc phải nằm trong thời gian của học kỳ.';
                }
                if (startVal && endVal < startVal) { isValid=false; errorMsg='Ngày kết thúc phải sau ngày bắt đầu.' ; } } if
                    (!isValid) { createBatchAlert.style.display='block' ; createBatchAlert.className='alert alert-danger' ;
                    createBatchAlert.innerHTML=`<i class="bi bi-exclamation-triangle me-1"></i> ${errorMsg}`;
                    submitBatchBtn.disabled = true;
                    } else {
                    // If date is valid, we might still be blocked by duplicate check
                    // checkBatchDuplicate will handle the alert/button state
                    checkBatchDuplicate();
                    }
                    }

                    function checkBatchDuplicate() {
                    const semesterId = createSemester.value;
                    const batchNumber = createBatchNumber.value;

                    if (semesterId && batchNumber) {
                    fetch(`/admin/batches/check-exists?semester_id=${semesterId}&batch_number=${batchNumber}`)
                    .then(response => response.json())
                    .then(data => {
                    // Only update if dates are valid (don't overwrite date error)
                    const startVal = batchStartInput.value ? new Date(batchStartInput.value) : null;
                    const endVal = batchEndInput.value ? new Date(batchEndInput.value) : null;
                    const selectedOption = createSemester.options[createSemester.selectedIndex];
                    const semStart = new Date(selectedOption.getAttribute('data-start'));
                    const semEnd = new Date(selectedOption.getAttribute('data-end'));

                    if (startVal && (startVal < semStart || startVal> semEnd)) return;
                        if (endVal && (endVal < semStart || endVal> semEnd)) return;
                            if (startVal && endVal && endVal < startVal) return; if (data.exists) {
                                createBatchAlert.style.display='block' ; createBatchAlert.className='alert alert-danger' ;
                                createBatchAlert.innerHTML=` <i class="bi bi-exclamation-triangle me-1"></i>
                                <strong>Đợt ${data.batch.code} đã tồn tại!</strong><br>
                                <small>Tên: ${data.batch.name}<br>
                                    Thời gian: ${data.batch.start_date_formatted} - ${data.batch.end_date_formatted}</small>
                                `;
                                submitBatchBtn.disabled = true;
                                } else {
                                createBatchAlert.style.display = 'block';
                                createBatchAlert.className = 'alert alert-success';
                                createBatchAlert.innerHTML = `
                                <i class="bi bi-check-circle me-1"></i>
                                Đợt ${batchNumber} chưa tồn tại. Có thể tạo mới!
                                `;
                                submitBatchBtn.disabled = false;
                                }
                                })
                                .catch(error => {
                                // createBatchAlert.style.display = 'none';
                                // submitBatchBtn.disabled = false;
                                });
                                }
                                }

                                if (createSemester) createSemester.addEventListener('change', updateBatchName);
                                if (createBatchNumber) createBatchNumber.addEventListener('change', updateBatchName);
                                if (batchStartInput) batchStartInput.addEventListener('change', validateBatchDates);
                                if (batchEndInput) batchEndInput.addEventListener('change', validateBatchDates);
                                });
    @endsection

                            @include('admin.batches.create')
                            @include('admin.batches.edit')
@endsection