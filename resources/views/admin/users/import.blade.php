@extends('layouts.admin_layout')

@section('page-title', 'Nhập danh sách sinh viên')
@section('nav-users-import', 'active')

@section('dashboard-content')
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Nhập dữ liệu</h1>
                <div class="breadcrumb-text">Quản trị / Người dùng / Import</div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-soft">
                <i class="bi bi-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom-soft">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-file-earmark-spreadsheet me-2"></i>Nhập dữ liệu từ Excel
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Instructions -->
                    <div class="alert alert-info border-0 bg-soft-info mb-4">
                        <h6 class="alert-heading fw-bold"><i class="bi bi-info-circle me-2"></i>Hướng dẫn:</h6>
                        <ul class="mb-0 ps-3">
                            <li>File Excel cần có các cột: <strong>MSV, HO_VA_TEN (hoặc HO, TEN), LOP, KHOA</strong>
                                (Tùy chọn).</li>
                            <li>Hệ thống sẽ tự động tạo tài khoản với mật khẩu mặc định trùng với MSV.</li>
                            <li>Nếu tài khoản đã tồn tại, thông tin sẽ được cập nhật.</li>
                        </ul>
                    </div>

                    <!-- Role Toggle -->
                    <div class="d-flex justify-content-center mb-4">
                        <div class="btn-group bg-light rounded-pill p-1 border" role="group">
                            <input type="radio" class="btn-check" name="role_toggle" id="roleStudent" value="student"
                                checked>
                            <label class="btn btn-sm btn-light rounded-pill px-4 fw-semibold border-0" for="roleStudent"
                                id="labelStudent">
                                <i class="bi bi-mortarboard me-2"></i>Sinh viên
                            </label>

                            <input type="radio" class="btn-check" name="role_toggle" id="roleLecturer" value="lecturer">
                            <label class="btn btn-sm btn-light rounded-pill px-4 fw-semibold border-0 text-muted"
                                for="roleLecturer" id="labelLecturer">
                                <i class="bi bi-person-video3 me-2"></i>Giảng viên
                            </label>
                        </div>
                    </div>

                    <!-- Download Template Buttons -->
                    <div class="text-center mb-4">
                        <a href="{{ route('admin.users.import.template.student') }}" class="btn btn-success-soft"
                            id="downloadStudentTemplate">
                            <i class="bi bi-download me-2"></i>Tải form mẫu sinh viên
                        </a>
                        <a href="{{ route('admin.users.import.template.lecturer') }}" class="btn btn-success-soft d-none"
                            id="downloadLecturerTemplate">
                            <i class="bi bi-download me-2"></i>Tải form mẫu giảng viên
                        </a>
                    </div>

                    <form id="importForm" action="{{ route('admin.users.import.process') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="role" id="roleInput" value="student">

                        <div class="mb-4">
                            <label for="file" class="form-label fw-bold">Chọn file Excel (.xlsx, .xls, .csv)</label>
                            <input type="file" class="form-control form-control-lg @error('file') is-invalid @enderror"
                                id="file" name="file" required accept=".xlsx, .xls, .csv">
                        </div>

                        <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-upload me-1"></i> Tiến hành Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Import Progress Modal -->
    <div class="modal fade" id="importProgressModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white border-bottom-0">
                    <h5 class="modal-title font-monospace">
                        <i class="bi bi-terminal-fill me-2 text-success"></i>SYSTEM IMPORT PROCESS
                    </h5>
                </div>
                <div class="modal-body bg-dark p-0">
                    <!-- Progress Section -->
                    <div class="p-4 border-bottom border-secondary">
                        <h6 class="text-white-50 mb-2 font-monospace" id="progressStatus">Uploading file...</h6>
                        <div class="progress" style="height: 25px; background-color: #2d2d2d;">
                            <div id="importProgressBar"
                                class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                role="progressbar" style="width: 0%">0%</div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 text-white-50 font-monospace small">
                            <span id="processedCount">Initializing...</span>
                            <span id="timeElapsed">00:00</span>
                        </div>
                    </div>

                    <!-- Terminal Logs -->
                    <div class="terminal-logs p-3 font-monospace small"
                        style="height: 300px; overflow-y: auto; background-color: #0d1117; color: #c9d1d9;">
                        <div id="logContainer">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-dark border-top-0">
                    <button type="button" class="btn btn-outline-light btn-sm font-monospace" id="btnCloseModal"
                        style="display: none;"
                        onclick="window.location.href='{{ route('admin.users.index', ['role' => 'student']) }}'">
                        Finish & Go to List
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm font-monospace" id="btnContinueModal"
                        style="display: none;" onclick="window.location.reload()">
                        Continue Import
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('importForm');

            // Handle Role Toggle Styling
            const roleInputs = document.querySelectorAll('input[name="role_toggle"]');
            const roleHiddenInput = document.getElementById('roleInput');
            const labelStudent = document.getElementById('labelStudent');
            const labelLecturer = document.getElementById('labelLecturer');

            roleInputs.forEach(input => {
                input.addEventListener('change', function () {
                    roleHiddenInput.value = this.value;

                    // Toggle download template buttons
                    const studentTemplateBtn = document.getElementById('downloadStudentTemplate');
                    const lecturerTemplateBtn = document.getElementById('downloadLecturerTemplate');

                    if (this.value === 'student') {
                        labelStudent.classList.remove('text-muted', 'btn-light');
                        labelStudent.classList.add('btn-white', 'shadow-sm', 'text-primary');

                        labelLecturer.classList.add('text-muted', 'btn-light');
                        labelLecturer.classList.remove('btn-white', 'shadow-sm', 'text-primary');

                        studentTemplateBtn.classList.remove('d-none');
                        lecturerTemplateBtn.classList.add('d-none');
                    } else {
                        labelLecturer.classList.remove('text-muted', 'btn-light');
                        labelLecturer.classList.add('btn-white', 'shadow-sm', 'text-primary');

                        labelStudent.classList.add('text-muted', 'btn-light');
                        labelStudent.classList.remove('btn-white', 'shadow-sm', 'text-primary');

                        studentTemplateBtn.classList.add('d-none');
                        lecturerTemplateBtn.classList.remove('d-none');
                    }
                });
            });

            // Trigger initial state
            document.querySelector('input[name="role_toggle"]:checked')?.dispatchEvent(new Event('change'));

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                await handleImport(this);
            });
        });

        async function handleImport(form) {
            const fileInput = document.getElementById('file');
            const roleInput = document.getElementById('roleInput');

            if (!fileInput.files.length) {
                alert('Vui lòng chọn file!');
                return;
            }

            // 1. Show Modal
            const modalEl = document.getElementById('importProgressModal');
            const modal = new bootstrap.Modal(modalEl);
            modal.show();

            const progressBar = document.getElementById('importProgressBar');
            const statusLabel = document.getElementById('progressStatus');
            const logContainer = document.getElementById('logContainer');
            const btnClose = document.getElementById('btnCloseModal');
            const btnContinue = document.getElementById('btnContinueModal');

            // Reset UI
            progressBar.style.width = '0%';
            progressBar.className = 'progress-bar progress-bar-striped progress-bar-animated bg-primary';
            progressBar.textContent = 'Uploading...';
            logContainer.innerHTML = '';
            statusLabel.textContent = 'Uploading file to server...';
            btnClose.style.display = 'none';
            btnContinue.style.display = 'none';

            // Time tracking
            let startTime = Date.now();
            const timerInterval = setInterval(() => {
                const diff = Math.floor((Date.now() - startTime) / 1000);
                const mins = Math.floor(diff / 60).toString().padStart(2, '0');
                const secs = (diff % 60).toString().padStart(2, '0');
                document.getElementById('timeElapsed').textContent = `${mins}:${secs}`;
            }, 1000);

            function logToTerminal(msg, className = '') {
                const time = new Date().toLocaleTimeString('vi-VN', { hour12: false });
                const div = document.createElement('div');
                div.className = `mb-1 ${className}`;
                div.textContent = `[${time}] ${msg}`;
                logContainer.appendChild(div);
                logContainer.parentElement.scrollTop = logContainer.parentElement.scrollHeight;
            }

            try {
                // 2. Upload File (AJAX)
                const formData = new FormData(form);

                const uploadRes = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (!uploadRes.ok) throw new Error('Upload failed: ' + uploadRes.statusText);

                const uploadData = await uploadRes.json();
                if (!uploadData.success) throw new Error(uploadData.message);

                logToTerminal('File uploaded successfully. Preparing to process...', 'text-success');
                progressBar.className = 'progress-bar progress-bar-striped progress-bar-animated bg-info';
                statusLabel.textContent = 'Processing data...';

                // 3. Start Streaming
                await startStream('{{ route('admin.users.import.stream') }}', uploadData.path, roleInput.value);

            } catch (error) {
                console.error(error);
                logToTerminal('ERROR: ' + error.message, 'text-danger fw-bold');
                progressBar.className = 'progress-bar bg-danger';
                statusLabel.textContent = 'Process Failed';
                clearInterval(timerInterval);
                btnContinue.style.display = 'block';
            }

            async function startStream(url, path, role) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'text/event-stream',
                    },
                    body: JSON.stringify({ path: path, role: role })
                });

                const reader = response.body.getReader();
                const decoder = new TextDecoder();

                while (true) {
                    const { value, done } = await reader.read();
                    if (done) break;

                    const chunk = decoder.decode(value, { stream: true });
                    const lines = chunk.split('\n\n');

                    lines.forEach(line => {
                        if (line.startsWith('data: ')) {
                            try {
                                const data = JSON.parse(line.replace('data: ', ''));
                                handleStreamData(data);
                            } catch (e) { }
                        }
                    });
                }
            }

            function handleStreamData(data) {
                if (data.type === 'start') {
                    document.getElementById('processedCount').textContent = `0/${data.total}`;
                    logToTerminal(data.message, 'text-info');
                }
                else if (data.type === 'progress' || data.type === 'info') {
                    progressBar.style.width = `${data.percent}%`;
                    progressBar.textContent = `${data.percent}%`;
                    if (data.current) document.getElementById('processedCount').textContent = `${data.current} processed`;

                    const color = data.type === 'info' ? 'text-warning' : 'text-light';
                    logToTerminal(data.message, color);
                }
                else if (data.type === 'complete') {
                    progressBar.style.width = '100%';
                    progressBar.className = 'progress-bar bg-success';
                    statusLabel.textContent = 'Completed';
                    logToTerminal(data.message, 'text-success fw-bold');
                    clearInterval(timerInterval);
                    btnClose.style.display = 'block';
                    btnContinue.style.display = 'block';
                }
                else if (data.type === 'error') {
                    logToTerminal('ERROR: ' + data.message, 'text-danger');
                    progressBar.className = 'progress-bar bg-danger';
                    clearInterval(timerInterval);
                    btnContinue.style.display = 'block';
                }
            }
        }
    </script>
@endsection