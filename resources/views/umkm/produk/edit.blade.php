<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold mb-6">Edit Produk</h1>
        <form action="{{ route('umkm.produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Harga</label>
                <input type="number" name="harga" value="{{ $produk->harga }}" class="w-full border p-2 rounded" required>
            </div>
            <div class="flex justify-between">
                <a href="{{ route('umkm.dashboard') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>