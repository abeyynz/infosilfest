@extends('layouts.app')

@section('content')

<h2 class="text-xl font-bold mb-4">Admin - Events</h2>

<a href="{{ route('events.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
    + Tambah Event
</a>

<table class="mt-4 w-full bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Nama</th>
        <th class="p-2">Tanggal</th>
        <th class="p-2">Lokasi</th>
        <th class="p-2">Aksi</th>
    </tr>

    @foreach($events as $event)
    <tr>
        <td class="p-2">{{ $event->name }}</td>
        <td class="p-2">{{ $event->date }}</td>
        <td class="p-2">{{ $event->location }}</td>
        <td class="p-2 flex gap-2">
            <a href="{{ route('events.edit', $event->id) }}" class="text-blue-500">Edit</a>

            <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="text-red-500">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection
