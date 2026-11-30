<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CcsHostingPerformanceController extends Controller
{
    public function index(Request $request)
    {
        return view('developer.performance', ['developer' => $request->attributes->get('ccs_developer')]);
    }

    public function sample(Request $request)
    {
        $started = defined('LARAVEL_START') ? LARAVEL_START : microtime(true);
        $payload = random_bytes(262144);
        $response = response($payload, 200, [
            'Content-Type' => 'application/octet-stream',
            'Cache-Control' => 'private, no-store, no-transform',
            'X-CCS-Server-Ms' => (string) round((microtime(true) - $started) * 1000, 1),
        ]);
        $lastUpdate = $request->session()->get('ccs_db_update_ms');
        if (is_numeric($lastUpdate)) {
            $response->header('X-CCS-DB-Update-Ms', (string) $lastUpdate);
        }
        return $response;
    }
}
