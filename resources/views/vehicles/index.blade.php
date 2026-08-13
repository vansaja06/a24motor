@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Data Kendaraan'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-motorcycle"></i></div>
            <div>
                Data Kendaraan
                <small>Kelola kendaraan Anda untuk booking servis</small>
            </div>
        </div>
        <a href="{{ route('vehicles.create') }}" class="btn-theme">
            <i class="fas fa-plus"></i> Tambah Kendaraan
        </a>
    </div>

    @if(session('success'))
        <div class="alert-theme">
            <i class="fas fa-circle-check"></i>{{ session('success') }}
        </div>
    @endif

    @if($vehicles->isEmpty())
        <div class="glass-card">
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-motorcycle"></i></div>
                <h5>Belum Ada Kendaraan</h5>
                <p>Tambahkan kendaraan pertama Anda untuk mulai melakukan booking servis.</p>
                <a href="{{ route('vehicles.create') }}" class="btn-theme">
                    <i class="fas fa-plus"></i> Tambah Kendaraan
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($vehicles as $vehicle)
                <div class="col-md-6 col-lg-4">
                    <div class="vehicle-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="vc-icon"><i class="fas fa-motorcycle"></i></div>
                        </div>
                        <h5>{{ $vehicle->brand }} {{ $vehicle->model }}</h5>
                        <span class="vc-plate">{{ $vehicle->plate_number }}</span>

                        <div class="vc-spec">
                            <div>
                                <div class="spec-label">Tahun</div>
                                <div class="spec-value">{{ $vehicle->year }}</div>
                            </div>
                            <div>
                                <div class="spec-label">Transmisi</div>
                                <div class="spec-value">{{ ucfirst($vehicle->transmission ?? '-') }}</div>
                            </div>
                            <div>
                                <div class="spec-label">CC Mesin</div>
                                <div class="spec-value">{{ $vehicle->engine_cc ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="spec-label">Warna</div>
                                <div class="spec-value">{{ $vehicle->color ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="vc-actions">
                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="vc-action-btn edit" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="vc-action-btn trash" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
