<x-app-layout title="Orders Detail">
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Orders Detail') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Order Details</h3>
                    <div class="mt-4">
                        <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                        <p><strong>Customer Name:</strong> {{ $order->customer_name }}</p>
                        <p><strong>Customer Phone:</strong> {{ $order->customer_phone }}</p>
                        <p><strong>Customer Address:</strong> {{ $order->customer_address }}</p>
                        <p><strong>Total Amount:</strong> Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                        @if(Auth::user()->role === 'admin')
                        <form method="POST" action="{{ route('orders.update', $order) }}">
                            @csrf
                            @method('PUT')
                            <p><strong>Status:</strong>
                                <select name="status" class="border-gray-300 rounded-md shadow-sm">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="canceled" {{ $order->status === 'canceled' ? 'selected' : '' }}>Canceled</option>
                                </select>
                            </p>
                            <button type="submit" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded-md">Update Status</button>
                        </form>
                        @else
                            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                        @endif
                    </div>
                    <h3 class="text-lg font-medium leading-6 text-gray-900 mt-6">Order Items</h3>
                    <div class="mt-4">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($order->orderItems as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->product->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->quantity }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Whatsapp button form payment confirmation --}}
                    @php
                        $whatsappMessage = "Hello, I have completed the payment for order " . $order->order_number . ".";
                        $wa_number = '1234567890';
                        $whatsappUrl = "https://wa.me/" . $wa_number . "?text=" . urlencode($whatsappMessage);
                    @endphp
                    <a href="{{ $whatsappUrl }}" class="mt-4 inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Confirm Payment via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
