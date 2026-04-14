@extends('layouts.admin')
@section('content')

<div class="titlePage">Danh Sách Workflow</div>

<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.workflows.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tạo Workflow Mới
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tên Workflow</th>
                    <th>Thời gian chạy</th>
                    <th>Tần suất</th>
                    <th>Số nguồn</th>
                    <th>Trạng thái</th>
                    <th>Lần chạy cuối</th>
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
                                @if($item->description)
                                    <br><small class="text-muted">{{ \App\Helpers\Charactor::limit($item->description, 100) }}</small>
                                @endif
                            </td>
                            <td>{{ $item->schedule_time }}</td>
                            <td>
                                @if($item->schedule_frequency == 'daily')
                                    <span class="badge bg-info">Hàng ngày</span>
                                @elseif($item->schedule_frequency == 'weekly')
                                    <span class="badge bg-warning">Hàng tuần</span>
                                @else
                                    <span class="badge bg-secondary">Hàng tháng</span>
                                @endif
                            </td>
                            <td>{{ $item->sources->count() }}</td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if($item->executions->isNotEmpty())
                                    {{ $item->executions->first()->created_at->format('d/m/Y H:i') }}
                                    <br><small class="text-muted">
                                        {{ $item->executions->first()->articles_created }} bài đã tạo
                                    </small>
                                @else
                                    <span class="text-muted">Chưa chạy</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.workflows.view', ['id' => $item->id]) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                                <form action="{{ route('admin.workflows.run') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Chạy workflow này ngay bây giờ?')">
                                        <i class="fas fa-play"></i> Chạy
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" class="text-center">Chưa có workflow nào</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $list->links() }}
    </div>
</div>

@endsection

