<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontrak extends Model
{
    protected $table = 'kontrak';
    protected $fillable = [
        'kontrak_no','client_name','otr','dp_percent','tenor_month','flat_rate_year',
        'down_payment','pokok_pembiayaan','angsuran_per_bulan','start_date'
    ];

    public function jadwal()
    {
        return $this->hasMany(JadwalAngsuran::class, 'kontrak_no', 'kontrak_no');
    }
}
