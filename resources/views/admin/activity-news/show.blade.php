@extends('layouts.admin')

@section('title', 'Chi tiết tin hoạt động')
@section('page-title', 'Chi tiết tin hoạt động')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <strong>Tiêu đề:</strong>
            <p>{{ $activityNews->title }}</p>
        </div>

        <div class="mb-3">
            <strong>Nội dung:</strong>
            <p>{{ $activityNews->content }}</p>
        </div>

        @if($activityNews->image)
        <div class="mb-3">
            <strong>Hình ảnh:</strong>
            <div>
                <img src="{{ asset('storage/' . $activityNews->image) }}" alt="{{ $activityNews->title }}" class="img-fluid">
            </div>
        </div>
        @endif

        <div class="mb-3">
            <strong>Trạng thái:</strong>
            <span class="badge bg-{{ $activityNews->status === 'published' ? 'success' : 'secondary' }}">
                {{ $activityNews->status === 'published' ? 'Đã đăng' : 'Bản nháp' }}
            </span>
        </div>

        <div class="mb-3">
            <strong>Ngày đăng:</strong>
            <p>{{ $activityNews->published_at ? $activityNews->published_at->format('d/m/Y H:i') : '-' }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.activity-news.edit', $activityNews) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Sửa
            </a>
            <a href="{{ route('admin.activity-news.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
</div>
@endsection

