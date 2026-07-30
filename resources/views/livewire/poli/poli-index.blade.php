<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Master Poli</h2>
        <a href="{{ route('poli.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Poli Baru</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Kode</th>
                <th class="p-2">Nama Poli</th>
                <th class="p-2">Status</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarPoli as $p)
                <tr class="border-b">
                    <td class="p-2">{{ $p->kode_poli }}</td>
                    <td class="p-2">{{ $p->nama_poli }}</td>
                    <td class="p-2">
                        <span class="{{ $p->status ? 'text-green-600' : 'text-red-600' }}">
                            {{ $p->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="p-2">
                        <a href="{{ route('poli.edit', $p->id) }}" class="text-blue-600">Edit</a>
                        <button wire:click="hapus({{ $p->id }})" wire:confirm="Yakin hapus poli ini?" class="text-red-600 ml-2">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
