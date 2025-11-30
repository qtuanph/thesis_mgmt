{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\support\show.blade.php --}}
@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết yêu cầu hỗ trợ - Admin')
@section('nav-support', 'active')

@section('dashboard-content')

<style>
    .chat-container{max-height:420px;overflow-y:auto;background:#f8f9fa;border-radius:10px;padding:1rem;margin-bottom:1rem}
    .message{margin-bottom:1rem;display:flex;align-items:flex-start;gap:.75rem}
    .message.own{flex-direction:row-reverse}
    .message-avatar{width:35px;height:35px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;flex-shrink:0;color:#fff}
    .message-avatar.student{background:#0d6efd}
    .message-avatar.lecturer{background:#198754}
    .message-avatar.admin{background:#dc3545}
    .message-bubble{max-width:70%;padding:.75rem 1rem;border-radius:12px;word-wrap:break-word;background:#fff;border:1px solid #e9ecef}
    .message-bubble.student{background:#e7f1ff;border-color:#d0e5ff}
    .message-bubble.lecturer{background:#d1f4e0;border-color:#b2e6cc}
    .message-bubble.admin{background:#ffe5e9;border-color:#ffc4d1}
    .message-meta{font-size:.75rem;color:#6c757d;margin-top:.25rem}
    .reply-form{background:#fff;border-radius:8px;padding:1rem;border:1px solid #e9ecef}
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="bi bi-life-preserver me-2 text-danger"></i>Chi tiết yêu cầu hỗ trợ</h1>
            <div class="breadcrumb-text">Theo dõi và phản hồi yêu cầu hỗ trợ từ sinh viên</div>
        </div>
        <a href="{{ route('admin.support.index') }}" class="btn btn-secondary-clean">Quay lại</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Support Request Header -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin yêu cầu</div>
            </div>
            <div class="card-body">
                <h5 class="mb-2">{{ $supportRequest->title }}</h5>
                <div class="d-flex gap-2 align-items-center mb-2">
                    <span class="badge bg-{{ $supportRequest->status_color ?? 'secondary' }}">
                        {{ ucfirst($supportRequest->status) }}
                    </span>
                    <span class="badge bg-{{ $supportRequest->priority_color ?? 'secondary' }}">
                        {{ ucfirst($supportRequest->priority) }}
                    </span>
                </div>
                <small class="text-muted">Sinh viên: {{ $supportRequest->student->display_name ?? $supportRequest->student->username }}</small>
            </div>
        </div>

        <!-- Request Description -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title">Nội dung yêu cầu</div>
            </div>
            <div class="card-body">
                <p class="text-prewrap">{{ $supportRequest->description }}</p>
            </div>
        </div>

        <!-- Messages -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title">Cuộc trò chuyện ({{ $messages->count() }} tin nhắn)</div>
            </div>
            <div class="card-body">
                @if($messages->count() > 0)
                    <div class="chat-container">
                        @foreach($messages as $message)
                            @php
                                $isAdminMessage = ($message->sender_type === 'admin');
                                $senderName = $message->sender ? ($message->sender->display_name ?? $message->sender->username) : 'Hệ thống';
                                $senderInitial = strtoupper(substr($senderName, 0, 1));
                            @endphp
                            
                            <div class="message {{ $isAdminMessage ? 'own' : '' }}">
                                <div class="message-avatar {{ $message->sender_type }}">
                                    {{ $senderInitial }}
                                </div>
                                <div class="message-bubble {{ $message->sender_type }}">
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
                            <i class="bi bi-check-circle-fill me-3 text-success icon-2rem"></i>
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
                    <div class="card-clean mt-3 border-0">
                        <div class="card-body pt-0">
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
                                        <button type="submit" class="btn btn-primary-clean">
                                            <i class="bi bi-reply me-1"></i>Gửi phản hồi
                                        </button>
                                        
                                        <!-- NÚT GIẢI QUYẾT XONG -->
                                        <button type="submit" name="resolve" value="1" class="btn btn-secondary-clean"
                                                onclick="return confirm('Bạn có chắc muốn đánh dấu yêu cầu này đã được giải quyết? Không thể thay đổi sau khi hoàn tất.')">
                                            <i class="bi bi-check-circle me-1"></i>Giải quyết xong
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar - BỎ FORM PHÂN CÔNG KHI ĐÃ RESOLVED -->
    <div class="col-lg-4">
        @if($supportRequest->status !== 'resolved')
            <!-- Assignment Section - CHỈ HIỂN THỊ KHI CHƯA RESOLVED -->
            <div class="card-clean mb-4">
                <div class="card-header-clean"><div class="section-title"><i class="bi bi-person-plus me-2"></i>Phân công xử lý</div></div>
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
                            
                            <button type="submit" class="btn btn-primary-clean w-100">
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
            <div class="card-clean mb-4">
                <div class="card-header-clean"><div class="section-title"><i class="bi bi-check-circle-fill me-2"></i>Đã giải quyết</div></div>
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
        <div class="card-clean">
            <div class="card-header-clean"><div class="section-title">Thông tin yêu cầu</div></div>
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
                    <a href="{{ route('admin.support.index') }}" class="btn btn-secondary-clean w-100">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection