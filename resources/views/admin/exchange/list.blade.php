@extends('layouts.admin')
@section('content')

<div class="titlePage">Danh Sách Sàn Kết Nối</div>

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

@include('admin.exchange.search', compact('list'))

<div class="card">
    <!-- ===== Table ===== -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="min-width:900px;">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;" class="text-center">STT</th>
                    <th style="width:180px;" class="text-center">Ảnh</th>
                    <th>Thông tin sàn kết nối</th>
                    <th style="width:200px;">Thông tin khác</th>
                    <th class="text-center" style="width:200px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list)&&$list->isNotEmpty())
                    @foreach($list as $item)
                        @include('admin.exchange.row', [
                            'item'  => $item,
                            'no'    => $loop->index + 1 + ($list->currentPage() - 1) * $list->perPage(),
                        ])
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center py-4">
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
    @if(!empty($list) && $list->isNotEmpty() && method_exists($list, 'links'))
        <div class="card-footer">
            {{ $list->appends(request()->query())->links('admin.template.paginate') }}
        </div>
    @endif
</div>

{{-- <!-- Nút thêm -->
<a href="{{ route('admin.exchange.view') }}" class="addItemBox">
    <i class="fa-regular fa-plus"></i>
    <span>Thêm</span>
</a> --}}
    
@endsection
@push('scriptCustom')
    <script type="text/javascript">
        function deleteItem(id){
            if(confirm('{{ config("admin.alert.confirmRemove") }}')) {
                $.ajax({
                    url         : "{{ route('admin.exchange.delete') }}",
                    type        : "get",
                    dataType    : "html",
                    data        : { id : id }
                }).done(function(data){
                    if(data==true) {
                        $('#oneItem-'+id).remove();
                        $('#oneItemSub-'+id).remove();
                    }
                });
            }
        }
    </script>
@endpush