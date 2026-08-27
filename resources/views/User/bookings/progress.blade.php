@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Progress Servis'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-chart-simple"></i></div>
            <div>
                Progress Servis
                <small class="booking-id">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</small>
            </div>
        </div>
        <a href="{{ route('booking.history') }}" class="btn-ghost">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert-theme">
            <i class="fas fa-circle-check"></i>{{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        <!-- Detail Booking -->
        <div class="col-lg-5">
            <div class="glass-card mb-4">
                <h4 class="card-title"><i class="fas fa-receipt me-2 text-gradient"></i>Detail Booking</h4>
                <p class="card-sub">Informasi lengkap booking Anda</p>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <span class="booking-id">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                    <span class="badge-status badge-{{ $booking->status }}">
                        <span class="dot"></span>{{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="theme-table">
                        <tbody>
                            <tr>
                                <td class="cell-label" style="width:45%;">Layanan</td>
                                <td class="fw-semibold">{{ $booking->service->service_name }}</td>
                            </tr>
                            <tr>
                                <td class="cell-label">Kendaraan</td>
                                <td class="fw-semibold">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</td>
                            </tr>
                            <tr>
                                <td class="cell-label">Plat Nomor</td>
                                <td class="fw-semibold">{{ $booking->vehicle->plate_number }}</td>
                            </tr>
                            <tr>
                                <td class="cell-label">Tanggal Servis</td>
                                <td class="fw-semibold">{{ $booking->service_date->format('d/m/Y') }} • {{ $booking->service_time }}</td>
                            </tr>
                            <tr>
                                <td class="cell-label">Antrean</td>
                                <td class="fw-semibold">{{ $booking->queue_number ?? 'Belum ditentukan' }}</td>
                            </tr>
                            <tr>
                                <td class="cell-label">Estimasi Biaya</td>
                                <td class="fw-semibold text-gradient">Rp {{ number_format($booking->estimated_cost ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="cell-label">Keluhan</td>
                                <td class="fw-semibold">{{ $booking->keluhan }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($booking->foto_keluhan)
                    <div class="mt-4">
                        <div class="form-label">Foto Keluhan</div>
                        <img src="{{ Storage::url($booking->foto_keluhan) }}"
                             class="rounded-4 border img-hover" style="border-color:var(--dark-border)!important; max-height:220px; width:100%; object-fit:cover;" alt="Foto Keluhan">
                    </div>
                @endif
            </div>
        </div>

        <!-- Timeline -->
        <div class="col-lg-7">
            <div class="glass-card">
                <h4 class="card-title"><i class="fas fa-route me-2 text-gradient"></i>Timeline Progress</h4>
                <p class="card-sub">Perkembangan pengerjaan servis kendaraan Anda</p>

                @if($progress->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fas fa-hourglass-half"></i></div>
                        <h5>Belum Ada Update</h5>
                        <p>Admin akan memberikan update progress servis Anda di sini.</p>
                        <span class="badge-status badge-pending">
                            <span class="dot"></span>Menunggu Konfirmasi
                        </span>
                    </div>
                @else
                    <div class="timeline">
                        @foreach($progress as $item)
                            <div class="timeline-item">
                                <div class="tl-dot"></div>
                                <h6>
                                    <span class="badge-status badge-{{ $item->status }}" style="padding:4px 12px;">
                                        <span class="dot"></span>{{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </h6>
                                <div class="tl-time">
                                    <i class="fas fa-clock me-1"></i>{{ $item->created_at->format('d/m/Y H:i') }}
                                </div>
                                @if($item->description)
                                    <p>{{ $item->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
