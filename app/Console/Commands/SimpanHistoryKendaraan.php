<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\DataKendaraan;
use App\Models\HistoryKendaraan;

class SimpanHistoryKendaraan extends Command
{
    
    protected $signature = 'history:simpan';
    protected $description = 'Simpan history kendaraan dari Traccar API ke database';


    public function handle()
    {
        $response = Http::withBasicAuth(
            config('services.traccar.user'),
            config('services.traccar.password')
        )
        ->acceptJson()
        ->get(config('services.traccar.url') . '/api/positions');
        
        if (!$response->successful()) {
            $this->error('Gagal mengambil data posisi dari Traccar API');
            return self::FAILURE;
        }

        $data = $response->json();

        foreach ($data as $position) {
            $kendaraan = DataKendaraan::where('traccar_device_id', $position['deviceId'])->first();

            if (!$kendaraan) {
                continue;
            }

            $historyKendaraanTerakhir = HistoryKendaraan::where('kendaraan_id', $kendaraan->id)
                ->orderBy('waktu', 'desc')
                ->first();

            if (!$historyKendaraanTerakhir || $historyKendaraanTerakhir->latitude != $position['latitude'] || $historyKendaraanTerakhir->longitude != $position['longitude']) {
                HistoryKendaraan::create([
                    'traccar_position_id' => $position['id'],
                    'kendaraan_id' => $kendaraan->id,
                    'latitude' => $position['latitude'],
                    'longitude' => $position['longitude'],
                    'kecepatan' => $position['speed'] * 1.852,
                    'waktu' => date('Y-m-d H:i:s', strtotime($position['fixTime'])),
                ]);
            }
        }

        $this->info('History kendaraan berhasil disimpan ke database');
        return self::SUCCESS;
    }
}
