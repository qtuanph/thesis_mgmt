{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\lecturer\support\show.blade.php --}}
@extends('layouts.lecturer_dashboard')

@section('page-title', 'Chi tiết yêu cầu hỗ trợ - Giảng viên')
@section('nav-support', 'active')

@section('dashboard-content')

<style>
    .support-header {
        background: linear-gradient(135deg, #28a745 0%, #218838 100%);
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

    .message.lecturer {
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

    .message-bubble.student {
        background: #e3f2fd;
        color: #1565c0;
        border-bottom-left-radius: 5px;
    }

    .message-bubble.lecturer {
        background: #e8f5e8;
        color: #2e7d32;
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
                <span class="badge bg-light text-dark">
                    {{ $supportRequest->status_display ?? ucfirst($supportRequest->status) }}
                </span>
                <span class="badge bg-warning text-dark">
                    {{ $supportRequest->priority_display ?? ucfirst($supportRequest->priority) }}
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
                                $isLecturerMessage = ($message->sender_type === 'lecturer');
                                $senderName = $message->sender ? ($message->sender->display_name ?? $message->sender->username) : 'Hệ thống';
                                $senderInitial = strtoupper(substr($senderName, 0, 1));
                            @endphp
                            
                            <div class="message {{ $isLecturerMessage ? 'lecturer' : 'student' }}">
                                <div class="message-avatar {{ $message->sender_type }}">
                                    {{ $senderInitial }}
                                </div>
                                <div class="message-bubble {{ $isLecturerMessage ? 'lecturer' : 'student' }}">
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

                <!-- Reply Form - CẬP NHẬT HIỂN THỊ KHI RESOLVED -->
                @if($supportRequest->status === 'resolved')
                    <!-- ĐÃ GIẢI QUYẾT - CHỈ HIỂN THỊ THÔNG BÁO -->
                    <div class="alert alert-success mb-0">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-3" style="font-size: 2rem; color: #28a745;"></i>
                            <div>
                                <h5 class="mb-2 text-success">✅ Yêu cầu đã được giải quyết thành công!</h5>
                                <p class="mb-1">
                                    Bạn đã cung cấp giải pháp cho yêu cầu hỗ trợ của sinh viên 
                                    <strong>{{ $supportRequest->student->display_name ?? $supportRequest->student->username }}</strong>.
                                </p>
                                <p class="mb-0">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        Hoàn tất lúc: {{ $supportRequest->resolved_at ? $supportRequest->resolved_at->format('d/m/Y H:i') : 'Vừa xong' }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- FORM REPLY - CHỈ HIỂN THỊ KHI CHƯA RESOLVED -->
                    <div class="reply-form">
                        <form action="{{ route('lecturer.support.add-message', $supportRequest->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea name="message" class="form-control" rows="3" 
                                          placeholder="Nhập phản hồi cho sinh viên..." required></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2">
                                <!-- NÚT GỬI PHẢN HỒI THƯỜNG -->
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-reply me-1"></i>Gửi phản hồi
                                </button>
                                
                                <!-- NÚT GIẢI QUYẾT XONG -->
                                <button type="submit" name="resolve" value="1" class="btn btn-success"
                                        onclick="return confirm('Bạn có chắc muốn đánh dấu yêu cầu này đã được giải quyết? Không thể thay đổi sau khi hoàn tất.')">
                                    <i class="bi bi-check-circle me-1"></i>Giải quyết xong
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Info - CẬP NHẬT HIỂN THỊ TRẠNG THÁI RESOLVED -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-{{ $supportRequest->status === 'resolved' ? 'success' : 'primary' }} text-white">
                <h6 class="mb-0">
                    @if($supportRequest->status === 'resolved')
                        <i class="bi bi-check-circle-fill me-2"></i>Đã hoàn tất
                    @else
                        <i class="bi bi-info-circle me-2"></i>Thông tin yêu cầu
                    @endif
                </h6>
            </div>
            <div class="card-body">
                @if($supportRequest->status === 'resolved')
                    <!-- RESOLVED STATUS INFO -->
                    <div class="alert alert-success mb-3">
                        <h6 class="text-success mb-2">
                            <i class="bi bi-trophy me-2"></i>Đã giải quyết thành công!
                        </h6>
                        <div class="small">
                            <div class="mb-1">
                                <strong>Thời gian:</strong><br>
                                {{ $supportRequest->resolved_at ? $supportRequest->resolved_at->format('d/m/Y H:i') : 'Vừa xong' }}
                            </div>
                            @if($supportRequest->resolution_summary)
                                <div>
                                    <strong>Giải pháp:</strong><br>
                                    <em>{{ Str::limit($supportRequest->resolution_summary, 100) }}</em>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="mb-2">
                    <strong>Danh mục:</strong><br>
                    <span class="badge bg-secondary">{{ $supportRequest->category_display ?? 'Khác' }}</span>
                </div>
                
                <div class="mb-2">
                    <strong>Độ ưu tiên:</strong><br>
                    <span class="badge bg-{{ $supportRequest->priority === 'urgent' ? 'danger' : ($supportRequest->priority === 'high' ? 'warning' : 'secondary') }}">
                        {{ $supportRequest->priority_display ?? ucfirst($supportRequest->priority) }}
                    </span>
                </div>

                <div class="mb-2">
                    <strong>Trạng thái:</strong><br>
                    <span class="badge bg-{{ $supportRequest->status === 'resolved' ? 'success' : ($supportRequest->status === 'pending' ? 'warning' : 'info') }}">
                        {{ $supportRequest->status_display ?? ucfirst($supportRequest->status) }}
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
                    <a href="{{ route('lecturer.support.index') }}" class="btn btn-outline-secondary w-100">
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