<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Admin - Klinik Mini</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="flex items-center justify-center min-h-screen px-4 py-8">
        <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-8 border-t-4 border-red-500">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="text-4xl mb-2">🏥</div>
                <h1 class="text-3xl font-bold text-gray-800">Klinik Mini</h1>
                <p class="text-red-500 font-semibold">Dashboard Admin</p>
            </div>

            <!-- Title -->
            <h2 class="text-2xl font-bold text-center mb-2 text-gray-800">🔐 Reset Password Admin</h2>
            <p class="text-center text-gray-600 text-sm mb-6">Buat password baru untuk login sebagai admin</p>

            <!-- Success Message -->
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
                    <p class="text-sm font-semibold">✓ {{ session('status') }}</p>
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">❌ {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Reset Form -->
            <form action="{{ route('password.update.admin') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">📧 Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                        placeholder="admin@example.com">
                    @error('email')
                        <span class="text-red-500 text-sm block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">🔑 Password Baru</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition @error('password') border-red-500 @enderror"
                        placeholder="Minimal 8 karakter" minlength="8">
                    <p class="text-gray-500 text-xs mt-1">💡 Gunakan kombinasi huruf besar, kecil, dan angka untuk keamanan maksimal</p>
                    @error('password')
                        <span class="text-red-500 text-sm block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password Field -->
                <div>
                    <label for="password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">✓ Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                        placeholder="Ulangi password baru Anda">
                    @error('password_confirmation')
                        <span class="text-red-500 text-sm block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg transition duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    ✓ Reset Password
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-1 border-t border-gray-300"></div>
                <span class="px-3 text-gray-500 text-sm">atau</span>
                <div class="flex-1 border-t border-gray-300"></div>
            </div>

            <!-- Navigation Links -->
            <div class="space-y-2 text-center text-sm">
                <p>
                    <a href="{{ route('auth.login-admin') }}" class="text-red-500 hover:text-red-700 font-semibold transition">⚙️ Kembali ke Login Admin</a>
                </p>
                <p>
                    <a href="{{ route('auth.login-user') }}" class="text-blue-500 hover:text-blue-700 font-semibold transition">👤 Login sebagai User</a>
                </p>
            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center text-gray-500 text-xs">
                <p>© 2026 Klinik Mini • Sistem Antrian Pasien</p>
            </div>
        </div>
    </div>
</body>
</html>
