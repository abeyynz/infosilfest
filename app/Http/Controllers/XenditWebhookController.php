<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\TicketGenerated;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketMail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class XenditWebhookController extends Controller
{

    public function handle(Request $request)
    {
        Log::info('WEBHOOK:', $request->all());

        $externalId = $request->external_id;
        $status = $request->status;

        $order = Order::with('items')->where('invoice', $externalId)->first();

        if (!$order) {
            Log::error('ORDER NOT FOUND', $request->all());
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($order->status === 'paid') {
            return response()->json(['message' => 'Already processed'], 200);
        }

        if (in_array($status, ['PAID', 'SETTLED', 'SUCCEEDED'])) {

            $order->update(['status' => 'paid']);

            if ($order->items && $order->items->count()) {
                foreach ($order->items as $item) {

                    $ticket = $item->ticket;

                    $ticket->decrement('stock', $item->quantity);

                    for ($i = 0; $i < $item->quantity; $i++) {

                        $code = 'TIX-' . strtoupper(Str::random(10));

                        $generated = TicketGenerated::create([
                            'order_id' => $order->id,
                            'qr_code' => $code,
                        ]);

                        $qr = base64_encode(
                            QrCode::format('svg')->size(200)->generate($code)
                        );

                        Mail::to($order->user->email)
                            ->send(new TicketMail($generated, $qr));
                    }
                }
            } else {
                Log::error('ITEMS KOSONG', ['order_id' => $order->id]);
            }
        }

        return response()->json(['message' => 'OK'], 200);
    }
}
