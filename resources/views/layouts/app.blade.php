<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI Pengumpulan Tugas Ujian - Poliban</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">

    @auth
    <nav class="bg-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="font-bold text-gray-800">SI Poliban</a>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:text-green-600">Dashboard Admin</a>
                    <a href="{{ route('admin.kelas-mata-kuliah.index') }}" class="text-sm text-gray-600 hover:text-green-600">Kelas Mata Kuliah</a>
                    <a href="{{ route('admin.mahasiswa.index') }}" class="text-sm text-gray-600 hover:text-green-600">Mahasiswa</a>
                @endif

                @if (auth()->user()->role === 'dosen')
                    <a href="{{ route('dosen.index') }}" class="text-sm text-gray-600 hover:text-green-600">Kelas Saya</a>
                @endif

                @if (auth()->user()->role === 'mahasiswa')
                    <a href="{{ route('tugas.index') }}" class="text-sm text-gray-600 hover:text-green-600">Mata Kuliah & Tugas</a>
                @endif
            </div>

            <div class="flex items-center gap-4 text-sm">
                <span class="text-gray-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <main class="max-w-5xl mx-auto px-4">
        @if (session('success'))
            <div class="mt-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mt-4 p-3 bg-blue-50 border border-blue-200 text-blue-700 rounded text-sm">
                {{ session('info') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>