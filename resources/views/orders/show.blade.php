@extends('layouts.app')

@section('content')


    <!-- CONTENT -->
    <div class="relative z-30 max-w-5xl mx-auto px-6 py-10">


        <!-- CARD -->
        <div
            class="bg-black/40
            backdrop-blur-md
            border border-white/10
            rounded-[40px]
            p-8 md:p-12
            -mt-20
            shadow-[0_20px_80px_rgba(0,0,0,0.5)]">

            <!-- TITLE -->
            <div class="text-center mb-10">

                <h1 class="text-4xl md:text-5xl font-black tracking-widest">
                    DETAIL ORDER
                </h1>


            </div>

            <!-- ORDER INFO -->
            <div class="grid md:grid-cols-2 gap-6 mb-10">

                <div class="bg-white/5 border border-white/10 rounded-3xl p-6">

                    <p class="text-gray-400 text-sm mb-2">
                        INVOICE
                    </p>

                    <h2 class="text-2xl font-black">
                        {{ $order->invoice }}
                    </h2>

                </div>

                <div class="bg-white/5 border border-white/10 rounded-3xl p-6">

                    <p class="text-gray-400 text-sm mb-2">
                        STATUS
                    </p>

                    <span
                        class="inline-block px-4 py-2 rounded-full font-bold
                        {{ $order->status == 'paid'
                            ? 'bg-green-500/20 text-green-300 border border-green-500/30'
                            : 'bg-yellow-500/20 text-yellow-300 border border-yellow-500/30' }}">

                        {{ strtoupper($order->status) }}

                    </span>

                </div>

            </div>

            <!-- TOTAL -->
            <div
                class="bg-cyan-500/10
                border border-cyan-400/20
                rounded-[30px]
                p-8
                mb-10
                text-center">

                <p class="text-gray-300 tracking-[4px] mb-3">
                    TOTAL PEMBAYARAN
                </p>

                <h2 class="text-4xl md:text-5xl font-black text-cyan-300">

                    Rp {{ number_format($order->total_price) }}

                </h2>

            </div>

            <!-- BUTTON BAYAR -->
            @if ($order->status == 'pending')
                <div class="text-center mb-12">

                    <a href="{{ route('pay', $order->id) }}"
                        class="inline-block
                        px-10 py-5
                        rounded-full
                        bg-cyan-500
                        hover:bg-cyan-400
                        text-white
                        text-lg
                        font-black
                        tracking-widest
                        shadow-[0_10px_40px_rgba(6,182,212,0.4)]
                        hover:scale-105
                        transition duration-300">

                        BAYAR SEKARANG

                    </a>

                </div>
            @endif

            <!-- QR -->
            @if ($order->status == 'paid')
                <div class="mb-14">

                    <h3 class="text-3xl font-black mb-8 tracking-widest text-center">
                        QR TIKET
                    </h3>

                    <div
                        class="
                            grid
                            gap-8
                            {{ $order->ticketsGenerated->count() == 1 ? 'grid-cols-1 place-items-center' : 'md:grid-cols-2' }}
                        ">

                        @foreach ($order->ticketsGenerated as $ticket)
                            <div
                                class="bg-white/5
                                border border-white/10
                                rounded-[30px]
                                p-6
                                text-center
                                w-full
                                max-w-md">
                                <p class="text-sm text-gray-400 mb-3">
                                    KODE TIKET
                                </p>

                                <h4 class="font-black text-xl mb-5">
                                    {{ $ticket->code }}
                                </h4>

                                <div class="bg-white p-4 rounded-3xl inline-block mb-5">

                                    {!! QrCode::size(180)->generate(url('/scan/' . $ticket->qr_code)) !!}

                                </div>

                                <p class="mb-6">

                                    <span
                                        class="px-4 py-2 rounded-full
                                        bg-green-500/20
                                        text-green-300
                                        border border-green-500/30">

                                        {{ strtoupper($ticket->status) }}

                                    </span>

                                </p>

                                <!-- DOWNLOAD -->
                                <a href="{{ route('ticket.download', $ticket->id) }}"
                                    class="inline-block
                                    px-6 py-3
                                    rounded-full
                                    bg-cyan-500
                                    hover:bg-cyan-400
                                    font-bold
                                    tracking-wide
                                    transition">

                                    DOWNLOAD TIKET

                                </a>

                            </div>
                        @endforeach

                    </div>

                </div>
            @endif

            <!-- TIKET DIBELI -->
            <div>

                <h3 class="text-3xl font-black mb-8 tracking-widest text-center">
                    TIKET DIBELI
                </h3>

                <div class="space-y-6">

                    @foreach ($order->items as $item)
                        <div
                            class="bg-white/5
                            border border-white/10
                            rounded-[30px]
                            p-6">

                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                                <!-- LEFT -->
                                <div>

                                    <h4 class="text-2xl font-black mb-2">
                                        {{ $item->ticket->name }}
                                    </h4>

                                    <p class="text-gray-300">
                                        Event: {{ $item->ticket->event->name }}
                                    </p>

                                    <p class="text-gray-300">
                                        Jumlah: {{ $item->quantity }}
                                    </p>

                                    <p class="text-gray-300">
                                        Harga: Rp {{ number_format($item->price) }}
                                    </p>

                                </div>

                                <!-- RIGHT -->
                                <div class="text-right">

                                    <p class="text-gray-400 text-sm mb-2 tracking-[3px]">
                                        SUBTOTAL
                                    </p>

                                    <h3 class="text-3xl font-black text-cyan-300">

                                        Rp {{ number_format($item->price * $item->quantity) }}

                                    </h3>

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </div>

    </div>
@endsection
