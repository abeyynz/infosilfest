<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scan Tiket</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: sans-serif;
            overflow-x: hidden;
        }

        #reader {
            width: 100% !important;
            border: none !important;
            background: transparent !important;
        }

        #reader video {
            width: 100% !important;
            height: auto !important;
            border-radius: 24px;
            object-fit: cover;
        }

        #reader__scan_region {
            background: transparent !important;
        }

        #reader img {
            max-width: 100% !important;
        }

        #reader button {
            width: 100%;
            margin-top: 12px !important;
            background: #06b6d4 !important;
            color: white !important;
            border: none !important;
            border-radius: 999px !important;
            padding: 12px 18px !important;
            font-weight: bold !important;
        }

        #reader select {
            width: 100% !important;
            background: rgba(255, 255, 255, 0.08) !important;
            color: white !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 14px !important;
            padding: 12px !important;
            margin-bottom: 12px !important;
        }

        #reader span,
        #reader a {
            color: white !important;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-black via-slate-950 to-cyan-950 text-white">

    <!-- BACKGROUND GLOW -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">

        <div
            class="
            absolute
            top-[-120px]
            left-[-120px]
            w-[320px]
            h-[320px]
            bg-cyan-500/20
            blur-3xl
            rounded-full">
        </div>

        <div
            class="
            absolute
            bottom-[-120px]
            right-[-120px]
            w-[320px]
            h-[320px]
            bg-blue-500/20
            blur-3xl
            rounded-full">
        </div>

    </div>

    <div class="relative z-10 px-4 py-10 sm:py-16">

        <div class="max-w-4xl mx-auto">

            <!-- HEADER -->
            <div class="text-center mb-10">

                <h1
                    class="
                    text-4xl
                    sm:text-5xl
                    md:text-6xl
                    font-black
                    tracking-[0.2em]
                    mb-4">

                    SCAN TIKET

                </h1>

                <p class="text-gray-400 max-w-xl mx-auto text-sm sm:text-base">
                    Scan QR Code pengunjung untuk melakukan validasi tiket masuk event
                </p>

            </div>

            <!-- ALERT -->
            @if (session('error'))
                <div
                    class="
                    mb-6
                    bg-red-500/10
                    border border-red-500/30
                    text-red-300
                    rounded-2xl
                    p-4
                    text-center">

                    {{ session('error') }}

                </div>
            @endif

            @if (session('success'))
                <div
                    class="
                    mb-6
                    bg-green-500/10
                    border border-green-500/30
                    text-green-300
                    rounded-2xl
                    p-4
                    text-center">

                    {{ session('success') }}

                </div>
            @endif

            <!-- CARD -->
            <div
                class="
                bg-white/5
                border border-white/10
                backdrop-blur-2xl
                rounded-[32px]
                p-4
                sm:p-8
                shadow-2xl">

                <!-- TITLE -->
                <div class="text-center mb-8">

                    <h2 class="text-2xl sm:text-3xl font-black mb-3">
                        QR SCANNER
                    </h2>

                    <p class="text-gray-400 text-sm">
                        Arahkan kamera ke QR Code tiket
                    </p>

                </div>

                <!-- QR READER -->
                <div class="flex justify-center">

                    <div
                        class="
                        w-full
                        max-w-md
                        overflow-hidden
                        rounded-[28px]
                        border border-cyan-500/20
                        bg-black/40
                        p-2">

                        <div id="reader"></div>

                    </div>

                </div>

                <!-- INFO -->
                <div
                    class="
                    grid
                    grid-cols-1
                    sm:grid-cols-3
                    gap-4
                    mt-8">


                </div>

            </div>

        </div>

    </div>

    <form method="POST" action="/scan" id="scan-form">
        @csrf
        <input type="hidden" name="qr_code" id="qr_code">
    </form>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        let isScanning = false;

        function onScanSuccess(decodedText, decodedResult) {

            if (isScanning) return;

            isScanning = true;

            console.log(decodedText);

            // kalau QR berupa URL
            let qrCode = decodedText;

            // ambil bagian terakhir URL
            if (decodedText.includes('/')) {

                let parts = decodedText.split('/');

                qrCode = parts[parts.length - 1];
            }

            document.getElementById('qr_code').value = qrCode;

            document.getElementById('scan-form').submit();
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,

                qrbox: function(viewfinderWidth, viewfinderHeight) {

                    let minEdge = Math.min(viewfinderWidth, viewfinderHeight);

                    let qrboxSize = Math.floor(minEdge * 0.7);

                    return {
                        width: qrboxSize,
                        height: qrboxSize
                    };
                }
            },
            false
        );

        html5QrcodeScanner.render(onScanSuccess);
    </script>

</body>

</html>
