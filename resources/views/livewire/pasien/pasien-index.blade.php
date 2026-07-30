<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Data Pasien</h2>
        <a href="{{ route('pasien.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Pasien Baru</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <input type="text" wire:model.live.debounce.300ms="search"
           placeholder="Cari nama / No RM / NIK..."
           class="border rounded px-3 py-2 w-full mb-4">

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">No RM</th>
                <th class="p-2">Nama</th>
                <th class="p-2">NIK</th>
                <th class="p-2">Tgl Lahir</th>
                <th class="p-2">No HP</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pasien as $p)
                <tr class="border-b">
                    <td class="p-2">{{ $p->no_rm }}</td>
                    <td class="p-2">{{ $p->nama }}</td>
                    <td class="p-2">{{ $p->nik }}</td>
                    <td class="p-2">{{ $p->tanggal_lahir->format('d-m-Y') }}</td>
                    <td class="p-2">{{ $p->no_hp }}</td>
                    <td class="p-2">
                        <a href="{{ route('pasien.edit', $p->id) }}" class="text-blue-600">Edit</a>
                        <button wire:click="hapus({{ $p->id }})"
                                wire:confirm="Yakin hapus data pasien ini?"
                                class="text-red-600 ml-2">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada data pasien.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $pasien->links() }}</div>
</div>
