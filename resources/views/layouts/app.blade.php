<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Infosil Fest</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&display=swap"
        rel="stylesheet">
</head>

<body class="text-white overflow-x-hidden bg-black">

    <!-- MAIN WRAPPER -->
    <div class="relative min-h-screen overflow-hidden">

        <!-- BG -->
        <img src="/bg-blue.png"
            class="absolute inset-0 w-full h-full object-cover">

        <!-- OVERLAY -->
        <div class="absolute inset-0 bg-black/70"></div>

        <!-- LEFT TOWER -->
        <img src="/towerleft.png"
            class="absolute
            left-[-260px]
            top-[-100px]
            h-[85vh]
            rotate-[30deg]
            opacity-70
            z-10
            pointer-events-none">

        <!-- RIGHT TOWER -->
        <img src="/tower.png"
            class="absolute
            right-[-260px]
            top-[-100px]
            h-[85vh]
            rotate-[-30deg]
            opacity-70
            z-10
            pointer-events-none">

        <!-- NAVBAR -->
        <nav class="relative z-50 px-6 md:px-10 py-5">

            <div class="max-w-7xl mx-auto flex items-center justify-between">

                <!-- LOGO -->
                <a href="/">

                    <img src="/infosil.png"
                        class="w-[120px] md:w-[160px]">

                </a>

                <!-- RIGHT -->
                <div class="flex items-center gap-4">

                    @auth

                        <span class="hidden md:block text-sm text-gray-300">
                            {{ auth()->user()->name }}
                        </span>

                        <form action="/logout" method="POST">

                            @csrf

                            <button
                                class="px-5 py-2
                                rounded-full
                                bg-red-500/80
                                hover:bg-red-500
                                text-sm
                                font-bold
                                transition">

                                LOGOUT

                            </button>

                        </form>

                    @else

                        <a href="{{ route('login') }}"
                            class="text-sm text-gray-300 hover:text-white transition">

                            LOGIN

                        </a>

                        <a href="{{ route('register') }}"
                            class="px-5 py-2
                            rounded-full
                            bg-cyan-500
                            hover:bg-cyan-400
                            text-sm
                            font-bold
                            transition">

                            REGISTER

                        </a>

                    @endauth

                </div>

            </div>

        </nav>

        <!-- FLASH -->
        <div class="relative z-40 max-w-5xl mx-auto px-6">

            @if (session('error'))
                <div class="mb-6
                    bg-red-500/20
                    border border-red-500/30
                    text-red-200
                    p-4
                    rounded-2xl">

                    {{ session('error') }}

                </div>
            @endif

        </div>

        <!-- CONTENT -->
        <main class="relative z-30">

            @yield('content')

        </main>

    </div>

    @yield('scripts')

</body>

</html>
