@extends('layouts.admin')
@section('content')

<div class="titlePage">Danh Sách Social Media Posts</div>

<!-- Search Form -->
<form id="formSearch" method="get" action="{{ route('admin.social-media-posts.list') }}">
    <div class="searchBox">
        <div class="searchBox_item">
            <select class="form-select" name="platform" onChange="submitForm('formSearch');">
                <option value="">- Tất cả Platform -</option>
                <option value="facebook" {{ ($params['platform'] ?? '') == 'facebook' ? 'selected' : '' }}>Facebook</option>
                <option value="twitter" {{ ($params['platform'] ?? '') == 'twitter' ? 'selected' : '' }}>Twitter</option>
                <option value="instagram" {{ ($params['platform'] ?? '') == 'instagram' ? 'selected' : '' }}>Instagram</option>
            </select>
        </div>
        <div class="searchBox_item">
            <select class="form-select" name="status" onChange="submitForm('formSearch');">
                <option value="">- Tất cả Status -</option>
                <option value="pending" {{ ($params['status'] ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="published" {{ ($params['status'] ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="failed" {{ ($params['status'] ?? '') == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Blog</th>
                    <th>Platform</th>
                    <th>Account</th>
                    <th>Nội dung</th>
                    <th>Status</th>
                    <th>Đăng lúc</th>
                    <th style="width:150px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($list) && $list->isNotEmpty())
                    @foreach($list as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>
                                @if($item->blog && $item->blog->seo)
                                    <strong>{{ \App\Helpers\Charactor::limit($item->blog->seo->title, 50) }}</strong>
                                    <br><small class="text-muted">Blog ID: {{ $item->blog_id }}</small>
                                @else
                                    <span class="text-muted">Blog #{{ $item->blog_id }}</span>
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
                            <td>
                                @if($item->account)
                                    <small>{{ $item->account->name }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ \App\Helpers\Charactor::limit(strip_tags($item->post_content), 100) }}</small>
                            </td>
                            <td>
                                @if($item->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($item->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($item->status == 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if($item->published_at)
                                    {{ $item->published_at->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.social-media-posts.view', ['id' => $item->id]) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                                @if($item->post_url)
                                    <a href="{{ $item->post_url }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-external-link-alt"></i> Link
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" class="text-center">Chưa có post nào</td>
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
function submitForm(formId) {
    document.getElementById(formId).submit();
}
</script>

@endsection

