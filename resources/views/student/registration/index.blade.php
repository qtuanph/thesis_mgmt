@extends('layouts.student_dashboard')

@section('page-title', 'Đăng ký đồ án')
@section('nav-register', 'active')

@section('dashboard-content')

    <style>
        :root {
            --reg-primary: #003087;
            --reg-secondary: #0047b3;
            --reg-success: #28a745;
            --reg-warning: #ffc107;
            --reg-light: #f8f9ff;
            --reg-border: #e6f0ff;
        }

        .registration-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .reg-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            padding-bottom: 2rem;
        }

        .reg-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
            border-radius: 2px;
        }

        .reg-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--reg-primary);
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .reg-subtitle {
            font-size: 1.1rem;
            color: #6c757d;
            font-weight: 400;
            line-height: 1.6;
        }

        /* STEP PROGRESS BAR */
        .step-progress {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .step-progress::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 20%;
            right: 20%;
            height: 3px;
            background: #e9ecef;
            z-index: 1;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
            min-width: 120px;
        }

        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
            border: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .step-circle.completed {
            background: var(--reg-success);
            color: white;
            box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2);
        }

        .step-circle.active {
            background: var(--reg-primary);
            color: white;
            box-shadow: 0 0 0 4px rgba(0, 48, 135, 0.2);
            animation: pulse-step 2s infinite;
        }

        .step-circle.pending {
            background: #f8f9fa;
            color: #6c757d;
            border-color: #dee2e6;
        }

        @keyframes pulse-step {
            0% {
                box-shadow: 0 0 0 4px rgba(0, 48, 135, 0.2);
            }

            50% {
                box-shadow: 0 0 0 8px rgba(0, 48, 135, 0.1);
            }

            100% {
                box-shadow: 0 0 0 4px rgba(0, 48, 135, 0.2);
            }
        }

        .step-label {
            font-size: 0.85rem;
            font-weight: 600;
            text-align: center;
            color: #495057;
            line-height: 1.3;
        }

        .step-item.active .step-label {
            color: var(--reg-primary);
        }

        .step-item.completed .step-label {
            color: var(--reg-success);
        }

        /* MAIN CONTENT CARD */
        .reg-main-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 48, 135, 0.08);
            border: 1px solid var(--reg-border);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .reg-card-header {
            background: linear-gradient(135deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
            padding: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .reg-card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20px;
            width: 100px;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(15deg);
        }

        .reg-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .reg-card-subtitle {
            opacity: 0.9;
            font-size: 1rem;
            margin: 0;
        }

        .reg-card-body {
            padding: 2.5rem;
        }

        /* FORM STYLES */
        .reg-form-group {
            margin-bottom: 2rem;
        }

        .reg-form-label {
            font-weight: 600;
            color: var(--reg-primary);
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }

        .reg-form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafbfc;
        }

        .reg-form-control:focus {
            border-color: var(--reg-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 48, 135, 0.15);
            background: white;
            outline: none;
        }

        .reg-form-text {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #6c757d;
        }

        /* LECTURER SELECTION CARDS */
        .lecturer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .lecturer-card {
            border: 2px solid #e9ecef;
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .lecturer-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: transparent;
            transition: all 0.3s ease;
        }

        .lecturer-card:hover {
            border-color: var(--reg-primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 48, 135, 0.15);
        }

        .lecturer-card:hover::before {
            background: linear-gradient(90deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
        }

        .lecturer-card.selected {
            border-color: var(--reg-primary);
            background: linear-gradient(135deg, #f8f9ff 0%, #e6f0ff 100%);
            box-shadow: 0 8px 25px rgba(0, 48, 135, 0.2);
        }

        .lecturer-card.selected::before {
            background: linear-gradient(90deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
        }

        .lecturer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .lecturer-name {
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.25rem;
            font-size: 1.1rem;
        }

        .lecturer-dept {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* ACTION BUTTONS */
        .reg-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        .reg-btn {
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .reg-btn-primary {
            background: linear-gradient(135deg, var(--reg-primary) 0%, var(--reg-secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 48, 135, 0.3);
        }

        .reg-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 48, 135, 0.4);
            color: white;
        }

        .reg-btn-secondary {
            background: #f8f9fa;
            color: #6c757d;
            border: 2px solid #e9ecef;
        }

        .reg-btn-secondary:hover {
            background: #e9ecef;
            color: #495057;
        }

        /* COMPLETED STATUS */
        .completed-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--reg-success);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .registration-container {
                margin: 0 1rem;
            }

            .reg-title {
                font-size: 2rem;
            }

            .step-progress {
                margin-bottom: 2rem;
            }

            .step-item {
                min-width: 80px;
            }

            .step-circle {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .reg-card-body {
                padding: 1.5rem;
            }

            .lecturer-grid {
                grid-template-columns: 1fr;
            }

            .reg-actions {
                flex-direction: column;
                gap: 1rem;
            }

            .reg-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="registration-container">
        <!-- HEADER -->
        <div class="reg-header">
            <h1 class="reg-title">
                <i class="bi bi-mortarboard-fill me-3"></i>
                Đăng ký Đồ án Tốt nghiệp
            </h1>
            <p class="reg-subtitle">
                Hoàn thành 3 bước đơn giản để bắt đầu hành trình đồ án của bạn.<br>
                Hệ thống sẽ hướng dẫn bạn từng bước một cách chi tiết.
            </p>
        </div>

        <!-- STEP PROGRESS -->
        <div class="step-progress">
            <div
                class="step-item {{ $registrationStep === 'batch_selection' ? 'active' : ($registrationStep !== 'batch_selection' ? 'completed' : 'pending') }}">
                <div
                    class="step-circle {{ $registrationStep === 'batch_selection' ? 'active' : ($registrationStep !== 'batch_selection' ? 'completed' : 'pending') }}">
                    @if($registrationStep !== 'batch_selection')
                        <i class="bi bi-check-lg"></i>
                    @else
                        1
                    @endif
                </div>
                <div class="step-label">Chọn đợt<br>đồ án</div>
            </div>

            <div
                class="step-item {{ $registrationStep === 'supervisor_selection' ? 'active' : ($registrationStep === 'completed' ? 'completed' : 'pending') }}">
                <div
                    class="step-circle {{ $registrationStep === 'supervisor_selection' ? 'active' : ($registrationStep === 'completed' ? 'completed' : 'pending') }}">
                    @if($registrationStep === 'completed')
                        <i class="bi bi-check-lg"></i>
                    @elseif($registrationStep === 'supervisor_selection')
                        2
                    @else
                        2
                    @endif
                </div>
                <div class="step-label">Chọn giảng viên<br>hướng dẫn</div>
            </div>

            <div class="step-item pending">
                <div class="step-circle pending">3</div>
                <div class="step-label">Đăng ký<br>đề tài</div>
            </div>
        </div>

        <!-- ALERTS -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-x-circle-fill me-2"></i>
                <strong>Có lỗi xảy ra:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        @if($registrationStep === 'batch_selection')
            <!-- BƯỚC 1: CHỌN ĐỢT ĐỒ ÁN -->
            <div class="reg-main-card">
                <div class="reg-card-header">
                    <h2 class="reg-card-title">
                        <i class="bi bi-calendar-check"></i>
                        Bước 1: Chọn đợt đồ án
                    </h2>
                    <p class="reg-card-subtitle">Chọn đợt đồ án phù hợp với kế hoạch học tập của bạn</p>
                </div>
                <div class="reg-card-body">
                    <form action="{{ route('student.register.batch') }}" method="POST">
                        @csrf

                        <div class="reg-form-group">
                            <label for="batch_id" class="reg-form-label">
                                <i class="bi bi-bookmark-check me-2"></i>
                                Đợt đồ án khả dụng
                            </label>
                            <select class="form-select reg-form-control" id="batch_id" name="batch_id" required>
                                <option value="">-- Chọn đợt đồ án phù hợp --</option>
                                @foreach($availableBatches as $batch)
                                    <option value="{{ $batch->id }}">
                                        {{ $batch->name }} ({{ $batch->semester->name }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="reg-form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Mỗi sinh viên chỉ được đăng ký một đợt đồ án duy nhất
                            </div>
                        </div>

                        <div class="reg-actions">
                            <a href="{{ route('student.dashboard') }}" class="reg-btn reg-btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Về Dashboard
                            </a>
                            <button type="submit" class="reg-btn reg-btn-primary">
                                Tiếp tục - Chọn GVHD <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        @elseif($registrationStep === 'supervisor_selection')
            <!-- BƯỚC 2: CHỌN GIẢNG VIÊN HƯỚNG DẪN -->
            <div class="reg-main-card">
                <div class="reg-card-header">
                    <h2 class="reg-card-title">
                        <i class="bi bi-people"></i>
                        Bước 2: Chọn giảng viên hướng dẫn
                    </h2>
                    <p class="reg-card-subtitle">Chọn GVHD chính và GVHD phụ (tùy chọn) cho đồ án của bạn</p>
                </div>
                <div class="reg-card-body">
                    <div class="completed-badge mb-4">
                        <i class="bi bi-check-circle-fill"></i>
                        Đã hoàn thành: Đăng ký đợt "{{ $studentBatch->batch->name }}"
                    </div>

                    <form action="{{ route('student.register.supervisor') }}" method="POST" id="supervisorForm">
                        @csrf

                        <div class="reg-form-group">
                            <label class="reg-form-label">
                                <i class="bi bi-person-fill-check me-2"></i>
                                Giảng viên hướng dẫn chính <span class="text-danger">*</span>
                            </label>
                            <div class="lecturer-grid">
                                @foreach($lecturers as $lecturer)
                                    <div class="lecturer-card" onclick="selectSupervisor(1, {{ $lecturer->id }})">
                                        <input type="radio" name="supervisor_id1" value="{{ $lecturer->id }}"
                                            id="supervisor1_{{ $lecturer->id }}" style="display: none;">
                                        <div class="lecturer-avatar">
                                            {{ strtoupper(substr($lecturer->display_name ?? $lecturer->username, 0, 1)) }}
                                        </div>
                                        <div class="lecturer-name">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                        <div class="lecturer-dept">{{ $lecturer->department ?? 'Khoa CNTT' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="reg-form-group">
                            <label class="reg-form-label">
                                <i class="bi bi-person-plus me-2"></i>
                                Giảng viên hướng dẫn phụ (tùy chọn)
                            </label>
                            <div class="lecturer-grid">
                                <div class="lecturer-card selected" onclick="selectSupervisor(2, null)">
                                    <input type="radio" name="supervisor_id2" value="" id="supervisor2_none"
                                        style="display: none;" checked>
                                    <div class="lecturer-avatar" style="background: #6c757d;">
                                        <i class="bi bi-x-lg"></i>
                                    </div>
                                    <div class="lecturer-name">Không chọn GVHD phụ</div>
                                    <div class="lecturer-dept">Chỉ có 1 giảng viên hướng dẫn</div>
                                </div>
                                @foreach($lecturers as $lecturer)
                                    <div class="lecturer-card" onclick="selectSupervisor(2, {{ $lecturer->id }})">
                                        <input type="radio" name="supervisor_id2" value="{{ $lecturer->id }}"
                                            id="supervisor2_{{ $lecturer->id }}" style="display: none;">
                                        <div class="lecturer-avatar">
                                            {{ strtoupper(substr($lecturer->display_name ?? $lecturer->username, 0, 1)) }}
                                        </div>
                                        <div class="lecturer-name">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                        <div class="lecturer-dept">{{ $lecturer->department ?? 'Khoa CNTT' }}</div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="reg-form-text">
                                <i class="bi bi-lightbulb me-1"></i>
                                GVHD phụ giúp hỗ trợ thêm chuyên môn cho đồ án của bạn
                            </div>
                        </div>

                        <div class="reg-actions">
                            <a href="{{ route('student.dashboard') }}" class="reg-btn reg-btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Về Dashboard
                            </a>
                            <button type="submit" class="reg-btn reg-btn-primary">
                                Tiếp tục - Đăng ký đề tài <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <script>
        // CLEANED - Removed debug logs and console outputs
        function updateBatchName() {
            const semesterSelect = document.getElementById('semester_id');
            const batchNumberSelect = document.getElementById('batch_number');
            const batchNameInput = document.getElementById('batch_name');

            if (!semesterSelect || !batchNumberSelect || !batchNameInput) return;

            const semesterId = semesterSelect.value;
            const batchNumber = batchNumberSelect.value;

            if (semesterId && batchNumber) {
                const selectedOption = semesterSelect.options[semesterSelect.selectedIndex];
                const semesterText = selectedOption.textContent || selectedOption.innerText;

                const parts = semesterText.split(' - ');
                if (parts.length >= 2) {
                    const semesterPart = parts[0].trim();
                    const yearPart = parts[1].trim();
                    const academicYear = yearPart.replace('Năm học ', '');
                    const generatedName = `Đợt ${batchNumber} ${semesterPart} ${academicYear}`;
                    batchNameInput.value = generatedName;
                } else {
                    batchNameInput.value = `Đợt ${batchNumber} - ${semesterText}`;
                }

                checkBatchExistence();
            }
        }

        function checkBatchExistence() {
            const semesterSelect = document.getElementById('semester_id');
            const batchNumberSelect = document.getElementById('batch_number');
            const alertContainer = document.getElementById('batchExistenceAlert');
            const submitBtn = document.getElementById('submitBtn');

            if (!semesterSelect || !batchNumberSelect) return;

            let actualAlertContainer = alertContainer;
            if (!actualAlertContainer) {
                actualAlertContainer = document.createElement('div');
                actualAlertContainer.id = 'batchExistenceAlert';
                actualAlertContainer.className = 'col-12 mt-3';
                actualAlertContainer.style.display = 'none';

                const batchNameCol = document.querySelector('input[name="batch_name"]').closest('.col-12');
                batchNameCol.insertAdjacentElement('afterend', actualAlertContainer);
            }

            let actualSubmitBtn = submitBtn || document.querySelector('button[type="submit"]');

            const semesterId = semesterSelect.value;
            const batchNumber = batchNumberSelect.value;

            // Reset state
            actualAlertContainer.style.display = 'none';
            if (actualSubmitBtn) {
                actualSubmitBtn.disabled = false;
            }

            if (!semesterId || !batchNumber) return;

            // Show loading
            actualAlertContainer.innerHTML = `
                            <div class="alert alert-info">
                                <i class="bi bi-hourglass-split me-2"></i>Đang kiểm tra đợt đồ án...
                            </div>
                        `;
            actualAlertContainer.style.display = 'block';

            const checkUrl = `{{ route('admin.batches.check-exists') }}?semester_id=${semesterId}&batch_number=${batchNumber}`;

            fetch(checkUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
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
                    if (data.exists) {
                        // BATCH ĐÃ TỒN TẠI
                        actualAlertContainer.innerHTML = `
                                    <div class="alert alert-danger">
                                        <h6 class="alert-heading">
                                            <i class="bi bi-exclamation-triangle me-2"></i>❌ Đợt ${data.batch.code} đã tồn tại!
                                        </h6>
                                        <div class="mb-2">
                                            <strong>Tên:</strong> ${data.batch.name}<br>
                                            <strong>Thời gian:</strong> ${data.batch.start_date_formatted} - ${data.batch.end_date_formatted}<br>
                                            <strong>Số milestones:</strong> ${data.batch.milestones_count || 0}
                                        </div>
                                        <small class="text-muted">⚠️ Vui lòng chọn số đợt khác hoặc <a href="/admin/batches/${data.batch.id}/edit" class="alert-link">chỉnh sửa đợt đã có</a>.</small>
                                    </div>
                                `;
                        if (actualSubmitBtn) {
                            actualSubmitBtn.disabled = true;
                            actualSubmitBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Không thể tạo - Đã tồn tại';
                        }
                    } else {
                        // BATCH CHƯA TỒN TẠI
                        actualAlertContainer.innerHTML = `
                                    <div class="alert alert-success">
                                        <i class="bi bi-check-circle me-2"></i>✅ Đợt ${batchNumber} chưa tồn tại trong học kỳ này. Có thể tạo mới!
                                    </div>
                                `;
                        if (actualSubmitBtn) {
                            actualSubmitBtn.disabled = false;
                            actualSubmitBtn.innerHTML = '<i class="bi bi-plus-circle me-2"></i>Tạo đợt đồ án mới';
                        }
                    }

                    actualAlertContainer.style.display = 'block';
                })
                .catch(error => {
                    actualAlertContainer.innerHTML = `
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle me-2"></i>⚠️ Lỗi kiểm tra: ${error.message}
                                    <br><small>Vui lòng thử lại hoặc tạo đợt trực tiếp.</small>
                                </div>
                            `;
                    actualAlertContainer.style.display = 'block';

                    if (actualSubmitBtn) {
                        actualSubmitBtn.disabled = false;
                        actualSubmitBtn.innerHTML = '<i class="bi bi-plus-circle me-2"></i>Tạo đợt đồ án mới';
                    }
                });
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function () {
            const semesterSelect = document.getElementById('semester_id');
            const batchNumberSelect = document.getElementById('batch_number');

            if (semesterSelect) {
                semesterSelect.addEventListener('change', updateBatchName);
            }

            if (batchNumberSelect) {
                batchNumberSelect.addEventListener('change', updateBatchName);
            }

            if (semesterSelect?.value && batchNumberSelect?.value) {
                updateBatchName();
            }
        });

        function selectSupervisor(slot, lecturerId) {
            // slot = 1 (GVHD chính) hoặc 2 (GVHD phụ)
            // lecturerId có thể null = không chọn GVHD phụ

            // Bỏ selected của tất cả card trong slot đó
            document.querySelectorAll(`.lecturer-card`).forEach(card => {
                if (card.closest(`[onclick*="selectSupervisor(${slot},"]`)) {
                    card.classList.remove('selected');
                }
            });

            // Nếu có lecturerId thì check input tương ứng
            if (lecturerId) {
                const input = document.getElementById(`supervisor${slot}_${lecturerId}`);
                if (input) {
                    input.checked = true;
                    input.closest('.lecturer-card').classList.add('selected');
                }
            } else {
                // Nếu chọn "Không chọn GVHD phụ"
                const input = document.getElementById(`supervisor2_none`);
                if (input) {
                    input.checked = true;
                    input.closest('.lecturer-card').classList.add('selected');
                }
            }
        }

    </script>

@endsection