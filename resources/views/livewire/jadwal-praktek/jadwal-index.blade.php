<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Jadwal Praktek</h2>
        <a href="{{ route('jadwal.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Jadwal Baru</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Hari</th>
                <th class="p-2">Jam</th>
                <th class="p-2">Poli</th>
                <th class="p-2">Dokter</th>
                <th class="p-2">Kuota</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarJadwal as $j)
                <tr class="border-b">
                    <td class="p-2 capitalize">{{ $j->hari }}</td>
                    <td class="p-2">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                    <td class="p-2">{{ $j->poli->nama_poli }}</td>
                    <td class="p-2">{{ $j->dokter->nama }}</td>
                    <td class="p-2">{{ $j->kuota }}</td>
                    <td class="p-2">
                        <a href="{{ route('jadwal.edit', $j->id) }}" class="text-blue-600">Edit</a>
                        <button wire:click="hapus({{ $j->id }})" wire:confirm="Yakin hapus jadwal ini?" class="text-red-600 ml-2">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
