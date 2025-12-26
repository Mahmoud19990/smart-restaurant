<h1>Menu - {{ $table->table_number }}</h1>

@foreach($items as $item)
    <p>
        <strong>{{ $item->name }}</strong><br>
        {{ $item->price }} EGP<br>
        <small>{{ $item->menuCategory->name }}</small>
    </p>

    <form action="/qr/table/{{ $table->id }}/add/{{ $item->id }}" method="POST">
        @csrf
        <button type="submit">➕ Add</button>
    </form>

    <hr>
@endforeach
