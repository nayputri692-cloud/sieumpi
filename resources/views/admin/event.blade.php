<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Event - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #F3F4F6; }
    </style>
</head>
<body class="text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden md:flex">
            <div class="p-6 flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-bold">S</div>
                <span class="text-xl font-bold text-gray-800">SIEUMPI</span>
            </div>
            <nav class="flex-1 px-4 space-y-1 mt-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl font-medium">Dashboard</a>
                <a href="{{ route('admin.stand') }}" class="flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl font-medium">Data Stand</a>
                <a href="{{ route('admin.event') }}" class="flex items-center gap-3 px-4 py-3 bg-emerald-50 text-emerald-700 rounded-xl font-semibold">Data Event</a>
            </nav>
            <div class="p-4 border-t border-gray-100">
                <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="w-full text-left text-red-500 font-medium px-4 py-2 hover:bg-red-50 rounded-xl">Logout</button></form>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white border-b border-gray-200 px-8 py-5 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Event & Pameran</h1>
                <button onclick="document.getElementById('formEvent').classList.toggle('hidden')" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-emerald-700">+ Tambah Event</button>
            </header>

            <div class="p-8">
                @if(session('success'))
                    <div class="bg-emerald-100 text-emerald-700 p-4 rounded-lg mb-6">{{ session('success') }}</div>
                @endif

                <div id="formEvent" class="hidden bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
                    <h2 class="text-lg font-bold mb-4">Tambah Event Baru</h2>
                    <form action="{{ route('admin.event.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="text" name="nama_event" placeholder="Nama Event" required class="w-full border p-2 rounded-lg">
                        <input type="date" name="tanggal" required class="w-full border p-2 rounded-lg">
                        <input type="text" name="lokasi" placeholder="Lokasi Event" required class="w-full border p-2 rounded-lg">
                        <textarea name="deskripsi" placeholder="Deskripsi (Opsional)" class="w-full border p-2 rounded-lg"></textarea>
                        <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Simpan Event</button>
                    </form>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 text-xs uppercase tracking-wider">
                                <th class="pb-3 border-b">Nama Event</th>
                                <th class="pb-3 border-b">Tanggal</th>
                                <th class="pb-3 border-b">Lokasi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @forelse($events as $event)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 border-b font-semibold">{{ $event->nama_event }}</td>
                                    <td class="py-4 border-b">{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</td>
                                    <td class="py-4 border-b">{{ $event->lokasi }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-8 text-gray-500">Belum ada event yang ditambahkan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>