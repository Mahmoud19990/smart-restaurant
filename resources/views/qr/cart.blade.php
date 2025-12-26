<h1>Cart - Table {{ $table }}</h1>

@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

@if(empty($cart))
    <p>No items added yet.</p>
    <a href="/qr/table/{{ $table }}">⬅ Back to Menu</a>
@else
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp

            @foreach($cart as $item)
                @php
                    $total = $item['quantity'] * $item['price'];
                    $grandTotal += $total;
                @endphp
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $item['price'] }} EGP</td>
                    <td>{{ $total }} EGP</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Total: {{ $grandTotal }} EGP</h3>

    <form action="/qr/table/{{ $table }}/order" method="POST">
        @csrf
        <button type="submit">Place Order</button>
    </form>

    <br>
    <a href="/qr/table/{{ $table }}">⬅ Back to Menu</a>
@endif
