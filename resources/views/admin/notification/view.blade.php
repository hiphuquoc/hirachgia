@extends('layouts.admin')
@section('content')

<div class="titlePage">
    <div style="display: flex; align-items: center; justify-content: space-between;">
        <div>
            <h1 style="margin: 0; font-size: 1.75rem; font-weight: 600; color: #1f2937;">
                <i class="fa-regular fa-bell" style="margin-right: 12px; color: #6366f1;"></i>
                Chi Tiết Thông Báo
            </h1>
        </div>
        <a href="{{ route('admin.notification.list') }}" class="btn btn-light" style="border-radius: 6px;">
            <i class="fa-regular fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-left: 4px solid #10b981;">
        <i class="fa-regular fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left: 4px solid #ef4444;">
        <i class="fa-regular fa-circle-xmark me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Main Content -->
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header bg-white border-bottom" style="padding: 1.5rem;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1 fw-semibold" style="color: #1f2937;">{{ $notification->title }}</h4>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            @php
                                $typeLabels = [
                                    'company_ownership_verification' => ['label' => 'Xác minh quyền DN', 'icon' => 'fa-building'],
                                    'post_approval' => ['label' => 'Duyệt bài đăng', 'icon' => 'fa-file-text'],
                                    'post_rejection' => ['label' => 'Từ chối bài đăng', 'icon' => 'fa-times-circle'],
                                    'other' => ['label' => 'Khác', 'icon' => 'fa-bell'],
                                ];
                                $typeInfo = $typeLabels[$notification->type] ?? $typeLabels['other'];
                                
                                $statusLabels = [
                                    'pending' => ['label' => 'Chờ xử lý', 'color' => '#f59e0b', 'bg' => '#fef3c7'],
                                    'approved' => ['label' => 'Đã duyệt', 'color' => '#10b981', 'bg' => '#d1fae5'],
                                    'rejected' => ['label' => 'Đã từ chối', 'color' => '#ef4444', 'bg' => '#fee2e2'],
                                    'read' => ['label' => 'Đã đọc', 'color' => '#6b7280', 'bg' => '#f3f4f6'],
                                ];
                                $statusInfo = $statusLabels[$notification->status] ?? $statusLabels['pending'];
                            @endphp
                            <span class="badge" style="background: #f3f4f6; color: #6b7280; padding: 4px 10px; font-size: 0.8125rem;">
                                <i class="fa-regular {{ $typeInfo['icon'] }} me-1"></i>{{ $typeInfo['label'] }}
                            </span>
                            <span class="badge" style="background: {{ $statusInfo['bg'] }}; color: {{ $statusInfo['color'] }}; padding: 4px 10px; font-size: 0.8125rem;">
                                {{ $statusInfo['label'] }}
                            </span>
                            <span class="text-muted small">
                                <i class="fa-regular fa-clock me-1"></i>{{ $notification->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                <!-- Content -->
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3" style="color: #374151; font-size: 0.9375rem;">Nội dung</h6>
                    <div class="p-3" style="background: #f9fafb; border-radius: 6px; border-left: 3px solid #6366f1;">
                        <p class="mb-0" style="color: #4b5563; line-height: 1.7;">
                            {{ $notification->content ?? 'Không có nội dung' }}
                        </p>
                    </div>
                </div>

                <!-- Related Information - Company Ownership Verification -->
                @if($notification->type === 'company_ownership_verification' && $relatedData)
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3" style="color: #374151; font-size: 0.9375rem;">Thông tin xác minh</h6>
                        <div class="card" style="border: 1px solid #e5e7eb; border-radius: 6px;">
                            <div class="card-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="small text-muted mb-1 d-block">Doanh nghiệp</label>
                                        <div class="fw-semibold" style="color: #1f2937;">{{ $relatedData->company->name ?? 'N/A' }}</div>
                                        <div class="small text-muted mt-1">MST: {{ $relatedData->company->tax_code ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small text-muted mb-1 d-block">Trạng thái</label>
                                        @php
                                            $statusLabels = [
                                                'pending' => ['label' => 'Chờ xử lý', 'color' => '#f59e0b', 'bg' => '#fef3c7'],
                                                'approved' => ['label' => 'Đã duyệt', 'color' => '#10b981', 'bg' => '#d1fae5'],
                                                'rejected' => ['label' => 'Đã từ chối', 'color' => '#ef4444', 'bg' => '#fee2e2'],
                                            ];
                                            $statusInfo = $statusLabels[$relatedData->status] ?? $statusLabels['pending'];
                                        @endphp
                                        <span class="badge" style="background: {{ $statusInfo['bg'] }}; color: {{ $statusInfo['color'] }}; padding: 6px 12px;">
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </div>
                                </div>
                                
                                @if($relatedData->verification_notes)
                                    <div class="mb-3 pb-3" style="border-bottom: 1px solid #e5e7eb;">
                                        <label class="small text-muted mb-2 d-block fw-semibold">Ghi chú của user</label>
                                        <p class="mb-0" style="color: #4b5563; line-height: 1.6;">{{ $relatedData->verification_notes }}</p>
                                    </div>
                                @endif
                                
                                @if($relatedData->verification_documents && count($relatedData->verification_documents) > 0)
                                    <div>
                                        <label class="small text-muted mb-2 d-block fw-semibold">Tài liệu đính kèm</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($relatedData->verification_documents as $doc)
                                                <a href="{{ class_exists('\App\Helpers\Image') ? \App\Helpers\Image::getUrlImageCloud($doc) : asset('storage/' . $doc) }}" 
                                                   target="_blank"
                                                   class="btn btn-sm btn-outline-primary" 
                                                   style="border-radius: 6px;">
                                                    <i class="fa-regular fa-file me-1"></i>Tài liệu {{ $loop->index + 1 }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Related Information - Post -->
                @if(($notification->type === 'post_approval' || $notification->type === 'post_rejection') && $notification->reference_id)
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3" style="color: #374151; font-size: 0.9375rem;">Thông tin bài đăng</h6>
                        <div class="card" style="border: 1px solid #e5e7eb; border-radius: 6px;">
                            <div class="card-body">
                                <p class="mb-2"><strong>ID Bài đăng:</strong> {{ $notification->reference_id }}</p>
                                <a href="{{ route('admin.post-review.view', ['id' => $notification->reference_id]) }}" 
                                   class="btn btn-sm btn-primary" 
                                   style="border-radius: 6px;">
                                    <i class="fa-regular fa-eye me-1"></i>Xem bài đăng
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Admin Notes -->
                @if($notification->admin_notes)
                    <div>
                        <h6 class="fw-semibold mb-3" style="color: #374151; font-size: 0.9375rem;">Ghi chú của admin</h6>
                        <div class="p-3" style="background: #eff6ff; border-radius: 6px; border-left: 3px solid #3b82f6;">
                            <p class="mb-0" style="color: #1e40af; line-height: 1.7;">{{ $notification->admin_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Info Sidebar -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
            <div class="card-header bg-white border-bottom" style="padding: 1rem 1.25rem;">
                <h6 class="mb-0 fw-semibold" style="color: #374151;">Thông tin</h6>
            </div>
            <div class="card-body" style="padding: 1.25rem;">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted small" style="padding: 0.5rem 0; width: 40%;">Loại:</td>
                        <td class="fw-semibold" style="padding: 0.5rem 0; color: #1f2937;">
                            {{ $typeInfo['label'] }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small" style="padding: 0.5rem 0;">Trạng thái:</td>
                        <td style="padding: 0.5rem 0;">
                            <span class="badge" style="background: {{ $statusInfo['bg'] }}; color: {{ $statusInfo['color'] }}; padding: 4px 10px; font-size: 0.8125rem;">
                                {{ $statusInfo['label'] }}
                            </span>
                        </td>
                    </tr>
                    @if($notification->priority > 0)
                    <tr>
                        <td class="text-muted small" style="padding: 0.5rem 0;">Độ ưu tiên:</td>
                        <td style="padding: 0.5rem 0;">
                            <span class="badge bg-danger">{{ $notification->priority }}</span>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-muted small" style="padding: 0.5rem 0;">Ngày tạo:</td>
                        <td class="fw-semibold" style="padding: 0.5rem 0; color: #1f2937;">{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @if($notification->processed_at)
                    <tr>
                        <td class="text-muted small" style="padding: 0.5rem 0;">Ngày xử lý:</td>
                        <td class="fw-semibold" style="padding: 0.5rem 0; color: #1f2937;">{{ $notification->processed_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- User Info -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
            <div class="card-header bg-white border-bottom" style="padding: 1rem 1.25rem;">
                <h6 class="mb-0 fw-semibold" style="color: #374151;">Người gửi</h6>
            </div>
            <div class="card-body" style="padding: 1.25rem;">
                @if($notification->user)
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #6366f1; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.875rem; margin-right: 12px;">
                            {{ strtoupper(substr($notification->user->name, 0, 1)) }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div class="fw-semibold" style="color: #1f2937; font-size: 0.9375rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $notification->user->name }}
                            </div>
                            <div class="text-muted small" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $notification->user->email }}
                            </div>
                        </div>
                    </div>
                    <div class="small text-muted">ID: {{ $notification->user->id }}</div>
                @else
                    <p class="text-muted small mb-0">N/A</p>
                @endif
            </div>
        </div>

        <!-- Admin Reviewer -->
        @if($notification->admin)
            <div class="card border-0 shadow-sm mb-3" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom" style="padding: 1rem 1.25rem;">
                    <h6 class="mb-0 fw-semibold" style="color: #374151;">Người xử lý</h6>
                </div>
                <div class="card-body" style="padding: 1.25rem;">
                    <div class="d-flex align-items-center">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #10b981; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.875rem; margin-right: 12px;">
                            {{ strtoupper(substr($notification->admin->name, 0, 1)) }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div class="fw-semibold" style="color: #1f2937; font-size: 0.9375rem;">{{ $notification->admin->name }}</div>
                            <div class="text-muted small">{{ $notification->admin->email }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Actions -->
        @if($notification->status == 'pending')
            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom" style="padding: 1rem 1.25rem;">
                    <h6 class="mb-0 fw-semibold" style="color: #374151;">Thao tác</h6>
                </div>
                <div class="card-body" style="padding: 1.25rem;">
                    <form method="POST" action="{{ route('admin.notification.approve', $notification->id) }}" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label for="approve_notes" class="form-label small fw-semibold mb-1">Ghi chú (tùy chọn)</label>
                            <textarea class="form-control form-control-sm" id="approve_notes" name="admin_notes" rows="2" 
                                      placeholder="Nhập ghi chú..." 
                                      style="border-radius: 6px; font-size: 0.875rem;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100" style="border-radius: 6px; font-weight: 500;">
                            <i class="fa-regular fa-check me-1"></i>Duyệt
                        </button>
                    </form>
                    
                    <form method="POST" action="{{ route('admin.notification.reject', $notification->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="reject_notes" class="form-label small fw-semibold mb-1">
                                Lý do từ chối <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control form-control-sm" id="reject_notes" name="admin_notes" rows="2" required 
                                      placeholder="Nhập lý do từ chối..." 
                                      style="border-radius: 6px; font-size: 0.875rem;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100" style="border-radius: 6px; font-weight: 500;">
                            <i class="fa-regular fa-times me-1"></i>Từ chối
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
