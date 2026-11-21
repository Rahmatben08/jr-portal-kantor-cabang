<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ConsultationPublicController extends Controller
{
    /**
     * Halaman konfirmasi kode tiket dan PIN keamanan (hanya tampil sekali).
     */
    public function confirmation(Request $request): Response
    {
        $ticketCode = session('ticket_code');
        $plainPin = session('plain_pin');
        $officeName = session('office_name');

        $content = view('pages.consultation-confirmation', [
            'ticketCode' => $ticketCode,
            'plainPin' => $plainPin,
            'officeName' => $officeName,
        ])->render();

        return response($content, 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
            'Pragma' => 'no-cache',
            'Expires' => 'Sun, 02 Jan 1990 00:00:00 GMT',
        ]);
    }
}
