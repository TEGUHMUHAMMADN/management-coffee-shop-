@extends('layouts.admin')

@section('header')
    <h2 class="text-xl font-bold text-gray-800">Edit Produk</h2>
@endsection

@section('content')
    <div class="p-6 min-h-screen bg-white flex justify-center items-start">
        <div class="w-full max-w-md bg-white rounded-xl shadow-md shadow-gray-300 p-6">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2 font-medium">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                        class="w-full rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-green-500"
                        required>
                </div>

                {{-- Kategori --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2 font-medium">Kategori</label>
                    <select name="category"
                        class="w-full rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-green-500"
                        required>
                        <option value="coffee" {{ $product->category == 'coffee' ? 'selected' : '' }}>Coffee</option>
                        <option value="non-coffee" {{ $product->category == 'non-coffee' ? 'selected' : '' }}>Non Coffee</option>
                        <option value="food" {{ $product->category == 'food' ? 'selected' : '' }}>Food / Cake</option>
                    </select>
                </div>

                {{-- Harga --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2 font-medium">Harga</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}"
                        class="w-full rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-green-500"
                        required>
                </div>

                {{-- Stok --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2 font-medium">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                        class="w-full rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-green-500"
                        required>
                </div>

                {{-- Foto --}}
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2 font-medium">Foto Produk</label>

                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}"
                             class="w-28 h-28 object-cover rounded mb-3 border">
                    @endif

                    <input type="file" name="image"
                        class="w-full file:bg-green-600 file:text-white file:px-3 file:py-1 file:rounded-lg border p-2">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti foto.</p>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-between">
                    <a href="{{ route('admin.products.index') }}"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">
                        ← Kembali
                    </a>

                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
