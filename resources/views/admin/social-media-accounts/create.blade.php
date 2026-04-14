@extends('layouts.admin')
@section('content')

<div class="titlePage">Tạo Social Media Account Mới</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Thông tin Account</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.social-media-accounts.store') }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Tên Account <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required 
                           placeholder="VD: Facebook Page Chính">
                </div>
                <div class="col-md-6">
                    <label for="platform" class="form-label">Platform <span class="text-danger">*</span></label>
                    <select class="form-select" id="platform" name="platform" required>
                        <option value="">-- Chọn Platform --</option>
                        <option value="facebook">Facebook</option>
                        <option value="twitter">Twitter / X</option>
                        <option value="instagram">Instagram</option>
                        <option value="linkedin">LinkedIn</option>
                        <option value="tiktok">TikTok</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="account_id" class="form-label">Account ID</label>
                    <input type="text" class="form-control" id="account_id" name="account_id" 
                           placeholder="Page ID, User ID, hoặc Username">
                    <small class="text-muted">ID của account trên platform (ví dụ: Page ID cho Facebook)</small>
                </div>
                <div class="col-md-6">
                    <label for="account_name" class="form-label">Account Name</label>
                    <input type="text" class="form-control" id="account_name" name="account_name" 
                           placeholder="Tên hiển thị trên platform">
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Thông tin xác thực</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="access_token" class="form-label">Access Token</label>
                        <textarea class="form-control" id="access_token" name="access_token" rows="3" 
                                  placeholder="Access token từ OAuth flow"></textarea>
                        <small class="text-muted">Token sẽ được mã hóa khi lưu vào database</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="refresh_token" class="form-label">Refresh Token</label>
                        <input type="text" class="form-control" id="refresh_token" name="refresh_token" 
                               placeholder="Refresh token (nếu có)">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="token_expires_at" class="form-label">Token hết hạn</label>
                            <input type="datetime-local" class="form-control" id="token_expires_at" name="token_expires_at">
                        </div>
                        <div class="col-md-6">
                            <label for="api_key" class="form-label">API Key (nếu cần)</label>
                            <input type="text" class="form-control" id="api_key" name="api_key" 
                                   placeholder="API Key">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="api_secret" class="form-label">API Secret (nếu cần)</label>
                        <input type="password" class="form-control" id="api_secret" name="api_secret" 
                               placeholder="API Secret">
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Cài đặt</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="settings" class="form-label">Settings (JSON)</label>
                        <textarea class="form-control" id="settings" name="settings" rows="4" 
                                  placeholder='{"default_hashtags": ["#tag1", "#tag2"], "default_mentions": ["@mention"]}'></textarea>
                        <small class="text-muted">Cài đặt mặc định cho account này (hashtags, mentions, etc.)</small>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" 
                                  placeholder="Ghi chú về account này..."></textarea>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">
                            <strong>Kích hoạt account</strong>
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Lưu Account
                </button>
                <a href="{{ route('admin.social-media-accounts.list') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
    
@endsection

