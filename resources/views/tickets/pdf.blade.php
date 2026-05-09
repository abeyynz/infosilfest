{{-- <!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tiket</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
        }

        .ticket {
            border: 2px dashed #000;
            padding: 20px;
        }
    </style>
</head>

<body>

    <div class="ticket">
        <h2>{{ $ticket->order->items->first()->ticket->event->name }}</h2>

        <p><strong>Nama:</strong> {{ $ticket->order->user->name }}</p>

        <p><strong>Kode Tiket:</strong> {{ $ticket->qr_code }}</p>

        <br>

        <div>
            {!! QrCode::size(150)->generate($ticket->qr_code) !!}
        </div>
        <img src="data:image/svg+xml;base64,{{ $qr }}">

        <p>Scan QR ini saat masuk venue</p>
    </div>

</body>

</html> --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket Konser</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #f3f4f6;
            padding: 20px;
            color: #111827;
        }

        .ticket {
            width: 100%;
            border: 1px solid #d1d5db;
            background: #ffffff;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .header p {
            margin-top: 8px;
            font-size: 12px;
        }

        .content {
            padding: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .label {
            width: 180px;
            font-size: 12px;
            color: #6b7280;
        }

        .value {
            font-size: 15px;
            font-weight: bold;
        }

        .ticket-code {
            margin-top: 10px;
            padding: 12px;
            border: 1px dashed #2563eb;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .qr-section {
            margin-top: 35px;
            text-align: center;
        }

        .scan-text {
            margin-top: 15px;
            font-size: 12px;
            color: #6b7280;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
        }
    </style>
</head>

<body>

    <div class="ticket">

        <div class="header">
            <h1>{{ $ticket->order->items->first()->ticket->event->name }}</h1>
            <p>E-TICKET RESMI</p>
        </div>

        <div class="content">

            <table>
                <tr>
                    <td class="label">Nama Pemesan</td>
                    <td class="value">{{ $ticket->order->user->name }}</td>
                </tr>

                <tr>
                    <td class="label">Status Tiket</td>
                    <td class="value">{{ strtoupper($ticket->status) }}</td>
                </tr>

                <tr>
                    <td class="label">Kode Tiket</td>
                    <td>
                        <div class="ticket-code">
                            {{ $ticket->qr_code }}
                        </div>
                    </td>
                </tr>
            </table>

            <div class="qr-section">

                {{-- JANGAN {!! $qr !!} --}}
                <img src="data:image/svg+xml;base64,{{ $qr }}" width="170">

                <div class="scan-text">
                    Tunjukkan QR Code ini saat memasuki venue acara
                </div>

            </div>

            <div class="footer">
                Tiket ini valid dan hanya dapat digunakan satu kali
            </div>

        </div>

    </div>

</body>

</html>
