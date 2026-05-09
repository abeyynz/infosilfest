<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Beli Tiket - Infosil Fest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white overflow-x-hidden">

    <div class="relative min-h-screen flex items-center justify-center px-6 py-20">

        <!-- BACKGROUND -->
        <img src="/bg-blue.png" class="absolute inset-0 w-full h-full object-cover opacity-40">

        <div class="absolute inset-0 bg-black/70"></div>

        <!-- CONTENT -->
        <div class="relative z-10 w-full max-w-3xl">
            <div class="relative z-10 w-full max-w-3xl">

                <!-- TOP BAR -->
                <div class="flex justify-between items-center mb-6">

                    <div>
                        <p class="text-sm text-gray-400">
                            Login sebagai
                        </p>

                        <h2 class="font-bold text-lg">
                            {{ auth()->user()->name }}
                        </h2>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="
                px-5 py-2
                rounded-full
                bg-red-500/20
                border border-red-500/30
                text-red-300
                hover:bg-red-500/30
                transition
                font-bold">

                            Logout

                        </button>
                    </form>

                </div>

                <!-- TITLE -->
                <div class="text-center mb-4">

                    <img src="/infosil.png" class="w-[220px] md:w-[320px] mx-auto mb-4 -mt-24">


                </div>

                <!-- ERROR -->
                @if (session('error'))
                    <div class="mb-6 bg-red-500/20 border border-red-500 text-red-200 p-4 rounded-2xl">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- FORM -->
                <form action="{{ route('checkout.store') }}" method="POST"
                    class="backdrop-blur-md
                bg-white/10
                border border-white/10
                rounded-[40px]
                p-8 md:p-12
                -mt-12
                shadow-[0_20px_80px_rgba(0,0,0,0.5)]">

                    @csrf

                    <!-- PILIH TIKET -->
                    <div class="">

                        <label class="block mb-3 text-lg font-bold tracking-wide">
                            PILIH TIKET
                        </label>

                        <select name="ticket_id"
                            class="w-full
                        bg-black/40
                        border border-white/10
                        rounded-2xl
                        px-5 py-4
                        text-white
                        focus:outline-none
                        focus:ring-2
                        focus:ring-cyan-400">

                            @foreach ($tickets as $ticket)
                                <option value="{{ $ticket->id }}">
                                    {{ $ticket->name }}
                                    -
                                    Rp {{ number_format($ticket->price) }}
                                    (Stock: {{ $ticket->stock }})
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <!-- QUANTITY -->
                    <div class="mb-10">

                        <label class="block mb-3 text-lg font-bold tracking-wide">
                            JUMLAH TIKET
                        </label>

                        <input type="number" name="quantity" min="1" value="1"
                            class="w-full
                        bg-black/40
                        border border-white/10
                        rounded-2xl
                        px-5 py-4
                        text-white
                        focus:outline-none
                        focus:ring-2
                        focus:ring-cyan-400">

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="relative
                    w-full
                    overflow-hidden
                    px-10 py-5
                    rounded-full
                    text-white
                    text-lg md:text-2xl
                    font-black
                    tracking-widest
                    border-2 border-white/20
                    shadow-[0_10px_40px_rgba(0,0,0,0.5)]
                    hover:scale-[1.02]
                    transition duration-300">

                        <!-- BG -->
                        <div class="absolute inset-0">
                            <img src="/bg-blue.png" class="w-full h-full object-cover opacity-90">
                        </div>

                        <!-- OVERLAY -->
                        <div class="absolute inset-0 bg-black/30"></div>

                        <!-- TEXT -->
                        <span class="relative z-10">
                            CHECKOUT SEKARANG
                        </span>

                    </button>

                </form>

            </div>

        </div>

</body>

</html>
