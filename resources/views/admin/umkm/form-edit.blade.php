<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Stand UMKM - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-md">
        <h1 class="text-2xl font-bold mb-6">Edit Data Stand UMKM</h1>
        
        <form action="{{ route('admin.umkm.update', $umkm->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Kecamatan / Usaha</label>
                <input type="text" name="nama_usaha" value="{{ $umkm->nama_usaha }}" required class="w-full px-4 py-2 border rounded-lg">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Sektor Unggulan</label>
                <input type="text" name="kategori" value="{{ $umkm->kategori }}" required class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Alamat Stand</label>
                <input type="text" name="alamat" value="{{ $umkm->alamat }}" required class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg">
                    <option value="pending" {{ $umkm->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $umkm->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $umkm->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Ganti Gambar Stand</label>
                @if($umkm->gambar)
                    <img src="{{ asset('storage/' . $umkm->gambar) }}" class="w-32 h-32 object-cover rounded-lg mb-2">
                @endif
                <input type="file" name="gambar" class="w-full px-4 py-2 border rounded-lg bg-gray-50">
            </div>
            
            <div class="flex justify-between">
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>
