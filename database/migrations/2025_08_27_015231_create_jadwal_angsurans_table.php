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
        Schema::create('jadwal_angsurans', function (Blueprint $table) {
            $table->id();
            $table->string('kontrak_no'); // FK ke kontrak.kontrak_no
            $table->unsignedInteger('angsuran_ke');
            $table->unsignedBigInteger('angsuran_per_bulan');
            $table->date('tanggal_jatuh_tempo');
            $table->timestamps();

            $table->index(['kontrak_no','angsuran_ke']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_angsurans');
    }
};
