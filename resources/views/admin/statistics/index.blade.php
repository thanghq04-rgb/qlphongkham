@extends('layouts.admin')

@section('title', 'Thống kê')
@section('page-title', 'Thống kê')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.statistics.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="month" class="form-label">Tháng</label>
                    <select name="month" id="month" class="form-select">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}" 
                                    {{ $month == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                Tháng {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Năm</label>
                    <input type="number" name="year" id="year" class="form-control" 
                           value="{{ $year }}" min="2020" max="{{ date('Y') + 1 }}">
                </div>
                <div class="col-md-3">
                    <label for="clinic_id" class="form-label">Phòng khám</label>
                    <select name="clinic_id" id="clinic_id" class="form-select">
                        <option value="">Tất cả phòng khám</option>
                        @foreach($clinics as $clinic)
                            <option value="{{ $clinic->id }}" {{ $clinicId == $clinic->id ? 'selected' : '' }}>
                                {{ $clinic->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Xem thống kê</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    @foreach($clinicStats as $clinic)
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $clinic->name }}</h5>
                <h3 class="text-primary">{{ $clinic->appointments_count }}</h3>
                <p class="text-muted mb-0">Lịch hẹn trong tháng</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Thống kê chi tiết theo ngày</h4>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Tổng</th>
                        <th>Chờ xác nhận</th>
                        <th>Đã xác nhận</th>
                        <th>Hoàn thành</th>
                        <th>Đã hủy</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statistics as $stat)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($stat->date)->format('d/m/Y') }}</td>
                        <td><strong>{{ $stat->total }}</strong></td>
                        <td>{{ $stat->pending }}</td>
                        <td>{{ $stat->confirmed }}</td>
                        <td>{{ $stat->completed }}</td>
                        <td>{{ $stat->cancelled }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Không có dữ liệu thống kê</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

