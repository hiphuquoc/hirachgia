@extends('layouts.admin')
@section('content')

@php
    $titlePage = 'Thêm thông báo Header Top mới';
    $submit = 'admin.headerTop.createAndUpdate';
    if(!empty($type) && $type == 'edit'){
        $titlePage = 'Chỉnh sửa thông báo Header Top';
    }
    // Các biến cần thiết cho buttonAction
    $itemSeo = null;
    $prompts = [];
@endphp

<form id="formAction" class="needs-validation" action="{{ route($submit) }}" method="POST" novalidate>
@csrf
<input type="hidden" id="id" name="id" value="{{ $item->id ?? 0 }}" />
<input type="hidden" id="type" name="type" value="{{ $type ?? 'create' }}" />

<div class="pageAdminWithRightSidebar withRightSidebar">
    <div class="pageAdminWithRightSidebar_header">
        {{ $titlePage }}
        <!-- Language selector -->
        <div style="margin-top: 10px;">
            <label class="form-label">Ngôn ngữ:</label>
            <select class="form-select" id="language" name="language" style="width: auto; display: inline-block;" onchange="window.location.href='{{ route('admin.headerTop.view', ['id' => $item->id ?? 0]) }}?language=' + this.value">
                @foreach($languages ?? [] as $lang)
                    <option value="{{ $lang['key'] }}" {{ ($language ?? 'vi') == $lang['key'] ? 'selected' : '' }}>
                        {{ $lang['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    
    <!-- Error -->
    @if ($errors->any())
        <ul class="errorList">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    
    <!-- MESSAGE -->
    @include('admin.template.messageAction')
    
    <div class="pageAdminWithRightSidebar_main">
        <!-- START:: Main content -->
        <div class="pageAdminWithRightSidebar_main_content">
            <div class="pageAdminWithRightSidebar_main_content_item">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">Thông tin thông báo</h4>
                    </div>
                    <div class="card-body">
                        <div class="formBox">
                            <div class="formBox_full">
                                <!-- Badge Text -->
                                <div class="formBox_full_item">
                                    <label class="form-label" for="badge_text">Text Badge (Ví dụ: KHUYẾN MÃI, THÔNG BÁO)</label>
                                    <input type="text" class="form-control" id="badge_text" name="badge_text" 
                                           value="{{ old('badge_text') ?? $item->badge_text ?? 'KHUYẾN MÃI' }}" 
                                           placeholder="KHUYẾN MÃI">
                                    <small class="form-text text-muted">Text hiển thị trên badge bên trái</small>
                                </div>
                                
                                <!-- Message -->
                                <div class="formBox_full_item">
                                    <label class="form-label inputRequired" for="message">Nội dung thông báo <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="4" required 
                                              placeholder="Nhập nội dung thông báo hoặc khuyến mãi...">{{ old('message') ?? $item->message ?? '' }}</textarea>
                                    <small class="form-text text-muted">Có thể sử dụng HTML, ví dụ: <strong>Giảm giá 50%</strong> cho gói cao cấp</small>
                                    <div class="invalid-feedback">Vui lòng nhập nội dung thông báo</div>
                                </div>
                                
                                <!-- Link (Optional) -->
                                <div class="formBox_full_item">
                                    <label class="form-label" for="link">Link (Tùy chọn)</label>
                                    <input type="url" class="form-control" id="link" name="link" 
                                           value="{{ old('link') ?? $item->link ?? '' }}" 
                                           placeholder="https://example.com">
                                    <small class="form-text text-muted">Link khi click vào thông báo (để trống nếu không cần)</small>
                                </div>
                                
                                <!-- Link Text (Optional) -->
                                <div class="formBox_full_item">
                                    <label class="form-label" for="link_text">Text Link Button (Tùy chọn)</label>
                                    <input type="text" class="form-control" id="link_text" name="link_text" 
                                           value="{{ old('link_text') ?? $item->link_text ?? '' }}" 
                                           placeholder="Xem ngay">
                                    <small class="form-text text-muted">Text hiển thị trên button link</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="pageAdminWithRightSidebar_main_content_item">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h4 class="card-title">Cài đặt hiển thị</h4>
                    </div>
                    <div class="card-body">
                        <div class="formBox">
                            <div class="formBox_full">
                                <!-- Is Active -->
                                <div class="formBox_full_item">
                                    <div class="form-check form-check-success">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                               {{ (!empty($item) && $item->is_active) || empty($item) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Kích hoạt hiển thị</label>
                                    </div>
                                </div>
                                
                                <!-- Display Location -->
                                <div class="formBox_full_item">
                                    <label class="form-label inputRequired" for="display_location">Vị trí hiển thị <span class="text-danger">*</span></label>
                                    <select class="form-select" id="display_location" name="display_location" required>
                                        <option value="all" {{ (old('display_location') ?? $item->display_location ?? 'all') == 'all' ? 'selected' : '' }}>
                                            Tất cả trang (Trang chủ + /user)
                                        </option>
                                        <option value="main" {{ (old('display_location') ?? $item->display_location ?? '') == 'main' ? 'selected' : '' }}>
                                            Chỉ trang chính (Không hiển thị ở /user)
                                        </option>
                                        <option value="user" {{ (old('display_location') ?? $item->display_location ?? '') == 'user' ? 'selected' : '' }}>
                                            Chỉ trang /user và /user/*
                                        </option>
                                    </select>
                                    <small class="form-text text-muted">Chọn vị trí hiển thị thông báo này</small>
                                    <div class="invalid-feedback">Vui lòng chọn vị trí hiển thị</div>
                                </div>
                                
                                <!-- Duration -->
                                <div class="formBox_full_item">
                                    <label class="form-label" for="duration">Thời gian hiển thị (ms)</label>
                                    <input type="number" class="form-control" id="duration" name="duration" 
                                           value="{{ old('duration') ?? $item->duration ?? 5000 }}" 
                                           min="1000" max="60000" step="1000">
                                    <small class="form-text text-muted">Thời gian hiển thị mỗi slide khi có nhiều thông báo (1000-60000ms, mặc định: 5000ms = 5 giây)</small>
                                </div>
                                
                                <!-- Ordering -->
                                <div class="formBox_full_item">
                                    <label class="form-label" for="ordering">Thứ tự hiển thị</label>
                                    <input type="number" class="form-control" id="ordering" name="ordering" 
                                           value="{{ old('ordering') ?? $item->ordering ?? 0 }}" 
                                           min="0" step="1">
                                    <small class="form-text text-muted">Số nhỏ hơn sẽ hiển thị trước</small>
                                </div>
                                
                                <!-- Start Date -->
                                <div class="formBox_full_item">
                                    <label class="form-label" for="start_date">Ngày bắt đầu (Tùy chọn)</label>
                                    <input type="datetime-local" class="form-control" id="start_date" name="start_date" 
                                           value="{{ !empty($item->start_date) ? date('Y-m-d\TH:i', strtotime($item->start_date)) : '' }}">
                                    <small class="form-text text-muted">Để trống nếu muốn hiển thị ngay</small>
                                </div>
                                
                                <!-- End Date -->
                                <div class="formBox_full_item">
                                    <label class="form-label" for="end_date">Ngày kết thúc (Tùy chọn)</label>
                                    <input type="datetime-local" class="form-control" id="end_date" name="end_date" 
                                           value="{{ !empty($item->end_date) ? date('Y-m-d\TH:i', strtotime($item->end_date)) : '' }}">
                                    <small class="form-text text-muted">Để trống nếu muốn hiển thị mãi mãi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END:: Main content -->
        
        <!-- START:: Sidebar content -->
        <div class="pageAdminWithRightSidebar_main_rightSidebar">
            <!-- Action buttons -->
            @include('admin.headerTop.buttonAction', [
                'routeBack' => 'admin.headerTop.list',
            ])
        </div>
        <!-- END:: Sidebar content -->
    </div>
</div>
</form>

@endsection
@push('scriptCustom')
    <script type="text/javascript">
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
@endpush

