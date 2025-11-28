@extends('layouts.admin')

@section('title', 'Sửa tin hoạt động')
@section('page-title', 'Sửa tin hoạt động')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.activity-news.update', $activityNews) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="title" name="title" value="{{ old('title', $activityNews->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Nội dung <span class="text-danger">*</span></label>
                <textarea class="form-control @error('content') is-invalid @enderror" 
                          id="content" name="content" rows="10" required>{{ old('content', $activityNews->content) }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if($activityNews->image)
            <div class="mb-3">
                <label class="form-label">Hình ảnh hiện tại</label>
                <div>
                    <img src="{{ asset('storage/' . $activityNews->image) }}" alt="Current image" class="img-thumbnail" style="max-height: 200px;">
                </div>
            </div>
            @endif

            <div class="mb-3">
                <label for="image" class="form-label">Hình ảnh mới</label>
                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                       id="image" name="image" accept="image/*">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="draft" {{ old('status', $activityNews->status) === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                    <option value="published" {{ old('status', $activityNews->status) === 'published' ? 'selected' : '' }}>Đã đăng</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="published_at" class="form-label">Ngày đăng</label>
                <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                       id="published_at" name="published_at" 
                       value="{{ old('published_at', $activityNews->published_at ? $activityNews->published_at->format('Y-m-d\TH:i') : '') }}">
                @error('published_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="{{ route('admin.activity-news.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection

