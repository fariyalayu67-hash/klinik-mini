@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">👨‍⚕️ Manajemen Dokter</h2>
            <p class="text-gray-600 mt-1">Kelola data dokter dan jadwal prakteknya</p>
        </div>
        <a href="{{ route('admin.dokter.create') }}" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">+ Tambah Dokter</a>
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

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if ($dokters->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No.</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Dokter</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Poli</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Hari Praktek</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jam Praktek</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dokters as $index => $dokter)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ ($dokters->currentPage() - 1) * $dokters->perPage() + $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $dokter->nama }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded">{{ $dokter->poli->nama }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $dokter->hari_praktek }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $dokter->jam_mulai }} - {{ $dokter->jam_selesai }}</td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('admin.dokter.show', $dokter) }}" class="text-blue-500 hover:underline">Lihat</a>
                                <a href="{{ route('admin.dokter.edit', $dokter) }}" class="text-yellow-500 hover:underline">Edit</a>
                                <form action="{{ route('admin.dokter.destroy', $dokter) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t">
                {{ $dokters->links() }}
            </div>
        @else
            <div class="px-6 py-8 text-center text-gray-500">
                <p class="text-lg">Belum ada data dokter</p>
                <a href="{{ route('admin.dokter.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">Tambah Dokter Sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
