<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-list-ol mr-2"></i>Antrean Servis</span>
    </x-slot>

    {{-- ====== FILTER TANGGAL ====== --}}
    <div class="panel panel-p mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="label-app">Tanggal Servis</label>
                <input type="date" name="date" value="{{ $date }}" class="input-app">
            </div>
            <button type="submit" class="btn btn-grad btn-sm">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Tampilkan
            </button>
        </form>
    </div>

    {{-- ====== PANEL STATISTIK ====== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(168,85,247,.12);color:#c084fc;">
                    <i class="fa-solid fa-list-ol"></i>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Total Antrean</p>
                    <p class="stat-number text-main">{{ $bookings->count() }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.08s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(245,158,11,.12);color:#fbbf24;">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Menunggu</p>
                    <p class="stat-number text-main">{{ $bookings->whereNull('queue.status')->count() + $bookings->where('queue.status', 'waiting')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.16s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(59,130,246,.12);color:#60a5fa;">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Dipanggil</p>
                    <p class="stat-number text-main">{{ $bookings->where('queue.status', 'called')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.24s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(16,185,129,.12);color:#34d399;">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Dilayani</p>
                    <p class="stat-number text-main">{{ $bookings->where('queue.status', 'served')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ====== DAFTAR ANTREAN ====== --}}
    <div class="panel panel-flush">
        <div class="px-6 pt-6 pb-3 flex flex-wrap items-center justify-between gap-2">
            <h4 class="font-bold text-main">
                <i class="fa-solid fa-list-ol grad-text mr-2"></i>Daftar Antrean
            </h4>
            <span class="text-sm text-sub">{{ \Carbon\Carbon::parse($date)->format('d F Y') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th>No. Antrean</th>
                        <th>User</th>
                        <th>Layanan</th>
                        <th>Kendaraan</th>
                        <th>Jam</th>
                        <th>Status Antrean</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        @php
                            $queueStatus = $booking->queue?->status;
                        @endphp
                        <tr class="{{ $queueStatus === 'served' ? 'opacity-50' : '' }}">
                            <td>
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white grad-orbitron" style="background:var(--gradient-primary);box-shadow:0 0 24px rgba(124,58,237,.35);">
                                    {{ $booking->queue_number ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <p class="font-semibold text-main">{{ $booking->user->name }}</p>
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="link-app text-xs">
                                    <i class="fa-solid fa-eye mr-1"></i>Lihat booking
                                </a>
                            </td>
                            <td>{{ $booking->service->service_name }}</td>
                            <td>
                                {{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}
                                <span class="block text-xs text-sub">{{ $booking->vehicle->plate_number }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($booking->service_time)->format('H:i') }}</td>
                            <td>
                                @if($queueStatus === 'called')
                                    <span class="badge b-confirmed">Dipanggil</span>
                                @elseif($queueStatus === 'served')
                                    <span class="badge b-completed">Dilayani</span>
                                @elseif($queueStatus === 'skipped')
                                    <span class="badge b-rejected">Skip</span>
                                @else
                                    <span class="badge b-pending">Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1.5">
                                    <form action="{{ route('admin.queues.status', $booking) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="called">
                                        <button type="submit" class="btn btn-blue btn-xs {{ $queueStatus === 'called' ? 'ring-2 ring-[var(--primary-500)]' : '' }}">
                                            <i class="fa-solid fa-phone-volume"></i> Panggil
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.queues.status', $booking) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="served">
                                        <button type="submit" class="btn btn-green btn-xs {{ $queueStatus === 'served' ? 'ring-2 ring-[var(--primary-500)]' : '' }}">
                                            <i class="fa-solid fa-check"></i> Selesai
                                        </button>
                                    </form>
                                    @if($queueStatus !== 'served')
                                        <form action="{{ route('admin.queues.status', $booking) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="skipped">
                                            <button type="submit" class="btn btn-red btn-xs {{ $queueStatus === 'skipped' ? 'ring-2 ring-[var(--primary-500)]' : '' }}">
                                                <i class="fa-solid fa-forward"></i> Skip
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
                                    <i class="fa-solid fa-mug-hot"></i>Tidak ada antrean pada tanggal ini
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
