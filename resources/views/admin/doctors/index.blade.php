@extends('layouts.admin')

@section('title', 'Quản lý bác sĩ')
@section('page-title', 'Quản lý bác sĩ')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Danh sách bác sĩ</h3>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm bác sĩ
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>Chuyên khoa</th>
                <th>Phòng khám</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($doctors as $doctor)
            <tr>
                <td>{{ $doctor->id }}</td>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->email }}</td>
                <td>{{ $doctor->specialization }}</td>
                <td>{{ $doctor->clinic->name }}</td>
                <td>
                    <span class="badge bg-{{ $doctor->status === 'active' ? 'success' : 'secondary' }}">
                        {{ $doctor->status === 'active' ? 'Hoạt động' : 'Không hoạt động' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST" class="d-inline">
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
                <td colspan="7" class="text-center">Chưa có bác sĩ nào</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $doctors->links() }}
@endsection

