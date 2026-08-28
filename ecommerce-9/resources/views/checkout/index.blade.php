<x-template title="Checkout">
    <div class="container my-4">
        <div class="row">
            <div class="col-12">
                <h1>Checkout</h1>
                <p>Review your order and proceed to payment.</p>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $cartItem)
                            <tr>
                                <td>{{ $cartItem->product->name }}</td>
                                <td>{{ $cartItem->quantity }}</td>
                                <td>Rp{{ number_format($cartItem->product->price, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($cartItem->product->price * $cartItem->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p>Total: Rp{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 0, ',', '.') }}</p>
                <form action="{{ route('checkout.process') }}" method="POST" style="max-width: 500px;">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', Auth::user()->phone) }}" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="address">Shipping Address</label>
                        <input type="text" name="address" id="address" value="{{ old('address', Auth::user()->address) }}" class="form-control" required>
                    </div>
                    {{-- Payment method selection --}}
                    <div class="form-group mb-3">
                        <label for="payment_method">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-control" required>
                            <option value="">Select Payment Method</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="cod">Cash on Delivery</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Proceed to Payment</button>
                </form>
            </div>
        </div>
    </div>
</x-template>