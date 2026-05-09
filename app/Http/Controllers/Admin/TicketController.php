<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\TicketGenerated;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('event')->latest()->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $events = Event::all();
        return view('admin.tickets.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);

        Ticket::create($request->all());

        return redirect()->route('tickets.index')->with('success', 'Ticket berhasil dibuat');
    }

    public function edit(Ticket $ticket)
    {
        $events = Event::all();
        return view('admin.tickets.edit', compact('ticket', 'events'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);

        $ticket->update($request->all());

        return redirect()->route('tickets.index')->with('success', 'Ticket berhasil diupdate');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return back()->with('success', 'Ticket dihapus');
    }

    // public function download($id)
    // {
    //     // dd('MASUK CONTROLLER', $id);
    //     $ticket = TicketGenerated::findOrFail($id);

    //     dd($ticket);
    //     $ticket = TicketGenerated::with('order.user', 'order.items.ticket.event')
    //         ->findOrFail($id);


    //     $qr = base64_encode(QrCode::format('svg')->size(200)->generate($ticket->qr_code));

    //     $pdf = Pdf::loadView('tickets.pdf', [
    //         'ticket' => $ticket,
    //         'qr' => $qr
    //     ]);
    //     return $pdf->download('tiket-' . $ticket->qr_code . '.pdf');
    // }
    public function download($id)
    {
        $ticket = TicketGenerated::with('order.user', 'order.items.ticket.event')
            ->findOrFail($id);

        $qr = base64_encode(
            QrCode::format('svg')
                ->size(170)
                ->generate($ticket->qr_code)
        );

        $pdf = Pdf::loadView('tickets.pdf', [
            'ticket' => $ticket,
            'qr' => $qr
        ]);

        return $pdf->stream('ticket.pdf');
    }
}
