<?php

namespace App\Http\Controllers;
  use Illuminate\Http\Request;
use App\Models\Table;
use App\Models\MenuItem;

use App\Models\Order;
use App\Models\OrderItem;

class QrController extends Controller
{
    public function showMenu(Table $table)
    {
        $items = MenuItem::with('menuCategory')->get();

        return view('qr.menu', compact('table', 'items'));
    }


public function addToCart(Request $request, $table, $item)
{
    $cart = session()->get('cart_' . $table, []);

    if (isset($cart[$item])) {
        $cart[$item]['quantity']++;
    } else {
        $menuItem = MenuItem::findOrFail($item);
        $cart[$item] = [
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1
        ];
    }

    session()->put('cart_' . $table, $cart);

    return back();
}
public function viewCart($table)
{
    $cart = session()->get('cart_' . $table, []);
    return view('qr.cart', compact('cart', 'table'));
}

public function placeOrder($table)
{
    $cart = session()->get('cart_' . $table);

    if (!$cart) {
        return redirect()->back();
    }

    $order = Order::create([
        'table_id' => $table,
        'status' => 'pending'
    ]);

    foreach ($cart as $itemId => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $itemId,
            'quantity' => $item['quantity']
        ]);
    }

    session()->forget('cart_' . $table);

    return redirect('/qr/table/' . $table)
           ->with('success', 'Order placed successfully!');
}

}
