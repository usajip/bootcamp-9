<x-template title="Shopping Cart">
    <div class="container my-4">
        <div class="row">
            <div class="col-12">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('errors'))
                    <div class="alert alert-danger">
                        <ul>
                            @foreach(session('errors')->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="col-12">
                <h1>Shopping Cart</h1>
                @php
                    $cart_empty = $cartItems->isEmpty();
                @endphp
                @if($cart_empty)
                    <p>Your cart is empty.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">Continue Shopping</a>
                @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $cartItem)
                                <tr>
                                    <td>{{ $cartItem->product->name }}</td>
                                    <td>
                                        <form action="{{ route('carts.update', $cartItem->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $cartItem->quantity }}" min="1" class="form-control" style="width: 80px; display: inline-block;"/>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </form>
                                    </td>
                                    <td>Rp{{ number_format($cartItem->product->price, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($cartItem->product->price * $cartItem->quantity, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('carts.destroy', $cartItem->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this item from the cart?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <div class="col-12 d-flex justify-content-between">
                @if(!$cart_empty)
                <div>
                    <a href="{{ route('home') }}" class="btn btn-primary">Continue Shopping</a>
                </div>
                <div>
                    {{-- Summary Carts Content before checkout --}}
                    <p>Total: Rp{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 0, ',', '.') }}</p>
                    <a href="{{ route('checkout.index') }}" class="btn btn-success">Proceed to Checkout</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-template>