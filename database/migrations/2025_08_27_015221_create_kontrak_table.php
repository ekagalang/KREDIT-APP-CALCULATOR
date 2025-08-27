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
        Schema::create('kontrak', function (Blueprint $table) {
            $table->id();
            $table->string('kontrak_no')->unique();
            $table->string('client_name');
            $table->unsignedBigInteger('otr'); // harga OTR (dalam rupiah)
            $table->unsignedInteger('dp_percent'); // mis: 20
            $table->unsignedInteger('tenor_month'); // mis: 18
            $table->decimal('flat_rate_year',5,2)->default(14.00); // %/tahun (flat)
            $table->unsignedBigInteger('down_payment'); // rupiah
            $table->unsignedBigInteger('pokok_pembiayaan'); // rupiah
            $table->unsignedBigInteger('angsuran_per_bulan'); // rupiah
            $table->date('start_date'); // tanggal angsuran pertama jatuh tempo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontrak');
    }
};
