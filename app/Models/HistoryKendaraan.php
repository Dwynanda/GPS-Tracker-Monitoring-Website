<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryKendaraan extends Model
{
    protected $table = 'history_kendaraan';
    protected $fillable = [
        'traccar_position_id',
        'kendaraan_id',
        'latitude',
        'longitude',
        'kecepatan',
        'waktu'
    ];

    public function kendaraan()
    {
        return $this->belongsTo(DataKendaraan::class, 'kendaraan_id');
    }
}
