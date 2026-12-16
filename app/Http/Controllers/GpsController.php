<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GpsController extends Controller
{
    public function index()
    {
        $nama = "Mobil Simulator";
        $kecepatan = 30;
        $status = "Online";

        return view('dashboard', compact('nama', 'kecepatan', 'status'));
    }
}
