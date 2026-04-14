@extends('layouts.admin')
@section('content')

<div class="titlePage">Danh Sách Bài Đăng</div>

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

<!-- ===== START: SEARCH FORM ===== -->
<form id="formSearch" method="get" action="{{ route('admin.post.list') }}">
    <div class="searchBox">
        <div class="searchBox_item">
            <div class="input-group">
                <input type="text" class="form-control" name="search_name" placeholder="Tìm theo tên" value="{{ $params['search_name'] ?? null }}">
                <button class="btn btn-primary waves-effect" id="button-addon2" type="submit" aria-label="Tìm">Tìm</button>
            </div>
        </div>
        @if(!empty($exchangeInfos))
            <div class="searchBox_item">
                <select class="form-select select2" name="search_exchange_info" onChange="submitForm('formSearch');">
                    <option value="0">- Tìm theo Chuyên mục -</option>
                    @foreach($exchangeInfos as $exchangeInfo)
                        @php
                            $selected   = null;
                            if(!empty($params['search_exchange_info'])&&$params['search_exchange_info']==$exchangeInfo->id) $selected = 'selected';
                        @endphp
                        <option value="{{ $exchangeInfo->id }}" {{ $selected }}>{{ $exchangeInfo->seo->title }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        @if(!empty($exchangeTags))
            <div class="searchBox_item">
                <select class="form-select select2" name="search_exchange_tag" onChange="submitForm('formSearch');">
                    <option value="0">- Tìm theo Tags -</option>
                    @foreach($exchangeTags as $exchangeTag)
                        @php
                            $selected   = null;
                            if(!empty($params['search_exchange_tag'])&&$params['search_exchange_tag']==$exchangeTag->id) $selected = 'selected';
                        @endphp
                        <option value="{{ $exchangeTag->id }}" {{ $selected }}>{{ $exchangeTag->seo->title }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="searchBox_item" style="margin-left:auto;text-align:right;">
            @php
                $xhtmlSettingView   = \App\Helpers\Setting::settingView('viewPostInfo', config('setting.admin_array_number_view'), $viewPerPage, $list->total());
                echo $xhtmlSettingView;
            @endphp
        </div>
    </div>
</form>

<div class="card">
    <!-- ===== Table ===== -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="min-width:900px;">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;" class="text-center">STT</th>
                    <th style="width:180px;" class="text-center">Ảnh</th>
                    <th>Thông tin bài đăng</th>
                    <th style="width:200px;">Trạng thái & Thời gian</th>
                    <th class="text-center" style="width:200px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list)&&$list->isNotEmpty())
                    @foreach($list as $item)
                        @include('admin.post.row', [
                            'item'          => $item,
                            'no'            => $loop->index + 1 + ($list->currentPage() - 1) * $list->perPage(),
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
    @if(!empty($list) && $list->isNotEmpty())
        <div class="card-footer">
            {{ $list->appends(request()->query())->links('admin.template.paginate') }}
        </div>
    @endif
</div>

{{-- <!-- Nút thêm -->
<a href="{{ route('admin.category.view') }}" class="addItemBox">
    <i class="fa-regular fa-plus"></i>
    <span>Thêm</span>
</a> --}}
    
@endsection
@push('scriptCustom')
    <script type="text/javascript">
        function deleteItem(id){
            if(confirm('{{ config("admin.alert.confirmRemove") }}')) {
                $.ajax({
                    url         : "{{ route('admin.post.delete') }}",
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