<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Order #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-lg">
            
            <h1 class="text-2xl font-bold mb-6 text-center">Complete Your Purchase</h1>

            <div class="mb-6 border rounded-lg p-4 bg-gray-50">
                <h2 class="font-semibold text-lg mb-2">Order Summary</h2>
                <p><span class="font-medium">Order ID:</span> #{{ $order->id }}</p>
                <p><span class="font-medium">Package:</span> {{ $order->package->name ?? 'N/A' }}</p>
                <p><span class="font-medium">Price:</span> ${{ number_format($order->total ?? 0, 2) }}</p>
                <p><span class="font-medium">Email:</span> {{ $order->email ?? 'N/A' }}</p>
            </div>

            <h2 class="font-semibold text-lg mb-4">Choose Payment Method</h2>

            <div class="flex flex-col gap-4">
                <!-- Stripe Payment Button -->
                <form action="{{ route('packages.pay.stripe', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition">
                        Pay with Stripe
                    </button>
                </form>

                <!-- PayPal Payment Button -->
                <form action="{{ route('packages.pay.paypal', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-3 rounded-lg transition">
                        Pay with PayPal
                    </button>
                </form>
            </div>

            <p class="text-sm text-gray-500 mt-6 text-center">
                By proceeding, you agree to our <a href="#" class="text-indigo-600 underline">Terms & Conditions</a>.
            </p>

        </div>
    </div>

</body>
</html>
