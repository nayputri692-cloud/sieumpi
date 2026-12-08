<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIEUMPI - Event & Pameran UMKM Pidie</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-extrabold text-emerald-600 tracking-tight">SIEUMPI</h1>
            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ auth()->user()->role == 'admin' ? route('admin.dashboard') : route('umkm.dashboard') }}" class="text-emerald-600 font-semibold hover:underline">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-white border-2 border-emerald-600 text-emerald-600 px-5 py-2 rounded-lg hover:bg-emerald-50 transition font-semibold">Login</a>
                    <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 transition shadow-md">Daftar UMKM</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="bg-gradient-to-br from-emerald-600 to-teal-800 text-white py-20 px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4 tracking-tight">Event & Pameran UMKM Pidie</h1>
        <p class="text-lg md:text-xl text-emerald-100 mb-8 max-w-2xl mx-auto">Temukan produk terbaik, dukung pertumbuhan ekonomi lokal, dan jelajahi berbagai stand UMKM Kabupaten Pidie.</p>
        <div class="flex justify-center gap-4">
            <a href="#stand" class="bg-white text-emerald-700 font-bold px-6 py-3 rounded-full hover:bg-gray-100 transition shadow-lg">Lihat Stand</a>
        </div>
    </header>

        <!-- SECTION EVENT -->
    <section class="max-w-7xl mx-auto px-4 py-12 -mt-8 relative z-10">
        @forelse($events as $event)
            <div class="bg-gradient-to-r from-emerald-900 to-teal-800 rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row items-center mb-6 border border-emerald-700">
                
                <!-- Bagian Tanggal -->
                <div class="bg-emerald-600 text-white p-6 md:p-8 flex flex-col items-center justify-center md:w-1/4 w-full h-full">
                    <span class="text-5xl font-extrabold">{{ \Carbon\Carbon::parse($event->tanggal)->format('d') }}</span>
                    <span class="text-xl font-bold uppercase tracking-widest">{{ \Carbon\Carbon::parse($event->tanggal)->format('M') }}</span>
                    <span class="text-sm font-semibold mt-1 opacity-80">{{ \Carbon\Carbon::parse($event->tanggal)->format('Y') }}</span>
                </div>

                <!-- Bagian Info Event -->
                <div class="p-6 md:p-10 flex-1">
                    <span class="inline-block bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide mb-3">Event Utama</span>
                    <h3 class="text-2xl md:text-3xl font-extrabold text-white mb-3">{{ $event->nama_event }}</h3>
                    <p class="text-emerald-100 text-sm md:text-base mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $event->lokasi }}
                    </p>
                    <p class="text-emerald-50 text-sm md:text-base leading-relaxed line-clamp-2 md:line-clamp-none">{{ $event->deskripsi }}</p>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500 py-4">Belum ada jadwal event terbaru.</div>
        @endforelse
    </section>

    <!-- SECTION STAND UMKM -->
    <section id="stand" class="max-w-7xl mx-auto px-4 py-8 mb-12">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900">Stand UMKM Terbaru</h2>
            <p class="text-gray-500 mt-2">Daftar UMKM yang siap melayani Anda.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($umkms as $umkm)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group">
                    <div class="overflow-hidden h-56">
                        @if($umkm->gambar)
                            <img src="{{ asset('storage/' . $umkm->gambar) }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">Belum ada gambar</div>
                        @endif
                    </div>
                    
                    <div class="p-6">
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full uppercase tracking-wide">{{ $umkm->kategori }}</span>
                        <h3 class="text-xl font-bold mt-3 text-gray-900">{{ $umkm->nama_usaha }}</h3>
                        <p class="text-gray-500 mt-2 text-sm line-clamp-2">{{ $umkm->alamat ?? 'Lokasi belum diatur' }}</p>
                        
                        <a href="{{ route('stand.detail', $umkm->id) }}" class="mt-5 block text-center bg-gray-900 text-white py-2.5 rounded-xl font-semibold hover:bg-gray-800 transition">Kunjungi Stand</a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-2xl shadow-sm">
                    <p class="text-gray-500 text-lg">Belum ada stand UMKM yang didaftarkan.</p>
                </div>
            @endforelse
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-400 py-8 text-center mt-12">
        <p>&copy; {{ date('Y') }} SIEUMPI - Sistem Informasi Event & Pameran UMKM Pidie.</p>
    </footer>

</body>
</html>