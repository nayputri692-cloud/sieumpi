<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm p-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ route('landing') }}" class="text-2xl font-extrabold text-emerald-600">SIEUMPI</a>
            <a href="{{ url()->previous() }}" class="text-gray-600 hover:text-emerald-600 font-semibold">&larr; Kembali</a>
        </div>
    </nav>

    <!-- KONTEN DETAIL PRODUK -->
    <div class="max-w-4xl mx-auto mt-10 px-4 mb-20">
        <div class="bg-white rounded-3xl shadow-lg overflow-hidden flex flex-col md:flex-row">
            
            <!-- Gambar Produk -->
            <div class="md:w-1/2 bg-gray-100 flex items-center justify-center p-8">
                @if($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-full h-auto max-h-[400px] object-contain rounded-xl shadow-sm">
                @else
                    <div class="w-full h-64 flex items-center justify-center text-gray-400 bg-gray-200 rounded-xl">Tanpa Gambar</div>
                @endif
            </div>

            <!-- Informasi Produk -->
            <div class="md:w-1/2 p-8 md:p-10 flex flex-col justify-center">
                <span class="text-sm font-bold text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full uppercase w-max mb-4">
                    {{ $produk->umkm->nama_usaha ?? 'Stand UMKM' }}
                </span>
                
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $produk->nama_produk }}</h1>
                
                <p class="text-3xl font-bold text-emerald-600 mb-6">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </p>

                <div class="border-t border-b py-4 mb-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Deskripsi Lengkap</h3>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ $produk->deskripsi ?? 'Belum ada deskripsi untuk produk ini.' }}
                    </p>
                </div>

                @if($produk->tanggal_produksi)
                    <div class="bg-gray-50 p-4 rounded-xl border inline-block">
                        <span class="text-sm text-gray-500 block">Sejarah / Tahun Produksi:</span>
                        <span class="text-lg font-bold text-gray-800">{{ $produk->tanggal_produksi }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

</body>
</html>