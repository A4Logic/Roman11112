@php
    $cart = session('cart', []);
    $cartCount = collect($cart)->sum(function ($item) { return (int) ($item['qty'] ?? 1); });
    $cartLines = \App\Support\CartPricing::lines($cart);
    $cartTotal = \App\Support\CartPricing::subtotal($cart);
@endphp

<li class="nav-item header_icon cart-hover header-cart" style="position:relative;">
    <a class="nav-link" href="{{ route('cart.index') }}" style="position:relative; display:inline-block;">
        <img class="logo_white" src="{{ asset('images/ico_shopB.svg') }}" alt="">
        <img style="display:none;" class="logo_black" src="{{ asset('images/ico_shopB.svg') }}" alt="">
        <span class="cart-count-badge">
            {{ $cartCount }}
        </span>
    </a>

    <div class="cart-dropdown">
        <div class="cart-dropdown-header">
            <span>Cart</span>
            <strong>{{ $cartCount }}</strong>
        </div>

        @forelse($cart as $i => $item)
            @php
                $line = $cartLines[$i] ?? \App\Support\CartPricing::line($cart, $i);
                $lineSubtotal = $line['subtotal'];
                $unitPrice = $line['unit_price'];
                $coveredByPackageCode = $line['covered_by_package_code'];
            @endphp
            <div class="cart-dropdown-item" data-index="{{ $i }}">
                @php
                    $itemImage = $item['image'] ?? ($item['meta']['image'] ?? null);
                @endphp
                @if(!empty($itemImage))
                    <img src="{{ asset($itemImage) }}" alt="">
                @endif

                <div class="cart-dropdown-info">
                    <strong>{{ $item['name'] ?? 'Product' }}</strong>
                    <small>
                        @if(isset($item['price']))
                            <span class="mini-cart-unit-price">${{ number_format($unitPrice, 2) }} each</span>
                            <span class="mini-cart-item-total">${{ number_format($lineSubtotal, 2) }}</span>
                        @endif
                    </small>
                    <div class="small text-success mini-cart-covered-note {{ $coveredByPackageCode ? '' : 'd-none' }}">{{ $line['covered_qty'] }} covered by code</div>
                    <div class="small text-muted mini-cart-charged-note {{ (($line['charged_qty'] ?? 0) > 0 && $coveredByPackageCode) ? '' : 'd-none' }}">{{ $line['charged_qty'] ?? 0 }} charged</div>

                    <div class="mini-cart-actions">
                        <form method="POST" action="{{ route('cart.update') }}" class="mini-cart-update-form">
                            @csrf
                            <input type="hidden" name="index" value="{{ $i }}">
                            <button type="button" class="mini-cart-qty-btn" data-delta="-1" aria-label="Decrease quantity">-</button>
                            <input type="number" min="1" name="qty" value="{{ $item['qty'] ?? 1 }}" aria-label="Quantity">
                            <button type="button" class="mini-cart-qty-btn" data-delta="1" aria-label="Increase quantity">+</button>
                        </form>

                        <form method="POST" action="{{ route('cart.remove') }}" class="mini-cart-remove-form">
                            @csrf
                            <input type="hidden" name="index" value="{{ $i }}">
                            <button type="submit" class="mini-cart-remove-btn" aria-label="Remove item">x</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="cart-empty">Cart is empty</p>
        @endforelse

        @if($cartCount > 0)
            <div class="mini-cart-total">
                <span>Total</span>
                <strong>${{ number_format($cartTotal, 2) }}</strong>
            </div>
            <a href="{{ route('cart.index') }}" class="cart-view-btn">
                View Cart
            </a>
        @endif
    </div>
</li>
