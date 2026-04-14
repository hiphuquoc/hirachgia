@extends('layouts.admin')
@section('content')

<div class="titlePage">Danh Sách Slider</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.slider.list') }}" method="GET" class="row">
            <div class="col-md-4">
                <input type="text" name="search_name" value="{{ $params['search_name'] ?? '' }}" class="form-control" placeholder="Tìm kiếm theo tiêu đề...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-striped" style="min-width:900px;">
            <thead>
                <tr>
                    <th style="width:60px;" class="text-center">STT</th>
                    <th style="width:200px;" class="text-center">Ảnh</th>
                    <th>Thông tin</th>
                    <th class="text-center" style="width:120px;">Trạng thái</th>
                    <th class="text-center" width="120px">-</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list) && $list->isNotEmpty())
                    @foreach($list as $item)
                        <tr id="sliderCard-{{ $item->id }}">
                            <td class="text-center">{{ $loop->index + 1 }}</td>
                            <td class="text-center">
                                @if(!empty($item->image))
                                    <img src="{{ \App\Helpers\Image::getUrlImageSmallByUrlImage($item->image) }}" alt="{{ $item->title }}" style="max-width: 150px; border-radius: 4px;">
                                @else
                                    <span class="text-muted">Chưa có ảnh</span>
                                @endif
                            </td>
                            <td>
                                <div><strong>{{ $item->title ?? 'Chưa có tiêu đề' }}</strong></div>
                                @if(!empty($item->tag))
                                    <div><span class="badge bg-info text-dark">{{ $item->tag }}</span></div>
                                @endif
                                @if(!empty($item->description))
                                    <div class="text-muted small mt-1">{{ Str::limit($item->description, 80) }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(!empty($item->flag_show) && $item->flag_show == 1)
                                    <span class="badge bg-success">Hiển thị</span>
                                @else
                                    <span class="badge bg-secondary">Đang ẩn</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.slider.view', ['id' => $item->id]) }}" class="btn btn-sm btn-primary" title="Sửa">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteItem({{ $item->id }})" title="Xóa">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr><td colspan="5" class="text-center">Không có dữ liệu phù hợp!</td></tr>
                @endif
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    @if($list->hasPages())
        <div class="mt-3">
            {{ $list->appends(request()->query())->links('admin.template.paginate') }}
        </div>
    @endif
</div>

<!-- Nút thêm -->
<a href="{{ route('admin.slider.view') }}" class="addItemBox">
    <i class="fa-regular fa-plus"></i>
    <span>Thêm</span>
</a>

@endsection

@push('scriptCustom')
    <script type="text/javascript">
        function deleteItem(id){
            if(confirm('Bạn có chắc chắn muốn xóa slider này không?')) {
                $.ajax({
                    url         : "{{ route('admin.slider.delete') }}",
                    type        : "get",
                    dataType    : "html",
                    data        : { id : id }
                }).done(function(data){
                    if(data == true || data === 'true' || data == 1) {
                        $('#sliderCard-' + id).remove();
                    } else {
                        alert('Xóa thất bại!');
                    }
                });
            }
        }
    </script>
@endpush
