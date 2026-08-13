@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Dashboard'; @endphp

    @if (session('status'))
        <div class="alert-theme" role="alert">
            <i class="fas fa-circle-check"></i>{{ session('status') }}
        </div>
    @endif

    <!-- Welcome Card -->
    <div class="welcome-card mb-5">
        <div class="glow-sphere glow-sphere--1"></div>
        <div class="glow-sphere glow-sphere--2"></div>
        <h2><i class="fas fa-hand-peace me-2"></i>Selamat Datang, {{ Auth::user()->name }}!</h2>
        <p>Kelola booking dan konsultasi servis kendaraan Anda dengan mudah.</p>
    </div>

    <!-- Stats -->
    <div class="section-head">
        <h4><i class="fas fa-chart-line me-2 text-gradient"></i>Ringkasan Aktivitas</h4>
        <span class="section-tag mb-0">✦ Statistik</span>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('booking.history') }}" class="stat-card-link">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-calendar-check"></i></div>
                    <h5>Total Booking</h5>
                    <div class="number">{{ $total_bookings }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('booking.history') }}" class="stat-card-link">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                    <h5>Pending</h5>
                    <div class="number">{{ $pending_bookings }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('booking.history') }}" class="stat-card-link">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-check-double"></i></div>
                    <h5>Selesai</h5>
                    <div class="number">{{ $completed_bookings }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('vehicles.index') }}" class="stat-card-link">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-motorcycle"></i></div>
                    <h5>Kendaraan</h5>
                    <div class="number">{{ $vehicles_count }}</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="section-head">
        <h4><i class="fas fa-bolt me-2 text-gradient"></i>Aksi Cepat</h4>
        <span class="section-tag mb-0">✦ Menu</span>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('booking.create') }}" class="action-card">
                <div class="icon"><i class="fas fa-calendar-plus"></i></div>
                <span>Booking Servis</span>
                <small>Buat booking baru</small>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('vehicles.index') }}" class="action-card">
                <div class="icon"><i class="fas fa-motorcycle"></i></div>
                <span>Data Kendaraan</span>
                <small>Kelola kendaraan</small>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('consultations.index') }}" class="action-card">
                <div class="icon"><i class="fas fa-comments"></i></div>
                <span>Konsultasi</span>
                <small>Tanya service advisor</small>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('booking.history') }}" class="action-card">
                <div class="icon"><i class="fas fa-clock-rotate-left"></i></div>
                <span>Riwayat Booking</span>
                <small>Lihat histori servis</small>
            </a>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="section-head">
        <h4><i class="fas fa-clock me-2 text-gradient"></i>Booking Terbaru</h4>
        <a href="{{ route('booking.history') }}" class="back-link">
            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="glass-card mb-5">
        @if($recent_bookings->isEmpty())
            <div class="empty-state py-4">
                <div class="empty-icon"><i class="fas fa-calendar-xmark"></i></div>
                <h5>Belum Ada Booking</h5>
                <p>Buat booking servis pertama Anda sekarang.</p>
                <a href="{{ route('booking.create') }}" class="btn-theme">
                    <i class="fas fa-calendar-plus"></i> Booking Sekarang
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="theme-table">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Layanan</th>
                            <th>Kendaraan</th>
                            <th>Tanggal Servis</th>
                            <th>Status</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_bookings as $booking)
                            <tr>
                                <td>
                                    <span class="booking-id">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td>{{ $booking->service->service_name }}</td>
                                <td>{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</td>
                                <td>{{ $booking->service_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge-status badge-{{ $booking->status }}">
                                        <span class="dot"></span>{{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($booking->estimated_cost ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
