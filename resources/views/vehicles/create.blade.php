@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Tambah Kendaraan'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-plus"></i></div>
            <div>
                Tambah Kendaraan
                <small>Lengkapi data kendaraan Anda</small>
            </div>
        </div>
        <a href="{{ route('vehicles.index') }}" class="btn-ghost">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="glass-card">
                <h4 class="card-title"><i class="fas fa-motorcycle me-2 text-gradient"></i>Informasi Kendaraan</h4>
                <p class="card-sub">Data ini digunakan saat Anda melakukan booking servis.</p>

                <form action="{{ route('vehicles.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Merk <span class="req">*</span></label>
                            <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" placeholder="cth: Yamaha" required>
                            @error('brand') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Model <span class="req">*</span></label>
                            <input type="text" name="model" class="form-control" value="{{ old('model') }}" placeholder="cth: NMAX" required>
                            @error('model') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun <span class="req">*</span></label>
                            <input type="number" name="year" class="form-control" value="{{ old('year') }}" placeholder="cth: 2022" min="1980" max="{{ date('Y') }}" required>
                            @error('year') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Plat Nomor <span class="req">*</span></label>
                            <input type="text" name="plate_number" class="form-control" value="{{ old('plate_number') }}" placeholder="cth: B 1234 ABC" required>
                            @error('plate_number') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CC Mesin</label>
                            <input type="number" name="engine_cc" class="form-control" value="{{ old('engine_cc') }}" placeholder="cth: 155">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Warna</label>
                            <input type="text" name="color" class="form-control" value="{{ old('color') }}" placeholder="cth: Hitam">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Transmisi</label>
                            <select name="transmission" class="form-select">
                                <option value="">Pilih Transmisi</option>
                                <option value="manual" {{ old('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="automatic" {{ old('transmission') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                <option value="cvt" {{ old('transmission') == 'cvt' ? 'selected' : '' }}>CVT</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="{{ route('vehicles.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-theme">
                            <i class="fas fa-check"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
