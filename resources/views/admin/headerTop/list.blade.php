@extends('layouts.admin')
@section('content')

<div class="titlePage">Quản lý Header Top - Thông báo & Khuyến mãi</div>

<!-- Language selector -->
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            <label class="form-label mb-0">Ngôn ngữ:</label>
            <select class="form-select" style="width: auto;" onchange="window.location.href='{{ route('admin.headerTop.list') }}?language=' + this.value">
                @foreach(config('language', []) as $lang)
                    <option value="{{ $lang['key'] }}" {{ ($language ?? 'vi') == $lang['key'] ? 'selected' : '' }}>
                        {{ $lang['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="card">
    <!-- ===== Table ===== -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="min-width:900px;">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;" class="text-center">STT</th>
                    <th>Badge Text</th>
                    <th>Nội dung thông báo</th>
                    <th style="width:150px;">Trạng thái</th>
                    <th style="width:150px;">Thời gian</th>
                    <th style="width:100px;" class="text-center">Thứ tự</th>
                    <th class="text-center" style="width:200px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list) && $list->isNotEmpty())
                    @foreach($list as $item)
                        <tr id="oneItem-{{ $item->id }}">
                            <td class="text-center">{{ ($loop->index + 1) + ($list->currentPage() - 1) * $list->perPage() }}</td>
                            <td>
                                <strong>{{ $item->badge_text ?? 'KHUYẾN MÃI' }}</strong>
                            </td>
                            <td>
                                <div style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {!! $item->message !!}
                                </div>
                                @if($item->link)
                                    <small class="text-muted d-block mt-1">
                                        <i class="fa-solid fa-link"></i> {{ $item->link }}
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">Đang hiển thị</span>
                                @else
                                    <span class="badge bg-secondary">Đã tắt</span>
                                @endif
                            </td>
                            <td>
                                @if($item->start_date || $item->end_date)
                                    <small>
                                        @if($item->start_date)
                                            Từ: {{ date('d/m/Y', strtotime($item->start_date)) }}<br>
                                        @endif
                                        @if($item->end_date)
                                            Đến: {{ date('d/m/Y', strtotime($item->end_date)) }}
                                        @endif
                                    </small>
                                @else
                                    <small class="text-muted">Luôn hiển thị</small>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->ordering }}</td>
                            <td>
                                <div class="actionBoxOfList">
                                    <a href="{{ route('admin.headerTop.view', ['id' => $item->id, 'language' => $item->language]) }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <div>Sửa</div>
                                    </a>
                                    <div class="actionDelete" onclick="deleteItem({{ $item->id }});">
                                        <i class="fa-solid fa-trash"></i>
                                        <div>Xóa</div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fa-regular fa-inbox fa-2x mb-2"></i>
                                <div>Không có dữ liệu phù hợp!</div>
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

<!-- Nút thêm -->
<a href="{{ route('admin.headerTop.view', ['language' => $language ?? 'vi']) }}" class="addItemBox">
    <i class="fa-regular fa-plus"></i>
    <span>Thêm</span>
</a>
    
@endsection
@push('scriptCustom')
    <script type="text/javascript">
        function deleteItem(id){
            if(confirm('Bạn có chắc chắn muốn xóa thông báo này?')) {
                $.ajax({
                    url         : "{{ route('admin.headerTop.delete') }}",
                    type        : "GET",
                    dataType    : "json",
                    data        : { id: id }
                }).done(function(response){
                    if(response.success) {
                        $('#oneItem-'+id).fadeOut(300, function(){
                            $(this).remove();
                        });
                        // Show success message
                        alert(response.message);
                    } else {
                        alert(response.message);
                    }
                }).fail(function(){
                    alert('Có lỗi xảy ra khi xóa!');
                });
            }
        }
    </script>
@endpush

