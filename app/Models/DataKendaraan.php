<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKendaraan extends Model
{
    protected $table = 'data_kendaraan';
    public $timestamps = false;

    protected $fillable = [
        'traccar_device_id',
        'nama_kendaraan',
        'nomor_plat',
        'jenis_kendaraan'
    ];

    public function historyKendaraan()
    {
        return $this->hasMany(HistoryKendaraan::class, 'kendaraan_id');
    }
}
