@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Milestones - Admin')
@section('nav-milestones', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-1"><i class="bi bi-flag-fill me-2 text-danger"></i>Quản lý Milestones</h1>
                <div class="breadcrumb-text">Cập nhật thời gian cho 7 mốc chuẩn của từng đợt đồ án</div>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- ENHANCED Batch Selection với CASCADE DROPDOWN -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-funnel-fill me-2"></i>Chọn đợt đồ án để cập nhật milestones</div>
        </div>
        <div class="card-body">
            <div class="row align-items-end">
                <!-- DROPDOWN 1: CHỌN NĂM HỌC - FIX SORTING: CŨ TRƯỚC MỚI SAU -->
                <div class="col-lg-4 col-md-6 mb-3 mb-md-0">
                    <label for="semester_select" class="form-label fw-semibold">Năm học</label>
                    <select class="form-select form-select-lg" id="semester_select" onchange="loadBatchesBySemester()">
                        <option value="">-- Chọn năm học --</option>
                        @foreach($semesters->sortBy('start_date') as $semester)
                            <option value="{{ $semester->id }}" {{ (isset($currentSemester) && $semester->id == $currentSemester->id) ? 'selected' : '' }}>
                                {{ $semester->code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- DROPDOWN 2: CHỌN ĐỢT ĐỒ ÁN -->
                <div class="col-lg-4 col-md-6 mb-3 mb-md-0">
                    <label for="batch_select" class="form-label fw-semibold">Đợt đồ án</label>
                    <select class="form-select form-select-lg" id="batch_select" onchange="loadMilestones()" disabled>
                        <option value="">-- Chọn năm học trước --</option>
                    </select>
                </div>

                <!-- SAVE BUTTON -->
                <div class="col-lg-4 col-md-12">
                    <button type="button" class="btn btn-primary-clean btn-lg w-100" onclick="saveMilestones()" id="saveBtn"
                        disabled>
                        <i class="bi bi-floppy-fill me-2"></i>Lưu thay đổi
                    </button>
                </div>
            </div>

            <!-- BATCH INFO -->
            <div id="batchInfo" class="alert alert-info mt-3 d-none">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Thời gian đợt đồ án:</strong> <span id="batchDuration"></span><br>
                <small>⚠️ <strong>Tất cả milestones phải nằm trong khoảng thời gian này!</strong></small>
            </div>

            <!-- COMPLETED BATCH WARNING -->
            <div id="completedWarning" class="alert alert-warning mt-3 d-none">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Đợt đồ án đã hoàn thành!</strong> Không thể chỉnh sửa milestones cho đợt đã kết thúc.
            </div>
        </div>
    </div>

    <!-- Milestones Table -->
    <div id="milestonesContainer" class="d-none">
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-list-check me-2"></i>7 Mốc thời gian chuẩn</div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-clean mb-0">
                        <thead>
                            <tr>
                                <th width="5%">STT</th>
                                <th width="25%">Tên Milestone</th>
                                <th width="30%">Mô tả</th>
                                <th width="15%">Ngày bắt đầu</th>
                                <th width="15%">Ngày kết thúc</th>
                                <th width="10%">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody id="milestonesTableBody">
                            <!-- Sẽ được tự động render bằng JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading indicator -->
    <div id="loadingIndicator" class="text-center py-5 d-none">
        <div class="spinner-border text-danger" role="status">
            <span class="visually-hidden">Đang tải...</span>
        </div>
        <p class="text-muted mt-3">Đang tải thông tin milestones...</p>
    </div>

    <!-- Empty state -->
    <div id="emptyState" class="text-center py-5">
        <i class="bi bi-calendar2-week text-muted icon-4rem"></i>
        <h5 class="mt-3 text-muted">Chọn đợt đồ án để cập nhật milestones</h5>
        <p class="text-muted">Hệ thống sẽ hiển thị 7 mốc thời gian chuẩn để bạn điều chỉnh</p>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        let currentBatch = null;
        let milestones = [];
        let availableBatches = [];

        // 7 milestones chuẩn có sẵn
        const standardMilestones = [
            {
                name: '{{ \App\Constants\MilestoneName::REGISTRATION }}',
                description: 'Thời gian sinh viên đăng ký chọn đợt đồ án phù hợp'
            },
            {
                name: '{{ \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT }}',
                description: 'Thời gian phân công giảng viên cho sinh viên'
            },
            {
                name: '{{ \App\Constants\MilestoneName::PROPOSAL_SUBMISSION }}',
                description: 'Thời gian sinh viên nộp đề cương đồ án'
            },
            {
                name: '{{ \App\Constants\MilestoneName::THESIS_SUBMISSION }}',
                description: 'Thời gian sinh viên hoàn thành và nộp đồ án tốt nghiệp'
            },
            {
                name: '{{ \App\Constants\MilestoneName::DEFENSE_REVIEW }}',
                description: 'Thời gian phản biện đồ án'
            },
            {
                name: '{{ \App\Constants\MilestoneName::THESIS_DEFENSE }}',
                description: 'Thời gian bảo vệ đồ án trước hội đồng'
            },
            {
                name: '{{ \App\Constants\MilestoneName::COUNCIL_GRADE_UPDATE }}',
                description: 'Thời gian hội đồng chấm và cập nhật điểm chính thức'
            }
        ];

        // NEW: Load batches by semester
        function loadBatchesBySemester(preselectedBatchId = null) {
            const semesterSelect = document.getElementById('semester_select');
            const batchSelect = document.getElementById('batch_select');
            const semesterId = semesterSelect.value;

            // Reset batch dropdown
            batchSelect.innerHTML = '<option value="">-- Chọn đợt đồ án --</option>';
            batchSelect.disabled = true;

            // Reset UI
            showEmptyState();

            if (!semesterId) {
                batchSelect.innerHTML = '<option value="">-- Chọn năm học trước --</option>';
                return;
            }

            // Show loading for batch dropdown
            batchSelect.innerHTML = '<option value="">Đang tải đợt đồ án...</option>';

            fetch(`/admin/milestones/batches-by-semester?semester_id=${semesterId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        availableBatches = data.batches;

                        // Populate batch dropdown với CODE tối giản
                        batchSelect.innerHTML = '<option value="">-- Chọn đợt đồ án --</option>';

                        data.batches.forEach(batch => {
                            const option = document.createElement('option');
                            option.value = batch.id;
                            // HIỂN THỊ CHỈ CODE THÔI cho tối giản
                            option.textContent = batch.code;
                            option.setAttribute('data-start', batch.start_date);
                            option.setAttribute('data-end', batch.end_date);
                            option.setAttribute('data-completed', batch.is_completed);

                            // Disable completed batches
                            if (batch.is_completed) {
                                option.textContent += ' (Đã hoàn thành)';
                                option.disabled = true;
                                option.style.color = '#6c757d';
                            }

                            batchSelect.appendChild(option);
                        });

                        batchSelect.disabled = false;

                        // Nếu có preselectedBatchId thì chọn luôn và load milestones
                        if (preselectedBatchId) {
                            batchSelect.value = preselectedBatchId;
                            loadMilestones();
                        }
                    } else {
                        throw new Error(data.message || 'Lỗi tải đợt đồ án');
                    }
                })
                .catch(error => {
                    batchSelect.innerHTML = '<option value="">Lỗi tải dữ liệu</option>';
                    showAlert('danger', 'Lỗi tải đợt đồ án: ' + error.message);
                });
        }

        // ENHANCED: Load milestones với completed check
        function loadMilestones() {
            const batchSelect = document.getElementById('batch_select');
            const batchId = batchSelect.value;

            if (!batchId) {
                showEmptyState();
                return;
            }

            const selectedOption = batchSelect.options[batchSelect.selectedIndex];
            const isCompleted = selectedOption.getAttribute('data-completed') === 'true';

            if (isCompleted) {
                showCompletedWarning();
                return;
            }

            showLoading();

            const startDate = selectedOption.getAttribute('data-start');
            const endDate = selectedOption.getAttribute('data-end');

            updateBatchInfo(startDate, endDate);

            currentBatch = {
                id: batchId,
                start_date: startDate,
                end_date: endDate
            };

            // Fetch milestones from database
            fetch(`/admin/milestones/batch/${batchId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        milestones = data.milestones || [];
                        renderMilestones();
                        showMilestonesContainer();
                    } else {
                        if (data.batch_status === 'completed') {
                            showCompletedWarning();
                        } else {
                            throw new Error(data.error || 'Lỗi tải milestones');
                        }
                    }
                })
                .catch(error => {
                    showAlert('danger', 'Lỗi tải milestones: ' + error.message);
                    showEmptyState();
                });
        }

        // NEW: Show completed warning
        function showCompletedWarning() {
            document.getElementById('milestonesContainer').style.display = 'none';
            document.getElementById('loadingIndicator').style.display = 'none';
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('batchInfo').style.display = 'none';
            document.getElementById('completedWarning').style.display = 'block';
            document.getElementById('saveBtn').disabled = true;
        }

        function updateBatchInfo(startDate, endDate) {
            const batchInfo = document.getElementById('batchInfo');
            const batchDuration = document.getElementById('batchDuration');

            // FIX: Format dates for display WITHOUT +1 day
            const start = formatDateForDisplay(startDate);
            const end = formatDateForDisplay(endDate);

            batchDuration.textContent = `${start} - ${end}`;
            batchInfo.style.display = 'block';
        }

        // FIX: formatDateForDisplay - CHỈ PARSE DATE, KHÔNG TIMEZONE
        function formatDateForDisplay(dateString) {
            if (!dateString) return '';

            // Nếu là YYYY-MM-DD format - KHÔNG DÙNG Date OBJECT ĐỂ TRÁNH TIMEZONE
            if (typeof dateString === 'string' && dateString.match(/^\d{4}-\d{2}-\d{2}$/)) {
                const parts = dateString.split('-');
                return `${parts[2]}/${parts[1]}/${parts[0]}`; // DD/MM/YYYY
            }

            // Nếu là datetime format - EXTRACT DATE PART
            if (typeof dateString === 'string' && dateString.includes('T')) {
                const datePart = dateString.split('T')[0];
                if (datePart.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    const parts = datePart.split('-');
                    return `${parts[2]}/${parts[1]}/${parts[0]}`; // DD/MM/YYYY
                }
            }

            // Fallback - TRY TO EXTRACT DATE ONLY
            try {
                // CHỈ LẤY DATE PART, KHÔNG DÙNG new Date() ĐỂ TRÁNH TIMEZONE
                const dateOnly = dateString.toString().substring(0, 10);
                if (dateOnly.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    const parts = dateOnly.split('-');
                    return `${parts[2]}/${parts[1]}/${parts[0]}`;
                }
                return dateString;
            } catch (error) {
                console.error('Error formatting date for display:', dateString, error);
                return dateString;
            }
        }

        // CLEANED formatDateForInput - CHỈ EXTRACT DATE PART
        function formatDateForInput(dateString) {
            if (!dateString) return '';

            // Nếu đã đúng format YYYY-MM-DD thì return luôn
            if (typeof dateString === 'string' && dateString.match(/^\d{4}-\d{2}-\d{2}$/)) {
                return dateString;
            }

            // XỬ LÝ DATETIME FORMAT TỪ API: "2025-08-19T17:00:00.000000Z"
            if (typeof dateString === 'string' && dateString.includes('T')) {
                const datePart = dateString.split('T')[0];
                if (datePart.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    return datePart;
                }
            }

            // XỬ LÝ CÁC FORMAT KHÁC - CHỈ LẤY 10 KÝ TỰ ĐẦU
            try {
                const dateOnly = dateString.toString().substring(0, 10);
                if (dateOnly.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    return dateOnly;
                }
                return '';
            } catch (error) {
                return '';
            }
        }

        function renderMilestones() {
            const tbody = document.getElementById('milestonesTableBody');
            tbody.innerHTML = '';

            // KIỂM TRA: Phải có đúng 7 milestones từ database
            if (!milestones || milestones.length !== 7) {
                showAlert('danger', `❌ Lỗi: Đợt này có ${milestones?.length || 0} milestones, cần đúng 7. Dữ liệu không hợp lệ!`);
                showEmptyState();
                return;
            }

            // RENDER 7 MILESTONES THEO THỨ TỰ CỐ ĐỊNH
            milestones.forEach((milestone, index) => {
                if (!milestone.id) {
                    return;
                }

                // FORMAT DATES PROPERLY
                const formattedStartDate = formatDateForInput(milestone.start_date);
                const formattedEndDate = formatDateForInput(milestone.end_date);

                const status = getStatus(formattedStartDate, formattedEndDate);
                const row = document.createElement('tr');

                // SPECIAL STYLING cho "Chọn đợt làm đồ án"
                const specialClass = index === 0 ? 'table-info' : '';
                const milestoneIcon = index === 0 ? '🎯' : (index + 1);

                row.className = specialClass;
                row.innerHTML = `
                                <td class="text-center fw-bold">${milestoneIcon}</td>
                                <td class="fw-semibold ${index === 0 ? 'text-info' : 'text-danger'}">
                                    ${milestone.name}
                                    <input type="hidden" value="${milestone.id}" data-field="id" data-index="${index}">
                                    <input type="hidden" value="${milestone.name}" data-field="name" data-index="${index}">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" 
                                           value="${milestone.description || ''}" 
                                           data-field="description" data-index="${index}"
                                           onchange="updateMilestone(${index}, 'description', this.value)"
                                           placeholder="Mô tả milestone">
                                </td>
                                <td>
                                    <input type="date" class="form-control form-control-sm" 
                                           value="${formattedStartDate}" 
                                           min="${formatDateForInput(currentBatch.start_date) || '2025-01-01'}"
                                           max="${formatDateForInput(currentBatch.end_date) || '2026-12-31'}"
                                           data-field="start_date" data-index="${index}"
                                           onchange="updateMilestone(${index}, 'start_date', this.value)">
                                </td>
                                <td>
                                    <input type="date" class="form-control form-control-sm" 
                                           value="${formattedEndDate}" 
                                           min="${formatDateForInput(currentBatch.start_date) || '2025-01-01'}"
                                           max="${formatDateForInput(currentBatch.end_date) || '2026-12-31'}"
                                           data-field="end_date" data-index="${index}"
                                           onchange="updateMilestone(${index}, 'end_date', this.value)">
                                </td>
                                <td><span class="badge bg-${status.class} small">${status.text}</span></td>
                            `;

                tbody.appendChild(row);
            });

            document.getElementById('saveBtn').disabled = false;
        }

        function updateMilestone(index, field, value) {
            if (milestones[index]) {
                milestones[index][field] = value;
                console.log(`Updated milestone ${index} field ${field}:`, value);
            }
        }

        function saveMilestones() {
            if (!currentBatch || !milestones || milestones.length !== 7) {
                alert('❌ Lỗi: Cần đúng 7 milestones để lưu!');
                return;
            }

            // VALIDATION: Tất cả milestones phải có ID (từ database)
            for (let i = 0; i < 7; i++) {
                const milestone = milestones[i];
                if (!milestone || !milestone.id) {
                    alert(`❌ Lỗi: Milestone ${i + 1} thiếu ID! Không thể cập nhật.`);
                    return;
                }

                if (!milestone.start_date || !milestone.end_date) {
                    alert(`❌ Lỗi: Milestone "${milestone.name}" thiếu thời gian!`);
                    return;
                }

                // Validation thời gian trong khoảng batch
                const milestoneStart = new Date(milestone.start_date);
                const milestoneEnd = new Date(milestone.end_date);
                const batchStart = new Date(currentBatch.start_date);
                const batchEnd = new Date(currentBatch.end_date);

                if (milestoneStart < batchStart || milestoneEnd > batchEnd) {
                    alert(`❌ Lỗi: Milestone "${milestone.name}" vượt quá thời gian đợt!\n\nThời gian đợt: ${currentBatch.start_date} → ${currentBatch.end_date}\nMilestone: ${milestone.start_date} → ${milestone.end_date}`);
                    return;
                }

                if (milestoneEnd <= milestoneStart) {
                    alert(`❌ Lỗi: Milestone "${milestone.name}" - ngày kết thúc phải sau ngày bắt đầu!`);
                    return;
                }
            }

            const saveBtn = document.getElementById('saveBtn');
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang cập nhật 7 milestones...';

            const data = {
                batch_id: currentBatch.id,
                milestones: milestones.map(m => ({
                    id: m.id, // QUAN TRỌNG: Phải có ID để update
                    name: m.name,
                    description: m.description,
                    start_date: m.start_date,
                    end_date: m.end_date
                }))
            };

            console.log('Saving milestones with IDs:', data);

            fetch('/admin/milestones/batch/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(data => {
                    console.log('Save response:', data);

                    if (data.success) {
                        alert('✅ ' + data.message);
                        loadMilestones(); // Reload để lấy dữ liệu mới
                    } else {
                        throw new Error(data.error || 'Có lỗi xảy ra khi cập nhật');
                    }
                })
                .catch(error => {
                    console.error('Error saving:', error);
                    alert('❌ Lỗi cập nhật: ' + error.message);
                })
                .finally(() => {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = '<i class="bi bi-floppy-fill me-2"></i>Lưu thay đổi';
                });
        }

        function getStatus(startDate, endDate) {
            const today = new Date();
            const vietnamTime = new Date(today.toLocaleString("en-US", { timeZone: "Asia/Ho_Chi_Minh" }));
            const start = new Date(startDate);
            const end = new Date(endDate);

            // Normalize dates for comparison
            const todayDate = new Date(vietnamTime.getFullYear(), vietnamTime.getMonth(), vietnamTime.getDate());
            const startDate_ = new Date(start.getFullYear(), start.getMonth(), start.getDate());
            const endDate_ = new Date(end.getFullYear(), end.getMonth(), end.getDate());

            if (todayDate > endDate_) {
                return { class: 'success', text: 'Đã hoàn thành' };
            } else if (todayDate >= startDate_ && todayDate <= endDate_) {
                return { class: 'primary', text: 'Đang diễn ra' };
            } else {
                return { class: 'secondary', text: 'Chưa bắt đầu' };
            }
        }

        function showEmptyState() {
            document.getElementById('milestonesContainer').classList.add('d-none');
            document.getElementById('loadingIndicator').classList.add('d-none');
            document.getElementById('emptyState').classList.remove('d-none');
            document.getElementById('batchInfo').classList.add('d-none');
            document.getElementById('completedWarning').classList.add('d-none');
            document.getElementById('saveBtn').disabled = true;
        }

        function showLoading() {
            document.getElementById('milestonesContainer').classList.add('d-none');
            document.getElementById('emptyState').classList.add('d-none');
            document.getElementById('loadingIndicator').classList.remove('d-none');
        }

        function showMilestonesContainer() {
            document.getElementById('loadingIndicator').classList.add('d-none');
            document.getElementById('emptyState').classList.add('d-none');
            document.getElementById('completedWarning').classList.add('d-none');
            document.getElementById('milestonesContainer').classList.remove('d-none');
        }

        // CLEANED formatDateForInput - removed excessive logging
        function formatDateForInput(dateString) {
            if (!dateString) return '';

            // Nếu đã đúng format YYYY-MM-DD thì return luôn
            if (typeof dateString === 'string' && dateString.match(/^\d{4}-\d{2}-\d{2}$/)) {
                return dateString;
            }

            // XỬ LÝ DATETIME FORMAT TỪ API: "2025-08-19T17:00:00.000000Z"
            if (typeof dateString === 'string' && dateString.includes('T')) {
                const datePart = dateString.split('T')[0];
                if (datePart.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    return datePart;
                }
            }

            // XỬ LÝ CÁC FORMAT KHÁC - FALLBACK
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) return '';

                const year = date.getUTCFullYear();
                const month = String(date.getUTCMonth() + 1).padStart(2, '0');
                const day = String(date.getUTCDate()).padStart(2, '0');

                return `${year}-${month}-${day}`;
            } catch (error) {
                return '';
            }
        }

        function showAlert(type, message) {
            const alertContainer = document.createElement('div');
            alertContainer.className = `alert alert-${type} alert-dismissible fade show mb-4`;
            alertContainer.innerHTML = `
                            <i class="bi bi-exclamation-triangle me-2"></i>${message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        `;

            // Insert at the top of the dashboard content
            const dashboardContent = document.querySelector('.admin-dashboard-container');
            dashboardContent.insertBefore(alertContainer, dashboardContent.firstChild);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function () {
            showEmptyState();

            // Auto-load batches if semester is selected (default)
            const semesterSelect = document.getElementById('semester_select');
            const urlParams = new URLSearchParams(window.location.search);
            const preselectedBatchId = urlParams.get('batch_id');

            if (semesterSelect.value) {
                // Pass preselectedBatchId directly to the function
                loadBatchesBySemester(preselectedBatchId);
            }
        });
    </script>
@endsection