<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            // Cek satu per satu sebelum menambahkan
            if (!Schema::hasColumn('produks', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('nama_produk');
            }
            if (!Schema::hasColumn('produks', 'gambar')) {
                $table->string('gambar')->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('produks', 'tanggal_produksi')) {
                $table->date('tanggal_produksi')->nullable()->after('gambar');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'gambar', 'tanggal_produksi']);
        });
    }
};