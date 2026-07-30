<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Master Dokter</h2>
        <a href="{{ route('dokter.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Dokter Baru</a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">ID Dokter</th>
                <th class="p-2">Nama</th>
                <th class="p-2">No SIP</th>
                <th class="p-2">Berlaku s.d.</th>
                <th class="p-2">Spesialisasi</th>
                <th class="p-2">Status</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarDokter as $d)
                <tr class="border-b">
                    <td class="p-2">{{ $d->iddokter }}</td>
                    <td class="p-2">{{ $d->nama }}</td>
                    <td class="p-2">{{ $d->no_sip }}</td>
                    <td class="p-2 {{ $d->tgl_berakhir_sip->isPast() ? 'text-red-600 font-semibold' : '' }}">
                        {{ $d->tgl_berakhir_sip->format('d-m-Y') }}
                        @if ($d->tgl_berakhir_sip->isPast()) (Expired) @endif
                    </td>
                    <td class="p-2">{{ $d->spesialisasi }}</td>
                    <td class="p-2">
                        <span class="{{ $d->status ? 'text-green-600' : 'text-red-600' }}">
                            {{ $d->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="p-2">
                        <a href="{{ route('dokter.edit', $d->id) }}" class="text-blue-600">Edit</a>
                        <button wire:click="hapus({{ $d->id }})" wire:confirm="Yakin hapus dokter ini?" class="text-red-600 ml-2">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
