<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - Infosil Fest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-white overflow-x-hidden min-h-screen">

    {{-- <div class="relative min-h-screen flex items-center justify-center px-6 py-20 overflow-hidden"> --}}
    <div class="relative h-screen flex items-center justify-center px-6 overflow-hidden">
        <!-- BG -->
        <img src="/bg-blue.png" class="absolute inset-0 w-full h-full object-cover">

        <!-- OVERLAY -->
        <div class="absolute inset-0 bg-black/60"></div>

        <!-- LEFT TOWER -->
        <img src="/towerleft.png"
            class="absolute
            left-[-260px]
            top-[-100px]
            h-[95vh]
            rotate-[30deg]
            opacity-80
            z-10">

        <!-- RIGHT TOWER -->
        <img src="/tower.png"
            class="absolute
            right-[-260px]
            top-[-100px]
            h-[95vh]
            rotate-[-30deg]
            opacity-80
            z-10">

        <!-- CONTENT -->
        <div
            class="relative z-30
    w-full
    max-w-6xl
    flex
    flex-col
    md:flex-row
    items-center
    justify-between
    gap-16">

            <!-- LEFT -->
            <div class="flex-1 flex justify-center">

                <img src="/infosil.png"
                    class="w-[260px]
            md:w-[420px]
            lg:w-[520px]
            drop-shadow-[0_20px_50px_rgba(0,0,0,0.8)]">

            </div>

            <!-- RIGHT -->
            <div class="w-full max-w-md">

                <!-- CARD -->
                <div
                    class="bg-black/40
            backdrop-blur-md
            border border-white/10
            rounded-[40px]
            p-8
            shadow-[0_20px_80px_rgba(0,0,0,0.5)]">

                    <h1 class="text-4xl font-black text-center mb-8 tracking-widest">
                        REGISTER
                    </h1>

                    <!-- ERROR -->
                    @if ($errors->any())
                        <div class="mb-6 bg-red-500/20 border border-red-500 rounded-2xl p-4">
                            <ul class="text-red-200 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- FORM -->
                    <form method="POST" action="{{ route('register') }}">

                        @csrf

                        <!-- NAME -->
                        <div class="mb-5">

                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama" required
                                autofocus
                                class="w-full
                        bg-white/10
                        border border-white/10
                        rounded-2xl
                        px-5 py-4
                        text-white
                        placeholder:text-gray-300
                        focus:outline-none
                        focus:ring-2
                        focus:ring-cyan-400">

                        </div>

                        <!-- EMAIL -->
                        <div class="mb-5">

                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                                required
                                class="w-full
                        bg-white/10
                        border border-white/10
                        rounded-2xl
                        px-5 py-4
                        text-white
                        placeholder:text-gray-300
                        focus:outline-none
                        focus:ring-2
                        focus:ring-cyan-400">

                        </div>

                        <!-- PASSWORD -->
                        <div class="mb-5">

                            <input type="password" name="password" placeholder="Password" required
                                class="w-full
                        bg-white/10
                        border border-white/10
                        rounded-2xl
                        px-5 py-4
                        text-white
                        placeholder:text-gray-300
                        focus:outline-none
                        focus:ring-2
                        focus:ring-cyan-400">

                        </div>

                        <!-- CONFIRM -->
                        <div class="mb-8">

                            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                                required
                                class="w-full
                        bg-white/10
                        border border-white/10
                        rounded-2xl
                        px-5 py-4
                        text-white
                        placeholder:text-gray-300
                        focus:outline-none
                        focus:ring-2
                        focus:ring-cyan-400">

                        </div>

                        <button type="submit"
                            class="w-full
                            py-5
                            rounded-full
                            bg-cyan-500
                            hover:bg-cyan-400
                            text-white
                            text-lg
                            font-black
                            tracking-widest
                            shadow-[0_10px_40px_rgba(6,182,212,0.4)]
                            hover:scale-[1.02]
                            transition duration-300">

                            BUAT AKUN

                        </button>

                    </form>

                    <!-- LOGIN -->
                    <p class="text-center mt-6 text-gray-300">

                        Sudah punya akun?

                        <a href="{{ route('login') }}" class="text-cyan-300 font-bold hover:underline">

                            Login di sini

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
