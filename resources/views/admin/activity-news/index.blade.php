@extends('layouts.admin')

@section('title', 'Quản lý tin hoạt động')
@section('page-title', 'Quản lý tin hoạt động')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Danh sách tin hoạt động</h3>
    <a href="{{ route('admin.activity-news.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm tin mới
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Trạng thái</th>
                <th>Ngày đăng</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($news as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->title }}</td>
                <td>
                    <span class="badge bg-{{ $item->status === 'published' ? 'success' : 'secondary' }}">
                        {{ $item->status === 'published' ? 'Đã đăng' : 'Bản nháp' }}
                    </span>
                </td>
                <td>{{ $item->published_at ? $item->published_at->format('d/m/Y') : '-' }}</td>
                <td>
                    <a href="{{ route('admin.activity-news.show', $item) }}" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.activity-news.edit', $item) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.activity-news.destroy', $item) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Chưa có tin hoạt động nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $news->links() }}
@endsection

