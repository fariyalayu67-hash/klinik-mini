@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.dokter.index') }}" class="text-blue-500 hover:underline">← Kembali</a>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">Edit Dokter</h2>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.dokter.update', $dokter) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Dokter -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Nama Dokter <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $dokter->nama) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror">
                @error('nama') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Poli -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Poli <span class="text-red-500">*</span></label>
                <select name="poli_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('poli_id') border-red-500 @enderror">
                    <option value="">Pilih Poli</option>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" {{ old('poli_id', $dokter->poli_id) == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
                    @endforeach
                </select>
                @error('poli_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Hari Praktek -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Hari Praktek <span class="text-red-500">*</span></label>
                <select name="hari_praktek" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('hari_praktek') border-red-500 @enderror">
                    <option value="">Pilih Hari</option>
                    @foreach ($hariPraktek as $hari)
                        <option value="{{ $hari }}" {{ old('hari_praktek', $dokter->hari_praktek) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
                @error('hari_praktek') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Jam Mulai & Jam Selesai -->
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Jam Mulai <span class="text-red-500">*</span></label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $dokter->jam_mulai) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jam_mulai') border-red-500 @enderror">
                    @error('jam_mulai') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Jam Selesai <span class="text-red-500">*</span></label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai', $dokter->jam_selesai) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jam_selesai') border-red-500 @enderror">
                    @error('jam_selesai') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">Update</button>
                <a href="{{ route('admin.dokter.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection


