<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-screwdriver-wrench mr-2"></i>Kelola Layanan</span>
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-sm text-sub">Kelola daftar layanan servis yang tersedia untuk user.</p>
        <a href="{{ route('admin.services.create') }}" class="btn btn-grad btn-sm">
            <i class="fa-solid fa-plus"></i> Tambah Layanan
        </a>
    </div>

    <div class="panel panel-flush">
        <div class="overflow-x-auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Layanan</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Jumlah Booking</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <p class="font-semibold text-main">{{ $service->service_name }}</p>
                                @if($service->description)
                                    <p class="text-xs text-sub truncate max-w-xs">{{ $service->description }}</p>
                                @endif
                            </td>
                            <td class="text-main">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td>{{ $service->duration }} menit</td>
                            <td>
                                <span class="badge b-purple">{{ $service->bookings_count }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $service->is_active ? 'b-completed' : 'b-inactive' }}">
                                    {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="icon-btn" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.services.toggle', $service) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="icon-btn" title="{{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fa-solid {{ $service->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Yakin hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn danger" title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty"><i class="fa-solid fa-screwdriver-wrench"></i>Belum ada layanan</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[var(--dark-border)]">
            {{ $services->links() }}
        </div>
    </div>
</x-admin-layout>
