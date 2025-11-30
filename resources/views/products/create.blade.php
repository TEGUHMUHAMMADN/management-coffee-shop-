@extends('layouts.admin')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-2xl">

        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b-2 border-green-500 pb-2">
            <i class="fas fa-plus-circle mr-2 text-green-500"></i> Tambah Produk Baru
        </h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- 1. Nama Produk --}}
            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="name" id="name" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500"
                    placeholder="Contoh: Espresso House Blend">
                @error('name')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 2. Harga --}}
            <div class="mb-5">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="price" required min="0"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                    placeholder="Contoh: 35000">
                @error('price')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 3. Stok --}}
            <div class="mb-5">
                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                <input type="number" name="stock" id="stock" required min="0"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                    placeholder="Contoh: 100">
                @error('stock')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 4. Category --}}
            <div class="mb-5">
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori Produk</label>

                <select name="category" id="category"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Coffee">Coffee</option>
                    <option value="Non Coffee">Non Coffee</option>
                    <option value="Food">Food</option>
                    <option value="Cake">Cake</option>
                </select>

                @error('category')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 5. Gambar --}}
            <div class="mb-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-camera mr-1"></i> Gambar Produk (Maks. 2MB)
                </label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50">
                @error('image')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between items-center pt-4 border-t">
                <a href="{{ route('admin.products.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>

                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2 rounded-lg">
                    <i class="fas fa-save mr-2"></i> Simpan Produk
                </button>
            </div>
        </form>

    </div>
@endsection
