@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Edit Ticket</h2>

<form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
    @csrf
    @method('PUT')

    <select name="event_id" class="border p-2 w-full mb-3">
        @foreach($events as $event)
            <option value="{{ $event->id }}" {{ $ticket->event_id == $event->id ? 'selected' : '' }}>
                {{ $event->name }}
            </option>
        @endforeach
    </select>

    <input type="text" name="name" value="{{ $ticket->name }}" class="border p-2 w-full mb-3">

    <input type="number" name="price" value="{{ $ticket->price }}" class="border p-2 w-full mb-3">

    <input type="number" name="stock" value="{{ $ticket->stock }}" class="border p-2 w-full mb-3">

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>

@endsection
