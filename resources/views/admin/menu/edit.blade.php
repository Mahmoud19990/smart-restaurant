@extends('layouts.main')

@section('title', 'Menu')

@section('content')





<h1>Edit Menu Item</h1>

{{-- Validation Errors --}}
@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="/admin/menu/{{ $item->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name"
           value="{{ old('name', $item->name) }}"><br><br>

    <input type="number" name="price"
           value="{{ old('price', $item->price) }}"><br><br>

    <select name="menu_category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('menu_category_id', $item->menu_category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Update</button>
</form>
