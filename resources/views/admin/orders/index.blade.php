<h1>Orders</h1>

@foreach($orders as $order)
    <div style="border:1px solid #000; padding:10px; margin-bottom:15px;">
        <h3>
            Order #{{ $order->id }} |
            Table: {{ $order->table->table_number }} |
            Status: {{ strtoupper($order->status) }}
        </h3>

        <ul>
            @foreach($order->items as $item)
                <li>
                    {{ $item->menuItem->name }}
                    ({{ $item->quantity }})
                </li>
            @endforeach
        </ul>

        <form action="/admin/orders/{{ $order->id }}/status" method="POST">
            @csrf
            <select name="status">
                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Done</option>
            </select>
            <button type="submit">Update Status</button>
        </form>
    </div>
@endforeach
