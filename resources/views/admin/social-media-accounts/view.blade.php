@extends('layouts.admin')
@section('content')

<div class="titlePage">Chi tiết Social Media Account: {{ $account->name }}</div>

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

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Thông tin Account</h5>
                <button type="button" class="btn btn-sm btn-warning test-connection" data-id="{{ $account->id }}">
                    <i class="fas fa-plug"></i> Test Connection
                </button>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.social-media-accounts.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $account->id }}">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tên Account</label>
                            <input type="text" class="form-control" name="name" value="{{ $account->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Platform</label>
                            <select class="form-select" name="platform" required>
                                <option value="facebook" {{ $account->platform == 'facebook' ? 'selected' : '' }}>Facebook</option>
                                <option value="twitter" {{ $account->platform == 'twitter' ? 'selected' : '' }}>Twitter / X</option>
                                <option value="instagram" {{ $account->platform == 'instagram' ? 'selected' : '' }}>Instagram</option>
                                <option value="linkedin" {{ $account->platform == 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                                <option value="tiktok" {{ $account->platform == 'tiktok' ? 'selected' : '' }}>TikTok</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Account ID</label>
                            <input type="text" class="form-control" name="account_id" value="{{ $account->account_id }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Account Name</label>
                            <input type="text" class="form-control" name="account_name" value="{{ $account->account_name }}">
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Thông tin xác thực</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Access Token</label>
                                <textarea class="form-control" name="access_token" rows="3" 
                                          placeholder="Để trống nếu không muốn thay đổi"></textarea>
                                <small class="text-muted">Chỉ nhập nếu muốn cập nhật token mới</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Refresh Token</label>
                                <input type="text" class="form-control" name="refresh_token" 
                                       value="{{ $account->refresh_token }}" placeholder="Để trống nếu không muốn thay đổi">
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Token hết hạn</label>
                                    <input type="datetime-local" class="form-control" name="token_expires_at" 
                                           value="{{ $account->token_expires_at ? $account->token_expires_at->format('Y-m-d\TH:i') : '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Trạng thái Token</label>
                                    <div>
                                        @if($account->token_expires_at)
                                            @if($account->isTokenExpired())
                                                <span class="badge bg-danger">Đã hết hạn</span>
                                            @else
                                                <span class="badge bg-success">Còn hiệu lực</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Không có thời hạn</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Cài đặt</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Settings (JSON)</label>
                                <textarea class="form-control" name="settings" rows="4">{{ json_encode($account->settings ?? [], JSON_PRETTY_PRINT) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ghi chú</label>
                                <textarea class="form-control" name="notes" rows="2">{{ $account->notes }}</textarea>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $account->is_active ? 'checked' : '' }}>
                                <label class="form-check-label">Kích hoạt account</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.social-media-accounts.list') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Thông tin</h5>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {{ $account->id }}</p>
                <p><strong>Platform:</strong> 
                    @if($account->platform == 'facebook')
                        <span class="badge bg-primary">Facebook</span>
                    @elseif($account->platform == 'twitter')
                        <span class="badge bg-info">Twitter</span>
                    @elseif($account->platform == 'instagram')
                        <span class="badge bg-danger">Instagram</span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($account->platform) }}</span>
                    @endif
                </p>
                <p><strong>Trạng thái:</strong> 
                    @if($account->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </p>
                <p><strong>Tạo bởi:</strong> User #{{ $account->created_by }}</p>
                <p><strong>Ngày tạo:</strong> {{ $account->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Cập nhật:</strong> {{ $account->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thống kê</h5>
            </div>
            <div class="card-body">
                <p><strong>Tổng số posts:</strong> {{ $account->posts()->count() }}</p>
                <p><strong>Posts đã đăng:</strong> {{ $account->posts()->where('status', 'published')->count() }}</p>
                <p><strong>Posts thất bại:</strong> {{ $account->posts()->where('status', 'failed')->count() }}</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const testBtn = document.querySelector('.test-connection');
    if (testBtn) {
        testBtn.addEventListener('click', function() {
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
                btn.innerHTML = '<i class="fas fa-plug"></i> Test Connection';
                alert('Có lỗi xảy ra: ' + error);
            });
        });
    }
});
</script>

@endsection

