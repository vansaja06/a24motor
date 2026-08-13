@extends('User.layouts.app')

@section('content')
    @php $pageTitle = 'Riwayat Booking'; @endphp

    <div class="page-header">
        <div class="page-title">
            <div class="title-icon"><i class="fas fa-clock-rotate-left"></i></div>
            <div>
                Riwayat Booking
                <small>Semua booking servis Anda</small>
            </div>
        </div>
        <a href="{{ route('booking.create') }}" class="btn-theme">
            <i class="fas fa-plus"></i> Booking Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert-theme">
            <i class="fas fa-circle-check"></i>{{ session('success') }}
        </div>
    @endif

    <div class="glass-card">
        @if($bookings->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-calendar-xmark"></i></div>
                <h5>Belum Ada Booking</h5>
                <p>Anda belum memiliki riwayat booking. Buat booking servis pertama Anda sekarang.</p>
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
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>Kendaraan</th>
                            <th>Status</th>
                            <th>Biaya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="booking-id">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    <div class="cell-label">{{ $booking->service_time }}</div>
                                </td>
                                <td>{{ $booking->service_date->format('d/m/Y') }}</td>
                                <td>{{ $booking->service->service_name }}</td>
                                <td>{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</td>
                                <td>
                                    <span class="badge-status badge-{{ $booking->status }}">
                                        <span class="dot"></span>{{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($booking->estimated_cost ?? 0, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('booking.progress', $booking) }}" class="btn-ghost" style="padding:8px 16px; font-size:.78rem;">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada booking</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($bookings->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $bookings->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
