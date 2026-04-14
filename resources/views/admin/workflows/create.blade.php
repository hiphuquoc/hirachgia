@extends('layouts.admin')
@section('content')

<div class="titlePage">Tạo Workflow Mới</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('admin.workflows.store') }}" method="POST">
    @csrf
    
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Thông tin cơ bản</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Tên Workflow <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="col-md-6">
                    <label for="category_blog_id" class="form-label">Danh mục Blog</label>
                    <select class="form-select" id="category_blog_id" name="category_blog_id">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->seo->title ?? $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="2"></textarea>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Cấu hình Schedule</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="schedule_time" class="form-label">Thời gian chạy (HH:mm) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="schedule_time" name="schedule_time" 
                           value="04:00" required pattern="^([0-1][0-9]|2[0-3]):[0-5][0-9]$" placeholder="04:00">
                </div>
                <div class="col-md-6">
                    <label for="schedule_frequency" class="form-label">Tần suất <span class="text-danger">*</span></label>
                    <select class="form-select" id="schedule_frequency" name="schedule_frequency" required>
                        <option value="daily" selected>Hàng ngày</option>
                        <option value="weekly">Hàng tuần</option>
                        <option value="monthly">Hàng tháng</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="max_articles_per_run" class="form-label">Số bài tối đa mỗi lần chạy <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="max_articles_per_run" name="max_articles_per_run" 
                       value="5" required min="1" max="100">
            </div>
            
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                <label class="form-check-label" for="is_active">Kích hoạt workflow</label>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Prompt Template</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="prompt_template" class="form-label">Prompt viết lại bài viết <span class="text-danger">*</span></label>
                <textarea class="form-control" id="prompt_template" name="prompt_template" rows="8" required>Bạn là một chuyên gia viết bài cho nền tảng hoptackinhdoanh. Hãy viết lại bài viết sau đây cho phù hợp với nền tảng này:

Tiêu đề: @{{title}}
Mô tả: @{{description}}
Nội dung: @{{content}}
URL nguồn: @{{url}}

Yêu cầu:
- Viết lại nội dung một cách tự nhiên, không copy nguyên văn
- Tối ưu SEO cho từ khóa liên quan
- Đảm bảo nội dung phù hợp với hoptackinhdoanh
- Format HTML chuẩn</textarea>
                <small class="text-muted">Có thể sử dụng: @{{title}}, @{{description}}, @{{content}}, @{{url}}</small>
            </div>
            
            <div class="mb-3">
                <label for="image_prompt_template" class="form-label">Prompt tạo ảnh (tùy chọn)</label>
                <textarea class="form-control" id="image_prompt_template" name="image_prompt_template" rows="4">Tạo ảnh minh họa cho bài viết: @{{title}}

@{{description}}</textarea>
                <small class="text-muted">Có thể sử dụng: @{{title}}, @{{description}}</small>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Cấu hình AI</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="ai_model" class="form-label">AI Model</label>
                    <select class="form-select" id="ai_model" name="ai_model">
                        <option value="gpt-4o" selected>GPT-4o</option>
                        <option value="gpt-4">GPT-4</option>
                        <option value="gpt-3.5-turbo">GPT-3.5 Turbo</option>
                        <option value="deepseek-ai/DeepSeek-R1">DeepSeek R1</option>
                        <option value="deepseek-ai/DeepSeek-V3">DeepSeek V3</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="temperature" class="form-label">Temperature</label>
                    <input type="number" class="form-control" id="temperature" name="temperature" 
                           value="0.7" step="0.1" min="0" max="2">
                </div>
                <div class="col-md-4">
                    <label for="max_tokens" class="form-label">Max Tokens</label>
                    <input type="number" class="form-control" id="max_tokens" name="max_tokens" 
                           value="4000" min="1000" max="16000">
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="image_provider" class="form-label">Image Provider</label>
                    <select class="form-select" id="image_provider" name="image_provider">
                        <option value="dalle" selected>DALL-E (OpenAI)</option>
                        <option value="midjourney">Midjourney</option>
                        <option value="stable-diffusion">Stable Diffusion</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="image_size" class="form-label">Kích thước ảnh</label>
                    <select class="form-select" id="image_size" name="image_size">
                        <option value="1024x1024" selected>1024x1024</option>
                        <option value="1792x1024">1792x1024</option>
                        <option value="1024x1792">1024x1792</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Nguồn dữ liệu (Sources)</h5>
        </div>
        <div class="card-body">
            <div id="sources-container">
                <div class="source-item mb-3 p-3 border rounded">
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">Tên nguồn</label>
                            <input type="text" class="form-control" name="sources[0][name]" placeholder="VD: VnExpress RSS">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">URL <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" name="sources[0][url]" required placeholder="https://vnexpress.net/rss">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Loại</label>
                            <select class="form-select" name="sources[0][type]">
                                <option value="rss" selected>RSS</option>
                                <option value="website">Website</option>
                                <option value="api">API</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label class="form-label">CSS Selector (nếu type = website)</label>
                            <input type="text" class="form-control" name="sources[0][selector]" placeholder="VD: .article-title, .article-content">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Độ ưu tiên</label>
                            <input type="number" class="form-control" name="sources[0][priority]" value="0" min="0">
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" name="sources[0][is_active]" value="1" checked>
                                <label class="form-check-label">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-secondary" onclick="addSource()">
                <i class="fas fa-plus"></i> Thêm nguồn
            </button>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Lưu Workflow
        </button>
        <a href="{{ route('admin.workflows.list') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</form>

<script>
let sourceIndex = 1;
function addSource() {
    const container = document.getElementById('sources-container');
    const newSource = document.createElement('div');
    newSource.className = 'source-item mb-3 p-3 border rounded';
    newSource.innerHTML = `
        <div class="row mb-2">
            <div class="col-md-4">
                <label class="form-label">Tên nguồn</label>
                <input type="text" class="form-control" name="sources[${sourceIndex}][name]" placeholder="VD: VnExpress RSS">
            </div>
            <div class="col-md-4">
                <label class="form-label">URL <span class="text-danger">*</span></label>
                <input type="url" class="form-control" name="sources[${sourceIndex}][url]" required placeholder="https://vnexpress.net/rss">
            </div>
            <div class="col-md-4">
                <label class="form-label">Loại</label>
                <select class="form-select" name="sources[${sourceIndex}][type]">
                    <option value="rss" selected>RSS</option>
                    <option value="website">Website</option>
                    <option value="api">API</option>
                </select>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6">
                <label class="form-label">CSS Selector (nếu type = website)</label>
                <input type="text" class="form-control" name="sources[${sourceIndex}][selector]" placeholder="VD: .article-title, .article-content">
            </div>
            <div class="col-md-3">
                <label class="form-label">Độ ưu tiên</label>
                <input type="number" class="form-control" name="sources[${sourceIndex}][priority]" value="0" min="0">
            </div>
            <div class="col-md-3">
                <div class="form-check form-switch mt-4">
                    <input class="form-check-input" type="checkbox" name="sources[${sourceIndex}][is_active]" value="1" checked>
                    <label class="form-check-label">Active</label>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.source-item').remove()">
            <i class="fas fa-trash"></i> Xóa
        </button>
    `;
    container.appendChild(newSource);
    sourceIndex++;
}
</script>

@endsection

