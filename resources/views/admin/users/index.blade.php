<x-admin-layout>
    <x-slot name="header">
        <span class="grad-text"><i class="fa-solid fa-users mr-2"></i>Kelola Pengguna</span>
    </x-slot>

    <div class="mb-6">
        <p class="text-sm text-sub">Daftar seluruh pengguna yang terdaftar di aplikasi.</p>
    </div>

    <div class="panel panel-flush">
        <div class="overflow-x-auto">
            <table class="table-app">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Total Booking</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <span class="font-semibold text-main">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="text-sub">{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->isAdmin() ? 'b-purple' : 'b-inactive' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td><span class="badge b-purple">{{ $user->bookings_count }}</span></td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.users.show', $user) }}" class="icon-btn" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    @if($user->id !== Auth::id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin hapus pengguna ini beserta seluruh datanya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn danger" title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty"><i class="fa-solid fa-users"></i>Belum ada pengguna</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-[var(--dark-border)]">
            {{ $users->links() }}
        </div>
    </div>
</x-admin-layout>
