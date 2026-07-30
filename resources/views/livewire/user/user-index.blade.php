<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Kelola User</h2>
        <a href="{{ route('user.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ User Baru</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 text-red-700 p-2 rounded mb-4">{{ session('error') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Nama</th>
                <th class="p-2">Email</th>
                <th class="p-2">Role</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarUser as $u)
                <tr class="border-b">
                    <td class="p-2">{{ $u->name }}</td>
                    <td class="p-2">{{ $u->email }}</td>
                    <td class="p-2 capitalize">{{ $u->role }}</td>
                    <td class="p-2">
                        <a href="{{ route('user.edit', $u->id) }}" class="text-blue-600">Edit</a>
                        <button wire:click="hapus({{ $u->id }})" wire:confirm="Yakin hapus user ini?" class="text-red-600 ml-2">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
