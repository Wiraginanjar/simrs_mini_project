<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Riwayat Registrasi</h2>
        <a href="{{ route('registrasi.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Registrasi Baru</a>
    </div>

    <input type="date" wire:model.live="tanggal" class="border rounded px-3 py-2 mb-4">

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">No Antrian</th>
                <th class="p-2">No Pendaftaran</th>
                <th class="p-2">Pasien</th>
                <th class="p-2">Poli / Dokter</th>
                <th class="p-2">Status</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registrasi as $r)
                <tr class="border-b">
                    <td class="p-2">{{ $r->no_antrian }}</td>
                    <td class="p-2">{{ $r->no_pendaftaran }}</td>
                    <td class="p-2">{{ $r->pasien->nama }}</td>
                    <td class="p-2">{{ $r->jadwalPraktek->poli->nama_poli }} — {{ $r->jadwalPraktek->dokter->nama }}</td>
                    <td class="p-2 capitalize">{{ $r->status }}</td>
                    <td class="p-2">
                        @if ($r->status === 'menunggu')
                            <button wire:click="ubahStatus({{ $r->id }}, 'selesai')" class="text-green-600 mr-2">Selesai</button>
                            <button wire:click="ubahStatus({{ $r->id }}, 'batal')" class="text-red-600">Batal</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">Tidak ada registrasi pada tanggal ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $registrasi->links() }}</div>
</div>
