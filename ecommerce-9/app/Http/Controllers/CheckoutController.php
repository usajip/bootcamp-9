<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())->get();
        return view('checkout.index', compact('cartItems'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'payment_method' => 'required|string|in:bank_transfer,cod',
        ]);

        $cartItems = CartItem::where('user_id', Auth::id())->get();

        $order = new Order;
        $order->order_number = uniqid('ORD-').time();
        $order->user_id = Auth::id();
        $order->customer_name = $request->name;
        $order->customer_phone = $request->phone;
        $order->customer_address = $request->address;
        $order->total_amount = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        $order->payment_method = $request->payment_method;
        $order->status = 'pending'; // You can set the initial status of the order here
        $order->save();

        // Order Items
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->price,
            ]);
        }

        CartItem::where('user_id', Auth::id())->delete();

        return redirect()->route('orders.show', $order->order_number)->with('success', 'Order placed successfully!');
    }
}
