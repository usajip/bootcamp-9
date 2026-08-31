<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('user', 'orderItems.product')
                    ->withCount('orderItems');
        if(Auth::user()->role === 'user') {
            $orders->where('user_id', Auth::id());
        }
        $orders = $orders->orderBy('created_at', 'desc')
                    ->paginate(10);
        return view('dashboards.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($order_number)
    {
        $order = Order::with('user', 'orderItems.product')
                    ->where('order_number', $order_number)
                    ->firstOrFail();
        return view('dashboards.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,canceled',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->route('orders.show', $order->order_number)
                         ->with('success', 'Order status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //if order has orderItems
        if($order->orderItems()->count() > 0) {
           OrderItem::where('order_id', $order->id)->delete();
        }
        
        $order->delete();
        return redirect()->route('orders.index')
                         ->with('success', 'Order deleted successfully.');
        
    }
}
