@extends('layouts.admin')
@section('content')

@php
    $titlePage = 'Thêm Slider mới';
    $submit = 'admin.slider.createAndUpdate';
    if(!empty($type) && $type == 'edit'){
        $titlePage = 'Chỉnh sửa Slider';
    }
@endphp

<div class="titlePage">{{ $titlePage }}</div>

@if ($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('message') || !empty($message))
    <div class="alert alert-success mt-3">
        {{ session('message') ?? $message }}
    </div>
@endif

<form id="formAction" class="needs-validation mt-3" action="{{ route($submit) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $item->id ?? 0 }}" />
    <input type="hidden" name="type" value="{{ $type }}" />

    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin cơ bản</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Thẻ Tag (VD: Khám phá Rạch Giá)</label>
                        <input type="text" name="tag" class="form-control" value="{{ old('tag', $item->tag ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $item->title ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $item->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Vị trí nội dung</label>
                        <select name="position" class="form-control">
                            <option value="left" {{ (old('position', $item->position ?? '') == 'left') ? 'selected' : '' }}>Trái</option>
                            <option value="center" {{ (old('position', $item->position ?? '') == 'center') ? 'selected' : '' }}>Giữa</option>
                            <option value="right" {{ (old('position', $item->position ?? '') == 'right') ? 'selected' : '' }}>Phải</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Cấu hình Button 1 (Chính)</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Text nút 1</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $item->button_text ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Icon nút 1</label>
                            <select name="button_icon" class="form-control">
                                <option value="">Không có icon</option>
                                <option value="arrow-right" {{ (old('button_icon', $item->button_icon ?? '') == 'arrow-right') ? 'selected' : '' }}>Mũi tên phải →</option>
                                <option value="arrow-left" {{ (old('button_icon', $item->button_icon ?? '') == 'arrow-left') ? 'selected' : '' }}>Mũi tên trái ←</option>
                                <option value="shopping-cart" {{ (old('button_icon', $item->button_icon ?? '') == 'shopping-cart') ? 'selected' : '' }}>Giỏ hàng 🛒</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Link nút 1</label>
                            <input type="text" name="button_link" class="form-control" value="{{ old('button_link', $item->button_link ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Cấu hình Button 2 (Phụ)</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Text nút 2</label>
                            <input type="text" name="button2_text" class="form-control" value="{{ old('button2_text', $item->button2_text ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Link nút 2</label>
                            <input type="text" name="button2_link" class="form-control" value="{{ old('button2_link', $item->button2_link ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Hành động</h5>
                </div>
                <div class="card-body">
                    <button class="btn btn-primary w-100 mb-2" type="submit">
                        <i class="fa fa-save"></i> Lưu thông tin
                    </button>
                    <a href="{{ route('admin.slider.list') }}" class="btn btn-secondary w-100">
                        <i class="fa fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Hình ảnh Desktop</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">Kích thước khuyến nghị: 1920x800px</small>
                    </div>
                    @if(!empty($item->image))
                        <div class="mt-2 text-center">
                            <img src="{{ \App\Helpers\Image::getUrlImageSmallByUrlImage($item->image) }}" class="img-fluid rounded" alt="Desktop Image">
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Hình ảnh Mobile</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <input type="file" name="image_mobile" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">Kích thước khuyến nghị: 768x600px. Bỏ qua nếu muốn dùng chung ảnh Desktop.</small>
                    </div>
                    @if(!empty($item->image_mobile))
                        <div class="mt-2 text-center">
                            <img src="{{ \App\Helpers\Image::getUrlImageSmallByUrlImage($item->image_mobile) }}" class="img-fluid rounded" alt="Mobile Image">
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Trạng thái</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Thứ tự hiển thị</label>
                        <input type="number" name="ordering" class="form-control" value="{{ old('ordering', $item->ordering ?? 0) }}" min="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="flag_show" id="flag_show" value="1" {{ old('flag_show', $item->flag_show ?? 1) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="flag_show">
                                Hiển thị slider
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $item->notes ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>    
@endsection
