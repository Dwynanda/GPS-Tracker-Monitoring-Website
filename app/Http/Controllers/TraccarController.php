<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TraccarController extends Controller
{
    #fungsi untuk mengambil data posisi dari Traccar API
    public function posisi()
    {
        $response = Http::withBasicAuth(
            config('services.traccar.user'),
            config('services.traccar.password')
        )
        ->acceptJson()
        ->get(config('services.traccar.url') . '/api/positions');

        return $response->json();
    }

    #fungsi untuk mengambil data perangkat dari Traccar API
    public function perangkat()
    {
        $response = Http::withBasicAuth(
            config('services.traccar.user'),
            config('services.traccar.password')
        )
        ->acceptJson()
        ->get(config('services.traccar.url') . '/api/devices');

        return $response->json();
    }
}
