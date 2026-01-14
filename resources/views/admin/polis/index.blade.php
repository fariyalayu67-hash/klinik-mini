@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">📋 Manajemen Poli</h2>
            <p class="text-gray-600 mt-1">Kelola daftar poli/spesialis di klinik</p>
        </div>
        <a href="{{ route('admin.poli.create') }}" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">+ Tambah Poli</a>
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
        @if ($polis->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No.</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Poli</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jumlah Dokter</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($polis as $index => $poli)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ ($polis->currentPage() - 1) * $polis->perPage() + $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $poli->nama }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($poli->deskripsi, 50) }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">{{ $poli->dokters_count ?? 0 }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('admin.poli.show', $poli) }}" class="text-blue-500 hover:underline">Lihat</a>
                                <a href="{{ route('admin.poli.edit', $poli) }}" class="text-yellow-500 hover:underline">Edit</a>
                                <form action="{{ route('admin.poli.destroy', $poli) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                {{ $polis->links() }}
            </div>
        @else
            <div class="px-6 py-8 text-center text-gray-500">
                <p class="text-lg">Belum ada data poli</p>
                <a href="{{ route('admin.poli.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">Tambah Poli Sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
