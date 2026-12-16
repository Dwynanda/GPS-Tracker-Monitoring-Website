<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use app\Models\HistoryKendaraan;


class HistoryKendaraanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'kendaraan_id' => 'required|exists:data_kendaraan,id',
        ]);

        $history = HistoryKendaraan::where('kendaraan_id', $request->kendaraan_id)
            ->orderBy('waktu', 'desc')
            ->get();

        return response()->json($history);
    }
}
