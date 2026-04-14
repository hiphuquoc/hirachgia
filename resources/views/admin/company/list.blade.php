@extends('layouts.admin')
@section('content')

<div class="titlePage">Danh Sách Tag</div>

@include('admin.company.search', compact('list'))

<div class="card">
    <!-- ===== Table ===== -->
    <div class="table-responsive">
        <table class="table table-bordered" style="min-width:900px;">
            <thead>
                <tr>
                    <th style="width:60px;"></th>
                    <th>Thông tin</th>
                    <th class="text-center">Thẻ tags</th>
                    <th class="text-center" width="120px">-</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list)&&$list->isNotEmpty())
                    @foreach($list as $item)
                        @include('admin.company.row', [
                            'item'  => $item,
                            'no'    => $loop->index+1,
                        ])
                    @endforeach
                @else
                    <tr><td colspan="5">Không có dữ liệu phù hợp!</td></tr>
                @endif
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    {{ !empty($list&&$list->isNotEmpty()) ? $list->appends(request()->query())->links('admin.template.paginate') : '' }}
</div>

{{-- <!-- Nút thêm -->
<a href="{{ route('admin.company.view') }}" class="addItemBox">
    <i class="fa-regular fa-plus"></i>
    <span>Thêm</span>
</a> --}}
    
@endsection
@push('scriptCustom')
    <script type="text/javascript">
        /**
         * Hiển thị hộp thoại xác nhận xóa doanh nghiệp
         * @param {number} id - ID của doanh nghiệp
         * @param {string} name - Tên doanh nghiệp
         * @param {string} taxCode - Mã số thuế
         */
        function confirmDeleteCompany(id, name, taxCode) {
            const confirmMessage = `Bạn có chắc chắn muốn xóa doanh nghiệp:\n\n` +
                `📌 Tên: ${name}\n` +
                `📌 MST: ${taxCode}\n\n` +
                `⚠️ Hành động này sẽ xóa:\n` +
                `- Tất cả thông tin SEO và nội dung\n` +
                `- Các dịch vụ của doanh nghiệp\n` +
                `- Các file PDF đính kèm\n` +
                `- Lịch sử tracking\n\n` +
                `❗ Lưu ý: Các bài đăng liên quan sẽ KHÔNG bị xóa.\n\n` +
                `Nhập "XOA" để xác nhận:`;
            
            const userInput = prompt(confirmMessage);
            
            if (userInput === 'XOA') {
                deleteCompany(id);
            } else if (userInput !== null) {
                alert('Xác nhận không đúng. Hủy thao tác xóa.');
            }
        }

        /**
         * Gửi request xóa doanh nghiệp
         * @param {number} id - ID của doanh nghiệp
         */
        function deleteCompany(id) {
            // Hiển thị loading
            const loadingOverlay = document.createElement('div');
            loadingOverlay.id = 'deleteLoadingOverlay';
            loadingOverlay.innerHTML = `
                <div style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:9999;">
                    <div style="background:white;padding:30px;border-radius:8px;text-align:center;">
                        <i class="fa-solid fa-spinner fa-spin" style="font-size:2rem;color:#007bff;"></i>
                        <p style="margin-top:15px;font-size:1rem;">Đang xóa doanh nghiệp...</p>
                    </div>
                </div>
            `;
            document.body.appendChild(loadingOverlay);

            // Gửi AJAX request
            fetch(`{{ route('admin.company.delete') }}?id=${id}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                // Xóa loading overlay
                document.getElementById('deleteLoadingOverlay').remove();
                
                if (data.success) {
                    alert('✅ ' + data.message);
                    // Reload trang để cập nhật danh sách
                    window.location.reload();
                } else {
                    alert('❌ Lỗi: ' + data.message);
                }
            })
            .catch(error => {
                // Xóa loading overlay
                document.getElementById('deleteLoadingOverlay').remove();
                console.error('Error:', error);
                alert('❌ Có lỗi xảy ra khi xóa doanh nghiệp. Vui lòng thử lại.');
            });
        }
    </script>
@endpush