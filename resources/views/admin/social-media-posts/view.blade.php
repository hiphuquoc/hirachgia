@extends('layouts.admin')
@section('content')

<div class="titlePage">Chi tiết Social Media Post</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Thông tin Post</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><strong>Platform</strong></label>
                    <div>
                        @if($post->platform == 'facebook')
                            <span class="badge bg-primary"><i class="fab fa-facebook"></i> Facebook</span>
                        @elseif($post->platform == 'twitter')
                            <span class="badge bg-info"><i class="fab fa-twitter"></i> Twitter</span>
                        @elseif($post->platform == 'instagram')
                            <span class="badge bg-danger"><i class="fab fa-instagram"></i> Instagram</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($post->platform) }}</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Account</strong></label>
                    <div>
                        @if($post->account)
                            {{ $post->account->name }} ({{ ucfirst($post->account->platform) }})
                        @else
                            <span class="text-muted">Account đã bị xóa</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Blog gốc</strong></label>
                    <div>
                        @if($post->blog && $post->blog->seo)
                            <a href="{{ route('admin.blog.view', ['id' => $post->blog_id, 'language' => 'vi']) }}" target="_blank">
                                {{ $post->blog->seo->title }}
                            </a>
                        @else
                            <span class="text-muted">Blog #{{ $post->blog_id }}</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Status</strong></label>
                    <div>
                        @if($post->status == 'published')
                            <span class="badge bg-success">Published</span>
                        @elseif($post->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($post->status == 'failed')
                            <span class="badge bg-danger">Failed</span>
                        @else
                            <span class="badge bg-secondary">{{ $post->status }}</span>
                        @endif
                    </div>
                </div>

                @if($post->post_url)
                    <div class="mb-3">
                        <label class="form-label"><strong>Link Post</strong></label>
                        <div>
                            <a href="{{ $post->post_url }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fas fa-external-link-alt"></i> Xem trên {{ ucfirst($post->platform) }}
                            </a>
                        </div>
                    </div>
                @endif

                @if($post->error_message)
                    <div class="mb-3">
                        <label class="form-label"><strong>Lỗi</strong></label>
                        <div class="alert alert-danger">
                            {{ $post->error_message }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Nội dung</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><strong>Nội dung đã đăng</strong></label>
                    <div class="p-3 bg-light rounded">
                        {!! nl2br(e($post->post_content)) !!}
                    </div>
                </div>

                @if($post->rewritten_content && $post->rewritten_content != $post->post_content)
                    <div class="mb-3">
                        <label class="form-label"><strong>Nội dung đã viết lại</strong></label>
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($post->rewritten_content)) !!}
                        </div>
                    </div>
                @endif

                @if($post->original_content)
                    <div class="mb-3">
                        <label class="form-label"><strong>Nội dung gốc</strong></label>
                        <div class="p-3 bg-light rounded" style="max-height: 300px; overflow-y: auto;">
                            {!! nl2br(e(\App\Helpers\Charactor::limit($post->original_content, 1000))) !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($post->image_url)
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Ảnh đã tạo</h5>
                </div>
                <div class="card-body text-center">
                    <img src="{{ $post->image_url }}" alt="Post image" class="img-fluid" style="max-height: 400px;">
                    <div class="mt-2">
                        <a href="{{ $post->image_url }}" target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-external-link-alt"></i> Xem ảnh gốc
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Thông tin</h5>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {{ $post->id }}</p>
                <p><strong>Post ID trên Platform:</strong> 
                    <small>{{ $post->post_id_on_platform ?? '-' }}</small>
                </p>
                <p><strong>Workflow:</strong> 
                    @if($post->workflow)
                        <a href="{{ route('admin.blog-rewrite-workflows.view', ['id' => $post->workflow->id]) }}">
                            {{ $post->workflow->name }}
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </p>
                <p><strong>Đăng lúc:</strong> 
                    {{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '-' }}
                </p>
                <p><strong>Tạo lúc:</strong> {{ $post->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        @if($post->metadata)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Metadata</h5>
                </div>
                <div class="card-body">
                    <pre class="bg-light p-2 rounded" style="font-size: 12px;">{{ json_encode($post->metadata, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.social-media-posts.list') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

@endsection

