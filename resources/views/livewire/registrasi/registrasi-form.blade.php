<div class="max-w-2xl">
    <h2 class="text-xl font-semibold mb-4">Registrasi Kunjungan</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="mb-4">
        <label class="block mb-1">Tanggal Kunjungan</label>
        <input type="date" wire:model.live="tanggal" class="border rounded px-3 py-2 w-full">
    </div>

    <div class="mb-4 relative">
        <label class="block mb-1">Pasien</label>
        @if ($pasienNamaTerpilih)
            <div class="border rounded px-3 py-2 flex justify-between items-center bg-gray-50">
                <span>{{ $pasienNamaTerpilih }}</span>
                <button type="button" wire:click="$set('pasienId', null)" class="text-red-600 text-sm">Ganti</button>
            </div>
        @else
            <input type="text" wire:model.live.debounce.300ms="searchPasien"
                   placeholder="Cari nama atau No RM pasien..."
                   class="border rounded px-3 py-2 w-full">
            @if ($hasilPasien->count())
                <div class="border rounded mt-1 bg-white shadow absolute z-10 w-full">
                    @foreach ($hasilPasien as $p)
                        <div wire:click="pilihPasien({{ $p->id }}, '{{ $p->nama }} ({{ $p->no_rm }})')"
                             class="p-2 hover:bg-gray-100 cursor-pointer">
                            {{ $p->nama }} — {{ $p->no_rm }}
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
        @error('pasienId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        <p class="text-sm text-gray-500 mt-1">Belum terdaftar? <a href="{{ route('pasien.create') }}" class="text-blue-600">Tambah pasien baru</a></p>
    </div>

    <div class="mb-4">
        <label class="block mb-2">Jadwal Praktek Tersedia</label>
        @forelse ($jadwalTersedia as $jadwal)
            <label class="flex items-center border rounded p-3 mb-2 cursor-pointer {{ $jadwal->sisa_kuota <= 0 ? 'opacity-50' : '' }}">
                <input type="radio" wire:model="jadwalId" value="{{ $jadwal->id }}"
                       @disabled($jadwal->sisa_kuota <= 0) class="mr-3">
                <div>
                    <div class="font-medium">{{ $jadwal->poli->nama_poli }} — {{ $jadwal->dokter->nama }}</div>
                    <div class="text-sm text-gray-500">
                        {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }} ·
                        Sisa kuota: {{ $jadwal->sisa_kuota }} / {{ $jadwal->kuota }}
                    </div>
                </div>
            </label>
        @empty
            <p class="text-gray-500">Tidak ada jadwal praktek pada hari ini.</p>
        @endforelse
        @error('jadwalId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
    </div>

    <button wire:click="daftarkan" class="bg-blue-600 text-white px-4 py-2 rounded">Daftar</button>

    @if ($hasilRegistrasi)
        <div class="mt-6 border rounded p-4 bg-blue-50">
            <h3 class="font-semibold mb-2">Bukti Registrasi</h3>
            <p>No Pendaftaran: <strong>{{ $hasilRegistrasi->no_pendaftaran }}</strong></p>
            <p>No Antrian: <strong>{{ $hasilRegistrasi->no_antrian }}</strong></p>
            <p>Tanggal: {{ $hasilRegistrasi->tanggal_kunjungan->format('d-m-Y') }}</p>
        </div>
    @endif
</div>
