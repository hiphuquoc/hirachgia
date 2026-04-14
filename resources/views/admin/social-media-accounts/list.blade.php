@extends('layouts.admin')
@section('content')

<div class="titlePage">Danh Sách Social Media Accounts</div>

<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.social-media-accounts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tạo Account Mới
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tên Account</th>
                    <th>Platform</th>
                    <th>Account ID</th>
                    <th>Trạng thái</th>
                    <th>Token hết hạn</th>
                    <th style="width:200px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list) && $list->isNotEmpty())
                    @foreach($list as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>
                                <strong>{{ $item->name }}</strong>
                                @if($item->account_name)
                                    <br><small class="text-muted">{{ $item->account_name }}</small>
                                @endif
                            </td>
                            <td>
                                @if($item->platform == 'facebook')
                                    <span class="badge bg-primary"><i class="fab fa-facebook"></i> Facebook</span>
                                @elseif($item->platform == 'twitter')
                                    <span class="badge bg-info"><i class="fab fa-twitter"></i> Twitter</span>
                                @elseif($item->platform == 'instagram')
                                    <span class="badge bg-danger"><i class="fab fa-instagram"></i> Instagram</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($item->platform) }}</span>
                                @endif
                            </td>
                            <td><small>{{ $item->account_id ?? '-' }}</small></td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if($item->token_expires_at)
                                    @if($item->isTokenExpired())
                                        <span class="badge bg-danger">Đã hết hạn</span>
                                    @else
                                        <small>{{ $item->token_expires_at->format('d/m/Y H:i') }}</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.social-media-accounts.view', ['id' => $item->id]) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                                <button type="button" class="btn btn-sm btn-warning test-connection" data-id="{{ $item->id }}">
                                    <i class="fas fa-plug"></i> Test
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center">Chưa có account nào</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $list->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.test-connection').forEach(btn => {
        btn.addEventListener('click', function() {
            const accountId = this.dataset.id;
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang test...';
            
            fetch('{{ route("admin.social-media-accounts.test-connection") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id: accountId })
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                if (data.success) {
                    btn.innerHTML = '<i class="fas fa-check"></i> OK';
                    btn.classList.remove('btn-warning');
                    btn.classList.add('btn-success');
                    alert('Kết nối thành công!');
                } else {
                    btn.innerHTML = '<i class="fas fa-times"></i> Lỗi';
                    btn.classList.remove('btn-warning');
                    btn.classList.add('btn-danger');
                    alert('Kết nối thất bại: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-plug"></i> Test';
                alert('Có lỗi xảy ra: ' + error);
            });
        });
    });
});
</script>

@endsection

