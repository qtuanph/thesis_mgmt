{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\support\show.blade.php --}}
@extends('layouts.admin_dashboard')

@section('page-title', 'Chi tiết yêu cầu hỗ trợ - Admin')
@section('nav-support', 'active')

@section('dashboard-content')

<style>
    .support-header {
        background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
        border-radius: 15px;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
    }

    .chat-container {
        max-height: 400px;
        overflow-y: auto;
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .message {
        margin-bottom: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .message.admin {
        flex-direction: row-reverse;
    }

    .message-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .message-avatar.student {
        background: #007bff;
        color: white;
    }

    .message-avatar.admin {
        background: #dc3545;
        color: white;
    }

    .message-bubble {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: 15px;
        word-wrap: break-word;
    }

    .message-bubble.student {
        background: #e3f2fd;
        color: #1565c0;
        border-bottom-left-radius: 5px;
    }

    .message-bubble.admin {
        background: #ffebee;
        color: #c62828;
        border-bottom-right-radius: 5px;
    }

    .message-meta {
        font-size: 0.75rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }

    .reply-form {
        background: white;
        border-radius: 10px;
        padding: 1rem;
        border: 1px solid #dee2e6;
    }

    .resolve-btn {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .resolve-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        color: white;
    }
</style>

<div class="row">
    <div class="col-lg-8">
        <!-- Support Request Header -->
        <div class="support-header">
            <h3 class="mb-2">{{ $supportRequest->title }}</h3>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge bg-{{ $supportRequest->status_color ?? 'secondary' }}">
                    {{ ucfirst($supportRequest->status) }}
                </span>
                <span class="badge bg-{{ $supportRequest->priority_color ?? 'secondary' }}">
                    {{ ucfirst($supportRequest->priority) }}
                </span>
            </div>
            <div class="mt-3">
                <small>Sinh viên: {{ $supportRequest->student->display_name ?? $supportRequest->student->username }}</small>
            </div>
        </div>

        <!-- Request Description -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header">
                <h6 class="mb-0">Nội dung yêu cầu</h6>
            </div>
            <div class="card-body">
                <p>{{ $supportRequest->description }}</p>
            </div>
        </div>

        <!-- Messages -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header">
                <h6 class="mb-0">Cuộc trò chuyện ({{ $messages->count() }} tin nhắn)</h6>
            </div>
            <div class="card-body p-0">
                @if($messages->count() > 0)
                    <div class="chat-container">
                        @foreach($messages as $message)
                            @php
                                $isAdminMessage = ($message->sender_type === 'admin');
                                $senderName = $message->sender ? ($message->sender->display_name ?? $message->sender->username) : 'Hệ thống';
                                $senderInitial = strtoupper(substr($senderName, 0, 1));
                            @endphp
                            
                            <div class="message {{ $isAdminMessage ? 'admin' : 'student' }}">
                                <div class="message-avatar {{ $isAdminMessage ? 'admin' : 'student' }}">
                                    {{ $senderInitial }}
                                </div>
                                <div class="message-bubble {{ $isAdminMessage ? 'admin' : 'student' }}">
                                    <div>{{ $message->message }}</div>
                                    <div class="message-meta">
                                        {{ $senderName }} • {{ $message->created_at->format('d/m/Y H:i') }}
                                        @if($message->is_solution)
                                            <span class="badge bg-success ms-1">
                                                <i class="bi bi-check-circle-fill me-1"></i>✅ Giải quyết xong
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">Chưa có tin nhắn nào</p>
                    </div>
                @endif

                <!-- Reply Form - BỎ FORM PHÂN CÔNG KHI ĐÃ RESOLVED -->
                @if($supportRequest->status === 'resolved')
                    <!-- ĐÃ GIẢI QUYẾT - CHỈ HIỂN THỊ THÔNG BÁO -->
                    <div class="alert alert-success mb-0">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-3" style="font-size: 2rem; color: #28a745;"></i>
                            <div>
                                <h5 class="mb-2 text-success">✅ Yêu cầu đã được giải quyết thành công!</h5>
                                <p class="mb-1">
                                    Người xử lý: <strong>{{ $supportRequest->resolvedBy->display_name ?? $supportRequest->resolvedBy->username ?? 'Hệ thống' }}</strong>
                                </p>
                                <p class="mb-0">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        Thời gian: {{ $supportRequest->resolved_at ? $supportRequest->resolved_at->format('d/m/Y H:i') : 'Vừa xong' }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- FORM REPLY - CHỈ HIỂN THỊ KHI CHƯA RESOLVED -->
                    <div class="reply-form">
                        <form action="{{ route('admin.support.add-message', $supportRequest->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea name="message" class="form-control" rows="3" 
                                          placeholder="Nhập phản hồi..." required></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_internal" id="is_internal">
                                    <label class="form-check-label" for="is_internal">
                                        Tin nhắn nội bộ (chỉ admin thấy)
                                    </label>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <!-- NÚT GỬI PHẢN HỒI THƯỜNG -->
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-reply me-1"></i>Gửi phản hồi
                                    </button>
                                    
                                    <!-- NÚT GIẢI QUYẾT XONG -->
                                    <button type="submit" name="resolve" value="1" class="btn btn-success"
                                            onclick="return confirm('Bạn có chắc muốn đánh dấu yêu cầu này đã được giải quyết? Không thể thay đổi sau khi hoàn tất.')">
                                        <i class="bi bi-check-circle me-1"></i>Giải quyết xong
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar - BỎ FORM PHÂN CÔNG KHI ĐÃ RESOLVED -->
    <div class="col-lg-4">
        @if($supportRequest->status !== 'resolved')
            <!-- Assignment Section - CHỈ HIỂN THỊ KHI CHƯA RESOLVED -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-header bg-danger text-white" style="border-radius: 15px 15px 0 0;">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-person-plus me-2"></i>Phân công xử lý
                    </h6>
                </div>
                <div class="card-body">
                    @if(!$supportRequest->assigned_to)
                        <form action="{{ route('admin.support.assign', $supportRequest->id) }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phân công cho:</label>
                                <select name="assigned_to" class="form-select" required>
                                    <option value="">-- Chọn người xử lý --</option>
                                    @foreach($availableStaff as $staff)
                                        @php
                                            $staffRoles = $staff->roles->pluck('name')->toArray();
                                            $roleName = !empty($staffRoles) ? $staffRoles[0] : 'staff';
                                            $roleIcon = $roleName === 'admin' ? '👑' : '👨‍🏫';
                                        @endphp
                                        <option value="{{ $staff->id }}">
                                            {{ $roleIcon }} {{ $staff->display_name ?? $staff->username }}
                                            ({{ ucfirst($roleName) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Lý do phân công:</label>
                                <textarea name="assignment_reason" class="form-control" rows="2" 
                                          placeholder="VD: Chuyển cho giảng viên chuyên môn phù hợp..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-arrow-right-circle me-1"></i>Phân công và chuyển
                            </button>
                        </form>
                        
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Lưu ý:</strong> Sau khi phân công, yêu cầu này sẽ biến mất khỏi danh sách admin.
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>Đã phân công cho:</strong><br>
                            {{ $supportRequest->assignedTo->display_name ?? $supportRequest->assignedTo->username }}
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- RESOLVED STATUS INFO -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-check-circle-fill me-2"></i>Đã giải quyết
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-success mb-0">
                        <h6 class="text-success mb-2">
                            <i class="bi bi-trophy me-2"></i>Hoàn tất thành công!
                        </h6>
                        <div class="small">
                            <div class="mb-1">
                                <strong>Người xử lý:</strong><br>
                                {{ $supportRequest->resolvedBy->display_name ?? $supportRequest->resolvedBy->username ?? 'Hệ thống' }}
                            </div>
                            <div class="mb-1">
                                <strong>Thời gian:</strong><br>
                                {{ $supportRequest->resolved_at ? $supportRequest->resolved_at->format('d/m/Y H:i') : 'Vừa xong' }}
                            </div>
                            @if($supportRequest->resolution_summary)
                                <div>
                                    <strong>Tóm tắt giải pháp:</strong><br>
                                    <em>{{ Str::limit($supportRequest->resolution_summary, 100) }}</em>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Request Info - LUÔN HIỂN THỊ -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">Thông tin yêu cầu</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Danh mục:</strong><br>
                    <span class="badge bg-secondary">{{ $supportRequest->category_display ?? 'Khác' }}</span>
                </div>
                
                <div class="mb-2">
                    <strong>Độ ưu tiên:</strong><br>
                    <span class="badge bg-{{ $supportRequest->priority === 'urgent' ? 'danger' : ($supportRequest->priority === 'high' ? 'warning' : 'secondary') }}">
                        {{ ucfirst($supportRequest->priority) }}
                    </span>
                </div>

                <div class="mb-2">
                    <strong>Trạng thái:</strong><br>
                    <span class="badge bg-{{ $supportRequest->status === 'resolved' ? 'success' : ($supportRequest->status === 'pending' ? 'warning' : 'info') }}">
                        {{ ucfirst($supportRequest->status) }}
                    </span>
                </div>

                <div class="mb-2">
                    <strong>Tạo lúc:</strong><br>
                    {{ $supportRequest->created_at->format('d/m/Y H:i') }}
                </div>

                <div>
                    <strong>Tin nhắn:</strong> {{ $messages->count() }}
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.support.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection