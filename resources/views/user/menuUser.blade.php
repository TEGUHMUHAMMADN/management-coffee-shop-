<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>

    {{-- Kategori dari database (jangan ubah huruf & tanda) --}}
    @php
        $categories = [
            'coffee' => 'Coffee',
            'non-coffee' => 'Non Coffee',
            'food' => 'Food',
        ];
    @endphp

    <div class="p-4 sm:p-6 bg-[#EFE3D4] min-h-screen"> 
        <div class="max-w-7xl mx-auto">
            
            {{-- Banner --}}
            <div class="bg-[#C9A47A] text-slate-900 p-6 sm:p-10 rounded-xl shadow-2xl mb-10 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-black opacity-10 rounded-xl"></div>

                <h1 class="text-3xl sm:text-4xl font-extrabold mb-2">Menu Kopi Premium Kami</h1>
                <p class="text-slate-800 text-base sm:text-lg">Temukan rasa kopi terbaik.</p>

                <div class="mt-4 flex flex-col sm:flex-row justify-center space-y-3 sm:space-y-0 sm:space-x-4 relative z-10">
                    <a href="{{ route('user.cartUser') }}" class="bg-slate-800 hover:bg-slate-700 text-white font-bold px-6 py-2 rounded-full shadow-lg">
                        Pesan Sekarang
                    </a>
                    <a href="#produk" class="border border-slate-900 text-slate-900 font-semibold px-6 py-2 rounded-full hover:bg-slate-900/10">
                        Lihat Semua Kopi
                    </a>
                </div>
            </div>

            {{-- FILTER --}}
            <div class="bg-white p-4 rounded-lg shadow-md mb-8">
                <form method="GET" action="{{ route('user.menuUser') }}" class="flex flex-col md:flex-row w-full items-center gap-3">

                    <input type="text" name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari kopi..." 
                        class="w-full md:flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm">

                    {{-- CATEGORY --}}
                    <select name="category" 
                        class="w-full md:w-52 border border-gray-300 px-3 py-2 rounded-lg text-sm shadow-sm">
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $dbValue => $label)
                            <option value="{{ $dbValue }}" 
                                {{ request('category') == $dbValue ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    {{-- SORTING --}}
                    <select name="sort" class="w-full md:w-52 border border-gray-300 px-3 py-2 rounded-lg text-sm shadow-sm">
                        <option value="">Urutkan</option>
                        <option value="price_asc"  {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="name_asc"   {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A - Z</option>
                        <option value="name_desc"  {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z - A</option>
                    </select>

                    <button class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-2 rounded-lg shadow text-sm">
                        Cari
                    </button>
                </form>
            </div>


            {{-- PRODUK --}}
            @if($products->isEmpty())
                <div class="text-center py-10 bg-white rounded-lg shadow">
                    <p class="text-gray-700 text-xl">Belum ada produk ditemukan.</p>
                </div>
            @else

            <div id="produk" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
                @foreach ($products as $product)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col hover:shadow-2xl hover:-translate-y-1 transition">

                        <div class="h-48 relative">
                            <img src="{{ asset('storage/' . ($product->image_path ?? 'images/placeholder-coffee.png')) }}"
                                 class="w-full h-full object-cover">

                            @if($product->price > 40000)
                                <span class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                                    PREMIUM
                                </span>
                            @else
                                <span class="absolute top-3 right-3 bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                                    BARU
                                </span>
                            @endif
                        </div>

                        <div class="p-5 flex flex-col flex-grow">
                            <h3 class="text-xl font-bold text-gray-900">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mb-4">{{ $product->category }}</p>

                            <div class="mt-auto pt-3 border-t">
                                <p class="text-2xl font-extrabold text-slate-800">Rp {{ number_format($product->price,0,',','.') }}</p>

                                @if($product->stock > 0)
                                    <form action="{{ route('user.cartUser') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">

                                        <button type="submit" 
                                            class="w-full bg-slate-800 hover:bg-slate-700 text-white font-bold py-3 rounded-lg text-sm flex items-center justify-center gap-2 mt-4">
                                            <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full bg-gray-300 text-gray-600 font-bold py-3 rounded-lg mt-4">
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $products->links() }}
            </div>

            @endif

        </div>
    </div>
</x-app-layout>