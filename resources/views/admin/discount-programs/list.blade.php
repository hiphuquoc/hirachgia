@extends('layouts.admin')
@section('content')

<div class="titlePage">Quản Lý Chương Trình Giảm Giá</div>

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
        <a href="{{ route('admin.discount-programs.create') }}" class="btn btn-primary">
            <i class="fa-regular fa-plus"></i> Tạo chương trình mới
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="min-width:900px;">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;">STT</th>
                    <th>Tên chương trình</th>
                    <th>Số tier</th>
                    <th style="width:120px;">Trạng thái</th>
                    <th style="width:150px;">Thứ tự</th>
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
                                <small class="text-muted">{{ \App\Helpers\Charactor::limit($item->description, 100) }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $item->tiers->count() }} tier</span>
                            </td>
                            <td class="text-center">
                                @if($item->is_active)
                                    <span class="badge bg-success">Đang hoạt động</span>
                                @else
                                    <span class="badge bg-secondary">Tạm dừng</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->ordering }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.discount-programs.view', $item->id) }}" class="btn btn-sm btn-info" title="Xem/Sửa">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.discount-programs.delete', $item->id) }}" 
                                   class="btn btn-sm btn-danger" 
                                   title="Xóa"
                                   onclick="return confirm('Bạn có chắc muốn xóa chương trình này?')">
                                    <i class="fa-regular fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <p class="text-muted mb-0">Chưa có chương trình giảm giá nào</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    @if(!empty($list) && $list->hasPages())
    <div class="card-footer">
        {{ $list->links() }}
    </div>
    @endif
</div>
    
@endsection

