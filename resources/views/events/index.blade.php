<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Infosil Fest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-white overflow-x-hidden">

    {{-- <div class="relative w-full h-screen overflow-hidden flex items-center justify-center"> --}}
    {{-- <div class="relative w-full min-h-screen flex items-center justify-center pb-40"> --}}
    <div class="relative w-full h-screen flex items-center justify-center">
        <!-- BACKGROUND -->
        <img src="/bg-blue.png" class="absolute inset-0 w-full h-full object-cover">

        <!-- DARK OVERLAY -->
        <div class="absolute inset-0 bg-black/10 z-[1]"></div>

        <!-- LEFT TOWER -->
        <img src="/towerleft.png"
            class="absolute
            left-[-260px]
            top-[-100px]
            h-[95vh]
            rotate-[30deg]
            opacity-90
            z-10
            pointer-events-none">

        <!-- RIGHT TOWER -->
        <img src="/tower.png"
            class="absolute
            right-[-260px]
            top-[-100px]
            h-[95vh]
            rotate-[-30deg]
            opacity-90
            z-10
            pointer-events-none">

        {{-- <!-- CREATED -->
        <div class="absolute top-8 z-40 text-center">
            <p class="tracking-[6px] font-bold text-sm md:text-lg">
                CREATED BY:
            </p>
        </div> --}}

        <!-- MAIN LOGO -->
        <img src="/infosil.png"
            class="relative
            z-30
            w-[340px]
            md:w-[620px]
            lg:w-[800px]
            drop-shadow-[0_25px_50px_rgba(0,0,0,0.9)]
            animate-fade-in">

        <!-- LEFT SIDE -->

        <!-- VINYL -->
        <img src="/cd.png"
            class="absolute
            left-[-120px]
            bottom-[-60px]
            w-[300px]
            md:w-[430px]
            z-20
            rotate-[-15deg]
            opacity-90">

        <!-- MIC -->
        <div
            class="absolute
            left-[-80px]
            top-[45%]
            z-30
            animate-float-slow">

            <img src="/mic.png"
                class="
                w-[180px]
                md:w-[240px]
                rotate-[30deg]
                opacity-80">
        </div>

        <!-- CAMERA -->
        <img src="/camera.png"
            class="absolute
            left-[150px]
            bottom-[-100px]
            w-[240px]
            md:w-[320px]
            z-30
            rotate-[-12deg]
            animate-float">

        <!-- QUESTION -->
        <img src="/question.png"
            class="absolute
            left-[130px]
            bottom-[200px]
            w-[200px]
            md:w-[300px]
            z-20
            animate-bounce-slow">

        <!-- RIGHT SIDE -->

        <!-- SPEAKER -->
        <img src="/speaker.png"
            class="absolute
            right-[-50px]
            top-[35%]
            w-[200px]
            md:w-[290px]
            z-30
            rotate-[-10deg]
            animate-float">

        <!-- RADIO -->
        <img src="/radio.png"
            class="absolute
            right-[-50px]
            bottom-[-100px]
            w-[260px]
            md:w-[430px]
            z-30
            rotate-[8deg]
            animate-float-slow">

        <!-- MUSIC -->
        <img src="/music.png"
            class="absolute
            right-[220px]
            bottom-[260px]
            w-[70px]
            md:w-[100px]
            opacity-80
            z-30
            animate-bounce-slow">

    </div>

    <div class="relative z-10 -mt-1">

        <div class="w-full
        h-[180px]
        md:h-[240px]
        bg-repeat-x
        bg-contain
        bg-top"
            style="background-image: url('/divider.png');">
        </div>

    </div>
    <!-- GALLERY SECTION -->
    {{-- <section class="relative overflow-hidden -mt-20 pt-24 pb-24 px-6 md:px-16"> --}}
    <section class="relative overflow-hidden -mt-60 pt-24 pb-24 px-6 md:px-16 z-0">
        <!-- Background Blur -->
        <div class="absolute inset-0 z-0">
            <img src="/bg-blue.png" class="w-full h-full object-cover blur-xl scale-110 opacity-40">

            <div class="absolute inset-0 bg-[#24669a]/80"></div>
        </div>

        <!-- CONTENT -->
        <div class="relative z-10 max-w-7xl mx-auto">

            <!-- TITLE -->
            <div class="text-center mb-16">

                <h2 class="text-4xl md:text-6xl font-black tracking-widest">
                    LINEUP ARTIST
                </h2>

                <p class="mt-4 text-gray-300 tracking-[4px] text-sm md:text-base">
                    SPECIAL PERFORMANCE AT INFOSIL FEST
                </p>

            </div>

            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- LEFT BIG -->
                <div class="relative group overflow-hidden rounded-[40px]">

                    <img src="/artist1.jpg"
                        class="w-full h-[620px] object-cover
                        transition duration-500
                        group-hover:scale-110">

                    <div class="absolute inset-0 bg-black/30"></div>

                    <div class="absolute bottom-0 p-8">
                        <h3 class="text-4xl font-black">
                            RUMAHSAKIT BAND
                        </h3>

                        <p class="text-gray-300 mt-2 tracking-wider">
                            EDM • LIVE PERFORMANCE
                        </p>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="flex flex-col gap-8">

                    <!-- TOP -->
                    <div class="relative group overflow-hidden rounded-[40px]">

                        <img src="/artist2.jpg"
                            class="w-full h-[290px] object-cover
                        transition duration-500
                        group-hover:scale-110">

                        <div class="absolute inset-0 bg-black/30"></div>

                        <div class="absolute bottom-0 p-6">
                            <h3 class="text-3xl font-black">
                                ....
                            </h3>
                        </div>

                    </div>

                    <!-- BOTTOM -->
                    <div class="relative group overflow-hidden rounded-[40px]">

                        <img src="/artist3.jpg"
                            class="w-full h-[290px] object-cover
                            transition duration-500
                            group-hover:scale-110">

                        <div class="absolute inset-0 bg-black/30"></div>

                        <div class="absolute bottom-0 p-6">
                            <h3 class="text-3xl font-black">
                                ....
                            </h3>
                        </div>

                    </div>

                </div>

            </div>

            <!-- CTA -->
            <div class="text-center mt-20">

                <h2 class="text-3xl md:text-5xl font-black tracking-wide mb-8">
                    SIAP MERIAHKAN MALAM TERBAIK?
                </h2>
                <a href="{{ route('tickets') }}"
                    class="relative
    inline-block
    overflow-hidden
    px-10 py-5
    rounded-full
    text-white
    text-lg md:text-2xl
    font-black
    tracking-widest
    border-2 border-white/20
    shadow-[0_10px_40px_rgba(0,0,0,0.5)]
    hover:scale-110
    transition duration-300">

                    <!-- BG IMAGE -->
                    <div class="absolute inset-0">
                        <img src="/bg-blue.png" class="w-full h-full object-cover opacity-90">
                    </div>

                    <!-- DARK OVERLAY -->
                    <div class="absolute inset-0 bg-black/30"></div>

                    <!-- TEXT -->
                    <span class="relative z-10">
                        BELI TIKET SEKARANG
                    </span>

                </a>

            </div>

        </div>

    </section>
    <!-- SPOTIFY SECTION -->
    <!-- SPOTIFY SECTION -->
    {{-- <section class="relative overflow-hidden -mt-10 pt-28 pb-24 px-6 md:px-16"> --}}
    <!-- SPOTIFY SECTION -->
    <section class="relative overflow-hidden pt-24 pb-24 px-6 md:px-16">

        <!-- BG -->
        <div class="absolute inset-0 z-0">

            <img src="/bg-blue.png" class="w-full h-full object-cover opacity-40">

            <div class="absolute inset-0 bg-[#0d2340]/75"></div>

        </div>

        <!-- DIVIDER -->
        {{-- <div class="absolute top-0 left-0 w-full z-20 overflow-hidden leading-none">

            <img src="/divider.png"
                class="w-full
            h-[45px]
            md:h-[70px]
            object-cover
            opacity-95
            block">

        </div> --}}

        <!-- CONTENT -->
        <div class="relative z-30 max-w-5xl mx-auto">

            <!-- TITLE -->
            <div class="text-center mb-12">

                <h2 class="text-4xl md:text-6xl font-black tracking-widest">
                    FEST PLAYLIST
                </h2>

                <p class="mt-4 text-gray-300 tracking-[4px] text-sm md:text-base">
                    DENGERIN VIBES INFOSIL FEST
                </p>

            </div>

            <!-- SPOTIFY EMBED -->
            <div
                class="rounded-[35px]
            overflow-hidden
            border border-white/10
            shadow-[0_20px_80px_rgba(0,0,0,0.6)]">

                <iframe style="border-radius:24px"
                    src="https://open.spotify.com/embed/playlist/37i9dQZF1DXcBWIGoYBM5M?utm_source=generator"
                    width="100%" height="500" frameBorder="0" allowfullscreen=""
                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy">
                </iframe>

            </div>

        </div>

    </section>
    {{-- <section class="relative py-24 px-6 md:px-16 overflow-hidden">

        <!-- Background -->
        <div class="absolute inset-0 z-0">

            <img src="/bg-blue.png" class="w-full h-full object-cover opacity-30 blur-xl">

            <div class="absolute inset-0 bg-black/70"></div>

        </div>

        <!-- CONTENT -->
        <div class="relative z-10 max-w-5xl mx-auto">

            <!-- TITLE -->
            <div class="text-center mb-12">

                <h2 class="text-4xl md:text-6xl font-black tracking-widest">
                    FEST PLAYLIST
                </h2>

                <p class="mt-4 text-gray-300 tracking-[4px] text-sm md:text-base">
                    DENGERIN VIBES INFOSIL FEST
                </p>

            </div>

            <!-- SPOTIFY CARD -->
            <div
                class="rounded-[40px]
            overflow-hidden
            border border-white/10
            shadow-[0_20px_80px_rgba(0,0,0,0.5)]
            backdrop-blur-md">

                <iframe style="border-radius:24px"
                    src="https://open.spotify.com/embed/playlist/37i9dQZF1DXcBWIGoYBM5M?utm_source=generator"
                    width="100%" height="500" frameBorder="0" allowfullscreen=""
                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy">
                </iframe>

            </div>

        </div>

    </section> --}}

    <script>
        document.addEventListener("mousemove", (e) => {
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            document.querySelectorAll(".parallax").forEach(el => {
                el.style.transform = `translate(${x * 20}px, ${y * 20}px)`;
            });
        });
    </script>
</body>

</html>
