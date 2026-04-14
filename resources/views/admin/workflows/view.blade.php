@extends('layouts.admin')
@section('content')

<div class="titlePage">Chi tiết Workflow: {{ $workflow->name }}</div>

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
                <h5 class="mb-0">Thông tin Workflow</h5>
                <form action="{{ route('admin.workflows.run') }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="id" value="{{ $workflow->id }}">
                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Chạy workflow này ngay bây giờ?')">
                        <i class="fas fa-play"></i> Chạy ngay
                    </button>
                </form>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.workflows.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $workflow->id }}">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tên Workflow</label>
                            <input type="text" class="form-control" name="name" value="{{ $workflow->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Danh mục Blog</label>
                            <select class="form-select" name="category_blog_id">
                                <option value="">-- Chọn danh mục --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $workflow->category_blog_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->seo->title ?? $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea class="form-control" name="description" rows="2">{{ $workflow->description }}</textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Thời gian chạy</label>
                            <input type="text" class="form-control" name="schedule_time" value="{{ $workflow->schedule_time }}" required pattern="^([0-1][0-9]|2[0-3]):[0-5][0-9]$">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tần suất</label>
                            <select class="form-select" name="schedule_frequency" required>
                                <option value="daily" {{ $workflow->schedule_frequency == 'daily' ? 'selected' : '' }}>Hàng ngày</option>
                                <option value="weekly" {{ $workflow->schedule_frequency == 'weekly' ? 'selected' : '' }}>Hàng tuần</option>
                                <option value="monthly" {{ $workflow->schedule_frequency == 'monthly' ? 'selected' : '' }}>Hàng tháng</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Số bài tối đa</label>
                            <input type="number" class="form-control" name="max_articles_per_run" value="{{ $workflow->max_articles_per_run }}" required min="1" max="100">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Prompt Template</label>
                        <textarea class="form-control" name="prompt_template" rows="8" required>{{ $workflow->prompt_template }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Image Prompt Template</label>
                        <textarea class="form-control" name="image_prompt_template" rows="4">{{ $workflow->image_prompt_template }}</textarea>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $workflow->is_active ? 'checked' : '' }}>
                        <label class="form-check-label">Kích hoạt workflow</label>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.workflows.list') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Nguồn dữ liệu ({{ $workflow->sources->count() }})</h5>
            </div>
            <div class="card-body">
                @if($workflow->sources->isNotEmpty())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Tên</th>
                                <th>URL</th>
                                <th>Loại</th>
                                <th>Ưu tiên</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($workflow->sources as $source)
                                <tr>
                                    <td>{{ $source->name }}</td>
                                    <td><a href="{{ $source->url }}" target="_blank">{{ \App\Helpers\Charactor::limit($source->url, 50) }}</a></td>
                                    <td>{{ strtoupper($source->type) }}</td>
                                    <td>{{ $source->priority }}</td>
                                    <td>
                                        @if($source->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">Chưa có nguồn nào</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Lịch sử chạy</h5>
            </div>
            <div class="card-body">
                @if($recentExecutions->isNotEmpty())
                    @foreach($recentExecutions as $execution)
                        <div class="mb-3 p-2 border rounded">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $execution->created_at->format('d/m/Y H:i') }}</strong>
                                <span class="badge bg-{{ $execution->status == 'completed' ? 'success' : ($execution->status == 'failed' ? 'danger' : 'warning') }}">
                                    {{ $execution->status }}
                                </span>
                            </div>
                            <div class="mt-2">
                                <small>Đã xử lý: {{ $execution->articles_processed }} bài</small><br>
                                <small>Thành công: {{ $execution->articles_created }} bài</small><br>
                                <small>Thất bại: {{ $execution->articles_failed }} bài</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">Chưa có lịch sử chạy</p>
                @endif
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin</h5>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {{ $workflow->id }}</p>
                <p><strong>Trạng thái:</strong> 
                    @if($workflow->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </p>
                <p><strong>Tạo bởi:</strong> User #{{ $workflow->created_by }}</p>
                <p><strong>Ngày tạo:</strong> {{ $workflow->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Cập nhật:</strong> {{ $workflow->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>

@endsection

