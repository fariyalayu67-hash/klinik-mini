<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Klinik Mini')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-green-600 to-green-700 text-white p-4 shadow-lg">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">🏥 Klinik Mini</h1>
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-green-100 transition">Dashboard</a>
                <a href="{{ route('admin.poli.index') }}" class="hover:text-green-100 transition">Poli</a>
                <a href="{{ route('admin.dokter.index') }}" class="hover:text-green-100 transition">Dokter</a>
                <a href="{{ route('admin.antrian.index') }}" class="hover:text-green-100 transition">Antrian</a>
                <div class="flex items-center gap-3 border-l border-green-500 pl-6">
                    <span class="text-sm">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm transition">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 text-center py-4 mt-12">
        <p>&copy; 2026 Klinik Mini. All rights reserved.</p>
    </footer>
</body>
</html>
