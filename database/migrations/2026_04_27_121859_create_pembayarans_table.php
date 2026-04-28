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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained()->cascadeOnDelete();
            $table->string('bulan');
            $table->integer('tahun');
            $table->enum('jenis', ['satpam', 'kebersihan']);
            $table->integer('jumlah');
            $table->enum('status', ['lunas', 'belum'])->default('belum');
            
            $table->unique(['penghuni_id', 'bulan', 'tahun', 'jenis']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
