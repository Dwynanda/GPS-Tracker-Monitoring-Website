<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DataKendaraan;

class KendaraanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DataKendaraan::create([
            'traccar_device_id' => 1,
            'nama_kendaraan' => 'Kendaraan 1',
        ]);

        DataKendaraan::create([
            'traccar_device_id' => 2,
            'nama_kendaraan' => 'Kendaraan 2',
        ]);
    }
}
