@extends('layouts.admin')
@section('content')

<div class="titlePage">
    <div style="display: flex; align-items: center; justify-content: space-between;">
        <div>
            <h1 style="margin: 0; font-size: 1.75rem; font-weight: 600; color: #1f2937;">
                <i class="fa-regular fa-bell" style="margin-right: 12px; color: #6366f1;"></i>
                Quản Lý Thông Báo
            </h1>
            <p style="margin: 4px 0 0 0; color: #6b7280; font-size: 0.875rem;">Quản lý và xử lý tất cả thông báo hệ thống</p>
        </div>
    </div>
</div>

<!-- ===== START: SEARCH FORM ===== -->
<form id="formSearch" method="get" action="{{ route('admin.notification.list') }}">
    <div class="card mb-4" style="border: none; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border-radius: 8px;">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Loại thông báo</label>
                    <select class="form-select" name="search_type">
                        <option value="">Tất cả loại</option>
                        <option value="company_ownership_verification" {{ ($params['search_type'] ?? '') == 'company_ownership_verification' ? 'selected' : '' }}>Xác minh quyền DN</option>
                        <option value="post_approval" {{ ($params['search_type'] ?? '') == 'post_approval' ? 'selected' : '' }}>Duyệt bài đăng</option>
                        <option value="post_rejection" {{ ($params['search_type'] ?? '') == 'post_rejection' ? 'selected' : '' }}>Từ chối bài đăng</option>
                        <option value="other" {{ ($params['search_type'] ?? '') == 'other' ? 'selected' : '' }}>Khác</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Trạng thái</label>
                    <select class="form-select" name="search_status">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ ($params['search_status'] ?? '') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="approved" {{ ($params['search_status'] ?? '') == 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                        <option value="rejected" {{ ($params['search_status'] ?? '') == 'rejected' ? 'selected' : '' }}>Đã từ chối</option>
                        <option value="read" {{ ($params['search_status'] ?? '') == 'read' ? 'selected' : '' }}>Đã đọc</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100" type="submit" style="height: 38px;">
                        <i class="fa-regular fa-magnifying-glass me-2"></i>Tìm kiếm
                    </button>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12 text-end">
                    @php
                        $xhtmlSettingView = \App\Helpers\Setting::settingView('viewAdminNotification', config('setting.admin_array_number_view'), $viewPerPage, $list->total());
                        echo $xhtmlSettingView;
                    @endphp
                </div>
            </div>
        </div>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border: none; border-left: 4px solid #10b981;">
        <i class="fa-regular fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border: none; border-left: 4px solid #ef4444;">
        <i class="fa-regular fa-circle-xmark me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Thống kê -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm" style="border-left: 4px solid #f59e0b; border-radius: 8px;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div style="width: 48px; height: 48px; border-radius: 8px; background: #fef3c7; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                        <i class="fa-regular fa-clock" style="color: #f59e0b; font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Chờ xử lý</div>
                        <div class="h4 mb-0 fw-bold" style="color: #1f2937;">{{ $stats['pending'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm" style="border-left: 4px solid #10b981; border-radius: 8px;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div style="width: 48px; height: 48px; border-radius: 8px; background: #d1fae5; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                        <i class="fa-regular fa-circle-check" style="color: #10b981; font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Đã duyệt</div>
                        <div class="h4 mb-0 fw-bold" style="color: #1f2937;">{{ $stats['approved'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm" style="border-left: 4px solid #ef4444; border-radius: 8px;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div style="width: 48px; height: 48px; border-radius: 8px; background: #fee2e2; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                        <i class="fa-regular fa-circle-xmark" style="color: #ef4444; font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Đã từ chối</div>
                        <div class="h4 mb-0 fw-bold" style="color: #1f2937;">{{ $stats['rejected'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm" style="border-left: 4px solid #6b7280; border-radius: 8px;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div style="width: 48px; height: 48px; border-radius: 8px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                        <i class="fa-regular fa-bell" style="color: #6b7280; font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted small mb-1">Tổng số</div>
                        <div class="h4 mb-0 fw-bold" style="color: #1f2937;">{{ $list->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Danh sách thông báo - List View -->
<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-0">
        @if(!empty($list) && $list->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="table-layout: fixed;">
                    <thead style="background: #f9fafb; border-bottom: 2px solid #e5e7eb;">
                        <tr>
                            <th style="width: 60px; padding: 1rem; font-weight: 600; color: #374151; font-size: 0.875rem;">STT</th>
                            <th style="width: 180px; padding: 1rem; font-weight: 600; color: #374151; font-size: 0.875rem;">Loại</th>
                            <th style="padding: 1rem; font-weight: 600; color: #374151; font-size: 0.875rem;">Tiêu đề</th>
                            <th style="width: 200px; padding: 1rem; font-weight: 600; color: #374151; font-size: 0.875rem;">Người gửi</th>
                            <th style="width: 120px; padding: 1rem; font-weight: 600; color: #374151; font-size: 0.875rem;">Trạng thái</th>
                            <th style="width: 150px; padding: 1rem; font-weight: 600; color: #374151; font-size: 0.875rem;">Thời gian</th>
                            <th style="width: 180px; padding: 1rem; font-weight: 600; color: #374151; font-size: 0.875rem; text-align: center;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($list as $item)
                            @php
                                $typeLabels = [
                                    'company_ownership_verification' => ['label' => 'Xác minh quyền DN', 'icon' => 'fa-building', 'color' => '#6366f1'],
                                    'post_approval' => ['label' => 'Duyệt bài đăng', 'icon' => 'fa-file-text', 'color' => '#06b6d4'],
                                    'post_rejection' => ['label' => 'Từ chối bài', 'icon' => 'fa-times-circle', 'color' => '#ef4444'],
                                    'other' => ['label' => 'Khác', 'icon' => 'fa-bell', 'color' => '#6b7280'],
                                ];
                                $typeInfo = $typeLabels[$item->type] ?? $typeLabels['other'];
                                
                                $statusLabels = [
                                    'pending' => ['label' => 'Chờ xử lý', 'color' => '#f59e0b', 'bg' => '#fef3c7', 'icon' => 'fa-clock'],
                                    'approved' => ['label' => 'Đã duyệt', 'color' => '#10b981', 'bg' => '#d1fae5', 'icon' => 'fa-check'],
                                    'rejected' => ['label' => 'Đã từ chối', 'color' => '#ef4444', 'bg' => '#fee2e2', 'icon' => 'fa-times'],
                                    'read' => ['label' => 'Đã đọc', 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'fa-eye'],
                                ];
                                $statusInfo = $statusLabels[$item->status] ?? $statusLabels['pending'];
                            @endphp
                            <tr style="border-bottom: 1px solid #e5e7eb; {{ $item->status == 'pending' ? 'background-color: #fffbeb;' : '' }}"
                                onmouseover="this.style.backgroundColor='{{ $item->status == 'pending' ? '#fef3c7' : '#f9fafb' }}';"
                                onmouseout="this.style.backgroundColor='{{ $item->status == 'pending' ? '#fffbeb' : 'transparent' }}';">
                                <td style="padding: 1rem; vertical-align: middle;">
                                    <span class="text-muted" style="font-size: 0.875rem;">{{ $loop->index + 1 + ($list->currentPage() - 1) * $list->perPage() }}</span>
                                </td>
                                <td style="padding: 1rem; vertical-align: middle;">
                                    <div class="d-flex align-items-center">
                                        <i class="fa-regular {{ $typeInfo['icon'] }} me-2" style="color: {{ $typeInfo['color'] }}; font-size: 1rem;"></i>
                                        <span style="font-size: 0.875rem; color: #374151; font-weight: 500;">{{ $typeInfo['label'] }}</span>
                                    </div>
                                    @if($item->priority > 0)
                                        <span class="badge bg-danger mt-1" style="font-size: 0.7rem; padding: 2px 6px;">
                                            <i class="fa-solid fa-star"></i> Ưu tiên
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 1rem; vertical-align: middle;">
                                    <div>
                                        <div style="font-weight: 600; color: #1f2937; font-size: 0.9375rem; margin-bottom: 4px;">
                                            {{ $item->title }}
                                        </div>
                                        @if($item->content)
                                            <div class="text-muted" style="font-size: 0.8125rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                {{ \App\Helpers\Charactor::limit($item->content, 120) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 1rem; vertical-align: middle;">
                                    @if($item->user)
                                        <div>
                                            <div style="font-weight: 600; color: #1f2937; font-size: 0.875rem; margin-bottom: 2px;">
                                                {{ $item->user->name }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                {{ \App\Helpers\Charactor::limit($item->user->email, 25) }}
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted" style="font-size: 0.875rem;">N/A</span>
                                    @endif
                                </td>
                                <td style="padding: 1rem; vertical-align: middle;">
                                    <span class="badge" style="background: {{ $statusInfo['bg'] }}; color: {{ $statusInfo['color'] }}; border: none; padding: 6px 12px; font-size: 0.8125rem; font-weight: 600; border-radius: 6px;">
                                        <i class="fa-regular {{ $statusInfo['icon'] }} me-1"></i>{{ $statusInfo['label'] }}
                                    </span>
                                </td>
                                <td style="padding: 1rem; vertical-align: middle;">
                                    <div style="font-size: 0.8125rem; color: #6b7280;">
                                        <div style="margin-bottom: 2px;">
                                            <i class="fa-regular fa-calendar me-1"></i>{{ $item->created_at->format('d/m/Y') }}
                                        </div>
                                        <div>
                                            <i class="fa-regular fa-clock me-1"></i>{{ $item->created_at->format('H:i') }}
                                        </div>
                                        @if($item->processed_at)
                                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                                Xử lý: {{ $item->processed_at->format('d/m/Y') }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 1rem; vertical-align: middle; text-align: center;">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('admin.notification.view', ['id' => $item->id]) }}" 
                                           class="btn btn-sm btn-light" 
                                           style="border-radius: 6px; padding: 6px 12px; border: 1px solid #d1d5db;"
                                           title="Xem chi tiết">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        @if($item->status == 'pending')
                                            <button type="button" 
                                                    class="btn btn-sm btn-success approve-btn" 
                                                    data-id="{{ $item->id }}"
                                                    style="border-radius: 6px; padding: 6px 12px;"
                                                    title="Duyệt">
                                                <i class="fa-regular fa-check"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger reject-btn" 
                                                    data-id="{{ $item->id }}"
                                                    style="border-radius: 6px; padding: 6px 12px;"
                                                    title="Từ chối">
                                                <i class="fa-regular fa-times"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($list->hasPages())
                <div class="card-footer border-top bg-white" style="padding: 1rem 1.5rem;">
                    {{ $list->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <div style="font-size: 3rem; color: #e5e7eb; margin-bottom: 1rem;">
                    <i class="fa-regular fa-inbox"></i>
                </div>
                <h5 class="text-muted mb-2">Không có thông báo nào</h5>
                <p class="text-muted small mb-0">Chưa có thông báo nào trong hệ thống</p>
            </div>
        @endif
    </div>
</div>

<!-- Modal Duyệt -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 8px; border: none;">
            <form id="approveForm" method="POST">
                @csrf
                <div class="modal-header" style="border-bottom: 1px solid #e5e7eb;">
                    <h5 class="modal-title fw-semibold">
                        <i class="fa-regular fa-circle-check me-2" style="color: #10b981;"></i>Duyệt thông báo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="approve_notes" class="form-label small fw-semibold">Ghi chú (tùy chọn)</label>
                        <textarea class="form-control" id="approve_notes" name="admin_notes" rows="3" 
                                  placeholder="Nhập ghi chú nếu cần..." 
                                  style="border-radius: 6px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #e5e7eb;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 6px;">Hủy</button>
                    <button type="submit" class="btn btn-success" style="border-radius: 6px;">
                        <i class="fa-regular fa-check me-1"></i>Duyệt
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Từ chối -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 8px; border: none;">
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-header" style="border-bottom: 1px solid #e5e7eb;">
                    <h5 class="modal-title fw-semibold">
                        <i class="fa-regular fa-circle-xmark me-2" style="color: #ef4444;"></i>Từ chối thông báo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reject_notes" class="form-label small fw-semibold">
                            Lý do từ chối <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="reject_notes" name="admin_notes" rows="3" required 
                                  placeholder="Vui lòng nhập lý do từ chối..." 
                                  style="border-radius: 6px;"></textarea>
                        <small class="form-text text-muted">Tối thiểu 10 ký tự</small>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #e5e7eb;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 6px;">Hủy</button>
                    <button type="submit" class="btn btn-danger" style="border-radius: 6px;">
                        <i class="fa-regular fa-times me-1"></i>Từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scriptCustom')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Approve button
    document.querySelectorAll('.approve-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const form = document.getElementById('approveForm');
            form.action = '{{ route("admin.notification.approve", ":id") }}'.replace(':id', id);
            const modal = new bootstrap.Modal(document.getElementById('approveModal'));
            modal.show();
        });
    });
    
    // Reject button
    document.querySelectorAll('.reject-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const form = document.getElementById('rejectForm');
            form.action = '{{ route("admin.notification.reject", ":id") }}'.replace(':id', id);
            const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
            modal.show();
        });
    });
});
</script>
@endpush

@endsection
