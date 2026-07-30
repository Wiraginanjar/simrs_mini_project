<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SIMRS Sederhana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex flex-col items-center justify-center text-center px-4">
        <h1 class="text-3xl font-bold mb-2">SIMRS Sederhana</h1>
        <p class="text-gray-500 mb-8 max-w-md">
            Sistem Informasi Manajemen Rumah Sakit — kelola pasien, jadwal praktek dokter,
            dan registrasi kunjungan dalam satu tempat.
        </p>

        @auth
            <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-6 py-3 rounded font-medium">
                Masuk ke Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-3 rounded font-medium">
                Login
            </a>
        @endauth

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-12 max-w-2xl w-full">
            <div class="bg-white rounded shadow p-4">
                <div class="font-semibold mb-1">Pendaftaran Pasien</div>
                <p class="text-sm text-gray-500">Kelola data pasien dengan No RM otomatis.</p>
            </div>
            <div class="bg-white rounded shadow p-4">
                <div class="font-semibold mb-1">Jadwal Praktek</div>
                <p class="text-sm text-gray-500">Atur jadwal dokter per poli tanpa bentrok.</p>
            </div>
            <div class="bg-white rounded shadow p-4">
                <div class="font-semibold mb-1">Registrasi Kunjungan</div>
                <p class="text-sm text-gray-500">Nomor antrian & pendaftaran otomatis.</p>
            </div>
        </div>
    </div>
</body>
</html>
