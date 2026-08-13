<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <span class="grad-text"><i class="fa-solid fa-calendar-check mr-2"></i>Detail Booking</span>
            <a href="{{ route('admin.bookings.index') }}" class="link-app text-sm">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="panel panel-p">
            <h4 class="text-lg font-bold mb-4 text-main">
                <i class="fa-solid fa-circle-info grad-text mr-2"></i>Informasi Booking
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-sub">User</p>
                    <p class="font-semibold text-main">{{ $booking->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Email</p>
                    <p class="font-semibold text-main">{{ $booking->user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Layanan</p>
                    <p class="font-semibold text-main">{{ $booking->service->service_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Harga</p>
                    <p class="font-semibold grad-text">Rp {{ number_format($booking->service->price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Kendaraan</p>
                    <p class="font-semibold text-main">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Plat Nomor</p>
                    <p class="font-semibold text-main">{{ $booking->vehicle->plate_number }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Tanggal Servis</p>
                    <p class="font-semibold text-main">{{ $booking->service_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Jam Servis</p>
                    <p class="font-semibold text-main">{{ $booking->service_time }}</p>
                </div>
                <div>
                    <p class="text-sm text-sub">Status</p>
                    <span class="badge
                        @if($booking->status == 'pending') b-pending
                        @elseif($booking->status == 'confirmed') b-confirmed
                        @elseif($booking->status == 'in_progress') b-progress
                        @elseif($booking->status == 'completed') b-completed
                        @else b-rejected @endif">
                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-sub">Nomor Antrean</p>
                    <p class="font-semibold text-main">{{ $booking->queue_number ?? 'Belum ditentukan' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-sm text-sub">Keluhan</p>
                    <p class="font-semibold text-main">{{ $booking->keluhan }}</p>
                </div>
                @if($booking->foto_keluhan)
                    <div class="col-span-2">
                        <p class="text-sm text-sub">Foto Keluhan</p>
                        <img src="{{ Storage::url($booking->foto_keluhan) }}" class="w-48 h-48 object-cover rounded-xl mt-1 ring-1 ring-[var(--dark-border)]">
                    </div>
                @endif
            </div>
        </div>

        <!-- Aksi Admin -->
        @if($booking->status == 'pending')
            <div class="panel panel-p">
                <div class="flex flex-wrap gap-3">
                    <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fa-solid fa-check"></i> Konfirmasi
                        </button>
                    </form>
                    <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin tolak booking ini?')">
                            <i class="fa-solid fa-xmark"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <!-- Update Progress -->
        @if($booking->status != 'completed' && $booking->status != 'rejected' && $booking->status != 'cancelled')
            <div class="panel panel-p">
                <h4 class="text-lg font-bold mb-4 text-main">
                    <i class="fa-solid fa-list-check grad-text mr-2"></i>Update Progress
                </h4>
                <form action="{{ route('admin.bookings.progress', $booking) }}" method="POST"
                      x-data="{ status: '' }">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="label-app">Status Progress</label>
                            <select name="status" x-model="status" class="input-app" required>
                                <option value="">Pilih Status</option>
                                <option value="pending">Pending</option>
                                <option value="on_progress">On Progress</option>
                                <option value="checking">Checking</option>
                                <option value="repairing">Repairing</option>
                                <option value="cleaning">Cleaning</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                        <div>
                            <label class="label-app">Deskripsi</label>
                            <input type="text" name="description" class="input-app" placeholder="Deskripsi progress...">
                        </div>
                    </div>
                    <div x-show="status === 'done'" x-cloak class="mt-4">
                        <label class="label-app">Biaya Servis (Biaya Aktual)</label>
                        <input type="number" name="actual_cost" step="0.01" min="0"
                               value="{{ $booking->service->price }}"
                               class="input-app" placeholder="Biaya aktual servis...">
                        <p class="text-dim text-xs mt-1">
                            <i class="fa-solid fa-hand-holding-dollar mr-1"></i>Pembayaran dilakukan langsung di tempat.
                            Pendapatan akan otomatis masuk ke laporan saat status selesai.
                        </p>
                    </div>
                    <button type="submit" class="btn btn-grad btn-sm mt-4">
                        <i class="fa-solid fa-floppy-disk"></i> Update Progress
                    </button>
                </form>
            </div>
        @endif

        <!-- Progress Timeline -->
        <div class="panel panel-p">
            <h4 class="text-lg font-bold mb-4 text-main">
                <i class="fa-solid fa-route grad-text mr-2"></i>Timeline Progress
            </h4>
            @if($progress->isEmpty())
                <p class="text-sub text-center py-4">Belum ada update progress</p>
            @else
                <div class="space-y-4">
                    @foreach($progress as $item)
                        <div class="flex gap-4 items-start">
                            <div class="w-3 h-3 rounded-full mt-2 shrink-0" style="background:var(--gradient-primary);box-shadow:0 0 12px rgba(124,58,237,.5);"></div>
                            <div>
                                <p class="font-semibold text-main">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</p>
                                <p class="text-sm text-sub">{{ $item->created_at->format('d/m/Y H:i') }}</p>
                                @if($item->description)
                                    <p class="text-sm text-sub mt-1">{{ $item->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
