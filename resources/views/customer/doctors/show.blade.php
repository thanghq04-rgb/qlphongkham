@extends('layouts.app')

@section('title', 'Chi tiết bác sĩ')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title">{{ $doctor->name }}</h2>
                <hr>
                <div class="mb-3">
                    <strong>Chuyên khoa:</strong> {{ $doctor->specialization }}
                </div>
                <div class="mb-3">
                    <strong>Phòng khám:</strong> {{ $doctor->clinic->name }}
                </div>
                @if($doctor->experience)
                <div class="mb-3">
                    <strong>Kinh nghiệm:</strong> {{ $doctor->experience }} năm
                </div>
                @endif
                @if($doctor->qualification)
                <div class="mb-3">
                    <strong>Bằng cấp:</strong> {{ $doctor->qualification }}
                </div>
                @endif
                <div class="mb-3">
                    <strong>Email:</strong> {{ $doctor->email }}
                </div>
                <div class="mb-3">
                    <strong>Số điện thoại:</strong> {{ $doctor->phone }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Đặt lịch khám</h5>
                <p class="card-text">Đặt lịch hẹn với bác sĩ {{ $doctor->name }}</p>
                <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id]) }}" class="btn btn-primary w-100">
                    <i class="bi bi-calendar-plus"></i> Đặt lịch ngay
                </a>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">Thông tin phòng khám</h5>
                <p class="card-text">
                    <strong>{{ $doctor->clinic->name }}</strong><br>
                    {{ $doctor->clinic->address }}<br>
                    @if($doctor->clinic->phone)
                        <i class="bi bi-telephone"></i> {{ $doctor->clinic->phone }}<br>
                    @endif
                    @if($doctor->clinic->email)
                        <i class="bi bi-envelope"></i> {{ $doctor->clinic->email }}
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

