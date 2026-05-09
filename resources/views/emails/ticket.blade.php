<h2>Tiket Konser</h2>

<p>Halo {{ $ticket->order->user->name }}</p>

<p>Berikut tiket kamu:</p>

<p><strong>Kode:</strong> {{ $ticket->qr_code }}</p>

<img src="data:image/svg+xml;base64,{{ $qr }}">

<p>Tunjukkan QR ini saat masuk</p>
