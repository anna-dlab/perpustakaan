<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('pengembalian', function (Blueprint $table) {
        $table->id('PengembalianID');
        $table->unsignedBigInteger('PeminjamanID');
        $table->date('TanggalKembali');
        $table->integer('Denda')->default(0);
        $table->text('Keterangan')->nullable();
        $table->foreign('PeminjamanID')->references('PeminjamanID')->on('peminjaman');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
