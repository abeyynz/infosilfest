<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketGenerated;

class ScanController extends Controller
{

    public function index()
    {
        return view('scan.index');
    }

    public function check(Request $request)
    {
        $ticket = TicketGenerated::where('qr_code', $request->qr_code)->first();

        if (!$ticket) {
            return back()->with('error', 'QR tidak valid');
        }

        if ($ticket->status == 'used') {
            return back()->with('error', 'Tiket sudah digunakan');
        }

        $ticket->update(['status' => 'used']);

        return back()->with('success', 'Tiket valid ✅');
    }
    public function verify($code)
    {
        $ticket = TicketGenerated::where('qr_code', $code)->first();

        if (!$ticket) {
            return "QR tidak valid";
        }

        if ($ticket->status == 'used') {
            return "Tiket sudah digunakan";
        }

        $ticket->update(['status' => 'used']);

        return "Tiket valid ✅";
    }
}
