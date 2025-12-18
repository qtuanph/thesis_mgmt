@extends('layouts.admin_layout')

@section('page-title', 'Phân công đồ án')
@section('nav-allocation', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Bảng phân công hướng dẫn</h1>
            <div class="breadcrumb-text">Quản trị / Phân công</div>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.allocation.index') }}" method="GET">
                <select name="batch_id" class="form-select" onchange="this.form.submit()" style="min-width: 250px;">
                    <option value="">-- Chọn đợt đồ án --</option>
                    @foreach($batches as $b)
                        <option value="{{ $b->id }}" {{ isset($batch) && $batch->id == $b->id ? 'selected' : '' }}>
                            {{ $b->name }} ({{ $b->code }})
                        </option>
                    @endforeach
                </select>
            </form>
            
            @if(isset($stats['unassigned']) && $stats['unassigned'] > 0 && isset($canAllocate) && $canAllocate)
                <form id="autoAssignForm" action="{{ route('admin.allocation.auto-assign', $batch->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary-clean" onclick="console.log('Button clicked!'); return true;">
                        <i class="bi bi-lightning-charge me-1"></i> Phân công tự động
                    </button>
                </form>

            @else
                @if(isset($batch))
                    <span class="text-muted small">
                        @if(!isset($canAllocate) || !$canAllocate)
                            <i class="bi bi-clock text-warning"></i> Chưa đến thời gian phân công
                        @elseif(isset($stats['unassigned']) && $stats['unassigned'] == 0)
                            <i class="bi bi-check-circle text-success"></i> Đã phân công hết
                        @endif
                    </span>
                @endif
            @endif

            <!-- Export Excel Button -->
             @if($batch)
             <div class="dropdown">
                 <button class="btn btn-success-clean dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                     <i class="bi bi-file-earmark-excel me-1"></i> Xuất Excel
                 </button>
                 <div class="dropdown-menu p-3 shadow" style="min-width: 300px;">
                     <form action="{{ route('admin.allocation.export') }}" method="GET">
                         <input type="hidden" name="batch_id" value="{{ $batch->id }}">
                         <div class="mb-3">
                             <label class="form-label fw-bold small">Chọn Ngành:</label>
                             <select name="major" class="form-select form-select-sm">
                                 <option value="all">Tất cả ngành</option>
                                 @foreach(\App\Models\User::getMajorNames() as $code => $name)
                                     <option value="{{ $code }}">{{ $name }}</option>
                                 @endforeach
                             </select>
                         </div>
                         <button type="submit" class="btn btn-success btn-sm w-100">
                             <i class="bi bi-download me-1"></i> Tải xuống
                         </button>
                     </form>
                 </div>
             </div>
             @endif
        </div>
    </div>

    @if($batch)
    <div class="mt-3 pt-3 border-top-soft">
        <div class="row g-2">
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Tổng sinh viên</div>
                     <div class="fw-semibold text-primary icon-2rem">{{ $stats['total_students'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Đã phân công</div>
                     <div class="fw-semibold text-success icon-2rem">{{ $stats['assigned'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Chưa phân công</div>
                     <div class="fw-semibold text-warning icon-2rem">{{ $stats['unassigned'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Trung bình / GV</div>
                     <div class="fw-semibold text-info icon-2rem">{{ $stats['avg_load'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@if(!$batch)
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle me-2"></i>Vui lòng chọn đợt đồ án để xem bảng phân công.
    </div>
@else

    <!-- Info / Actions -->
    @if(isset($canAllocate) && !$canAllocate)
        <div class="alert alert-warning d-flex align-items-center mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <strong>Chưa đến thời gian phân công hoặc thời gian đã kết thúc!</strong>
                @if(isset($allocationMilestone))
                    <div class="small">Lịch phân công: {{ $allocationMilestone->start_date }} đến {{ $allocationMilestone->end_date }}</div>
                @else
                    <div class="small">Chưa cấu hình lịch phân công cho đợt này.</div>
                @endif
            </div>
        </div>
    @endif

    <div class="card-clean">
        <div class="card-header-clean">
            <div class="section-title">Danh sách sinh viên & Kết quả phân công</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Sinh viên</th>
                            <th>Lớp/Ngành</th>
                            <th>NV 1</th>
                            <th>NV 2</th>
                            <th>GVHD 1 (Chính)</th>
                            <th>GVHD 2 (Phụ)</th>
                            <th>Trạng thái</th>
                            <th class="text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($students->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Chưa có sinh viên nào trong đợt này.
                                </td>
                            </tr>
                        @else
                            @foreach($students as $student)
                                @php
                                    $aspiration = $student->aspirations ? $student->aspirations->first() : null;
                                    $project = $student->projects;
                                    $assigned = $project ? $project->supervisor1 : null;
                                    $assigned2 = $project ? $project->supervisor2 : null;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-40 bg-brand-soft rounded-circle text-brand fw-bold d-flex justify-content-center align-items-center me-3">
                                                {{ substr($student->display_name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold fs-0875">{{ $student->display_name }}</h6>
                                                <small class="text-muted">{{ $student->username }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fs-0875">{{ $student->class }}</div>
                                        <small class="text-muted">{{ $student->major }}</small>
                                    </td>
                                    <td>
                                        <span class="small text-muted fw-bold">{{ $aspiration->lecturer1?->display_name ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $aspiration->lecturer2?->display_name ?? '-' }}</span>
                                    </td>
                                    <td>
                                        @if($assigned)
                                            <div class="d-flex align-items-center text-success">
                                                <i class="bi bi-person-check-fill me-2"></i>
                                                <span class="fw-bold fs-0875">{{ $assigned->display_name }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fs-0875">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assigned2)
                                            <div class="d-flex align-items-center text-primary">
                                                <i class="bi bi-person-plus-fill me-2"></i>
                                                <span class="fw-bold fs-0875">{{ $assigned2->display_name }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fs-0875 fst-italic">Không có</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assigned || $assigned2)
                                            <span class="badge badge-verified">Đã phân công</span>
                                        @else 
                                            <span class="badge badge-unverified">Chưa phân công</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-secondary-clean" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#assignModal{{ $student->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <!-- Manual Assign Modal -->
                                        <div class="modal fade" id="assignModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content text-start rounded-12">
                                                    <div class="modal-header border-bottom-soft">
                                                        <h5 class="modal-title fs-0875 fw-bold">Phân công cho: {{ $student->display_name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('admin.allocation.manual-assign', $batch->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                        <div class="modal-body">
                                                            @if($aspiration)
                                                                <div class="mb-3 p-3 bg-brand-soft rounded-2 border border-brand border-opacity-25">
                                                                    <label class="form-label fw-bold text-brand small text-uppercase mb-2">
                                                                        <i class="bi bi-heart me-1"></i>Nguyện vọng sinh viên
                                                                    </label>
                                                                    <div class="d-flex justify-content-between small mb-1">
                                                                        <span class="text-muted-600">Nguyện vọng 1:</span>
                                                                        <span class="fw-bold">{{ $aspiration->lecturer1?->display_name ?? 'Không chọn' }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between small">
                                                                        <span class="text-muted-600">Nguyện vọng 2:</span>
                                                                        <span class="fw-bold">{{ $aspiration->lecturer2?->display_name ?? 'Không chọn' }}</span>
                                                                    </div>
                                                                    @if($aspiration->note)
                                                                        <div class="mt-2 text-muted small fst-italic border-top-soft pt-2">
                                                                            <i class="bi bi-quote me-1"></i>{{ $aspiration->note }}
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endif

                                                            <div class="mb-3">
                                                                <label class="form-label">GVHD 1 (Chính)</label>
                                                                <select name="lecturer_id_1" class="form-select">
                                                                    <option value="">-- Chọn Giảng viên --</option>
                                                                    @foreach($lecturers as $lec)
                                                                        <option value="{{ $lec->id }}" 
                                                                            {{ ($assigned && $assigned->id == $lec->id) ? 'selected' : '' }}>
                                                                            {{ $lec->display_name }} (Đang hướng dẫn: {{ $lec->assigned_count }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">GVHD 2 (Phụ)</label>
                                                                <select name="lecturer_id_2" class="form-select">
                                                                    <option value="">-- Không phân công --</option>
                                                                    @foreach($lecturers as $lec)
                                                                        <option value="{{ $lec->id }}" 
                                                                            {{ ($assigned2 && $assigned2->id == $lec->id) ? 'selected' : '' }}>
                                                                            {{ $lec->display_name }} (Đang hướng dẫn: {{ $lec->assigned_count }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-top-soft bg-body-tertiary">
                                                            <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                                                            <button type="submit" class="btn btn-primary-clean">Lưu phân công</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

</div>

@if(session('auto_assign_log'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.group("🚀 SYSTEM LOG: TIẾN TRÌNH PHÂN CÔNG TỰ ĐỘNG");
            const logs = {!! json_encode(session('auto_assign_log')) !!};
            if(Array.isArray(logs)) {
                logs.forEach(msg => console.log(msg));
            } else {
                console.log(logs);
            }
            console.groupEnd();
            // alert("Hệ thống đã ghi log chi tiết vào Console (F12).");
        });
    </script>
@endif
    <!-- Allocation Progress Modal -->
    <div class="modal fade" id="allocationProgressModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white border-bottom-0">
                    <h5 class="modal-title font-monospace">
                        <i class="bi bi-terminal-fill me-2 text-success"></i>SYSTEM PROCESS
                    </h5>
                    <!-- No close button during process -->
                </div>
                <div class="modal-body bg-dark p-0">
                    <!-- Progress Section -->
                    <div class="p-4 border-bottom border-secondary">
                        <h6 class="text-white-50 mb-2 font-monospace" id="progressStatus">Initializing...</h6>
                        <div class="progress" style="height: 25px; background-color: #2d2d2d;">
                            <div id="allocationProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%">0%</div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 text-white-50 font-monospace small">
                            <span id="processedCount">0/0 processed</span>
                            <span id="timeElapsed">00:00</span>
                        </div>
                    </div>
                    
                    <!-- Terminal Logs -->
                    <div class="terminal-logs p-3 font-monospace small" style="height: 300px; overflow-y: auto; background-color: #0d1117; color: #c9d1d9;">
                        <div id="logContainer">
                            <div class="mb-1"><span class="text-secondary">[SYSTEM]</span> Ready to start allocation...</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-dark border-top-0">
                    <button type="button" class="btn btn-outline-light btn-sm font-monospace" id="btnCloseModal" style="display: none;" onclick="window.location.reload()">
                        Close & Reload
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Streaming Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('autoAssignForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    startAllocationStream(this.action + '/stream');
                });
            }
        });

        async function startAllocationStream(url) {
            // 1. Show Modal
            const modalEl = document.getElementById('allocationProgressModal');
            const modal = new bootstrap.Modal(modalEl);
            modal.show();

            // Elements
            const progressBar = document.getElementById('allocationProgressBar');
            const statusLabel = document.getElementById('progressStatus');
            const processedLabel = document.getElementById('processedCount');
            const logContainer = document.getElementById('logContainer');
            const btnClose = document.getElementById('btnCloseModal');
            
            // Reset
            progressBar.style.width = '0%';
            progressBar.textContent = '0%';
            logContainer.innerHTML = '';
            
            // Time tracking
            let startTime = Date.now();
            const timerInterval = setInterval(() => {
                const diff = Math.floor((Date.now() - startTime) / 1000);
                const mins = Math.floor(diff / 60).toString().padStart(2, '0');
                const secs = (diff % 60).toString().padStart(2, '0');
                document.getElementById('timeElapsed').textContent = `${mins}:${secs}`;
            }, 1000);

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'text/event-stream',
                    },
                });

                if (!response.ok) throw new Error('Network error: ' + response.statusText);

                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                
                while (true) {
                    const { value, done } = await reader.read();
                    if (done) break;
                    
                    const chunk = decoder.decode(value, { stream: true });
                    const lines = chunk.split('\n\n');
                    
                    lines.forEach(line => {
                        if (line.startsWith('data: ')) {
                            const jsonStr = line.replace('data: ', '');
                            try {
                                const data = JSON.parse(jsonStr);
                                handleStreamData(data);
                            } catch (e) {
                                console.error('Parse error', e); 
                            }
                        }
                    });
                }

            } catch (error) {
                console.error('Stream Error:', error);
                logToTerminal('ERROR: ' + error.message, 'text-danger');
                clearInterval(timerInterval);
                btnClose.style.display = 'block';
            }
            
            function handleStreamData(data) {
                // Update Log
                const time = new Date().toLocaleTimeString('vi-VN', {hour12: false});
                
                if (data.type === 'start') {
                    processedLabel.textContent = `0/${data.total} processed`;
                    logToTerminal(`[${time}] ${data.message}`, 'text-info');
                } 
                else if (data.type === 'progress') {
                    progressBar.style.width = `${data.percent}%`;
                    progressBar.textContent = `${data.percent}%`;
                    statusLabel.textContent = `Processing... ${data.percent}%`;
                    if (data.current) processedLabel.textContent = `${data.current} processed`;
                    
                    logToTerminal(`[${time}] ${data.message}`);
                }
                else if (data.type === 'info') {
                     logToTerminal(`[${time}] ${data.message}`, 'text-warning');
                }
                else if (data.type === 'complete') {
                    progressBar.style.width = '100%';
                    progressBar.classList.remove('progress-bar-animated');
                    progressBar.classList.add('bg-success');
                    statusLabel.textContent = 'Completed!';
                    logToTerminal(`[${time}] ${data.message}`, 'text-success fw-bold');
                    
                    clearInterval(timerInterval);
                    
                    // Auto reload after 2s
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                }
                else if (data.type === 'error') {
                    logToTerminal(`[${time}] ERROR: ${data.message}`, 'text-danger fw-bold');
                    clearInterval(timerInterval);
                    btnClose.style.display = 'block';
                }
            }
            
            function logToTerminal(msg, className = '') {
                const div = document.createElement('div');
                div.className = `mb-1 ${className}`;
                div.textContent = msg;
                logContainer.appendChild(div);
                logContainer.parentElement.scrollTop = logContainer.parentElement.scrollHeight;
            }
        }
    </script>
@endsection
