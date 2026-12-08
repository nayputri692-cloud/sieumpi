<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $umkm->nama_usaha }} - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm p-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ route('landing') }}" class="text-2xl font-extrabold text-emerald-600">SIEUMPI</a>
            <a href="{{ route('landing') }}" class="text-gray-600 hover:text-emerald-600 font-semibold">&larr; Kembali ke Beranda</a>
        </div>
    </nav>

    <!-- HERO STAND -->
    <div class="max-w-5xl mx-auto mt-8 px-4">
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden flex flex-col md:flex-row">
            
            <!-- Gambar Stand -->
            <div class="md:w-1/2">
                @if($umkm->gambar)
                    <img src="{{ asset('storage/' . $umkm->gambar) }}" class="w-full h-full object-cover min-h-[300px]">
                @else
                    <div class="w-full h-full min-h-[300px] bg-gray-200 flex items-center justify-center text-gray-500">Tanpa Gambar</div>
                @endif
            </div>

            <!-- Info Stand -->
            <div class="md:w-1/2 p-8 flex flex-col justify-center">
                <span class="text-sm font-bold text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full uppercase w-max mb-4">{{ $umkm->kategori }}</span>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $umkm->nama_usaha }}</h1>
                <p class="text-gray-500 mb-4"><span class="font-semibold text-gray-700">Lokasi:</span> {{ $umkm->alamat }}</p>
                <p class="text-gray-600 leading-relaxed">{{ $umkm->deskripsi }}</p>
            </div>
        </div>
    </div>

    <!-- DAFTAR PRODUK -->
    <div class="max-w-5xl mx-auto mt-12 px-4 mb-20">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 border-b pb-2">Produk yang Dijual</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($produks as $produk)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition overflow-hidden flex flex-col">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">Tanpa Gambar</div>
                    @endif

                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-bold text-gray-800">{{ $produk->nama_produk }}</h3>
                        <p class="text-emerald-600 font-bold text-xl mt-1">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                        
                        @if($produk->deskripsi)
                            <p class="text-gray-600 text-sm mt-2 line-clamp-3">{{ $produk->deskripsi }}</p>
                        @endif

                        <!-- TOMBOL LIHAT DETAIL -->
                        <div class="mt-auto pt-4">
                            <a href="{{ route('produk.detail', $produk->id) }}" class="block text-center bg-emerald-50 text-emerald-700 font-semibold py-2 rounded-lg hover:bg-emerald-100 transition">
                                Lihat Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center p-8 bg-white rounded-2xl text-gray-500">
                    Belum ada produk yang ditambahkan ke stand ini.
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>