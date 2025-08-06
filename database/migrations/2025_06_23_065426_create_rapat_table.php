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
        Schema::create('rapat', function (Blueprint $table) {
    $table->id();
    $table->string('judul');
    $table->date('tanggal');
    $table->time('waktu')->nullable();
    $table->string('tempat')->nullable();
    $table->text('peserta')->nullable(); // bisa simpan nama-nama (dipisah koma)
    $table->text('hasil')->nullable(); // catatan rapat
    $table->string('lampiran')->nullable(); // untuk file pdf/docx
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapat');
    }
};
