@extends('layouts.app')

@section('title', 'Đặt lịch khám')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Đặt lịch khám</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="doctor_id" class="form-label">Bác sĩ <span class="text-danger">*</span></label>
                        <select class="form-select @error('doctor_id') is-invalid @enderror" 
                                id="doctor_id" name="doctor_id" required>
                            <option value="">Chọn bác sĩ</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" 
                                        {{ (old('doctor_id', $doctorId) == $doctor->id) ? 'selected' : '' }}>
                                    {{ $doctor->name }} - {{ $doctor->specialization }} ({{ $doctor->clinic->name }})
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
                               value="{{ old('appointment_date') }}" 
                               min="{{ date('Y-m-d') }}" required>
                        @error('appointment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="appointment_time" class="form-label">Giờ khám <span class="text-danger">*</span></label>
                        <input type="time" class="form-control @error('appointment_time') is-invalid @enderror" 
                               id="appointment_time" name="appointment_time" 
                               value="{{ old('appointment_time') }}" required>
                        @error('appointment_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="patient_name" class="form-label">Tên bệnh nhân <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('patient_name') is-invalid @enderror" 
                               id="patient_name" name="patient_name" 
                               value="{{ old('patient_name', auth()->user()->name ?? '') }}" required>
                        @error('patient_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="patient_phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('patient_phone') is-invalid @enderror" 
                               id="patient_phone" name="patient_phone" 
                               value="{{ old('patient_phone', auth()->user()->phone ?? '') }}" required>
                        @error('patient_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="patient_email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('patient_email') is-invalid @enderror" 
                               id="patient_email" name="patient_email" 
                               value="{{ old('patient_email', auth()->user()->email ?? '') }}">
                        @error('patient_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Ghi chú</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3" 
                                  placeholder="Mô tả triệu chứng hoặc yêu cầu đặc biệt...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Xác nhận đặt lịch
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

