<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <span class="grad-text"><i class="fa-solid fa-user mr-2"></i>Detail Pengguna</span>
            <a href="{{ route('admin.users.index') }}" class="link-app text-sm">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- ====== PROFIL ====== --}}
        <div class="space-y-6">
            <div class="panel panel-p">
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center text-3xl font-bold text-white mb-3" style="background:var(--gradient-primary);box-shadow:0 0 40px rgba(124,58,237,.35);">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h3 class="text-lg font-bold text-main">{{ $user->name }}</h3>
                    <p class="text-sm text-sub">{{ $user->email }}</p>
                    <span class="badge {{ $user->isAdmin() ? 'b-purple' : 'b-inactive' }} mt-2">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <dl class="mt-6 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-sub">Telepon</dt>
                        <dd class="font-medium text-main">{{ $user->phone ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-sub shrink-0">Alamat</dt>
                        <dd class="font-medium text-main text-right">{{ $user->address ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sub">Bergabung</dt>
                        <dd class="font-medium text-main">{{ $user->created_at->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sub">Total Booking</dt>
                        <dd class="font-medium text-main">{{ $user->bookings->count() }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sub">Total Kendaraan</dt>
                        <dd class="font-medium text-main">{{ $user->vehicles->count() }}</dd>
                    </div>
                </dl>
            </div>

            {{-- ====== UBAH ROLE ====== --}}
            @if($user->id !== Auth::id())
                <div class="panel panel-p">
                    <h4 class="font-bold text-main mb-3">
                        <i class="fa-solid fa-user-shield grad-text mr-2"></i>Ubah Role
                    </h4>
                    <form action="{{ route('admin.users.role', $user) }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="role" class="input-app flex-1">
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        <button type="submit" class="btn btn-grad btn-sm">Simpan</button>
                    </form>
                </div>
            @endif
        </div>

        {{-- ====== KENDARAAN & BOOKING ====== --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="panel panel-p">
                <h4 class="font-bold text-main mb-4">
                    <i class="fa-solid fa-motorcycle grad-text mr-2"></i>Kendaraan ({{ $user->vehicles->count() }})
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($user->vehicles as $vehicle)
                        <div class="p-4 rounded-2xl glass list-item">
                            <p class="font-semibold text-main">{{ $vehicle->brand }} {{ $vehicle->model }}</p>
                            <p class="text-xs text-sub">{{ $vehicle->year }} • {{ $vehicle->color }}</p>
                            <span class="inline-block mt-2 px-2 py-0.5 rounded-full text-xs font-semibold" style="background:rgba(59,130,246,.12);color:#60a5fa;">
                                {{ $vehicle->plate_number }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-sub col-span-full text-center py-6">Belum ada kendaraan</p>
                    @endforelse
                </div>
            </div>

            <div class="panel panel-flush">
                <h4 class="font-bold text-main px-6 pt-6 pb-3">
                    <i class="fa-solid fa-calendar-check grad-text mr-2"></i>Riwayat Booking ({{ $user->bookings->count() }})
                </h4>
                <div class="overflow-x-auto">
                    <table class="table-app">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($user->bookings as $booking)
                                <tr>
                                    <td>
                                        <p class="font-semibold text-main">{{ $booking->service->service_name }}</p>
                                        <p class="text-xs text-sub">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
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
                                        <a href="{{ route('admin.bookings.show', $booking) }}" class="icon-btn">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty"><i class="fa-solid fa-calendar-xmark"></i>Belum ada booking</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
