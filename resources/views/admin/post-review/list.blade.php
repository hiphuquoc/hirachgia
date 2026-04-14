@extends('layouts.admin')
@section('content')

<div class="titlePage">Duyệt Bài Đăng</div>
<!-- ===== START: SEARCH FORM ===== -->
<form id="formSearch" method="get" action="{{ route('admin.post-review.list') }}">
    <div class="searchBox">
        <div class="searchBox_item">
            <div class="input-group">
                <input type="text" class="form-control" name="search_name" placeholder="Tìm theo tên bài đăng" value="{{ $params['search_name'] ?? null }}">
                <button class="btn btn-primary waves-effect" id="button-addon2" type="submit" aria-label="Tìm">Tìm</button>
            </div>
        </div>
        <div class="searchBox_item">
            <div class="input-group">
                <input type="text" class="form-control" name="search_user" placeholder="Tìm theo tên/email người đăng" value="{{ $params['search_user'] ?? null }}">
                <button class="btn btn-primary waves-effect" type="submit" aria-label="Tìm">Tìm</button>
            </div>
        </div>
        <div class="searchBox_item" style="margin-left:auto;text-align:right;">
            @php
                $xhtmlSettingView = \App\Helpers\Setting::settingView('viewPostReview', config('setting.admin_array_number_view'), $viewPerPage, $list->total());
                echo $xhtmlSettingView;
            @endphp
        </div>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <!-- ===== Table ===== -->
    <div class="table-responsive">
        <form id="formApproveMultiple" method="POST" action="{{ route('admin.post-review.approve-multiple') }}">
            @csrf
            <table class="table table-bordered" style="min-width:900px;">
                <thead>
                    <tr>
                        <th style="width:50px;">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                        </th>
                        <th style="width:60px;">STT</th>
                        <th style="width:200px;">Thông tin bài đăng</th>
                        <th style="width:150px;">Người đăng</th>
                        <th style="width:120px;">Gói đăng</th>
                        <th style="width:150px;">Thời gian</th>
                        <th class="text-center" style="width:200px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($list) && $list->isNotEmpty())
                        @foreach($list as $item)
                            <tr id="oneItem-{{ $item->id }}">
                                <td>
                                    <input type="checkbox" name="post_ids[]" value="{{ $item->id }}" class="post-checkbox">
                                </td>
                                <td>{{ $loop->index + 1 + ($list->currentPage() - 1) * $list->perPage() }}</td>
                                <td>
                                    <div>
                                        <strong>{{ $item->seo->title ?? 'Chưa có tiêu đề' }}</strong>
                                    </div>
                                    @if($item->seo && $item->seo->description)
                                        <div class="text-muted small mt-1">
                                            @php
                                                $desc = $item->seo->description;
                                                if (mb_strlen($desc) > 80) {
                                                    $desc = mb_substr($desc, 0, 80) . '...';
                                                }
                                                echo $desc;
                                            @endphp
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->user)
                                        <div><strong>{{ $item->user->name }}</strong></div>
                                        <div class="text-muted small">{{ $item->user->email }}</div>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->postPackage)
                                        <span class="badge" style="background-color: #0dcaf0; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block;">{{ $item->postPackage->name }}</span>
                                        <div class="text-muted small mt-1">
                                            {{ \App\Helpers\Number::formatCurrency($item->postPackage->price) }}
                                        </div>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">
                                        <div><strong>Tạo:</strong> {{ $item->created_at->format('d/m/Y H:i') }}</div>
                                        @if($item->expired_at)
                                            <div class="text-muted mt-1">
                                                <strong>Hết hạn:</strong> {{ $item->expired_at->format('d/m/Y') }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.post-review.view', ['id' => $item->id]) }}" 
                                           class="btn btn-sm btn-info" title="Xem chi tiết">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.post-review.approve', $item->id) }}" 
                                              method="POST" 
                                              style="display:inline;"
                                              onsubmit="return confirm('Bạn có chắc muốn duyệt bài đăng này?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Duyệt">
                                                <i class="fa-regular fa-check"></i>
                                            </button>
                                        </form>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                title="Từ chối"
                                                onclick="showRejectModal({{ $item->id }})">
                                            <i class="fa-regular fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center">Không có bài đăng nào chờ duyệt!</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            
            @if(!empty($list) && $list->isNotEmpty())
                <div class="card-footer">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Bạn có chắc muốn duyệt các bài đăng đã chọn?');">
                        <i class="fa-regular fa-check-double"></i> Duyệt các bài đã chọn
                    </button>
                </div>
            @endif
        </form>
    </div>
    <!-- Pagination -->
    {{ !empty($list && $list->isNotEmpty()) ? $list->appends(request()->query())->links('admin.template.paginate') : '' }}
</div>

<!-- Modal Từ chối -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formReject" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Từ chối bài đăng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label">Lý do từ chối (tùy chọn)</label>
                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="3" placeholder="Nhập lý do từ chối..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">Xác nhận từ chối</button>
                </div>
            </form>
        </div>
    </div>
</div>
    
@endsection
@push('scriptCustom')
    <script type="text/javascript">
        function toggleSelectAll(checkbox) {
            const checkboxes = document.querySelectorAll('.post-checkbox');
            checkboxes.forEach(cb => cb.checked = checkbox.checked);
        }
        
        function showRejectModal(postId) {
            const form = document.getElementById('formReject');
            form.action = '{{ route("admin.post-review.reject", ":id") }}'.replace(':id', postId);
            const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
            modal.show();
        }
    </script>
@endpush

