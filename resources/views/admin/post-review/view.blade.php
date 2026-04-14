@extends('layouts.admin')
@section('content')

<div class="titlePage">Chi Tiết Bài Đăng Chờ Duyệt</div>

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
    <div class="card-body">
        <!-- Thông tin bài đăng -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h4>{{ $post->seo->title ?? 'Chưa có tiêu đề' }}</h4>
                @if($post->seo && $post->seo->description)
                    <p class="text-muted">{{ $post->seo->description }}</p>
                @endif
            </div>
            <div class="col-md-4 text-end">
                <span class="badge" style="background-color: #ffc107; color: #000; padding: 6px 12px; border-radius: 4px; font-size: 1rem; font-weight: 600;">Chờ duyệt</span>
            </div>
        </div>

        <hr>

        <!-- Thông tin người đăng -->
        <div class="row mb-3">
            <div class="col-md-6">
                <h5>Thông tin người đăng</h5>
                <table class="table table-bordered">
                    <tr>
                        <th style="width:150px;">Tên:</th>
                        <td>{{ $post->user->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $post->user->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>ID User:</th>
                        <td>{{ $post->user_id ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Thông tin gói đăng</h5>
                <table class="table table-bordered">
                    <tr>
                        <th style="width:150px;">Gói:</th>
                        <td>
                            @if($post->postPackage)
                                <span class="badge" style="background-color: #0dcaf0; color: #000; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block;">{{ $post->postPackage->name }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Giá:</th>
                        <td>
                            @if($post->postPackage)
                                {{ \App\Helpers\Number::formatCurrency($post->postPackage->price) }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Thời hạn:</th>
                        <td>
                            @if($post->postPackage)
                                {{ $post->postPackage->duration_days }} ngày
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Priority:</th>
                        <td>
                            @if($post->postPackage)
                                {{ $post->postPackage->priority }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Thông tin thời gian -->
        <div class="row mb-3">
            <div class="col-md-12">
                <h5>Thông tin thời gian</h5>
                <table class="table table-bordered">
                    <tr>
                        <th style="width:150px;">Ngày tạo:</th>
                        <td>{{ $post->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    @if($post->expired_at)
                        <tr>
                            <th>Hết hạn:</th>
                            <td>{{ $post->expired_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>Đã thanh toán:</th>
                        <td>
                            @if($post->is_paid)
                                <span class="badge" style="background-color: #28c76f; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block;">Đã thanh toán</span>
                                @if($post->paid_amount)
                                    - {{ \App\Helpers\Number::formatCurrency($post->paid_amount) }}
                                @endif
                            @else
                                <span class="badge" style="background-color: #dc3545; color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.875rem; display: inline-block;">Chưa thanh toán</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Nội dung SEO -->
        @if($post->seo)
            <div class="row mb-3">
                <div class="col-md-12">
                    <h5>Thông tin SEO</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th style="width:150px;">Title:</th>
                            <td>{{ $post->seo->title ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Description:</th>
                            <td>{{ $post->seo->description ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Keywords:</th>
                            <td>{{ $post->seo->keywords ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        @endif

        <!-- Nội dung bài đăng -->
        @if($post->seo && $post->seo->postContents && $post->seo->postContents->isNotEmpty())
            <div class="row mb-3">
                <div class="col-md-12">
                    <h5>Nội dung bài đăng</h5>
                    @foreach($post->seo->postContents as $index => $content)
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    @if($content->icon)
                                        <i class="{{ $content->icon }}"></i>
                                    @endif
                                    {{ $content->title ?? 'Nội dung ' . ($index + 1) }}
                                    @if($content->sub_title)
                                        <small class="text-muted">- {{ $content->sub_title }}</small>
                                    @endif
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="post-content-preview" style="min-height: 200px; padding: 15px; border: 1px solid #e0e0e0; border-radius: 4px; background-color: #f9f9f9;">
                                    {!! $content->content ?? '' !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="row mb-3">
                <div class="col-md-12">
                    <h5>Nội dung bài đăng</h5>
                    <div class="alert alert-info">
                        <i class="fa-regular fa-info-circle"></i> Bài đăng này chưa có nội dung.
                    </div>
                </div>
            </div>
        @endif

        <!-- Actions -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="btn-group" role="group">
                    <form action="{{ route('admin.post-review.approve', $post->id) }}" 
                          method="POST" 
                          style="display:inline;"
                          onsubmit="return confirm('Bạn có chắc muốn duyệt bài đăng này?');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fa-regular fa-check"></i> Duyệt bài
                        </button>
                    </form>
                    
                    <button type="button" 
                            class="btn btn-danger btn-lg" 
                            onclick="showRejectModal()">
                        <i class="fa-regular fa-times"></i> Từ chối
                    </button>
                    
                    <a href="{{ route('admin.post-review.list') }}" class="btn btn-secondary btn-lg">
                        <i class="fa-regular fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Từ chối -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.post-review.reject', $post->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Từ chối bài đăng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label">Lý do từ chối (tùy chọn)</label>
                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="3" placeholder="Nhập lý do từ chối..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">Xác nhận từ chối</button>
                </div>
            </form>
        </div>
    </div>
</div>
    
@endsection
@push('scriptCustom')
    <script type="text/javascript">
        function showRejectModal() {
            const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
            modal.show();
        }
    </script>
    <style>
        .post-content-preview {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .post-content-preview h1,
        .post-content-preview h2,
        .post-content-preview h3,
        .post-content-preview h4,
        .post-content-preview h5,
        .post-content-preview h6 {
            margin-top: 1.5em;
            margin-bottom: 0.5em;
            font-weight: 600;
        }
        .post-content-preview h1 { font-size: 2em; }
        .post-content-preview h2 { font-size: 1.75em; }
        .post-content-preview h3 { font-size: 1.5em; }
        .post-content-preview p {
            margin-bottom: 1em;
        }
        .post-content-preview ul,
        .post-content-preview ol {
            margin-bottom: 1em;
            padding-left: 2em;
        }
        .post-content-preview li {
            margin-bottom: 0.5em;
        }
        .post-content-preview img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
            margin: 1em 0;
        }
        .post-content-preview table {
            width: 100%;
            border-collapse: collapse;
            margin: 1em 0;
        }
        .post-content-preview table td,
        .post-content-preview table th {
            padding: 8px 12px;
            border: 1px solid #ddd;
        }
        .post-content-preview table th {
            background-color: #f5f5f5;
            font-weight: 600;
        }
        .post-content-preview blockquote {
            border-left: 4px solid #ddd;
            padding-left: 1em;
            margin: 1em 0;
            color: #666;
            font-style: italic;
        }
        .post-content-preview code {
            background-color: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }
        .post-content-preview pre {
            background-color: #f4f4f4;
            padding: 1em;
            border-radius: 4px;
            overflow-x: auto;
        }
        .post-content-preview a {
            color: #0d6efd;
            text-decoration: none;
        }
        .post-content-preview a:hover {
            text-decoration: underline;
        }
    </style>
@endpush

