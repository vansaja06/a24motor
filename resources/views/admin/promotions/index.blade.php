<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-tags mr-2"></i>Kelola Promosi</span>
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-sm text-sub">Kelola kode promo dan diskon untuk pelanggan.</p>
        <a href="{{ route('admin.promotions.create') }}" class="btn btn-grad btn-sm">
            <i class="fa-solid fa-plus"></i> Tambah Promosi
        </a>
    </div>

    <div class="panel panel-flush">
        <div class="overflow-x-auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Deskripsi</th>
                        <th>Diskon</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promotions as $promotion)
                        <tr>
                            <td>
                                <span class="badge b-purple font-mono uppercase">{{ $promotion->promo_code }}</span>
                            </td>
                            <td class="text-sub max-w-xs truncate">{{ $promotion->description }}</td>
                            <td class="font-semibold grad-text">
                                {{ $promotion->discount_type === 'percentage' ? $promotion->discount . '%' : 'Rp ' . number_format($promotion->discount, 0, ',', '.') }}
                            </td>
                            <td class="text-sub">
                                {{ $promotion->start_date->format('d/m/Y') }} - {{ $promotion->end_date->format('d/m/Y') }}
                            </td>
                            <td>
                                @if($promotion->isActive())
                                    <span class="badge b-completed">Aktif</span>
                                @else
                                    <span class="badge {{ $promotion->is_active ? 'b-pending' : 'b-inactive' }}">
                                        {{ $promotion->is_active ? 'Kedaluwarsa' : 'Nonaktif' }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.promotions.edit', $promotion) }}" class="icon-btn" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.promotions.toggle', $promotion) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="icon-btn" title="{{ $promotion->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fa-solid {{ $promotion->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.promotions.destroy', $promotion) }}" method="POST" onsubmit="return confirm('Yakin hapus promosi ini?')">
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
                            <td colspan="6">
                                <div class="empty"><i class="fa-solid fa-tags"></i>Belum ada promosi</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[var(--dark-border)]">
            {{ $promotions->links() }}
        </div>
    </div>
</x-admin-layout>
