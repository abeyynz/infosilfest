<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Infosil Fest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-white overflow-hidden h-screen">

    <div class="relative h-screen flex items-center justify-center px-6 overflow-hidden">

        <!-- BG -->
        <img src="/bg-blue.png"
            class="absolute inset-0 w-full h-full object-cover">

        <!-- OVERLAY -->
        <div class="absolute inset-0 bg-black/60"></div>

        <!-- LEFT TOWER -->
        <img src="/towerleft.png"
            class="absolute
            left-[-260px]
            top-[-100px]
            h-[85vh]
            rotate-[30deg]
            opacity-80
            z-10">

        <!-- RIGHT TOWER -->
        <img src="/tower.png"
            class="absolute
            right-[-260px]
            top-[-100px]
            h-[85vh]
            rotate-[-30deg]
            opacity-80
            z-10">

        <!-- CONTENT -->
        <div class="relative z-30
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
                <div class="bg-black/40
                    backdrop-blur-md
                    border border-white/10
                    rounded-[40px]
                    p-8
                    shadow-[0_20px_80px_rgba(0,0,0,0.5)]">

                    <h1 class="text-4xl font-black text-center mb-8 tracking-widest">
                        LOGIN
                    </h1>

                    <!-- SESSION STATUS -->
                    @if (session('status'))
                        <div class="mb-6 bg-green-500/20 border border-green-500 rounded-2xl p-4 text-green-200 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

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
                    <form method="POST" action="{{ route('login') }}">

                        @csrf

                        <!-- EMAIL -->
                        <div class="mb-5">

                            <input type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Email"
                                required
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

                        <!-- PASSWORD -->
                        <div class="mb-4">

                            <input type="password"
                                name="password"
                                placeholder="Password"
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

                        <!-- REMEMBER -->
                        <div class="flex items-center justify-between mb-8">

                            <label class="flex items-center gap-2 text-sm text-gray-300">

                                <input type="checkbox"
                                    name="remember"
                                    class="rounded border-white/20 bg-white/10">

                                Remember me

                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-cyan-300 text-sm hover:underline">

                                    Forgot Password?

                                </a>
                            @endif

                        </div>

                        <!-- BUTTON -->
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

                            LOGIN

                        </button>

                    </form>

                    <!-- REGISTER -->
                    <p class="text-center mt-6 text-gray-300">

                        Belum punya akun?

                        <a href="{{ route('register') }}"
                            class="text-cyan-300 font-bold hover:underline">

                            Register di sini

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
