<?php

namespace App\Http\Controllers;

use Xendit\Xendit;
use App\Models\Order;

use Xendit\Invoice\InvoiceApi;
use Xendit\Configuration;

class OrderController extends Controller
{
    public function show($id)
    {
        $order = Order::with('items.ticket.event', 'ticketsGenerated')
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        
        return view('orders.show', compact('order'));
    }


    public function pay($id)
    {
        $order = Order::findOrFail($id);

        Configuration::setXenditKey(config('xendit.api_key'));

        $apiInstance = new InvoiceApi();

        $createInvoiceRequest = new \Xendit\Invoice\CreateInvoiceRequest([
            'external_id' => $order->invoice,
            'amount' => $order->total_price,
            'payer_email' => $order->user->email,
            'description' => 'Pembayaran Tiket Konser',
            'success_redirect_url' => route('orders.show', $order->id),
            'failure_redirect_url' => route('orders.show', $order->id),
        ]);

        $invoice = $apiInstance->createInvoice($createInvoiceRequest);

        $order->update([
            'xendit_invoice_id' => $invoice['id']
        ]);

        return redirect($invoice['invoice_url']);
    }
}
