{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\student\support\show.blade.php --}}
@extends('layouts.student_dashboard')

@section('page-title', 'Chi tiết yêu cầu hỗ trợ - Sinh viên')
@section('nav-support', 'active')

@section('dashboard-content')

<style>
    .support-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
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

    .message.own {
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

    .message-avatar.lecturer {
        background: #28a745;
        color: white;
    }

    .message-bubble {
        max-width: 70%;
        padding: 0.75rem 1rem;
        border-radius: 15px;
        word-wrap: break-word;
    }

    .message-bubble.own {
        background: #e3f2fd;
        color: #1565c0;
        border-bottom-right-radius: 5px;
    }

    .message-bubble.admin {
        background: #ffebee;
        color: #c62828;
        border-bottom-left-radius: 5px;
    }

    .message-bubble.lecturer {
        background: #e8f5e8;
        color: #2e7d32;
        border-bottom-left-radius: 5px;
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
</style>

<div class="row">
    <div class="col-lg-8">
        <!-- Support Request Header -->
        <div class="support-header">
            <h3 class="mb-2">{{ $supportRequest->title }}</h3>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge bg-{{ $supportRequest->status_color ?? 'secondary' }}">
                    {{ $supportRequest->status_display ?? ucfirst($supportRequest->status) }}
                </span>
                <span class="badge bg-{{ $supportRequest->priority_color ?? 'secondary' }}">
                    {{ $supportRequest->priority_display ?? ucfirst($supportRequest->priority) }}
                </span>
                @if($supportRequest->is_urgent)
                    <span class="badge bg-warning text-dark">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>KHẨN CẤP
                    </span>
                @endif
            </div>
            <div class="mt-3">
                @if($supportRequest->assignedTo)
                    <small>Được phân cho: {{ $supportRequest->assignedTo->display_name ?? $supportRequest->assignedTo->username }}</small>
                @else
                    <small>Chưa được phân công</small>
                @endif
            </div>
        </div>

        <!-- Request Description -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="bi bi-file-text me-2"></i>Nội dung yêu cầu</h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $supportRequest->description }}</p>
            </div>
        </div>

        <!-- Messages -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="bi bi-chat-dots me-2"></i>Cuộc trò chuyện
                    <span class="badge bg-secondary">{{ $messages->count() }} tin nhắn</span>
                </h6>
            </div>
            <div class="card-body p-0">
                @if($messages->count() > 0)
                    <div class="chat-container">
                        @foreach($messages as $message)
                            @php
                                $isOwnMessage = ($message->sender_type === 'student' && $message->sender_id === $user->id);
                                $messageClass = $isOwnMessage ? 'own' : $message->sender_type;
                                $senderName = $isOwnMessage ? 'Bạn' : ($message->sender ? ($message->sender->display_name ?? $message->sender->username) : 'Hệ thống');
                                $senderInitial = strtoupper(substr($senderName, 0, 1));
                            @endphp
                            
                            <div class="message {{ $messageClass }}">
                                <div class="message-avatar {{ $message->sender_type }}">
                                    {{ $senderInitial }}
                                </div>
                                <div class="message-bubble {{ $messageClass }}">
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
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-chat-square-dots" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0">Chưa có tin nhắn nào</p>
                    </div>
                @endif

                <!-- Reply Form - BỎ NÚT ĐÓNG PHIẾU, CHỈ HIỂN THỊ THÔNG BÁO -->
                @if($supportRequest->status === 'resolved')
                    <!-- ĐÃ GIẢI QUYẾT - CHỈ HIỂN THỊ THÔNG BÁo THÀNH CÔNG -->
                    <div class="alert alert-success mb-0">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-3" style="font-size: 2rem; color: #28a745;"></i>
                            <div>
                                <h5 class="mb-2 text-success">✅ Yêu cầu hỗ trợ đã được giải quyết thành công!</h5>
                                <p class="mb-1">
                                    @if($supportRequest->assignedTo)
                                        <strong>{{ $supportRequest->assignedTo->display_name ?? $supportRequest->assignedTo->username }}</strong> 
                                        đã cung cấp giải pháp cho yêu cầu của bạn.
                                    @else
                                        Hệ thống đã cung cấp giải pháp cho yêu cầu của bạn.
                                    @endif
                                </p>
                                <p class="mb-0">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        Giải quyết lúc: {{ $supportRequest->resolved_at ? $supportRequest->resolved_at->format('d/m/Y H:i') : 'Vừa xong' }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                @elseif($supportRequest->status === 'closed')
                    <!-- ĐÃ ĐÓNG PHIẾU - KHÔNG CÒN SỬ DỤNG NỮA -->
                    <div class="alert alert-secondary mb-0">
                        <i class="bi bi-archive me-2"></i>
                        <strong>Yêu cầu hỗ trợ đã được lưu trữ.</strong>
                    </div>
                @else
                    <!-- FORM REPLY THƯỜNG - CHƯA GIẢI QUYẾT -->
                    <div class="reply-form">
                        <form action="{{ route('student.support.add-message', $supportRequest->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="message" class="form-label fw-semibold">Gửi tin nhắn:</label>
                                <textarea name="message" id="message" class="form-control" rows="3" 
                                          placeholder="Nhập tin nhắn của bạn..." required></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Làm lại
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send-fill me-1"></i>Gửi tin nhắn
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">Thông tin yêu cầu</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Trạng thái:</strong><br>
                    <span class="badge bg-{{ $supportRequest->status_color ?? 'secondary' }}">
                        {{ $supportRequest->status_display ?? ucfirst($supportRequest->status) }}
                    </span>
                </div>
                
                <div class="mb-2">
                    <strong>Độ ưu tiên:</strong><br>
                    <span class="badge bg-{{ $supportRequest->priority_color ?? 'secondary' }}">
                        {{ $supportRequest->priority_display ?? ucfirst($supportRequest->priority) }}
                    </span>
                </div>

                @if($supportRequest->assignedTo)
                    <div class="mb-2">
                        <strong>Được phân cho:</strong><br>
                        {{ $supportRequest->assignedTo->display_name ?? $supportRequest->assignedTo->username }}
                    </div>
                @endif

                <div class="mb-2">
                    <strong>Tạo lúc:</strong><br>
                    {{ $supportRequest->created_at->format('d/m/Y H:i') }}
                </div>

                <div class="mb-2">
                    <strong>Cập nhật cuối:</strong><br>
                    @if($supportRequest->last_activity_at)
                        {{ $supportRequest->last_activity_at->diffForHumans() }}
                    @else
                        {{ $supportRequest->created_at->diffForHumans() }}
                    @endif
                </div>

                <div>
                    <strong>Tin nhắn:</strong> {{ $messages->count() }}
                </div>

                <div class="mt-3">
                    <a href="{{ route('student.support.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatContainer = document.querySelector('.chat-container');
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
});
</script>

@endsection