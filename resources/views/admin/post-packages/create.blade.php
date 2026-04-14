@extends('layouts.admin')
@section('content')

<div class="titlePage">Thêm Gói Đăng Tin Mới</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Thông tin gói đăng tin</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.post-packages.store') }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="name" class="form-label">Tên gói <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           placeholder="VD: Tin Thường, Tin VIP, Tin Hot">
                </div>
                <div class="col-md-4">
                    <label for="color_code" class="form-label">Mã màu</label>
                    <div class="input-group">
                        <input type="color" class="form-control form-control-color" id="color_code" name="color_code" 
                               value="#0174BE" title="Chọn màu cho gói">
                        <input type="text" class="form-control" id="color_code_text" 
                               placeholder="#0174BE" maxlength="7" pattern="^#[0-9A-Fa-f]{6}$">
                    </div>
                    <small class="text-muted">Mã màu hex để nhận diện gói (VD: #FF5733)</small>
                </div>
                <div class="col-md-4">
                    <label for="price" class="form-label">Giá (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="price" name="price" required 
                           min="0" step="1000" placeholder="VD: 100000">
                </div>
            </div>

            <div class="mb-3">
                <label for="icon_svg" class="form-label">Icon SVG</label>
                <textarea class="form-control" id="icon_svg" name="icon_svg" rows="3" 
                          placeholder='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="..."/></svg>'></textarea>
                <small class="text-muted">Mã SVG cho icon của gói (tùy chọn)</small>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="duration_days" class="form-label">Thời hạn mặc định (ngày) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="duration_days" name="duration_days" required 
                           min="1" placeholder="VD: 30">
                    <small class="text-muted">Số ngày hiển thị mặc định của gói này</small>
                </div>
                <div class="col-md-6">
                    <label for="priority" class="form-label">Độ ưu tiên hiển thị <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="priority" name="priority" required 
                           min="0" value="0" placeholder="Số càng cao càng ưu tiên">
                    <small class="text-muted">Dùng để sắp xếp thứ tự hiển thị các gói (số càng cao càng hiển thị trước)</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3" 
                          placeholder="Mô tả về gói đăng tin..."></textarea>
            </div>

            {{-- Features Management --}}
            <div class="mb-3">
                <label class="form-label">Danh sách tính năng</label>
                <div id="features-container">
                    <div class="feature-item mb-2 p-3 border rounded">
                        <div class="row g-2">
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="features[0][name]" 
                                       placeholder="Tên tính năng (VD: Hiển thị ngay, Nút gọi điện, ...)" required>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="features[0][enabled]" 
                                           id="feature_0_enabled" value="1" checked>
                                    <label class="form-check-label" for="feature_0_enabled">Bật</label>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-sm btn-danger remove-feature" style="display: none;">
                                    <i class="fa-regular fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-feature">
                    <i class="fa-regular fa-plus"></i> Thêm tính năng
                </button>
                <small class="text-muted d-block mt-1">Thêm các tính năng của gói để hiển thị trên trang bảng giá</small>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_highlighted" name="is_highlighted" value="1">
                        <label class="form-check-label" for="is_highlighted">
                            <strong>Highlight</strong>
                        </label>
                    </div>
                    <small class="text-muted">Gói có tính năng highlight (nổi bật trên trang chủ)</small>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="requires_approval" name="requires_approval" value="1" checked>
                        <label class="form-check-label" for="requires_approval">
                            <strong>Cần kiểm duyệt</strong>
                        </label>
                    </div>
                    <small class="text-muted">Nếu bỏ chọn, bài đăng sẽ được publish ngay không cần duyệt</small>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">
                            <strong>Đang hoạt động</strong>
                        </label>
                    </div>
                    <small class="text-muted">Chỉ các gói đang hoạt động mới hiển thị cho người dùng</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="ordering" class="form-label">Thứ tự sắp xếp</label>
                <input type="number" class="form-control" id="ordering" name="ordering" value="0" min="0">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-regular fa-save"></i> Lưu
                </button>
                <a href="{{ route('admin.post-packages.list') }}" class="btn btn-secondary">
                    <i class="fa-regular fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>

@push('scriptCustom')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const colorPicker = document.getElementById('color_code');
    const colorText = document.getElementById('color_code_text');
    
    if (colorPicker && colorText) {
        // Sync color picker to text input
        colorPicker.addEventListener('input', function() {
            colorText.value = this.value.toUpperCase();
        });
        
        // Sync text input to color picker
        colorText.addEventListener('input', function() {
            const value = this.value.trim();
            if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
                colorPicker.value = value.toUpperCase();
            }
        });
        
        // Validate on blur
        colorText.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !/^#[0-9A-Fa-f]{6}$/.test(value)) {
                this.value = colorPicker.value;
            }
        });
    }

    // Features Management
    let featureIndex = 1;
    const featuresContainer = document.getElementById('features-container');
    const addFeatureBtn = document.getElementById('add-feature');

    // Add new feature
    addFeatureBtn.addEventListener('click', function() {
        const featureItem = document.createElement('div');
        featureItem.className = 'feature-item mb-2 p-3 border rounded';
        featureItem.innerHTML = `
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="text" class="form-control" name="features[${featureIndex}][name]" 
                           placeholder="Tên tính năng (VD: Hiển thị ngay, Nút gọi điện, ...)" required>
                </div>
                <div class="col-md-3">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="features[${featureIndex}][enabled]" 
                               id="feature_${featureIndex}_enabled" value="1" checked>
                        <label class="form-check-label" for="feature_${featureIndex}_enabled">Bật</label>
                    </div>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-danger remove-feature">
                        <i class="fa-regular fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        featuresContainer.appendChild(featureItem);
        featureIndex++;
        updateRemoveButtons();
    });

    // Remove feature
    featuresContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature')) {
            e.target.closest('.feature-item').remove();
            updateRemoveButtons();
        }
    });

    // Update remove buttons visibility
    function updateRemoveButtons() {
        const featureItems = featuresContainer.querySelectorAll('.feature-item');
        featureItems.forEach((item, index) => {
            const removeBtn = item.querySelector('.remove-feature');
            if (removeBtn) {
                removeBtn.style.display = featureItems.length > 1 ? 'block' : 'none';
            }
        });
    }

    updateRemoveButtons();
});
</script>
@endpush
    
@endsection

