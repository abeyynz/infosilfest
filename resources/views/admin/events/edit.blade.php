@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Edit Event</h2>

<form action="{{ route('events.update', $event->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $event->name }}" class="border p-2 w-full mb-3">

    <input type="datetime-local" name="date" value="{{ $event->date }}" class="border p-2 w-full mb-3">

    <input type="text" name="location" value="{{ $event->location }}" class="border p-2 w-full mb-3">

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>

@endsection
