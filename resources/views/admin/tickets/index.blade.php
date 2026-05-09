@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Admin - Tickets</h2>

<a href="{{ route('tickets.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
    + Tambah Ticket
</a>

<table class="mt-4 w-full bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Event</th>
        <th class="p-2">Nama</th>
        <th class="p-2">Harga</th>
        <th class="p-2">Stock</th>
        <th class="p-2">Aksi</th>
    </tr>

    @foreach($tickets as $ticket)
    <tr>
        <td class="p-2">{{ $ticket->event->name }}</td>
        <td class="p-2">{{ $ticket->name }}</td>
        <td class="p-2">Rp {{ number_format($ticket->price) }}</td>
        <td class="p-2">{{ $ticket->stock }}</td>
        <td class="p-2 flex gap-2">
            <a href="{{ route('tickets.edit', $ticket->id) }}" class="text-blue-500">Edit</a>

            <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="text-red-500">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection
