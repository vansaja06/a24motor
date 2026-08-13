<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-calendar-check mr-2"></i>Kelola Booking</span>
    </x-slot>

    <div class="mb-6">
        <p class="text-sm text-sub">Kelola dan pantau seluruh booking servis dari pengguna.</p>
    </div>

    <div class="panel panel-flush">
        <div class="overflow-x-auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Layanan</th>
                        <th>Kendaraan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="avatar">{{ strtoupper(substr($booking->user->name, 0, 1)) }}</span>
                                    <span class="font-semibold text-main">{{ $booking->user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $booking->service->service_name }}</td>
                            <td>
                                {{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}
                                <span class="block text-xs text-sub">{{ $booking->vehicle->plate_number }}</span>
                            </td>
                            <td>{{ $booking->service_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge
                                    @if($booking->status == 'pending') b-pending
                                    @elseif($booking->status == 'confirmed') b-confirmed
                                    @elseif($booking->status == 'in_progress') b-progress
                                    @elseif($booking->status == 'completed') b-completed
                                    @else b-rejected @endif">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="icon-btn" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    @if($booking->status == 'pending')
                                        <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="icon-btn success" title="Terima">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin tolak booking ini?')">
                                            @csrf
                                            <button type="submit" class="icon-btn danger" title="Tolak">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <i class="fa-solid fa-calendar-xmark"></i>Belum ada booking
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[var(--dark-border)]">
            {{ $bookings->links() }}
        </div>
    </div>
</x-admin-layout>
