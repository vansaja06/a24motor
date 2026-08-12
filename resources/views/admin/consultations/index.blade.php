<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-comments mr-2"></i>Kelola Konsultasi</span>
    </x-slot>

    <div class="mb-6">
        <p class="text-sm text-sub">Kelola dan balas konsultasi dari pengguna.</p>
    </div>

    <div class="panel panel-flush">
        <div class="overflow-x-auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Topik</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consultations as $consultation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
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
                                <a href="{{ route('admin.consultations.show', $consultation) }}" class="icon-btn">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <i class="fa-solid fa-comment-slash"></i>Belum ada konsultasi
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[var(--dark-border)]">
            {{ $consultations->links() }}
        </div>
    </div>
</x-admin-layout>
