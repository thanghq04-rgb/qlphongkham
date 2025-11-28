@extends('layouts.app')

@section('title', 'Danh sách bác sĩ')

@section('content')
<h2 class="mb-4">Danh sách bác sĩ</h2>

<div class="row">
    @forelse($doctors as $doctor)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $doctor->name }}</h5>
                <p class="card-text">
                    <strong>Chuyên khoa:</strong> {{ $doctor->specialization }}<br>
                    <strong>Phòng khám:</strong> {{ $doctor->clinic->name }}<br>
                    @if($doctor->experience)
                        <strong>Kinh nghiệm:</strong> {{ $doctor->experience }} năm<br>
                    @endif
                    <strong>Email:</strong> {{ $doctor->email }}<br>
                    <strong>SĐT:</strong> {{ $doctor->phone }}
                </p>
                @if($doctor->qualification)
                    <p class="card-text"><small class="text-muted">{{ $doctor->qualification }}</small></p>
                @endif
                <div class="d-flex gap-2">
                    <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-sm btn-primary">Xem chi tiết</a>
                    <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id]) }}" class="btn btn-sm btn-success">
                        <i class="bi bi-calendar-plus"></i> Đặt lịch
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">Chưa có bác sĩ nào trong hệ thống.</div>
    </div>
    @endforelse
</div>

{{ $doctors->links() }}
@endsection

