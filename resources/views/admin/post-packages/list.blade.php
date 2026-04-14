@extends('layouts.admin')
@section('content')

<div class="titlePage">Quản Lý Gói Đăng Tin</div>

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
    <div class="card-header d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.post-packages.create') }}" class="btn btn-primary">
            <i class="fa-regular fa-plus"></i> Thêm gói mới
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="min-width:900px;">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;">STT</th>
                    <th>Tên gói</th>
                    <th style="width:150px;">Giá</th>
                    <th style="width:120px;">Thời hạn</th>
                    <th style="width:100px;">Priority</th>
                    <th style="width:120px;">Trạng thái</th>
                    <th style="width:150px;">Tính năng</th>
                    <th class="text-center" style="width:200px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list) && $list->isNotEmpty())
                    @foreach($list as $item)
                        <tr id="oneItem-{{ $item->id }}">
                            <td class="text-center">{{ $loop->index + 1 + ($list->currentPage() - 1) * $list->perPage() }}</td>
                            <td>
                                <div>
                                    <strong class="fs-6">{{ $item->name }}</strong>
                                </div>
                                @if($item->description)
                                    <div class="text-muted small mt-1">
                                        {{ \App\Helpers\Charactor::limit($item->description, 100) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge" style="background-color: #28c76f; color: #fff; padding: 6px 12px; border-radius: 4px; font-size: 1rem; font-weight: 600;">
                                    {{ \App\Helpers\Number::formatCurrency($item->price) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="background-color: #0dcaf0; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">{{ $item->duration_days }} ngày</span>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="background-color: #ffc107; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">{{ $item->priority }}</span>
                            </td>
                            <td class="text-center">
                                @if($item->is_active)
                                    <span class="badge" style="background-color: #28c76f; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">Đang hoạt động</span>
                                @else
                                    <span class="badge" style="background-color: #6c757d; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">Tạm dừng</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @if($item->is_featured)
                                        <span class="badge" style="background-color: #0d6efd; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block; width: fit-content;">Nổi bật</span>
                                    @endif
                                    @if($item->is_highlighted)
                                        <span class="badge" style="background-color: #dc3545; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block; width: fit-content;">Highlight</span>
                                    @endif
                                    @if(!$item->is_featured && !$item->is_highlighted)
                                        <span class="text-muted small">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.post-packages.edit', $item->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Chỉnh sửa">
                                        <i class="fa-regular fa-edit"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-danger" 
                                            title="Xóa"
                                            onclick="deleteItem({{ $item->id }})">
                                        <i class="fa-regular fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fa-regular fa-inbox fa-2x mb-2"></i>
                                <div>Chưa có gói đăng tin nào!</div>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if(!empty($list) && $list->isNotEmpty())
        <div class="card-footer">
            {{ $list->appends(request()->query())->links('admin.template.paginate') }}
        </div>
    @endif
</div>
    
@endsection
@push('scriptCustom')
    <script type="text/javascript">
        function deleteItem(id){
            if(confirm('Bạn có chắc muốn xóa gói đăng tin này?')) {
                window.location.href = '{{ route("admin.post-packages.delete", ":id") }}'.replace(':id', id);
            }
        }
    </script>
@endpush

