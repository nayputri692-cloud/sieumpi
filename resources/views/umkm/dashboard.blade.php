<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard UMKM - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800 p-8">
    <div class="max-w-4xl mx-auto">
        
        <!-- HEADER -->
        <div class="bg-white p-6 rounded-2xl shadow-md flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">Dashboard Stand</h1>
                <p class="text-gray-500">Selamat datang, {{ Auth::user()->name }}!</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Logout</button>
            </form>
        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="bg-emerald-100 text-emerald-700 p-4 rounded-lg mb-6 border border-emerald-300">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 border border-red-300">{{ session('error') }}</div>
        @endif

        @if($umkm)
            <!-- PROFIL STAND -->
            <div class="bg-white p-8 rounded-2xl shadow-md mb-8">
                <div class="flex flex-col md:flex-row gap-8 items-center">
                    @if($umkm->gambar)
                        <img src="{{ asset('storage/' . $umkm->gambar) }}" class="w-64 h-48 object-cover rounded-xl shadow-sm">
                    @else
                        <div class="w-64 h-48 bg-gray-200 flex items-center justify-center rounded-xl text-gray-500">Tanpa Gambar</div>
                    @endif
                    <div class="flex-1">
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full uppercase">{{ $umkm->kategori }}</span>
                        <h2 class="text-2xl font-bold mt-2">{{ $umkm->nama_usaha }}</h2>
                        <p class="text-gray-500 mt-2">{{ $umkm->alamat }}</p>
                        <p class="text-gray-600 mt-4 text-sm">{{ $umkm->deskripsi }}</p>
                        <div class="mt-4">
                            <span class="font-semibold">Status: </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $umkm->status == 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($umkm->status) }}
                            </span>
                        </div>
                        <a href="{{ route('umkm.profil') }}" class="mt-6 inline-block bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Edit Profil Stand</a>
                    </div>
                </div>
            </div>

            <!-- DAFTAR PRODUK -->
            <div class="bg-white p-6 rounded-2xl shadow-md">
                <h2 class="text-xl font-bold mb-4">Produk di Stand Kamu</h2>
                
                <!-- FORM TAMBAH PRODUK -->
                <form action="{{ route('umkm.produk.store') }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 p-4 rounded-lg border mb-8 space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" name="nama_produk" placeholder="Nama Produk" required class="border p-2 rounded w-full">
                        <input type="number" name="harga" placeholder="Harga (Angka saja)" required class="border p-2 rounded w-full">
                    </div>
                    <textarea name="deskripsi" placeholder="Deskripsi Produk" rows="2" class="border p-2 rounded w-full"></textarea>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" name="tanggal_produksi" placeholder="Sejarah (Cth: Sejak 1980)" class="border p-2 rounded w-full text-gray-600">
                        <input type="file" name="gambar" class="border p-2 rounded w-full bg-white">
                    </div>
                    <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700 w-full md:w-auto">Tambah Produk</button>
                </form>

                <!-- LIST PRODUK -->
                <div class="space-y-3">
                    @forelse($umkm->produks as $produk)
                        <div class="bg-white border p-4 rounded-lg shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-4 flex-1">
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-16 h-16 object-cover rounded">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">No Img</div>
                                @endif
                                <div>
                                    <h3 class="font-bold text-gray-800">{{ $produk->nama_produk }}</h3>
                                    <p class="text-emerald-600 font-semibold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                                    @if($produk->tanggal_produksi) <p class="text-xs text-gray-500 mt-1">Sejarah: {{ $produk->tanggal_produksi }}</p> @endif
                                </div>
                            </div>
                            
                            <!-- TOMBOL AKSI -->
                            <div class="flex gap-2 w-full md:w-auto">
                                <a href="{{ route('umkm.produk.edit', $produk->id) }}" class="bg-emerald-600 text-white px-4 py-2 rounded text-sm hover:bg-emerald-700 text-center flex-1 md:flex-none">Edit</a>
                                <form action="{{ route('umkm.produk.destroy', $produk->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="flex-1 md:flex-none">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600 w-full">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-500 italic text-center p-4">Belum ada produk yang ditambahkan.</div>
                    @endforelse
                </div>
            </div>
        @else
            <div class="bg-white p-8 rounded-2xl shadow-md text-center">
                <h2 class="text-xl font-bold mb-2">Profil Stand Kamu Belum Lengkap</h2>
                <p class="text-gray-500 mb-4">Silakan lengkapi data kecamatan, sektor unggulan, dan gambar stand kamu.</p>
                <a href="{{ route('umkm.profil') }}" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Lengkapi Profil Stand</a>
            </div>
        @endif

    </div>
</body>
</html>