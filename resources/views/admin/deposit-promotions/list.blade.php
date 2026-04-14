@extends('layouts.admin')
@section('content')

<div class="titlePage">Quản Lý Chương Trình Khuyến Mãi Nạp Tiền</div>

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
        <a href="{{ route('admin.deposit-promotions.create') }}" class="btn btn-primary">
            <i class="fa-regular fa-plus"></i> Thêm chương trình mới
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="min-width:1000px;">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;">STT</th>
                    <th>Tên chương trình</th>
                    <th style="width:150px;">Mức nạp</th>
                    <th style="width:120px;">Chiết khấu</th>
                    <th style="width:100px;">Thứ tự</th>
                    <th style="width:150px;">Thời gian</th>
                    <th style="width:120px;">Trạng thái</th>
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
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge" style="background-color: #0dcaf0; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">
                                        Từ: {{ \App\Helpers\Number::formatCurrency($item->min_amount) }}
                                    </span>
                                    @if($item->max_amount)
                                        <span class="badge" style="background-color: #6c757d; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">
                                            Đến: {{ \App\Helpers\Number::formatCurrency($item->max_amount) }}
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: #28c76f; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">
                                            Không giới hạn
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @if($item->discount_percent > 0)
                                        <span class="badge" style="background-color: #ffc107; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; font-weight: 600;">
                                            {{ number_format($item->discount_percent, 1) }}%
                                        </span>
                                    @endif
                                    @if($item->discount_amount > 0)
                                        <span class="badge" style="background-color: #28c76f; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; font-weight: 600;">
                                            +{{ \App\Helpers\Number::formatCurrency($item->discount_amount) }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="background-color: #ffc107; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">{{ $item->sort_order }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1 small">
                                    @if($item->start_date)
                                        <div><strong>Bắt đầu:</strong> {{ $item->start_date->format('d/m/Y H:i') }}</div>
                                    @else
                                        <div class="text-muted">Không giới hạn</div>
                                    @endif
                                    @if($item->end_date)
                                        <div><strong>Kết thúc:</strong> {{ $item->end_date->format('d/m/Y H:i') }}</div>
                                    @else
                                        <div class="text-muted">Không giới hạn</div>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @if($item->is_active)
                                    <span class="badge" style="background-color: #28c76f; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">Đang hoạt động</span>
                                @else
                                    <span class="badge" style="background-color: #6c757d; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem;">Tạm dừng</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.deposit-promotions.edit', $item->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Chỉnh sửa">
                                        <i class="fa-regular fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.deposit-promotions.toggleStatus', $item->id) }}" 
                                       class="btn btn-sm {{ $item->is_active ? 'btn-warning' : 'btn-success' }}" 
                                       title="{{ $item->is_active ? 'Tạm dừng' : 'Kích hoạt' }}">
                                        <i class="fa-regular fa-{{ $item->is_active ? 'pause' : 'play' }}"></i>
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
                                <div>Chưa có chương trình khuyến mãi nào!</div>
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
            if(confirm('Bạn có chắc muốn xóa chương trình khuyến mãi này?')) {
                window.location.href = '{{ route("admin.deposit-promotions.delete", ":id") }}'.replace(':id', id);
            }
        }
    </script>
@endpush

