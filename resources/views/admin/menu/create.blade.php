@extends('layouts.main')

@section('title', 'Menu')

@section('content')




<h1>Add Menu Item</h1>

{{-- Validation Errors --}}
@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/admin/menu" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Item Name" value="{{ old('name') }}"><br><br>

    <input type="number" name="price" placeholder="Price" value="{{ old('price') }}"><br><br>

    <select name="menu_category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('menu_category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Save</button>
</form>
@endsection
