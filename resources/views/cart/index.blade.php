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
        .icon-btn{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:999px;padding:0}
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
    @php
        $cartLines = \App\Support\CartPricing::lines($cart);
    @endphp
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="title mb-0">Cart</h3>
    </div>

    <div id="cart-alert-area"></div>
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
                <div id="cart-items-wrap">
                @forelse($cart as $i => $item)
                    @php
                        $line = $cartLines[$i] ?? \App\Support\CartPricing::line($cart, $i);
                        $lineSubtotal = $line['subtotal'];
                        $originalLineSubtotal = $line['original_subtotal'];
                        $coveredByPackageCode = $line['covered_by_package_code'];
                    @endphp
                    <div class="d-flex justify-content-between align-items-start py-3 {{ !$loop->last ? 'line' : '' }} gap-3 flex-wrap cart-item-row" data-index="{{ $i }}">
                        <div>
                            <div class="fw-semibold">{{ $item['name'] ?? ucfirst($item['type']) }}</div>
                            <div class="muted small text-uppercase">{{ $item['type'] }} • ID {{ $item['id'] }}</div>
                            <div class="small text-success mt-1 cart-covered-note {{ $coveredByPackageCode ? '' : 'd-none' }}">{{ $line['covered_qty'] }} covered by package code</div>
                            <div class="small text-muted mt-1 cart-charged-note {{ (($line['charged_qty'] ?? 0) > 0 && $coveredByPackageCode) ? '' : 'd-none' }}">{{ $line['charged_qty'] ?? 0 }} charged normally</div>
                            @if(($item['type'] ?? '') === 'package')
                                <div class="muted small mt-1">{{ $item['meta']['duration_months'] ?? '-' }} month(s), {{ $item['meta']['download_limit'] ?? '-' }} CV downloads</div>
                            @endif
                        </div>
                        <div class="text-end ms-auto d-flex align-items-center gap-2 flex-wrap justify-content-end">
                            <form method="POST" action="{{ route('cart.update') }}" class="d-flex align-items-center justify-content-end gap-2 mb-0 cart-update-form">
                                @csrf
                                <input type="hidden" name="index" value="{{ $i }}">
                                <div class="qty-box">
                                    <button type="button" class="qty-change-btn" data-delta="-1">-</button>
                                    <input type="number" min="1" name="qty" value="{{ $item['qty'] ?? 1 }}">
                                    <button type="button" class="qty-change-btn" data-delta="1">+</button>
                                </div>
                            </form>
                            <div class="text-end">
                                <div class="small text-muted text-decoration-line-through original-subtotal {{ $coveredByPackageCode ? '' : 'd-none' }}">${{ number_format($originalLineSubtotal, 2) }}</div>
                                <div class="fw-bold mb-0 item-subtotal">${{ number_format($lineSubtotal,2) }}</div>
                            </div>
                            <form method="POST" action="{{ route('cart.remove') }}" class="cart-remove-form mb-0">
                                @csrf
                                <input type="hidden" name="index" value="{{ $i }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger icon-btn" aria-label="Remove item" title="Remove item">🗑️</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-muted" id="empty-cart-message">Your cart is empty.</div>
                @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel p-4">
                <h5 class="mb-3">Cart Summary</h5>

                <hr>
                <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong id="cart-subtotal">${{ number_format($subtotal,2) }}</strong></div>
                <div class="d-flex justify-content-between mb-2"><span>Discount</span><strong id="cart-discount">- ${{ number_format($discount,2) }}</strong></div>
                <div class="d-flex justify-content-between mb-3"><span>Total</span><strong id="cart-total">${{ number_format($total,2) }}</strong></div>

                <a href="{{ route('checkout.index') }}" id="checkout-button" class="btn btn-primary w-100 {{ count($cart) ? '' : 'disabled' }}">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    function money(value) {
        return '$' + Number(value || 0).toFixed(2);
    }
    function showAlert(message, type) {
        var area = document.getElementById('cart-alert-area');
        if (!area) return;
        area.innerHTML = '<div class="alert alert-' + (type || 'success') + '">' + message + '</div>';
    }
    function updateSummary(data) {
        if (typeof data.subtotal !== 'undefined') document.getElementById('cart-subtotal').textContent = money(data.subtotal);
        if (typeof data.discount !== 'undefined') document.getElementById('cart-discount').textContent = '- ' + money(data.discount);
        if (typeof data.total !== 'undefined') document.getElementById('cart-total').textContent = money(data.total);
    }
	    function updateCheckoutState(cartEmpty) {
        var checkoutButton = document.getElementById('checkout-button');
        if (!checkoutButton) return;
        if (cartEmpty) checkoutButton.classList.add('disabled');
        else checkoutButton.classList.remove('disabled');
	    }
	    function updateLineDetails(row, data) {
	        if (!row) return;
	        var coveredNote = row.querySelector('.cart-covered-note');
	        var chargedNote = row.querySelector('.cart-charged-note');
	        var originalSubtotal = row.querySelector('.original-subtotal');
	        var covered = Number(data.coveredQty || 0);
	        var charged = Number(data.chargedQty || 0);
	        var hasCoverage = !!data.coveredByPackageCode && covered > 0;

	        if (coveredNote) {
	            coveredNote.textContent = covered + ' covered by package code';
	            coveredNote.classList.toggle('d-none', !hasCoverage);
	        }
	        if (chargedNote) {
	            chargedNote.textContent = charged + ' charged normally';
	            chargedNote.classList.toggle('d-none', !(hasCoverage && charged > 0));
	        }
	        if (originalSubtotal) {
	            originalSubtotal.textContent = money(data.originalItemSubtotal || 0);
	            originalSubtotal.classList.toggle('d-none', !hasCoverage);
	        }
	    }
	    function sendForm(form) {
        return fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(form)
        }).then(function (response) { return response.json(); });
    }
    document.querySelectorAll('.qty-change-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var form = button.closest('.cart-update-form');
            var input = form.querySelector('input[name="qty"]');
            var current = Math.max(1, parseInt(input.value || '1', 10));
            var next = Math.max(1, current + parseInt(button.dataset.delta || '0', 10));
            if (next === current) return;
            input.value = next;
            sendForm(form).then(function (data) {
                if (!data.ok) throw new Error(data.message || 'Unable to update cart.');
                input.value = data.qty || next;
	                var row = form.closest('.cart-item-row');
	                if (row && row.querySelector('.item-subtotal')) row.querySelector('.item-subtotal').textContent = money(data.itemSubtotal || 0);
	                updateLineDetails(row, data);
	                updateSummary(data);
                updateCheckoutState(!!data.cartEmpty);
            }).catch(function (error) {
                input.value = current;
                showAlert(error.message || 'Unable to update cart.', 'danger');
            });
        });
    });
    document.querySelectorAll('.cart-remove-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            sendForm(form).then(function (data) {
                if (!data.ok) throw new Error(data.message || 'Unable to remove item.');
                var row = form.closest('.cart-item-row');
                if (row) row.remove();
                updateSummary(data);
                updateCheckoutState(!!data.cartEmpty);
                if (data.cartEmpty) {
                    var wrap = document.getElementById('cart-items-wrap');
                    if (wrap) wrap.innerHTML = '<div class="text-muted" id="empty-cart-message">Your cart is empty.</div>';
                }
            }).catch(function (error) {
                showAlert(error.message || 'Unable to remove item.', 'danger');
            });
        });
    });
})();
</script>
</body>
</html>
