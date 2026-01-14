@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">📞 Kelola Antrian</h2>
        <p class="text-gray-600 mt-1">Kelola status dan panggil pasien berikutnya</p>
    </div>

    <!-- Messages -->
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('admin.antrian.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Tanggal -->
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-2">Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Dokter -->
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-2">Dokter</label>
                <select name="dokter_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Dokter</option>
                    @foreach ($dokters as $dokter)
                        <option value="{{ $dokter->id }}" {{ request('dokter_id') == $dokter->id ? 'selected' : '' }}>
                            {{ $dokter->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition w-full">Filter</button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if ($antrians->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No. Antrian</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Pasien</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Dokter</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Keluhan</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($antrians as $antrian)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-bold text-blue-600">{{ $antrian->nomor_antrian }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $antrian->user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $antrian->dokter->nama }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($antrian->keluhan, 30) }}</td>
                            <td class="px-6 py-4 text-sm">
                                <form action="{{ route('admin.antrian.update-status', $antrian) }}" method="POST" class="flex gap-2 items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="px-3 py-1 rounded text-sm border focus:outline-none focus:ring-2 focus:ring-blue-500
                                        @if($antrian->status === 'WAITING') bg-yellow-100 text-yellow-800
                                        @elseif($antrian->status === 'CALLED') bg-orange-100 text-orange-800
                                        @elseif($antrian->status === 'DONE') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif" onchange="this.form.submit()">
                                        @foreach ($statuses as $key => $label)
                                            <option value="{{ $key }}" {{ $antrian->status === $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                @if ($antrian->status === 'WAITING')
                                    <form action="{{ route('admin.antrian.call-next', $antrian) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-purple-500 text-white px-3 py-1 rounded hover:bg-purple-600 transition text-xs font-semibold">
                                            📢 Panggil
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t">
                {{ $antrians->links() }}
            </div>
        @else
            <div class="px-6 py-8 text-center text-gray-500">
                <p class="text-lg">Tidak ada data antrian</p>
            </div>
        @endif
    </div>
</div>
@endsection
