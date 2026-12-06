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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 20)->unique(); // Contoh: RSV-20261206-001
            $table->string('nama_pemilik', 100);
            $table->string('no_hp', 15);
            $table->string('nama_hewan', 100);
            $table->string('jenis_hewan', 50); // Kucing, Anjing, Kelinci, dll
            $table->enum('jenis_layanan', ['Kunjungan Klinik', 'House Call']); // Pilihan tipe layanan
            $table->text('keluhan'); // Jenis perawatan atau keluhan hewan
            $table->date('tanggal_booking');
            $table->time('jam_booking');
            $table->text('alamat_house_call')->nullable(); // Diisi khusus jika memilih House Call
            $table->enum('status', ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
