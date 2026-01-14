<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Klinik Mini</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="flex justify-between items-center max-w-7xl mx-auto px-6 py-4">
            <div>
                <h1 class="text-2xl font-bold">🏥 Klinik Mini</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600 transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Messages -->
        @if ($message = Session::get('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                <strong>Sukses!</strong> {{ $message }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                <strong>Error!</strong>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-4xl font-bold text-gray-800 mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p class="text-gray-600">Kelola antrian kunjungan Anda dengan mudah</p>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Card 1: Daftar Antrian -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="bg-blue-500 text-white rounded-full w-12 h-12 flex items-center justify-center text-xl">
                        ➕
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 ml-4">Daftar Antrian Baru</h3>
                </div>
                <p class="text-gray-600 mb-4">Daftarkan diri Anda untuk mendapatkan nomor antrian kunjungan</p>
                <a href="{{ route('user.antrian.create') }}" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition inline-block">
                    Daftar Sekarang
                </a>
            </div>

            <!-- Card 2: Riwayat Antrian -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <div class="flex items-center mb-4">
                    <div class="bg-green-500 text-white rounded-full w-12 h-12 flex items-center justify-center text-xl">
                        📋
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 ml-4">Riwayat Antrian</h3>
                </div>
                <p class="text-gray-600 mb-4">Lihat semua riwayat pendaftaran dan status antrian Anda</p>
                <button onclick="document.getElementById('riwayat').scrollIntoView({behavior: 'smooth'})" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
                    Lihat Riwayat
                </button>
            </div>
        </div>

        <!-- Riwayat Antrian Section -->
        <div id="riwayat" class="bg-white rounded-lg shadow-md p-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Riwayat Pendaftaran Antrian</h3>

            @if ($antrians && $antrians->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-200 border-b-2 border-gray-300">
                                <th class="px-4 py-3 text-left font-bold text-gray-800">No. Antrian</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-800">Dokter</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-800">Poli</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-800">Tanggal</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-800">Keluhan</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-800">Status</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-800">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($antrians as $antrian)
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                    <td class="px-4 py-3">
                                        <span class="font-bold text-blue-600 text-lg">#{{ $antrian->nomor_antrian }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="font-semibold text-gray-800">{{ $antrian->dokter->nama }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-gray-700">{{ $antrian->dokter->poli->nama }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-gray-700">{{ \Carbon\Carbon::parse($antrian->tanggal_kunjungan)->format('d M Y') }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-gray-700">{{ \Illuminate\Support\Str::limit($antrian->keluhan, 40) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($antrian->status === 'WAITING')
                                            <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">🟨 WAITING</span>
                                        @elseif ($antrian->status === 'CALLED')
                                            <span class="bg-orange-200 text-orange-800 px-3 py-1 rounded-full text-sm font-semibold">🟧 CALLED</span>
                                        @elseif ($antrian->status === 'DONE')
                                            <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">🟩 DONE</span>
                                        @elseif ($antrian->status === 'CANCELED')
                                            <span class="bg-red-200 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">🟥 CANCELED</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if ($antrian->status === 'WAITING')
                                            <form action="{{ route('user.antrian.cancel', $antrian->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan antrian ini?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-sm font-semibold">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-600 text-lg mb-4">Belum ada riwayat antrian</p>
                    <a href="{{ route('user.antrian.create') }}" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition inline-block">
                        Daftar Sekarang
                    </a>
                </div>
            @endif
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mt-8 rounded">
            <h4 class="font-bold text-blue-900 mb-4">📌 Informasi Penting:</h4>
            <ul class="text-blue-800 space-y-2 text-sm">
                <li>✓ Keluhan minimal 10 karakter harus diisi dengan lengkap</li>
                <li>✓ Maksimal 20 antrian per dokter per hari</li>
                <li>✓ Tidak boleh mendaftar 2x ke dokter yang sama di tanggal yang sama</li>
                <li>✓ Anda hanya bisa membatalkan antrian yang masih berstatus WAITING</li>
            </ul>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 text-center py-4 mt-12">
        <p>&copy; 2026 Klinik Mini. Semua hak cipta dilindungi.</p>
    </footer>
</body>
</html>
