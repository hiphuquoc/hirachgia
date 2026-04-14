@extends('layouts.admin')
@section('content')

<div class="titlePage">Tạo Chương Trình Giảm Giá Mới</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Thông tin chương trình</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.discount-programs.store') }}" method="POST" id="discountProgramForm">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Tên chương trình <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           placeholder="VD: Chương trình giảm giá theo thời hạn">
                </div>
                <div class="col-md-6">
                    <label for="ordering" class="form-label">Thứ tự sắp xếp</label>
                    <input type="number" class="form-control" id="ordering" name="ordering" value="0" min="0">
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3" 
                          placeholder="Mô tả về chương trình giảm giá..."></textarea>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                    <label class="form-check-label" for="is_active">
                        <strong>Đang hoạt động</strong>
                    </label>
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <h5 class="mb-3">Các mức giảm giá (Tiers)</h5>
                <div id="tiersContainer">
                    <div class="tier-item card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Số ngày <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control tier-days" name="tiers[0][days]" required min="1" placeholder="VD: 3">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">% Giảm giá <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control tier-discount" name="tiers[0][discount_percent]" required min="0" max="100" step="0.01" placeholder="VD: 5">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Nhãn hiển thị</label>
                                    <input type="text" class="form-control" name="tiers[0][label]" placeholder="VD: 3 ngày, 1 tháng - 30d">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-tier" style="display:none;">
                                        <i class="fa-regular fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" id="addTierBtn">
                    <i class="fa-regular fa-plus"></i> Thêm tier
                </button>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-regular fa-save"></i> Lưu
                </button>
                <a href="{{ route('admin.discount-programs.list') }}" class="btn btn-secondary">
                    <i class="fa-regular fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let tierIndex = 1;
    
    document.getElementById('addTierBtn').addEventListener('click', function() {
        const container = document.getElementById('tiersContainer');
        const newTier = document.querySelector('.tier-item').cloneNode(true);
        
        // Update input names
        newTier.querySelectorAll('input').forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace(/\[0\]/, `[${tierIndex}]`));
                input.value = '';
            }
        });
        
        // Show remove button
        newTier.querySelector('.remove-tier').style.display = 'block';
        
        container.appendChild(newTier);
        tierIndex++;
    });
    
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-tier')) {
            const tierItem = e.target.closest('.tier-item');
            if (document.querySelectorAll('.tier-item').length > 1) {
                tierItem.remove();
            } else {
                alert('Phải có ít nhất 1 tier!');
            }
        }
    });
});
</script>
    
@endsection

