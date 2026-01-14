<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Antrian - Klinik Mini</title>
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

    <div class="max-w-2xl mx-auto px-6 py-8">
        <!-- Back Link -->
        <a href="{{ route('user.dashboard') }}" class="text-blue-500 hover:text-blue-700 font-semibold mb-6 inline-block">
            ← Kembali ke Dashboard
        </a>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Daftar Antrian Baru</h2>
            <p class="text-gray-600 mb-8">Isi formulir di bawah untuk mendaftarkan diri Anda</p>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                    <strong>Terjadi Kesalahan!</strong>
                    <ul class="list-disc list-inside mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('user.antrian.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Dokter Dropdown -->
                <div>
                    <label for="dokter_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Pilih Dokter <span class="text-red-500">*</span>
                    </label>
                    <select name="dokter_id" id="dokter_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:outline-none focus:border-blue-500 @error('dokter_id') border-red-500 @enderror" required>
                        <option value="">-- Pilih Dokter --</option>
                        @forelse ($dokters as $dokter)
                            <option value="{{ $dokter->id }}" @selected(old('dokter_id') == $dokter->id)>
                                {{ $dokter->nama }} ({{ $dokter->poli->nama }})
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada dokter tersedia</option>
                        @endforelse
                    </select>
                    @error('dokter_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Kunjungan -->
                <div>
                    <label for="tanggal_kunjungan" class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Kunjungan <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('tanggal_kunjungan') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:outline-none focus:border-blue-500 @error('tanggal_kunjungan') border-red-500 @enderror" required>
                    <p class="text-gray-500 text-xs mt-1">Tanggal harus hari ini atau di masa depan</p>
                    @error('tanggal_kunjungan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Keluhan -->
                <div>
                    <label for="keluhan" class="block text-sm font-semibold text-gray-700 mb-2">
                        Keluhan <span class="text-red-500">*</span>
                        <span class="text-gray-500 text-xs font-normal">(minimal 10 karakter)</span>
                    </label>
                    <textarea name="keluhan" id="keluhan" rows="5"
                        placeholder="Jelaskan keluhan atau gejala yang Anda alami..."
                        minlength="10" maxlength="500"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:outline-none focus:border-blue-500 @error('keluhan') border-red-500 @enderror"
                        required>{{ old('keluhan') }}</textarea>
                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                        <span>Karakter minimal: 10</span>
                        <span id="char-count">0 / 500 karakter</span>
                    </div>
                    @error('keluhan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-4 pt-6">
                    <button type="submit" class="flex-1 bg-blue-500 text-white font-bold py-3 rounded-lg hover:bg-blue-600 transition">
                        Daftar Antrian
                    </button>
                    <a href="{{ route('user.dashboard') }}" class="flex-1 bg-gray-300 text-gray-800 font-bold py-3 rounded-lg hover:bg-gray-400 transition text-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mt-8 rounded">
            <h4 class="font-bold text-blue-900 mb-4">📌 Catatan Penting:</h4>
            <ul class="text-blue-800 space-y-2 text-sm">
                <li>✓ Keluhan harus ditulis minimal 10 karakter</li>
                <li>✓ Maksimal 20 antrian per dokter per hari</li>
                <li>✓ Anda tidak bisa mendaftar 2x ke dokter yang sama di hari yang sama</li>
                <li>✓ Nomor antrian akan diberikan secara otomatis setelah pendaftaran berhasil</li>
            </ul>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 text-center py-4 mt-12">
        <p>&copy; 2026 Klinik Mini. Semua hak cipta dilindungi.</p>
    </footer>

    <!-- Character Counter Script -->
    <script>
        const keluhanField = document.getElementById('keluhan');
        const charCount = document.getElementById('char-count');

        keluhanField.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length} / 500 karakter`;
        });

        // Set initial count
        charCount.textContent = `${keluhanField.value.length} / 500 karakter`;
    </script>
</body>
</html>
