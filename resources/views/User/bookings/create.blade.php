@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Booking Servis'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-calendar-plus"></i></div>
            <div>
                Booking Servis
                <small>Jadwalkan servis kendaraan Anda</small>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-ghost">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card">
                <h4 class="card-title"><i class="fas fa-clipboard-list me-2 text-gradient"></i>Form Booking</h4>
                <p class="card-sub">Lengkapi detail di bawah ini untuk mengajukan booking servis.</p>

                @if($vehicles->isEmpty())
                    <div class="alert-theme" style="background: rgba(234,179,8,.05); border-color: rgba(234,179,8,.15); color:#fbbf24;">
                        <i class="fas fa-triangle-exclamation"></i>
                        Anda belum memiliki kendaraan. Tambahkan dulu di menu Kendaraan sebelum booking.
                    </div>
                    <a href="{{ route('vehicles.create') }}" class="btn-theme">
                        <i class="fas fa-motorcycle"></i> Tambah Kendaraan
                    </a>
                @else
                <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Kendaraan <span class="req">*</span></label>
                            <select name="vehicle_id" class="form-select" required>
                                <option value="">Pilih Kendaraan</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->brand }} {{ $vehicle->model }} - {{ $vehicle->plate_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Jenis Servis <span class="req">*</span></label>
                            <select name="service_id" class="form-select" required>
                                <option value="">Pilih Jenis Servis</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->service_name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Servis <span class="req">*</span></label>
                            <input type="date" name="service_date" class="form-control"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('service_date') }}" required>
                            @error('service_date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Servis <span class="req">*</span></label>
                            <input type="time" name="service_time" class="form-control" value="{{ old('service_time') }}" required>
                            @error('service_time') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Keluhan <span class="req">*</span></label>
                            <textarea name="keluhan" rows="4" class="form-control form-textarea"
                                      placeholder="Ceritakan keluhan kendaraan Anda..." required>{{ old('keluhan') }}</textarea>
                            @error('keluhan') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Foto Keluhan</label>
                            <input type="file" name="foto_keluhan" class="form-control" accept="image/*">
                            <div class="form-hint">
                                <i class="fas fa-image me-1"></i>Format: JPG, PNG, JPEG (Maks. 2MB)
                            </div>
                            @error('foto_keluhan') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="{{ route('dashboard') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-theme">
                            <i class="fas fa-paper-plane"></i> Kirim Booking
                        </button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
@endsection
