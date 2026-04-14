@extends('layouts.admin')
@section('content')

<div class="titlePage">Chi Tiết Chương Trình Giảm Giá</div>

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
    <div class="card-header">
        <h5 class="mb-0">Thông tin chương trình</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.discount-programs.update', $item->id) }}" method="POST" id="discountProgramForm">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Tên chương trình <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           value="{{ old('name', $item->name) }}">
                </div>
                <div class="col-md-6">
                    <label for="ordering" class="form-label">Thứ tự sắp xếp</label>
                    <input type="number" class="form-control" id="ordering" name="ordering" value="{{ old('ordering', $item->ordering) }}" min="0">
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $item->description) }}</textarea>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                           {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        <strong>Đang hoạt động</strong>
                    </label>
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <h5 class="mb-3">Các mức giảm giá (Tiers)</h5>
                <div id="tiersContainer">
                    @foreach($item->tiers as $index => $tier)
                    <div class="tier-item card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Số ngày <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control tier-days" name="tiers[{{ $index }}][days]" required min="1" 
                                           value="{{ old("tiers.$index.days", $tier->days) }}">
                                    <input type="hidden" name="tiers[{{ $index }}][id]" value="{{ $tier->id }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">% Giảm giá <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control tier-discount" name="tiers[{{ $index }}][discount_percent]" required min="0" max="100" step="0.01" 
                                           value="{{ old("tiers.$index.discount_percent", $tier->discount_percent) }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Nhãn hiển thị</label>
                                    <input type="text" class="form-control" name="tiers[{{ $index }}][label]" 
                                           value="{{ old("tiers.$index.label", $tier->label) }}" placeholder="VD: 3 ngày, 1 tháng - 30d">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-tier">
                                        <i class="fa-regular fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-secondary btn-sm" id="addTierBtn">
                    <i class="fa-regular fa-plus"></i> Thêm tier
                </button>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-regular fa-save"></i> Cập nhật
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
    let tierIndex = {{ $item->tiers->count() }};
    
    document.getElementById('addTierBtn').addEventListener('click', function() {
        const container = document.getElementById('tiersContainer');
        const firstTier = container.querySelector('.tier-item');
        const newTier = firstTier.cloneNode(true);
        
        // Update input names
        newTier.querySelectorAll('input').forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace(/\[\d+\]/, `[${tierIndex}]`));
                if (input.type !== 'hidden') {
                    input.value = '';
                } else {
                    input.remove(); // Remove hidden id input for new tier
                }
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

