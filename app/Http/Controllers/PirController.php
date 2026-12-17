<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PirController extends Controller
{
    /**
     * Menerima status gerakan dari ESP32.
     */
    public function detect(Request $request)
    {
        $gerakan = $request->boolean('gerakan');

        Cache::forever('pir_gerakan', $gerakan);

        return response()->json([
            'status' => 'success',
            'gerakan' => $gerakan
        ]);
    }

    /**
     * Mengirim status gerakan PIR ke halaman kiosk.
     */
    public function status()
    {
        return response()->json([
            'gerakan' => Cache::get('pir_gerakan', false)
        ]);
    }
}
