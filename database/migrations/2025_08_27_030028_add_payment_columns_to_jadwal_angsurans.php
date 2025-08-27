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
        Schema::table('jadwal_angsurans', function (Blueprint $table) {
            $table->boolean('is_paid')->default(false)->after('tanggal_jatuh_tempo');
            $table->timestamp('paid_at')->nullable()->after('is_paid');
        });
    }
    public function down(): void
    {
        Schema::table('jadwal_angsurans', function (Blueprint $table) {
            $table->dropColumn(['is_paid','paid_at']);
        });
    }
};
