<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('no_faktur', 50)->unique();
            $table->foreignUuid('pengguna_id')->constrained('pengguna')->restrictOnDelete();
            $table->foreignUuid('pelanggan_id')->nullable()->constrained('pelanggan')->nullOnDelete();
            $table->string('nama_pelanggan', 150)->nullable();
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('jumlah_bayar', 15, 2)->default(0);
            $table->decimal('kembalian', 15, 2)->default(0);
            $table->string('metode_pembayaran', 20)->default('cash');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
