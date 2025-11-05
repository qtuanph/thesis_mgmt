<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý Đồ án Tốt nghiệp - CSE')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite([ 'resources/css/app.css', 'resources/js/app.js' ])
    @yield('extra-styles')
    
    <!-- FIX FONT RENDERING GLOBALLY -->
    <style>
        * {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
        }
        
        /* Fix Vietnamese font rendering */
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        
        /* Fix uppercase text issues */
        .text-uppercase {
            text-transform: none !important;
        }
        
        /* Fix display titles */
        .display-1, .display-2, .display-3, .display-4, .display-5, .display-6 {
            font-weight: 700;
            line-height: 1.2;
        }

        /* Ensure dropdowns appear above sidebars (z-index) */
        .dropdown-menu { z-index: 1100; }
    </style>
</head>
<body class="@yield('body-class')">
    @yield('content')

    <!-- Global Change Password Prompt (JS-driven) -->
    <div class="modal fade" id="changePasswordPrompt" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-key me-2"></i>Đổi mật khẩu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="changePasswordForm" method="POST" action="{{ route('auth.change-password.submit') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="cp-current" class="form-label">Mật khẩu hiện tại</label>
                            <input type="password" class="form-control" id="cp-current" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="cp-new" class="form-label">Mật khẩu mới</label>
                            <input type="password" class="form-control" id="cp-new" name="new_password" required minlength="6">
                        </div>
                        <input type="hidden" name="new_password_confirmation" id="cp-new-confirm">
                        <div class="small text-muted">Yêu cầu: ít nhất 6 ký tự.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Intercept all clicks to the change-password page and show the prompt instead
        document.addEventListener('click', function (e) {
            const target = e.target.closest('a');
            if (!target) return;
            try {
                const url = new URL(target.href, window.location.origin);
                if (url.pathname === '/auth/change-password') {
                    e.preventDefault();
                    const modalEl = document.getElementById('changePasswordPrompt');
                    if (!modalEl) return;
                    const modal = new bootstrap.Modal(modalEl);
                    // Reset fields on open
                    modalEl.addEventListener('shown.bs.modal', function onShown() {
                        document.getElementById('cp-current').value = '';
                        document.getElementById('cp-new').value = '';
                        document.getElementById('cp-current').focus();
                        modalEl.removeEventListener('shown.bs.modal', onShown);
                    });
                    modal.show();
                }
            } catch (err) {
                // ignore invalid URLs (e.g., anchors without href)
            }
        });

        // Before submit, mirror new_password into confirmation
        const cpForm = document.getElementById('changePasswordForm');
        if (cpForm) {
            cpForm.addEventListener('submit', function (e) {
                const newVal = document.getElementById('cp-new').value || '';
                document.getElementById('cp-new-confirm').value = newVal;
            });
        }
    </script>
    
</body>
</html>