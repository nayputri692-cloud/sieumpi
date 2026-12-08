<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Stand UMKM - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #F3F4F6; }
    </style>
</head>
<body class="text-gray-800">
    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden md:flex">
            <div class="p-6 flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-bold">S</div>
                <span class="text-xl font-bold tracking-wide text-gray-800">SIEUMPI</span>
            </div>
            
            <nav class="flex-1 px-4 space-y-1 mt-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.stand') }}" class="flex items-center gap-3 px-4 py-3 bg-emerald-50 text-emerald-700 rounded-xl font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Data Stand
                </a>
                <a href="{{ route('admin.event') }}" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Data Event
                </a>
            </nav>

            <div class="p-4 border-t border-gray-100">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl font-medium w-full transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white border-b border-gray-200 px-8 py-5 flex justify-between items-center sticky top-0 z-10">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Manajemen Data Stand UMKM</h1>
                    <p class="text-sm text-gray-500">Kelola semua data stand yang terdaftar di SIEUMPI.</p>
                </div>
            </header>

            <div class="p-8">
                <!-- Notifikasi Sukses -->
                @if(session('success'))
                    <div class="bg-emerald-100 text-emerald-700 p-4 rounded-lg mb-6 border border-emerald-300">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-gray-400 text-xs uppercase tracking-wider">
                                    <th class="pb-3 border-b pl-4">No</th>
                                    <th class="pb-3 border-b">Nama Kecamatan</th>
                                    <th class="pb-3 border-b">Sektor Unggulan</th>
                                    <th class="pb-3 border-b">Status</th>
                                    <th class="pb-3 border-b text-right pr-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @forelse(\App\Models\Umkm::latest()->get() as $index => $umkm)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-4 border-b pl-4">{{ $index + 1 }}</td>
                                        <td class="py-4 border-b font-semibold">{{ $umkm->nama_usaha }}</td>
                                        <td class="py-4 border-b text-sm text-gray-500">{{ $umkm->kategori }}</td>
                                        <td class="py-4 border-b">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $umkm->status == 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-yellow-100 text-yellow-700' }}">
                                                {{ ucfirst($umkm->status) }}
                                            </span>
                                        </td>
                                        <td class="py-4 border-b text-right pr-4">
                                            
                                            <!-- KOTAK AKSI -->
                                            <div class="flex justify-end items-center gap-2">
                                                <!-- Tombol Setujui (Hanya jika Pending) -->
                                                @if($umkm->status == 'pending')
                                                    <form action="{{ route('admin.umkm.approve', $umkm->id) }}" method="POST" class="inline-block">
                                                        @csrf
                                                        <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition">Setujui</button>
                                                    </form>
                                                @endif

                                                <!-- Tombol Edit -->
                                                <a href="{{ route('admin.umkm.edit', $umkm->id) }}" class="bg-emerald-600 text-white px-3 py-1 rounded text-sm hover:bg-emerald-700 transition inline-block">Edit</a>

                                                <!-- Tombol Hapus -->
                                                <form action="{{ route('admin.umkm.destroy', $umkm->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus stand ini beserta produknya?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition">Hapus</button>
                                                </form>
                                            </div>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-gray-500">Belum ada data stand.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>