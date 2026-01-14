<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-green-600 to-green-700 text-white p-4 shadow-lg">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">🏥 Klinik Mini Admin</h1>
                <p class="text-sm text-green-100">Manajemen Antrian & Data Medis</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto p-6">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-gray-600">Kelola data dokter, poli, dan antrian pasien dengan mudah.</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Antrian Hari Ini -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Total Antrian Hari Ini</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalAntrianHariIni }}</p>
                    </div>
                    <div class="text-blue-100 text-4xl">📋</div>
                </div>
            </div>

            <!-- Menunggu -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Menunggu</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $antrianWaiting }}</p>
                    </div>
                    <div class="text-yellow-100 text-4xl">⏳</div>
                </div>
            </div>

            <!-- Dipanggil -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Dipanggil</p>
                        <p class="text-3xl font-bold text-orange-600 mt-2">{{ $antrianCalled }}</p>
                    </div>
                    <div class="text-orange-100 text-4xl">📢</div>
                </div>
            </div>

            <!-- Selesai -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold">Selesai</p>
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ $antrianDone }}</p>
                    </div>
                    <div class="text-green-100 text-4xl">✅</div>
                </div>
            </div>
        </div>

        <!-- Menu Management -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Manajemen Poli -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-4">📋 Manajemen Poli</h3>
                <p class="text-gray-600 mb-4">Atur daftar poli/spesialis yang tersedia di klinik.</p>
                <a href="{{ route('admin.poli.index') }}" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Kelola Poli</a>
            </div>

            <!-- Manajemen Dokter -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-4">👨‍⚕️ Manajemen Dokter</h3>
                <p class="text-gray-600 mb-4">Atur data dokter, jadwal praktek, dan ketersediaan.</p>
                <a href="{{ route('admin.dokter.index') }}" class="inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">Kelola Dokter</a>
            </div>

            <!-- Manajemen Antrian -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-xl font-bold text-gray-800 mb-4">📞 Kelola Antrian</h3>
                <p class="text-gray-600 mb-4">Ubah status antrian dan panggil pasien berikutnya.</p>
                <a href="{{ route('admin.antrian.index') }}" class="inline-block bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 transition">Kelola Antrian</a>
            </div>
        </div>

        <!-- Antrian Terbaru & Dokter Terbanyak -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Antrian Terbaru -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">📝 Antrian Terbaru Hari Ini</h3>
                @if($antrianTerbaru->count() > 0)
                    <div class="space-y-3">
                        @foreach($antrianTerbaru as $antrian)
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <p class="font-semibold text-gray-800">No. {{ $antrian->nomor_antrian }} - {{ $antrian->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $antrian->dokter->nama }} ({{ $antrian->dokter->poli->nama }})</p>
                                <span class="inline-block text-xs px-2 py-1 rounded mt-1
                                    @if($antrian->status === 'WAITING') bg-yellow-100 text-yellow-800
                                    @elseif($antrian->status === 'CALLED') bg-orange-100 text-orange-800
                                    @elseif($antrian->status === 'DONE') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $antrian->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Tidak ada antrian hari ini</p>
                @endif
            </div>

            <!-- Dokter Terbanyak Melayani -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">⭐ Dokter Terbanyak Melayani Hari Ini</h3>
                @if($dokterTerbanyak->count() > 0)
                    <div class="space-y-3">
                        @foreach($dokterTerbanyak as $index => $dokter)
                            <div class="flex items-center justify-between border-b pb-3">
                                <div class="flex items-center gap-3">
                                    <span class="bg-gray-200 rounded-full w-8 h-8 flex items-center justify-center font-bold">{{ $index + 1 }}</span>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $dokter->nama }}</p>
                                        <p class="text-sm text-gray-600">{{ $dokter->poli->nama }}</p>
                                    </div>
                                </div>
                                <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">
                                    {{ $dokter->antrians_count }} pasien
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Tidak ada data dokter</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
