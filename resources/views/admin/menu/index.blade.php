@extends('layouts.main')

@section('title', 'Menu')

@section('content')




<h1>Menu Items</h1>

<a href="/admin/menu/create">+ Add Item</a>
<hr>

@foreach($items as $item)
    <p>
        {{ $item->name }} -
        {{ $item->price }} EGP -
        {{ $item->menuCategory->name }}

        <a href="/admin/menu/{{ $item->id }}/edit">✏ Edit</a>

        <form action="/admin/menu/{{ $item->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">❌ Delete</button>
        </form>
    </p>
@endforeach
@endsection
