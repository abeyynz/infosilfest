<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);

        // 🔥 VALIDASI STOCK
        if ($request->quantity > $ticket->stock) {
            return back()->with('error', 'Stock tidak cukup');
        }

        // 🧾 BUAT ORDER
        $order = Order::create([
            'user_id' => auth()->id(),
            'invoice' => 'INV-' . strtoupper(Str::random(8)),
            'status' => 'pending',
            'total_price' => $ticket->price * $request->quantity,
        ]);

        // 📦 SIMPAN ITEM
        OrderItem::create([
            'order_id' => $order->id,
            'ticket_id' => $ticket->id,
            'quantity' => $request->quantity,
            'price' => $ticket->price,
        ]);

        return redirect()->route('orders.show', $order->id);
    }
}
