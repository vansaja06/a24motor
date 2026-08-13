<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-chart-line mr-2"></i>Laporan Pendapatan</span>
    </x-slot>

    {{-- ====== KARTU STATISTIK ====== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(16,185,129,.12);color:#34d399;">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Total Pendapatan</p>
                    <p class="stat-number text-main truncate" style="color:var(--primary-300);">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.08s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(59,130,246,.12);color:#60a5fa;">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Bulan Ini</p>
                    <p class="stat-number text-main truncate">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.16s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(168,85,247,.12);color:#c084fc;">
                    <i class="fa-solid fa-calendar"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Tahun {{ $year }}</p>
                    <p class="stat-number text-main truncate">Rp {{ number_format($yearlyRevenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card" style="animation-delay:.24s">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg" style="background:rgba(245,158,11,.12);color:#fbbf24;">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-dim">Rata-rata / Booking</p>
                    <p class="stat-number text-main truncate">Rp {{ number_format($avgRevenue ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ====== GRAFIK UTAMA ====== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="panel panel-p">
            <h4 class="font-bold text-main mb-4">
                <i class="fa-solid fa-chart-column grad-text mr-2"></i>Pendapatan 12 Bulan Terakhir
            </h4>
            <canvas id="revenueChart" height="130"></canvas>
        </div>
        <div class="panel panel-p">
            <h4 class="font-bold text-main mb-4">
                <i class="fa-solid fa-chart-bar grad-text mr-2"></i>Jumlah Booking 12 Bulan Terakhir
            </h4>
            <canvas id="bookingChart" height="130"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="panel panel-p">
            <h4 class="font-bold text-main mb-4">
                <i class="fa-solid fa-chart-pie grad-text mr-2"></i>Distribusi Status Booking
            </h4>
            <canvas id="statusChart" height="160"></canvas>
        </div>
        <div class="panel panel-p">
            <h4 class="font-bold text-main mb-4">
                <i class="fa-solid fa-screwdriver-wrench grad-text mr-2"></i>Layanan Paling Sering Dipakai
            </h4>
            <div class="space-y-4">
                @forelse($serviceStats as $service)
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="font-medium text-main">{{ $service->service_name }}</span>
                            <span class="text-sub">{{ $service->bookings_count }}x</span>
                        </div>
                        <div class="h-2.5 rounded-full overflow-hidden" style="background:rgba(255,255,255,.05);">
                            @php
                                $max = $serviceStats->first()->bookings_count ?? 1;
                                $width = $max > 0 ? round(($service->bookings_count / $max) * 100) : 0;
                            @endphp
                            <div class="h-full rounded-full" style="width: {{ $width }}%;background:var(--gradient-primary);box-shadow:0 0 16px rgba(236,72,153,.4);"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-sub text-center py-8">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const rupiah = (value) => 'Rp ' + Number(value).toLocaleString('id-ID');

        Chart.defaults.color = '#9ca3af';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.05)';

        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: @json($monthlyLabels),
                datasets: [{
                    label: 'Pendapatan',
                    data: @json($monthlyRevenueData),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#34d399',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => rupiah(ctx.parsed.y) } }
                },
                scales: { y: { beginAtZero: true, ticks: { callback: (v) => rupiah(v) } } }
            }
        });

        new Chart(document.getElementById('bookingChart'), {
            type: 'bar',
            data: {
                labels: @json($monthlyLabels),
                datasets: [{
                    label: 'Booking',
                    data: @json($monthlyBookingData),
                    backgroundColor: 'rgba(168, 85, 247, 0.6)',
                    hoverBackgroundColor: 'rgba(236, 72, 153, 0.7)',
                    borderRadius: 6,
                    maxBarThickness: 40,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        const statusMap = @json($statusCounts);
        const statusLabels = [];
        const statusData = [];
        const statusColors = {
            pending: '#f59e0b',
            confirmed: '#3b82f6',
            in_progress: '#8b5cf6',
            completed: '#10b981',
            cancelled: '#6b7280',
            rejected: '#ef4444',
        };
        for (const [key, value] of Object.entries(statusMap)) {
            statusLabels.push(key.replace(/_/g, ' ').replace(/^\w/, (c) => c.toUpperCase()));
            statusData.push(value);
        }

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: Object.keys(statusMap).map(key => statusColors[key] || '#6b7280'),
                    borderWidth: 2,
                    borderColor: '#0b0e1a',
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { color: '#9ca3af' } } } }
        });
    </script>
    @endpush
</x-admin-layout>
