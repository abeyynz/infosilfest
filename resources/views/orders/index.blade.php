@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Riwayat Order</h2>

@foreach ($orders as $order)
<div class="bg-white p-4 rounded shadow mb-3">

    <p><strong>{{ $order->invoice }}</strong></p>
    <p>Status: {{ $order->status }}</p>
    <p>Total: Rp {{ number_format($order->total_price) }}</p>

    <a href="{{ route('orders.show', $order->id) }}"
       class="text-blue-500 mt-2 inline-block">
        Lihat Detail
    </a>

</div>
@endforeach

@endsection
