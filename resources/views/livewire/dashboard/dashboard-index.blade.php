<div>
    <h2 class="text-xl font-semibold mb-4">Dashboard</h2>

    <div class="bg-blue-600 text-white rounded p-6 mb-6 inline-block">
        <div class="text-sm opacity-80">Total Kunjungan Hari Ini</div>
        <div class="text-4xl font-bold">{{ $totalKunjunganHariIni }}</div>
    </div>

    <h3 class="font-semibold mb-2">Kunjungan per Poli (Hari Ini)</h3>
    <table class="w-full border-collapse max-w-md">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Poli</th>
                <th class="p-2">Jumlah Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kunjunganPerPoli as $poli)
                <tr class="border-b">
                    <td class="p-2">{{ $poli->nama_poli }}</td>
                    <td class="p-2">{{ $poli->kunjungan_hari_ini }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
