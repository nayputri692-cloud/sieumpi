<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lengkapi Profil Stand - SIEUMPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-md">
        <h1 class="text-2xl font-bold mb-6">Lengkapi Profil Stand Kecamatan</h1>

        <!-- KOTAK PESAN ERROR (BARU) -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <strong class="font-bold">Gagal Menyimpan!</strong>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('umkm.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Kecamatan</label>
                <input type="text" name="nama_usaha" value="{{ $umkm->nama_usaha ?? '' }}" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Sektor Unggulan (Bisa pilih lebih dari 1)</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="kategori[]" value="Kuliner" class="form-checkbox text-blue-600 rounded" {{ isset($umkm) && Str::contains($umkm->kategori, 'Kuliner') ? 'checked' : '' }}>
                        <span class="ml-2">Kuliner</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="kategori[]" value="Fashion" class="form-checkbox text-blue-600 rounded" {{ isset($umkm) && Str::contains($umkm->kategori, 'Fashion') ? 'checked' : '' }}>
                        <span class="ml-2">Fashion</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="kategori[]" value="Kriya" class="form-checkbox text-blue-600 rounded" {{ isset($umkm) && Str::contains($umkm->kategori, 'Kriya') ? 'checked' : '' }}>
                        <span class="ml-2">Kriya</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="kategori[]" value="Pertanian" class="form-checkbox text-blue-600 rounded" {{ isset($umkm) && Str::contains($umkm->kategori, 'Pertanian') ? 'checked' : '' }}>
                        <span class="ml-2">Pertanian</span>
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Alamat Stand / Lokasi</label>
                <input type="text" name="alamat" value="{{ $umkm->alamat ?? '' }}" placeholder="Contoh: Zona B - Pidie Convention Center" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ $umkm->deskripsi ?? '' }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Gambar Stand (1 Gambar Utama)</label>
                @if(isset($umkm) && $umkm->gambar)
                    <img src="{{ asset('storage/' . $umkm->gambar) }}" class="w-32 h-32 object-cover rounded-lg mb-2">
                @endif
                <input type="file" name="gambar" class="w-full px-4 py-2 border rounded-lg bg-gray-50">
                <p class="text-sm text-gray-500 mt-1">Format: JPG/PNG. Maksimal 2MB. (Kosongkan jika tidak ingin mengubah gambar)</p>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('umkm.dashboard') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400">Kembali</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Profil</button>
            </div>
        </form>
    </div>

</body>
</html>