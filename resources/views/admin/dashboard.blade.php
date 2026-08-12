<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-gauge-high mr-2"></i>Dashboard</span>
    </x-slot>

    {{-- ======== KARTU UTAMA ======== --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 mb-6">
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(16,185,129,.1);color:#34d399;">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Pendapatan Bulan Ini</p>
                    <p class="stat-number text-main truncate" style="color:var(--primary-300);">Rp {{ number_format($monthly_revenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.08s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(59,130,246,.1);color:#60a5fa;">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Total Booking</p>
                    <p class="stat-number text-main">{{ $total_bookings }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.16s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(168,85,247,.12);color:#c084fc;">
                    <i class="fa-solid fa-list-ol"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Antrean Hari Ini</p>
                    <p class="stat-number text-main" style="color:var(--primary-300);">{{ $today_queue->count() }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.24s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(245,158,11,.12);color:#fbbf24;">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Rating Rata-rata</p>
                    <p class="stat-number text-main">{{ $avg_rating ?? '0.0' }} <span class="text-sm text-dim">/ 5</span></p>
                </div>
            </div>
        </div>
    </div>

    {{-- ======== KARTU GRADIENT ======== --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 mb-6">
        <div class="rounded-2xl p-5 relative overflow-hidden text-white" style="background:var(--gradient-primary);">
            <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/10 blur-2xl"></div>
            <div class="flex items-center justify-between mb-2">
                <p class="text-[11px] font-semibold opacity-80 uppercase tracking-wider">Total User</p>
                <i class="fa-solid fa-users opacity-80"></i>
            </div>
            <p class="text-2xl font-extrabold grad-orbitron">{{ $total_users }}</p>
        </div>
        <div class="rounded-2xl p-5 relative overflow-hidden text-white" style="background:linear-gradient(135deg,#db2777,#be185d 50%,#9d174d);">
            <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/10 blur-2xl"></div>
            <div class="flex items-center justify-between mb-2">
                <p class="text-[11px] font-semibold opacity-80 uppercase tracking-wider">Total Layanan</p>
                <i class="fa-solid fa-screwdriver-wrench opacity-80"></i>
            </div>
            <p class="text-2xl font-extrabold grad-orbitron">{{ $total_services }}</p>
        </div>
        <div class="rounded-2xl p-5 relative overflow-hidden text-white" style="background:linear-gradient(135deg,#d97706,#b45309 50%,#92400e);">
            <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/10 blur-2xl"></div>
            <div class="flex items-center justify-between mb-2">
                <p class="text-[11px] font-semibold opacity-80 uppercase tracking-wider">Booking Pending</p>
                <i class="fa-solid fa-hourglass-half opacity-80"></i>
            </div>
            <p class="text-2xl font-extrabold grad-orbitron">{{ $pending_bookings }}</p>
        </div>
        <div class="rounded-2xl p-5 relative overflow-hidden text-white" style="background:linear-gradient(135deg,#0d9488,#0f766e 50%,#115e59);">
            <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/10 blur-2xl"></div>
            <div class="flex items-center justify-between mb-2">
                <p class="text-[11px] font-semibold opacity-80 uppercase tracking-wider">Konsultasi Terbuka</p>
                <i class="fa-solid fa-comments opacity-80"></i>
            </div>
            <p class="text-2xl font-extrabold grad-orbitron">{{ $open_consultations }}</p>
        </div>
    </div>

    {{-- ======== GRAFIK + ANTREAN ======== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <div class="xl:col-span-2 panel panel-p">
            <div class="flex items-center justify-between mb-6">
                <h4 class="panel-title"><i class="fa-solid fa-chart-column"></i>Grafik Booking 12 Bulan</h4>
                <span class="badge b-purple">Tren</span>
            </div>
            <canvas id="bookingChart" height="90"></canvas>
        </div>

        <div class="panel panel-p">
            <div class="flex items-center justify-between mb-6">
                <h4 class="panel-title"><i class="fa-solid fa-list-ol"></i>Antrean Hari Ini</h4>
                <a href="{{ route('admin.queues.index') }}" class="link-app text-xs">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @forelse($today_queue as $queue)
                    <div class="flex items-center gap-3 p-3 rounded-2xl glass">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm grad-orbitron" style="background:var(--gradient-primary);color:#fff;box-shadow:0 0 24px rgba(124,58,237,.35);">
                            {{ $queue->queue_number ?? '?' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-main truncate">{{ $queue->user->name }}</p>
                            <p class="text-xs text-dim truncate">{{ $queue->service->service_name }} • {{ $queue->service_time }}</p>
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <i class="fa-solid fa-mug-hot"></i>
                        Tidak ada antrean hari ini
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ======== BOOKING & ULASAN ======== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <div class="xl:col-span-2 panel panel-flush">
            <div class="flex items-center justify-between px-6 sm:px-8 pt-6 pb-2">
                <h4 class="panel-title"><i class="fa-solid fa-calendar-check"></i>Booking Terbaru</h4>
                <a href="{{ route('admin.bookings.index') }}" class="link-app text-xs">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table-app">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_bookings as $booking)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="avatar">{{ strtoupper(substr($booking->user->name, 0, 1)) }}</span>
                                        <span class="font-semibold text-main">{{ $booking->user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $booking->service->service_name }}</td>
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
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="icon-btn" title="Lihat">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="empty"><i class="fa-solid fa-calendar-xmark"></i>Belum ada booking</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel panel-p">
            <h4 class="panel-title mb-5"><i class="fa-solid fa-star" style="color:#fbbf24;"></i>Ulasan Terbaru</h4>
            <div class="space-y-4">
                @forelse($recent_reviews as $review)
                    <div class="p-4 rounded-2xl glass">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-sm font-semibold text-main">{{ $review->user->name }}</p>
                            <span class="text-xs" style="color:#fbbf24;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid {{ $i <= $review->rating ? 'fa-star' : 'fa-star' }}" style="{{ $i <= $review->rating ? '' : 'opacity:.2' }}"></i>
                                @endfor
                            </span>
                        </div>
                        @if($review->comment)
                            <p class="text-xs text-sub">{{ $review->comment }}</p>
                        @else
                            <p class="text-xs text-dim italic">Tanpa komentar</p>
                        @endif
                    </div>
                @empty
                    <div class="empty"><i class="fa-solid fa-star"></i>Belum ada ulasan</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ======== KONSULTASI TERBARU ======== --}}
    <div class="panel panel-flush">
        <div class="flex items-center justify-between px-6 sm:px-8 pt-6 pb-2">
            <h4 class="panel-title"><i class="fa-solid fa-comments"></i>Konsultasi Terbaru</h4>
            <a href="{{ route('admin.consultations.index') }}" class="link-app text-xs">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Topik</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_consultations as $consultation)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="avatar">{{ strtoupper(substr($consultation->user->name, 0, 1)) }}</span>
                                    <span class="font-semibold text-main">{{ $consultation->user->name }}</span>
                                </div>
                            </td>
                            <td class="font-medium text-main">{{ $consultation->subject }}</td>
                            <td>{{ $consultation->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge
                                    @if($consultation->status == 'open') b-open
                                    @elseif($consultation->status == 'waiting') b-waiting
                                    @else b-closed @endif">
                                    {{ ucfirst($consultation->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.consultations.show', $consultation) }}" class="icon-btn" title="Lihat">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty"><i class="fa-solid fa-comment-slash"></i>Belum ada konsultasi</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        const trendLabels = @json($booking_trend['labels']);
        const trendData = @json($booking_trend['data']);

        Chart.defaults.color = '#9ca3af';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.05)';

        new Chart(document.getElementById('bookingChart'), {
            type: 'bar',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Jumlah Booking',
                    data: trendData,
                    backgroundColor: 'rgba(168, 85, 247, 0.6)',
                    hoverBackgroundColor: 'rgba(236, 72, 153, 0.7)',
                    borderRadius: 8,
                    maxBarThickness: 42,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
    @endpush
</x-admin-layout>
