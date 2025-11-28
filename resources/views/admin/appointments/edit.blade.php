@extends('layouts.admin')

@section('title', 'Sửa lịch hẹn')
@section('page-title', 'Sửa lịch hẹn')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="doctor_id" class="form-label">Bác sĩ <span class="text-danger">*</span></label>
                <select class="form-select @error('doctor_id') is-invalid @enderror" id="doctor_id" name="doctor_id" required>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }} - {{ $doctor->specialization }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="appointment_date" class="form-label">Ngày khám <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('appointment_date') is-invalid @enderror" 
                       id="appointment_date" name="appointment_date" 
                       value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}" required>
                @error('appointment_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="appointment_time" class="form-label">Giờ khám <span class="text-danger">*</span></label>
                <input type="time" class="form-control @error('appointment_time') is-invalid @enderror" 
                       id="appointment_time" name="appointment_time" 
                       value="{{ old('appointment_time', $appointment->appointment_time) }}" required>
                @error('appointment_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="patient_name" class="form-label">Tên bệnh nhân <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('patient_name') is-invalid @enderror" 
                       id="patient_name" name="patient_name" 
                       value="{{ old('patient_name', $appointment->patient_name) }}" required>
                @error('patient_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="patient_phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('patient_phone') is-invalid @enderror" 
                       id="patient_phone" name="patient_phone" 
                       value="{{ old('patient_phone', $appointment->patient_phone) }}" required>
                @error('patient_phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="patient_email" class="form-label">Email</label>
                <input type="email" class="form-control @error('patient_email') is-invalid @enderror" 
                       id="patient_email" name="patient_email" 
                       value="{{ old('patient_email', $appointment->patient_email) }}">
                @error('patient_email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="pending" {{ old('status', $appointment->status) === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="confirmed" {{ old('status', $appointment->status) === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                    <option value="completed" {{ old('status', $appointment->status) === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                    <option value="cancelled" {{ old('status', $appointment->status) === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Ghi chú</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" 
                          id="notes" name="notes" rows="3">{{ old('notes', $appointment->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection

