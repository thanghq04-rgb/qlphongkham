@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Tổng lịch hẹn</h5>
                <h2 class="mb-0">{{ $stats['total_appointments'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Lịch hẹn chờ</h5>
                <h2 class="mb-0">{{ $stats['pending_appointments'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Tổng bác sĩ</h5>
                <h2 class="mb-0">{{ $stats['total_doctors'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Tổng khách hàng</h5>
                <h2 class="mb-0">{{ $stats['total_customers'] }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection

