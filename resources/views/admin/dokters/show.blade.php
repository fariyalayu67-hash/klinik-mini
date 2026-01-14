@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.dokter.index') }}" class="text-blue-500 hover:underline">← Kembali</a>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">Detail Dokter: {{ $dokter->nama }}</h2>
    </div>

    <!-- Info Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Dokter</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Nama Dokter</label>
                    <p class="text-gray-800 font-semibold text-lg">{{ $dokter->nama }}</p>
                </div>
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Poli</label>
                    <p class="text-gray-600">{{ $dokter->poli->nama }}</p>
                </div>
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Hari Praktek</label>
                    <p class="text-gray-600">{{ $dokter->hari_praktek }}</p>
                </div>
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Jam Praktek</label>
                    <p class="text-gray-600">{{ $dokter->jam_mulai }} - {{ $dokter->jam_selesai }}</p>
                </div>
                <div>
                    <label class="text-gray-600 text-sm font-semibold">Tanggal Dibuat</label>
                    <p class="text-gray-600">{{ $dokter->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <div class="flex gap-2 mt-6">
                <a href="{{ route('admin.dokter.edit', $dokter) }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">Edit</a>
                <form action="{{ route('admin.dokter.destroy', $dokter) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition">Hapus</button>
                </form>
            </div>
        </div>

        <!-- Antrian Today -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Antrian Hari Ini ({{ $dokter->antrians()->whereDate('tanggal_kunjungan', today())->count() }})</h3>
            @php
                $antrianHariIni = $dokter->antrians()->whereDate('tanggal_kunjungan', today())->get();
            @endphp
            @if ($antrianHariIni->count() > 0)
                <div class="space-y-3">
                    @foreach ($antrianHariIni as $antrian)
                        <div class="border-l-4 pl-3 py-2
                            @if($antrian->status === 'WAITING') border-yellow-500 bg-yellow-50
                            @elseif($antrian->status === 'CALLED') border-orange-500 bg-orange-50
                            @elseif($antrian->status === 'DONE') border-green-500 bg-green-50
                            @else border-red-500 bg-red-50
                            @endif">
                            <p class="font-semibold text-gray-800 text-sm">No. {{ $antrian->nomor_antrian }}</p>
                            <p class="text-xs text-gray-600">{{ $antrian->user->name }}</p>
                            <span class="inline-block text-xs px-2 py-1 rounded mt-1
                                @if($antrian->status === 'WAITING') bg-yellow-200 text-yellow-800
                                @elseif($antrian->status === 'CALLED') bg-orange-200 text-orange-800
                                @elseif($antrian->status === 'DONE') bg-green-200 text-green-800
                                @else bg-red-200 text-red-800
                                @endif">
                                {{ $antrian->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm text-center py-4">Tidak ada antrian hari ini</p>
            @endif
        </div>
    </div>
</div>
@endsection
