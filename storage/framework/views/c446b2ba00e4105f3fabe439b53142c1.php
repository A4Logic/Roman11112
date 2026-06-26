<?php
    $cart = session('cart', []);
    $cartCount = collect($cart)->sum(function ($item) { return (int) ($item['qty'] ?? 1); });
    $cartLines = \App\Support\CartPricing::lines($cart);
    $cartTotal = \App\Support\CartPricing::subtotal($cart);
?>

<li class="nav-item header_icon cart-hover header-cart" style="position:relative;">
    <a class="nav-link" href="<?php echo e(route('cart.index')); ?>" style="position:relative; display:inline-block;">
        <img class="logo_white" src="<?php echo e(asset('images/ico_shopB.svg')); ?>" alt="">
        <img style="display:none;" class="logo_black" src="<?php echo e(asset('images/ico_shopB.svg')); ?>" alt="">
        <span class="cart-count-badge">
            <?php echo e($cartCount); ?>

        </span>
    </a>

    <div class="cart-dropdown">
        <div class="cart-dropdown-header">
            <span>Cart</span>
            <strong><?php echo e($cartCount); ?></strong>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $line = $cartLines[$i] ?? \App\Support\CartPricing::line($cart, $i);
                $lineSubtotal = $line['subtotal'];
                $unitPrice = $line['unit_price'];
                $coveredByPackageCode = $line['covered_by_package_code'];
            ?>
            <div class="cart-dropdown-item" data-index="<?php echo e($i); ?>">
                <?php
                    $itemImage = $item['image'] ?? ($item['meta']['image'] ?? null);
                ?>
                <?php if(!empty($itemImage)): ?>
                    <img src="<?php echo e(asset($itemImage)); ?>" alt="">
                <?php endif; ?>

                <div class="cart-dropdown-info">
                    <strong><?php echo e($item['name'] ?? 'Product'); ?></strong>
                    <small>
                        <?php if(isset($item['price'])): ?>
                            <span class="mini-cart-unit-price">$<?php echo e(number_format($unitPrice, 2)); ?> each</span>
                            <span class="mini-cart-item-total">$<?php echo e(number_format($lineSubtotal, 2)); ?></span>
                        <?php endif; ?>
                    </small>
                    <div class="small text-success mini-cart-covered-note <?php echo e($coveredByPackageCode ? '' : 'd-none'); ?>"><?php echo e($line['covered_qty']); ?> covered by code</div>
                    <div class="small text-muted mini-cart-charged-note <?php echo e((($line['charged_qty'] ?? 0) > 0 && $coveredByPackageCode) ? '' : 'd-none'); ?>"><?php echo e($line['charged_qty'] ?? 0); ?> charged</div>

                    <div class="mini-cart-actions">
                        <form method="POST" action="<?php echo e(route('cart.update')); ?>" class="mini-cart-update-form">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="index" value="<?php echo e($i); ?>">
                            <button type="button" class="mini-cart-qty-btn" data-delta="-1" aria-label="Decrease quantity">-</button>
                            <input type="number" min="1" name="qty" value="<?php echo e($item['qty'] ?? 1); ?>" aria-label="Quantity">
                            <button type="button" class="mini-cart-qty-btn" data-delta="1" aria-label="Increase quantity">+</button>
                        </form>

                        <form method="POST" action="<?php echo e(route('cart.remove')); ?>" class="mini-cart-remove-form">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="index" value="<?php echo e($i); ?>">
                            <button type="submit" class="mini-cart-remove-btn" aria-label="Remove item">x</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="cart-empty">Cart is empty</p>
        <?php endif; ?>

        <?php if($cartCount > 0): ?>
            <div class="mini-cart-total">
                <span>Total</span>
                <strong>$<?php echo e(number_format($cartTotal, 2)); ?></strong>
            </div>
            <a href="<?php echo e(route('cart.index')); ?>" class="cart-view-btn">
                View Cart
            </a>
        <?php endif; ?>
    </div>
</li>
<?php /**PATH /home/u543344832/domains/digiwised.com/public_html/laravelcart/resources/views/components/header-cart.blade.php ENDPATH**/ ?>