<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use app\Models\DataKendaraan;
use app\Models\HistoryKendaraan;

class SimpanDataKendaraan extends Command
{
    /**
     * Execute the console command.
     */

    protected $signature = 'kendaraan:simpan';
    protected $description = 'Simpan data kendaraan dari Traccar API ke database';

    public function handle()
    {
        DataKendaraan::create([
            'traccar_device_id' => 1,
            'nama_kendaraan' => 'Kendaraan 1',
        ]);
    }
}
