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
    Schema::create('petugas', function (Blueprint $table) {
        $table->id('PetugasID');
        $table->string('Username');
        $table->string('Password');
        $table->string('Email');
        $table->string('NamaLengkap');
        $table->string('NoTelp')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};
