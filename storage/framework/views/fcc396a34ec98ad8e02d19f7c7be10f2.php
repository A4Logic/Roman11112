<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
    <style>
        body{background:#f4f6fb}
        .checkout-wrap{max-width:1100px}
        .panel{background:#fff;border-radius:16px;box-shadow:0 8px 24px rgba(16,24,40,.08);border:1px solid #eef1f7}
        .line{border-bottom:1px solid #eef1f7}
        .muted{color:#6b7280}
        .title{font-weight:700}
    </style>
</head>
<body>
<div class="header_sec" style="margin-bottom: 10px;">
    <nav class="navbar navbar-expand-md">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="/"><img class="logo_white" src="<?php echo e(asset('images/logo.svg')); ?>" alt="Logo" /></a>
            <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-dark btn-sm">Back to Cart</a>
        </div>
    </nav>
</div>

<div class="container py-5 checkout-wrap">
    <?php
        $cartLines = \App\Support\CartPricing::lines($cart);
    ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="title mb-0">Checkout</h3>
    </div>

    <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="alert alert-danger"><?php echo e(session('error')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div id="checkout-message"></div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panel p-4 mb-4">
                <h5 class="mb-3">Order Items</h5>
                <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $line = $cartLines[$i] ?? \App\Support\CartPricing::line($cart, $i);
                        $lineSubtotal = $line['subtotal'];
                        $originalLineSubtotal = $line['original_subtotal'];
                        $coveredByPackageCode = $line['covered_by_package_code'];
                    ?>
                    <div class="d-flex justify-content-between align-items-start py-3 <?php echo e(!$loop->last ? 'line' : ''); ?>">
                        <div>
                            <div class="fw-semibold"><?php echo e($item['name'] ?? ucfirst($item['type'])); ?></div>
                            <div class="muted small text-uppercase"><?php echo e($item['type']); ?> • ID <?php echo e($item['id']); ?></div>
                            <?php if($coveredByPackageCode): ?>
                                <div class="small text-success mt-1"><?php echo e($line['covered_qty']); ?> covered by package code</div>
                            <?php endif; ?>
                            <?php if(($line['charged_qty'] ?? 0) > 0 && $coveredByPackageCode): ?>
                                <div class="small text-muted mt-1"><?php echo e($line['charged_qty']); ?> charged normally</div>
                            <?php endif; ?>
                            <?php if(($item['type'] ?? '') === 'package'): ?>
                                <div class="muted small mt-1"><?php echo e($item['meta']['duration_months'] ?? '-'); ?> month(s), <?php echo e($item['meta']['download_limit'] ?? '-'); ?> CV downloads</div>
                            <?php endif; ?>
                        </div>
                        <div class="text-end">
                            <?php if($coveredByPackageCode): ?>
                                <div class="small text-muted text-decoration-line-through">$<?php echo e(number_format($originalLineSubtotal, 2)); ?></div>
                            <?php endif; ?>
                            <div class="fw-bold">$<?php echo e(number_format($lineSubtotal, 2)); ?></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel p-4 mb-4">
                <h5 class="mb-3">Apply Codes</h5>
                <label class="form-label">Package Code</label>
                <form method="POST" action="<?php echo e(route('cart.applyCode')); ?>" class="d-flex gap-2 mb-3">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="code" class="form-control" placeholder="Enter package/redeem code" value="<?php echo e(old('code', session('applied_code') ?: session('redeem_code'))); ?>">
                    <button class="btn btn-outline-primary">Apply</button>
                </form>
                <?php if(session('applied_code') || session('redeem_code')): ?>
                    <div class="small text-success mt-2 mb-3">Package code applied: <strong><?php echo e(session('applied_code') ?: session('redeem_code')); ?></strong></div>
                <?php endif; ?>

                <label class="form-label">Discount Code</label>
                <form method="POST" action="<?php echo e(route('cart.applyCoupon')); ?>" class="d-flex gap-2">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="coupon" class="form-control" placeholder="Enter coupon code" value="<?php echo e(old('coupon', session('applied_coupon'))); ?>">
                    <button class="btn btn-outline-dark">Apply</button>
                </form>
                <?php if(session('applied_coupon')): ?>
                    <div class="small text-success mt-2">Discount code applied: <strong><?php echo e(session('applied_coupon')); ?></strong></div>
                <?php endif; ?>
            </div>

            <div class="panel p-4">
                <h5 class="mb-3">Payment Details</h5>
                <form method="POST" action="<?php echo e(route('checkout.stripe')); ?>" id="stripe-checkout-form">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" required value="<?php echo e(old('email', session('checkout_email'))); ?>" placeholder="Enter your email">
                    </div>

                    <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong>$<?php echo e(number_format($subtotal,2)); ?></strong></div>
                    <div class="d-flex justify-content-between mb-2"><span>Discount</span><strong>- $<?php echo e(number_format($discount,2)); ?></strong></div>
                    <div class="d-flex justify-content-between mb-3"><span>Total</span><strong>$<?php echo e(number_format($total,2)); ?></strong></div>

                    <button class="btn btn-primary w-100 mb-2" id="stripe-submit-btn">Pay with Stripe</button>
                </form>

                <form method="POST" action="<?php echo e(route('checkout.paypal.create')); ?>" id="paypal-checkout-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="email" value="<?php echo e(old('email', session('checkout_email'))); ?>">
                    <button class="btn btn-warning w-100" type="submit">Pay with PayPal</button>
                </form>

                <p class="small text-muted mt-3 mb-0">Stripe and PayPal buttons are wired. Live payments still depend on gateway credentials configured on the server.</p>
            </div>
        </div>
    </div>
</div>
<script>
(function(){
    const stripeForm = document.getElementById('stripe-checkout-form');
    const paypalForm = document.getElementById('paypal-checkout-form');
    const messageBox = document.getElementById('checkout-message');
    const stripeButton = document.getElementById('stripe-submit-btn');

    function showMessage(type, text) {
        messageBox.innerHTML = '<div class="alert alert-' + type + '">' + text + '</div>';
    }

    stripeForm.addEventListener('submit', async function(event) {
        event.preventDefault();
        stripeButton.disabled = true;
        const original = stripeButton.textContent;
        stripeButton.textContent = 'Starting Stripe checkout...';
        messageBox.innerHTML = '';

        try {
            const response = await fetch(stripeForm.action, {
                method: 'POST',
                body: new FormData(stripeForm),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (response.ok && data.sessionUrl) {
                window.location.href = data.sessionUrl;
                return;
            }
            showMessage('danger', data.error || 'Stripe checkout is not available right now.');
        } catch (error) {
            showMessage('danger', 'Stripe checkout could not be started right now.');
        } finally {
            stripeButton.disabled = false;
            stripeButton.textContent = original;
        }
    });

    paypalForm.addEventListener('submit', function(event) {
        event.preventDefault();
        showMessage('warning', 'PayPal is wired in the app, but the live capture flow is not configured yet.');
    });
})();
</script>
</body>
</html>
<?php /**PATH /home/u543344832/domains/digiwised.com/public_html/laravelcart/resources/views/checkout/index.blade.php ENDPATH**/ ?>