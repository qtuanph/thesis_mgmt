@extends('layouts.admin_dashboard')

@section('page-title', 'Tạo đợt đồ án mới - Admin')
@section('nav-batches', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-plus-circle me-3"></i>TẠO ĐỢT ĐỒ ÁN MỚI
    </h1>
    <p class="lead text-muted">Thêm đợt đồ án mới cho học kỳ</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Có lỗi xảy ra!</h6>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>Thông tin đợt đồ án mới
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.batches.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="semester_id" class="form-label fw-semibold text-danger">Học kỳ</label>
                            <select class="form-select admin-form-control" 
                                    id="semester_id" 
                                    name="semester_id" 
                                    required
                                    onchange="updateBatchName()">
                                <option value="">-- Chọn học kỳ --</option>
                                @foreach($semesters as $semester)
                                    <option value="{{ $semester->id }}" 
                                            {{ old('semester_id') == $semester->id ? 'selected' : '' }}>
                                        {{ $semester->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="batch_number" class="form-label fw-semibold text-danger">Số đợt</label>
                            <select class="form-select admin-form-control" 
                                    id="batch_number" 
                                    name="batch_number" 
                                    required
                                    onchange="updateBatchName()">
                                <option value="">-- Chọn số đợt --</option>
                                <option value="1" {{ old('batch_number') == '1' ? 'selected' : '' }}>Đợt 1</option>
                                <option value="2" {{ old('batch_number') == '2' ? 'selected' : '' }}>Đợt 2</option>
                                <option value="3" {{ old('batch_number') == '3' ? 'selected' : '' }}>Đợt 3</option>
                            </select>
                            <small class="form-text text-muted">Mỗi học kỳ có tối đa 3 đợt đồ án</small>
                        </div>

                        <div class="col-12">
                            <label for="batch_name" class="form-label fw-semibold text-danger">Tên đợt đồ án</label>
                            <input type="text" 
                                   class="form-control admin-form-control" 
                                   id="batch_name" 
                                   name="batch_name" 
                                   value="{{ old('batch_name') }}" 
                                   required
                                   readonly
                                   placeholder="Tên sẽ được tự động tạo khi chọn học kỳ và số đợt">
                            <div class="form-text">Tên đợt được tự động tạo dựa trên học kỳ và số đợt</div>
                        </div>

                        <!-- CONTAINER CHO BATCH EXISTENCE ALERT -->
                        <div class="col-12">
                            <div id="batchExistenceAlert" style="display: none;"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-semibold text-danger">Ngày bắt đầu</label>
                            <input type="date" 
                                   class="form-control admin-form-control" 
                                   id="start_date" 
                                   name="start_date" 
                                   value="{{ old('start_date') }}" 
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label for="end_date" class="form-label fw-semibold text-danger">Ngày kết thúc</label>
                            <input type="date" 
                                   class="form-control admin-form-control" 
                                   id="end_date" 
                                   name="end_date" 
                                   value="{{ old('end_date') }}" 
                                   required>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn admin-btn-red btn-lg" id="submitBtn">
                            <i class="bi bi-plus-circle me-2"></i>Tạo đợt đồ án mới
                        </button>
                        <a href="{{ route('admin.batches.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// FIX: Auto-generate batch name với parsing đúng
function updateBatchName() {
    const semesterSelect = document.getElementById('semester_id');
    const batchNumberSelect = document.getElementById('batch_number');
    const batchNameInput = document.getElementById('batch_name');
    
    if (!semesterSelect || !batchNumberSelect || !batchNameInput) {
        console.error('Missing elements for batch name generation');
        return;
    }
    
    const semesterId = semesterSelect.value;
    const batchNumber = batchNumberSelect.value;
    
    console.log('=== UPDATING BATCH NAME ===');
    console.log('Semester ID:', semesterId, 'Batch Number:', batchNumber);
    
    if (semesterId && batchNumber) {
        const selectedOption = semesterSelect.options[semesterSelect.selectedIndex];
        const semesterText = selectedOption.textContent || selectedOption.innerText;
        
        // FIX: PARSE ĐÚNG FORMAT "Học kỳ 1 - Năm học 2025-2026"
        console.log('Raw semester text:', semesterText);
        
        // Split by " - " để tách semester và academic year
        const parts = semesterText.split(' - ');
        if (parts.length >= 2) {
            const semesterPart = parts[0].trim(); // "Học kỳ 1"
            const yearPart = parts[1].trim(); // "Năm học 2025-2026"
            
            // Lấy academic year từ "Năm học 2025-2026" -> "2025-2026"
            const academicYear = yearPart.replace('Năm học ', '');
            
            // FIX: TẠO TÊN ĐÚNG FORMAT
            const generatedName = `Đợt ${batchNumber} ${semesterPart} ${academicYear}`;
            batchNameInput.value = generatedName;
            
            console.log('Generated batch name:', generatedName);
            console.log('Parsed parts:', {
                semester: semesterPart,
                academicYear: academicYear,
                finalName: generatedName
            });
        } else {
            console.error('Cannot parse semester text:', semesterText);
            // Fallback
            batchNameInput.value = `Đợt ${batchNumber} - ${semesterText}`;
        }
        
        // Trigger existence check
        checkBatchExistence();
    }
}

// FIX: Batch existence check với better error handling
function checkBatchExistence() {
    const semesterSelect = document.getElementById('semester_id');
    const batchNumberSelect = document.getElementById('batch_number');
    const alertContainer = document.getElementById('batchExistenceAlert');
    const submitBtn = document.getElementById('submitBtn');
    
    if (!semesterSelect || !batchNumberSelect) {
        console.error('Missing core elements for batch check');
        return;
    }
    
    // Tạo alert container nếu không có
    let actualAlertContainer = alertContainer;
    if (!actualAlertContainer) {
        actualAlertContainer = document.createElement('div');
        actualAlertContainer.id = 'batchExistenceAlert';
        actualAlertContainer.className = 'col-12 mt-3';
        actualAlertContainer.style.display = 'none';
        
        // Insert after batch_name input
        const batchNameCol = document.querySelector('input[name="batch_name"]').closest('.col-12');
        batchNameCol.insertAdjacentElement('afterend', actualAlertContainer);
    }
    
    let actualSubmitBtn = submitBtn || document.querySelector('button[type="submit"]');
    
    const semesterId = semesterSelect.value;
    const batchNumber = batchNumberSelect.value;
    
    console.log('=== CHECKING BATCH EXISTENCE ===');
    console.log('Semester ID:', semesterId, 'Batch Number:', batchNumber);
    
    // Reset state
    actualAlertContainer.style.display = 'none';
    if (actualSubmitBtn) {
        actualSubmitBtn.disabled = false;
    }
    
    if (!semesterId || !batchNumber) {
        console.log('Missing parameters, skipping check');
        return;
    }
    
    // Show loading
    actualAlertContainer.innerHTML = `
        <div class="alert alert-info">
            <i class="bi bi-hourglass-split me-2"></i>Đang kiểm tra đợt đồ án...
        </div>
    `;
    actualAlertContainer.style.display = 'block';
    
    // FIX: Sử dụng route name với proper URL
    const checkUrl = `{{ route('admin.batches.check-exists') }}?semester_id=${semesterId}&batch_number=${batchNumber}`;
    console.log('Checking URL:', checkUrl);
    
    fetch(checkUrl, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('=== API RESPONSE ===');
        console.log('Full response:', data);
        
        if (data.exists) {
            // BATCH ĐÃ TỒN TẠI
            console.log('Batch exists:', data.batch);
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
            console.log('Batch does not exist, can create');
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
        console.error('=== FETCH ERROR ===');
        console.error('Error details:', error);
        
        actualAlertContainer.innerHTML = `
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>⚠️ Lỗi kiểm tra: ${error.message}
                <br><small>Vui lòng thử lại hoặc tạo đợt trực tiếp.</small>
            </div>
        `;
        actualAlertContainer.style.display = 'block';
        
        // Cho phép submit trong trường hợp lỗi API
        if (actualSubmitBtn) {
            actualSubmitBtn.disabled = false;
            actualSubmitBtn.innerHTML = '<i class="bi bi-plus-circle me-2"></i>Tạo đợt đồ án mới';
        }
    });
}

// Event listeners với error handling
document.addEventListener('DOMContentLoaded', function() {
    const semesterSelect = document.getElementById('semester_id');
    const batchNumberSelect = document.getElementById('batch_number');
    
    if (semesterSelect) {
        semesterSelect.addEventListener('change', function() {
            updateBatchName();
        });
    } else {
        console.error('Semester select element not found');
    }
    
    if (batchNumberSelect) {
        batchNumberSelect.addEventListener('change', function() {
            updateBatchName();
        });
    } else {
        console.error('Batch number select element not found');
    }
    
    // Initial check if both values are selected
    if (semesterSelect?.value && batchNumberSelect?.value) {
        updateBatchName();
    }
});

// Additional defensive coding
window.addEventListener('error', function(e) {
    if (e.message.includes('Cannot read properties of null')) {
        console.error('Null pointer error caught:', e.message);
        console.error('This usually means DOM elements are not ready yet');
    }
});
</script>

@endsection