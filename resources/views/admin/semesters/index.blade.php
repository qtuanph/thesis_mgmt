@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Học kỳ - Admin')
@section('nav-semesters', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-0">Quản lý học kỳ</h1>
                <div class="breadcrumb-text">Quản trị / Học kỳ</div>
            </div>
            <button type="button" class="btn btn-primary-clean" data-bs-toggle="modal" data-bs-target="#createSemesterModal">
                <i class="bi bi-plus-circle me-1"></i>Tạo học kỳ mới
            </button>
        </div>
        <div class="mt-3 text-muted fs-0875">Tạo và quản lý các học kỳ trong năm học</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card-clean">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title"><i class="bi bi-list-ul me-2"></i>Danh sách Học kỳ ({{ $semesters->total() }})</div>
            <div class="text-muted fs-0875">{{ $semesters->total() }} kết quả</div>
        </div>
        <div class="card-body p-0">
            @if($semesters->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-clean">
                        <thead>
                            <tr>
                                <th>Mã học kỳ</th>
                                <th>Tên học kỳ</th>
                                <th>Năm học</th>
                                <th>Thời gian</th>
                                <th>Đợt đồ án</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($semesters as $semester)
                                @php
                                    $statusClass = $semester->isCurrent() ? 'success' :
                                        ($semester->isUpcoming() ? 'primary' : 'secondary');
                                    $statusText = $semester->isCurrent() ? 'Đang diễn ra' :
                                        ($semester->isUpcoming() ? 'Sắp tới' : 'Đã kết thúc');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-danger">{{ $semester->code }}</div>
                                        <small class="text-muted">{{ $semester->semester }}</small>
                                    </td>
                                    <td>
                                        {{ $semester->name }}
                                        <span class="badge bg-{{ $statusClass }} ms-2">{{ $statusText }}</span>
                                    </td>
                                    <td>{{ $semester->academic_year }}</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($semester->start_date)->format('d/m/Y') }} -
                                            {{ \Carbon\Carbon::parse($semester->end_date)->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $semester->batches->count() }} đợt</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-secondary-clean btn-sm" title="Xem chi tiết"
                                                data-bs-toggle="modal" data-bs-target="#showSemesterModal"
                                                data-semester-id="{{ $semester->id }}"
                                                data-code="{{ $semester->code }}" data-name="{{ $semester->name }}"
                                                data-semester="{{ $semester->semester }}"
                                                data-academic-year="{{ $semester->academic_year }}"
                                                data-start="{{ \Carbon\Carbon::parse($semester->start_date)->format('d/m/Y') }}"
                                                data-end="{{ \Carbon\Carbon::parse($semester->end_date)->format('d/m/Y') }}"
                                                data-batch-count="{{ $semester->batches->count() }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-secondary-clean btn-sm" title="Chỉnh sửa thời gian"
                                                data-bs-toggle="modal" data-bs-target="#editSemesterModal"
                                                data-id="{{ $semester->id }}"
                                                data-start="{{ $semester->start_date->format('Y-m-d') }}"
                                                data-end="{{ $semester->end_date->format('Y-m-d') }}">
                                                <i class="bi bi-calendar-range"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.semesters.destroy', $semester) }}"
                                                class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa học kỳ này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger-clean btn-sm">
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
            @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x text-muted icon-4rem"></i>
                    <h5 class="text-muted mt-3">Chưa có học kỳ nào</h5>
                    <p class="text-muted">Hãy tạo học kỳ đầu tiên để bắt đầu</p>
                </div>
            @endif
        </div>
    </div>

    @if($semesters->hasPages())
        <div class="mt-4">
            {{ $semesters->links() }}
        </div>
    @endif

    <!-- Hidden batches data for each semester -->
    <table style="display:none;">
        @foreach($semesters as $semester)
            <tbody id="semester-batches-{{ $semester->id }}">
                @if($semester->batches->count() > 0)
                    @foreach($semester->batches as $batch)
                        <tr>
                            <td><span class="badge bg-success">{{ $batch->code }}</span></td>
                            <td>{{ $batch->name }}</td>
                            <td><small class="text-muted">{{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}</small></td>
                            <td><span class="badge bg-warning">{{ $batch->milestones->count() }} mốc</span></td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        @endforeach
    </table>

    @section('dashboard-scripts')
        document.addEventListener('DOMContentLoaded', function () {
            // Show Modal
            var showSemesterModal = document.getElementById('showSemesterModal');
            if (showSemesterModal) {
                showSemesterModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var semesterId = button.getAttribute('data-semester-id');
                    
                    document.getElementById('showCode').textContent = button.getAttribute('data-code');
                    document.getElementById('showName').textContent = button.getAttribute('data-name');
                    document.getElementById('showSemester').textContent = button.getAttribute('data-semester');
                    document.getElementById('showAcademicYear').textContent = button.getAttribute('data-academic-year');
                    document.getElementById('showDates').textContent = button.getAttribute('data-start') + ' - ' + button.getAttribute('data-end');
                    document.getElementById('showBatchCount').textContent = button.getAttribute('data-batch-count') + ' đợt';
                    
                    // Load batches
                    var batchesSource = document.getElementById('semester-batches-' + semesterId);
                    var batchesBody = document.getElementById('modalBatchesBody');
                    if (batchesSource && batchesBody) {
                        batchesBody.innerHTML = batchesSource.innerHTML;
                    }
                });
            }

        // Edit Modal
        var editSemesterModal = document.getElementById('editSemesterModal');
        if (editSemesterModal) {
        editSemesterModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        var start = button.getAttribute('data-start');
        var end = button.getAttribute('data-end');

        // Update form action
        var form = editSemesterModal.querySelector('form');
        form.action = '/admin/semesters/' + id;

        // Update date fields
                form.querySelector('[name="start_date"]').value = start;
                form.querySelector('[name="end_date"]').value = end;
            });
            }

            // Create Modal - AJAX duplicate check
            const createSemester = document.getElementById('create_semester');
            const createAcademicYear = document.getElementById('create_academic_year');
            const duplicateWarning = document.getElementById('duplicateWarning');
            const duplicateMessage = document.getElementById('duplicateMessage');
            const submitBtn = document.getElementById('submitCreateSemester');

            function checkDuplicate() {
                const semester = createSemester.value;
                const academicYear = createAcademicYear.value;

                if (semester && academicYear && /^\d{4}-\d{4}$/.test(academicYear)) {
                    fetch(`/admin/semesters/check-exists?semester=${semester}&academic_year=${academicYear}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.exists) {
                                duplicateWarning.style.display = 'block';
                                duplicateWarning.className = 'alert alert-warning mb-3';
                                duplicateWarning.innerHTML = `
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>${data.message}</strong>
                                `;
                                submitBtn.disabled = true;
                            } else {
                                duplicateWarning.style.display = 'block';
                                duplicateWarning.className = 'alert alert-success mb-3';
                                duplicateWarning.innerHTML = `
                                    <i class="bi bi-check-circle me-2"></i>
                                    ${data.message}
                                `;
                                submitBtn.disabled = false;
                            }
                        })
                        .catch(error => {
                            duplicateWarning.style.display = 'none';
                            submitBtn.disabled = false;
                        });
                }
            }

            if (createSemester) createSemester.addEventListener('change', checkDuplicate);
            if (createAcademicYear) {
                createAcademicYear.addEventListener('input', function() {
                    validateAcademicYear();
                    checkDuplicate();
                });
            }

            // Validate academic year format
            function validateAcademicYear() {
                const academicYear = createAcademicYear.value;
                const submitBtn = document.getElementById('submitCreateSemester');
                
                // Remove previous validation message
                const existingError = createAcademicYear.parentElement.querySelector('.invalid-feedback');
                if (existingError) existingError.remove();
                createAcademicYear.classList.remove('is-invalid');
                
                if (!academicYear) return;
                
                // Check format yyyy-yyyy
                if (!/^\d{4}-\d{4}$/.test(academicYear)) {
                    createAcademicYear.classList.add('is-invalid');
                    const error = document.createElement('div');
                    error.className = 'invalid-feedback';
                    error.textContent = 'Định dạng phải là yyyy-yyyy (ví dụ: 2025-2026)';
                    createAcademicYear.parentElement.appendChild(error);
                    submitBtn.disabled = true;
                    return;
                }
                
                // Check year2 = year1 + 1
                const [year1, year2] = academicYear.split('-').map(Number);
                if (year2 !== year1 + 1) {
                    createAcademicYear.classList.add('is-invalid');
                    const error = document.createElement('div');
                    error.className = 'invalid-feedback';
                    error.textContent = `Năm kết thúc phải là ${year1 + 1} (năm bắt đầu + 1)`;
                    createAcademicYear.parentElement.appendChild(error);
                    submitBtn.disabled = true;
                    return;
                }
            }

            // Auto-update semester name
            function updateCreateSemesterName() {
                const semester = createSemester.value;
                const academicYear = createAcademicYear.value;
                const display = document.getElementById('create_semester_name');
                
                if (semester && academicYear && /^\d{4}-\d{4}$/.test(academicYear)) {
                    const names = {'HK1': 'Học kỳ 1', 'HK2': 'Học kỳ 2', 'HK3': 'Học kỳ 3 (Hè)'};
                    display.value = `${names[semester]} - Năm học ${academicYear}`;
                } else {
                    display.value = '';
                }
            }

            if (createSemester) createSemester.addEventListener('change', updateCreateSemesterName);
            if (createAcademicYear) createAcademicYear.addEventListener('input', updateCreateSemesterName);
        });
    @endsection

    @include('admin.semesters.create')
    @include('admin.semesters.show')
    @include('admin.semesters.edit')
@endsection