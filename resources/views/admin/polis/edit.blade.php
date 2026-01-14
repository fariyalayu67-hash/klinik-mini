@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.poli.index') }}" class="text-blue-500 hover:underline">← Kembali</a>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">Edit Poli</h2>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.poli.update', $poli) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Poli -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Nama Poli <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $poli->nama) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror">
                @error('nama') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $poli->deskripsi) }}</textarea>
                @error('deskripsi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">Update</button>
                <a href="{{ route('admin.poli.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
