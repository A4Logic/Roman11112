<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        body{background:#f4f6fb}
        .checkout-wrap{max-width:1100px}
        .panel{background:#fff;border-radius:16px;box-shadow:0 8px 24px rgba(16,24,40,.08);border:1px solid #eef1f7}
        .line{border-bottom:1px solid #eef1f7}
        .muted{color:#6b7280}
        .title{font-weight:700}
        .qty-box{display:inline-flex;align-items:center;border:1px solid #dbe1ea;border-radius:999px;overflow:hidden;background:#fff}
        .qty-box button{width:34px;height:34px;border:0;background:#f8fafc;font-weight:700}
        .qty-box input{width:52px;height:34px;border:0;text-align:center;outline:none}
    </style>
</head>
<body>
<div class="header_sec" style="margin-bottom: 10px;">
    <nav class="navbar navbar-expand-md">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="/"><img class="logo_white" src="{{ asset('images/logo.svg') }}" alt="Logo" /></a>
            <a href="{{ url('/template') }}" class="btn btn-outline-secondary btn-sm">Continue Shopping</a>
        </div>
    </nav>
</div>

<div class="container py-5 checkout-wrap">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="title mb-0">Cart</h3>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger mb-3">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panel p-4">
                <h5 class="mb-3">Cart Items</h5>
                @forelse($cart as $i => $item)
                    <div class="d-flex justify-content-between align-items-start py-3 {{ !$loop->last ? 'line' : '' }} gap-3 flex-wrap">
                        <div>
                            <div class="fw-semibold">{{ $item['name'] ?? ucfirst($item['type']) }}</div>
                            <div class="muted small text-uppercase">{{ $item['type'] }} • ID {{ $item['id'] }}</div>
                            @if(($item['type'] ?? '') === 'package')
                                <div class="muted small mt-1">{{ $item['meta']['duration_months'] ?? '-' }} month(s), {{ $item['meta']['download_limit'] ?? '-' }} CV downloads</div>
                            @endif
                        </div>
                        <div class="text-end ms-auto">
                            <form method="POST" action="{{ route('cart.update') }}" class="d-flex align-items-center justify-content-end gap-2 mb-2">
                                @csrf
                                <input type="hidden" name="index" value="{{ $i }}">
                                <div class="qty-box">
                                    <button type="button" onclick="changeQty(this,-1)">-</button>
                                    <input type="number" min="1" name="qty" value="{{ $item['qty'] ?? 1 }}">
                                    <button type="button" onclick="changeQty(this,1)">+</button>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Update</button>
                            </form>
                            <div class="fw-bold mb-2">${{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? 1),2) }}</div>
                            <form method="POST" action="{{ route('cart.remove') }}">
                                @csrf
                                <input type="hidden" name="index" value="{{ $i }}">
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-muted">Your cart is empty.</div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel p-4">
                <h5 class="mb-3">Cart Summary</h5>

                <label class="form-label">Package Code</label>
                <form method="POST" action="{{ route('cart.applyCode') }}" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="text" name="code" class="form-control" placeholder="Enter package/redeem code" value="{{ old('code', $appliedCode) }}">
                    <button class="btn btn-outline-primary">Apply</button>
                </form>
                @if($appliedCode)
                    <div class="small text-success mb-3">Package code applied: <strong>{{ $appliedCode }}</strong></div>
                @endif

                <label class="form-label">Discount Code</label>
                <form method="POST" action="{{ route('cart.applyCoupon') }}" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="text" name="coupon" class="form-control" placeholder="Enter coupon code" value="{{ old('coupon', $appliedCoupon) }}">
                    <button class="btn btn-outline-dark">Apply</button>
                </form>
                @if($appliedCoupon)
                    <div class="small text-success mb-3">Coupon applied: <strong>{{ $appliedCoupon }}</strong></div>
                @endif

                <hr>
                <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong>${{ number_format($subtotal,2) }}</strong></div>
                <div class="d-flex justify-content-between mb-2"><span>Discount</span><strong>- ${{ number_format($discount,2) }}</strong></div>
                <div class="d-flex justify-content-between mb-3"><span>Total</span><strong>${{ number_format($total,2) }}</strong></div>

                <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 {{ count($cart) ? '' : 'disabled' }}">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</div>
<script>
function changeQty(button, delta) {
    const input = button.parentElement.querySelector('input[name="qty"]');
    const next = Math.max(1, parseInt(input.value || '1', 10) + delta);
    input.value = next;
}
</script>
</body>
</html>
