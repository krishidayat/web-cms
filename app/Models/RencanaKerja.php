<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RencanaKerja extends Model
{
    protected $table = 'rencana_kerja';

    protected $fillable = [
        'station_id', 'bidang', 'bidang_no', 'entitas', 'program', 'tujuan',
        'waktu', 'tempat', 'anggaran', 'keterangan', 'kategori', 'is_active', 'sort_order',
    ];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}
