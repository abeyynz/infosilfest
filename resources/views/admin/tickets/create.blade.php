@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Tambah Ticket</h2>

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <select name="event_id" class="border p-2 w-full mb-3">
        <option value="">Pilih Event</option>
        @foreach($events as $event)
            <option value="{{ $event->id }}">{{ $event->name }}</option>
        @endforeach
    </select>

    <input type="text" name="name" placeholder="Nama Ticket (VIP, Regular)" class="border p-2 w-full mb-3">

    <input type="number" name="price" placeholder="Harga" class="border p-2 w-full mb-3">

    <input type="number" name="stock" placeholder="Stock" class="border p-2 w-full mb-3">

    <button class="bg-green-500 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>

@endsection
