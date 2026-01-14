@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.poli.index') }}" class="text-blue-500 hover:underline">← Kembali</a>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">Detail Poli: {{ $poli->nama }}</h2>
    </div>

    <!-- Info Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Poli</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Nama Poli</label>
                    <p class="text-gray-800 font-semibold text-lg">{{ $poli->nama }}</p>
                </div>
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Deskripsi</label>
                    <p class="text-gray-600">{{ $poli->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                </div>
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Tanggal Dibuat</label>
                    <p class="text-gray-600">{{ $poli->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <div class="flex gap-2 mt-6">
                <a href="{{ route('admin.poli.edit', $poli) }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">Edit</a>
                <form action="{{ route('admin.poli.destroy', $poli) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition">Hapus</button>
                </form>
            </div>
        </div>

        <!-- Dokter List -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Dokter ({{ $poli->dokters->count() }})</h3>
            @if ($poli->dokters->count() > 0)
                <div class="space-y-3">
                    @foreach ($poli->dokters as $dokter)
                        <div class="border-l-4 border-blue-500 pl-3 py-2">
                            <p class="font-semibold text-gray-800 text-sm">{{ $dokter->nama }}</p>
                            <p class="text-xs text-gray-600">{{ $dokter->hari_praktek }}</p>
                            <p class="text-xs text-gray-600">{{ $dokter->jam_mulai }} - {{ $dokter->jam_selesai }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm text-center py-4">Tidak ada dokter</p>
            @endif
        </div>
    </div>
</div>
@endsection
