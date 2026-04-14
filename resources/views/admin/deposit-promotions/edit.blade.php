@extends('layouts.admin')
@section('content')

<div class="titlePage">Chỉnh Sửa Chương Trình Khuyến Mãi</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Thông tin chương trình khuyến mãi</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.deposit-promotions.update', $item->id) }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="name" class="form-label">Tên chương trình <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           value="{{ old('name', $item->name) }}"
                           placeholder="VD: Nạp từ 100.000đ - Giảm 5%">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="min_amount" class="form-label">Số tiền nạp tối thiểu (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="min_amount" name="min_amount" required 
                           min="0" step="1000" value="{{ old('min_amount', $item->min_amount) }}"
                           placeholder="VD: 100000">
                    <small class="text-muted">Số tiền tối thiểu để áp dụng khuyến mãi</small>
                </div>
                <div class="col-md-6">
                    <label for="max_amount" class="form-label">Số tiền nạp tối đa (VNĐ)</label>
                    <input type="number" class="form-control" id="max_amount" name="max_amount" 
                           min="0" step="1000" value="{{ old('max_amount', $item->max_amount) }}"
                           placeholder="Để trống = không giới hạn">
                    <small class="text-muted">Để trống nếu không giới hạn</small>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="discount_percent" class="form-label">Chiết khấu theo %</label>
                    <input type="number" class="form-control" id="discount_percent" name="discount_percent" 
                           min="0" max="100" step="0.01" value="{{ old('discount_percent', $item->discount_percent) }}"
                           placeholder="VD: 5 (cho 5%)">
                    <small class="text-muted">Nhập phần trăm chiết khấu (0-100)</small>
                </div>
                <div class="col-md-6">
                    <label for="discount_amount" class="form-label">Chiết khấu cố định (VNĐ)</label>
                    <input type="number" class="form-control" id="discount_amount" name="discount_amount" 
                           min="0" step="1000" value="{{ old('discount_amount', $item->discount_amount) }}"
                           placeholder="VD: 5000">
                    <small class="text-muted">Số tiền được tặng thêm cố định</small>
                </div>
            </div>

            <div class="alert alert-info">
                <strong>Lưu ý:</strong> Bạn phải nhập ít nhất một trong hai loại chiết khấu (phần trăm hoặc số tiền cố định). 
                Có thể kết hợp cả hai loại.
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="start_date" class="form-label">Ngày bắt đầu</label>
                    <input type="datetime-local" class="form-control" id="start_date" name="start_date" 
                           value="{{ old('start_date', $item->start_date ? $item->start_date->format('Y-m-d\TH:i') : '') }}">
                    <small class="text-muted">Để trống nếu không giới hạn</small>
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">Ngày kết thúc</label>
                    <input type="datetime-local" class="form-control" id="end_date" name="end_date" 
                           value="{{ old('end_date', $item->end_date ? $item->end_date->format('Y-m-d\TH:i') : '') }}">
                    <small class="text-muted">Để trống nếu không giới hạn</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3" 
                          placeholder="Mô tả về chương trình khuyến mãi...">{{ old('description', $item->description) }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="sort_order" class="form-label">Thứ tự sắp xếp</label>
                    <input type="number" class="form-control" id="sort_order" name="sort_order" 
                           value="{{ old('sort_order', $item->sort_order) }}" min="0">
                    <small class="text-muted">Số càng nhỏ càng ưu tiên (sẽ chọn chương trình có sort_order nhỏ nhất phù hợp)</small>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                               {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            <strong>Đang hoạt động</strong>
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-regular fa-save"></i> Cập nhật
                </button>
                <a href="{{ route('admin.deposit-promotions.list') }}" class="btn btn-secondary">
                    <i class="fa-regular fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
    
@endsection

