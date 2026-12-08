<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biaya_operasional', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('tanggal');
            $table->foreignUuid('kategori_biaya_id')->constrained('kategori_biaya')->cascadeOnDelete();
            $table->string('nomor_referensi')->nullable();
            $table->string('biaya_untuk');
            $table->decimal('jumlah', 15, 2);
            $table->text('catatan')->nullable();
            $table->foreignUuid('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_operasional');
    }
};

