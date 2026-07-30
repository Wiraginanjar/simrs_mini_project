<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SIMRS Sederhana</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow p-4 mb-6">
        <div class="max-w-6xl mx-auto flex items-center justify-between text-sm">
            <div class="flex gap-6">
                <a href="{{ route('dashboard') }}" class="font-semibold">SIMRS</a>
                <a href="{{ route('pasien.index') }}">Pasien</a>
                <a href="{{ route('poli.index') }}">Poli</a>
                <a href="{{ route('dokter.index') }}">Dokter</a>
                <a href="{{ route('jadwal.index') }}">Jadwal Praktek</a>
                <a href="{{ route('registrasi.create') }}">Registrasi</a>
                <a href="{{ route('registrasi.index') }}">Riwayat Registrasi</a>
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('user.index') }}">Kelola User</a>
                @endif
            </div>
            <div class="flex items-center gap-3">
                <span class="text-gray-500">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
