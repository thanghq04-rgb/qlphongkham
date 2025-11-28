@extends('layouts.admin')

@section('title', 'Quản lý lịch hẹn')
@section('page-title', 'Quản lý lịch hẹn')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.appointments.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tìm kiếm..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bệnh nhân</th>
                        <th>Bác sĩ</th>
                        <th>Ngày giờ</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->id }}</td>
                        <td>
                            {{ $appointment->patient_name }}<br>
                            <small class="text-muted">{{ $appointment->patient_phone }}</small>
                        </td>
                        <td>{{ $appointment->doctor->name }}</td>
                        <td>
                            {{ $appointment->appointment_date->format('d/m/Y') }}<br>
                            <small class="text-muted">{{ $appointment->appointment_time }}</small>
                        </td>
                        <td>
                            <span class="badge bg-{{ 
                                $appointment->status === 'confirmed' ? 'success' : 
                                ($appointment->status === 'pending' ? 'warning' : 
                                ($appointment->status === 'completed' ? 'info' : 'danger')) 
                            }}">
                                @if($appointment->status === 'pending') Chờ xác nhận
                                @elseif($appointment->status === 'confirmed') Đã xác nhận
                                @elseif($appointment->status === 'completed') Hoàn thành
                                @else Đã hủy
                                @endif
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" class="d-inline">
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
                        <td colspan="6" class="text-center">Không có lịch hẹn nào</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $appointments->links() }}
    </div>
</div>
@endsection

