@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Tambah Event</h2>

<form action="{{ route('events.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Nama Event" class="border p-2 w-full mb-3">

    <input type="datetime-local" name="date" class="border p-2 w-full mb-3">

    <input type="text" name="location" placeholder="Lokasi" class="border p-2 w-full mb-3">

    <button class="bg-green-500 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>

@endsection
