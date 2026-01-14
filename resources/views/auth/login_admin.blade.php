<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Klinik Mini</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-100 min-h-screen">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="text-4xl mb-2">🏥</div>
                <h1 class="text-3xl font-bold text-gray-800">Klinik Mini</h1>
                <p class="text-green-600 font-semibold">Sistem Antrian Pasien</p>
            </div>

            <!-- Title -->
            <h2 class="text-2xl font-bold text-center mb-2 text-green-600">🔐 Login Admin</h2>
            <p class="text-center text-gray-600 text-sm mb-6">Area Administrator</p>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">❌ {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('auth.login-admin.post') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                        placeholder="admin@email.com">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg font-bold transition duration-200">
                    🔓 Login Admin
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-grow border-t border-gray-300"></div>
                <span class="px-3 text-gray-500 text-sm">atau</span>
                <div class="flex-grow border-t border-gray-300"></div>
            </div>

            <!-- Quick Links -->
            <div class="space-y-3">
                <!-- User Login -->
                <a href="{{ route('auth.login-user') }}" class="block w-full text-center bg-gradient-to-r from-blue-100 to-blue-50 text-blue-600 py-2 rounded-lg font-semibold hover:from-blue-200 hover:to-blue-100 transition">
                    👤 Login Pasien
                </a>

                <!-- Admin Register -->
                <a href="{{ route('auth.register-admin') }}" class="block w-full text-center bg-gradient-to-r from-green-100 to-green-50 text-green-600 py-2 rounded-lg font-semibold hover:from-green-200 hover:to-green-100 transition">
                    📝 Daftar Admin Baru
                </a>

                <!-- Forgot Password -->
                <a href="{{ route('password.request.admin') }}" class="block w-full text-center bg-gradient-to-r from-amber-100 to-amber-50 text-amber-600 py-2 rounded-lg font-semibold hover:from-amber-200 hover:to-amber-100 transition">
                    🔑 Lupa Password?
                </a>
            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center text-gray-500 text-xs">
                <p>© 2026 Klinik Mini • Sistem Antrian Pasien</p>
                <p class="mt-2 text-red-600 font-semibold">⚠️ Hanya untuk Administrator</p>
            </div>
        </div>
    </div>
</body>
</html>
