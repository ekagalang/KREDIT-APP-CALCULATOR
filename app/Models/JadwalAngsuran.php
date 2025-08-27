<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAngsuran extends Model
{
    protected $fillable = ['kontrak_no','angsuran_ke','angsuran_per_bulan','tanggal_jatuh_tempo','is_paid','paid_at'];
    protected $casts = [
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
        'tanggal_jatuh_tempo' => 'date',
    ];
}
