<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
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
            <a class="navbar-brand" href="/"><img class="logo_white" src="<?php echo e(asset('images/logo.svg')); ?>" alt="Logo" /></a>
            <a href="<?php echo e(url('/template')); ?>" class="btn btn-outline-secondary btn-sm">Continue Shopping</a>
        </div>
    </nav>
</div>

<div class="container py-5 checkout-wrap">
    <?php
        $cartLines = \App\Support\CartPricing::lines($cart);
    ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="title mb-0">Cart</h3>
    </div>

    <div id="cart-alert-area"></div>
    <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="alert alert-danger"><?php echo e(session('error')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panel p-4">
                <h5 class="mb-3">Cart Items</h5>
                <div id="cart-items-wrap">
                <?php $__empty_1 = true; $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $line = $cartLines[$i] ?? \App\Support\CartPricing::line($cart, $i);
                        $lineSubtotal = $line['subtotal'];
                        $originalLineSubtotal = $line['original_subtotal'];
                        $coveredByPackageCode = $line['covered_by_package_code'];
                    ?>
                    <div class="d-flex justify-content-between align-items-start py-3 <?php echo e(!$loop->last ? 'line' : ''); ?> gap-3 flex-wrap cart-item-row" data-index="<?php echo e($i); ?>">
                        <div>
                            <div class="fw-semibold"><?php echo e($item['name'] ?? ucfirst($item['type'])); ?></div>
                            <div class="muted small text-uppercase"><?php echo e($item['type']); ?> • ID <?php echo e($item['id']); ?></div>
                            <div class="small text-success mt-1 cart-covered-note <?php echo e($coveredByPackageCode ? '' : 'd-none'); ?>"><?php echo e($line['covered_qty']); ?> covered by package code</div>
                            <div class="small text-muted mt-1 cart-charged-note <?php echo e((($line['charged_qty'] ?? 0) > 0 && $coveredByPackageCode) ? '' : 'd-none'); ?>"><?php echo e($line['charged_qty'] ?? 0); ?> charged normally</div>
                            <?php if(($item['type'] ?? '') === 'package'): ?>
                                <div class="muted small mt-1"><?php echo e($item['meta']['duration_months'] ?? '-'); ?> month(s), <?php echo e($item['meta']['download_limit'] ?? '-'); ?> CV downloads</div>
                            <?php endif; ?>
                        </div>
                        <div class="text-end ms-auto d-flex align-items-center gap-2 flex-wrap justify-content-end">
                            <form method="POST" action="<?php echo e(route('cart.update')); ?>" class="d-flex align-items-center justify-content-end gap-2 mb-0 cart-update-form">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="index" value="<?php echo e($i); ?>">
                                <div class="qty-box">
                                    <button type="button" class="qty-change-btn" data-delta="-1">-</button>
                                    <input type="number" min="1" name="qty" value="<?php echo e($item['qty'] ?? 1); ?>">
                                    <button type="button" class="qty-change-btn" data-delta="1">+</button>
                                </div>
                            </form>
                            <div class="text-end">
                                <div class="small text-muted text-decoration-line-through original-subtotal <?php echo e($coveredByPackageCode ? '' : 'd-none'); ?>">$<?php echo e(number_format($originalLineSubtotal, 2)); ?></div>
                                <div class="fw-bold mb-0 item-subtotal">$<?php echo e(number_format($lineSubtotal,2)); ?></div>
                            </div>
                            <form method="POST" action="<?php echo e(route('cart.remove')); ?>" class="cart-remove-form mb-0">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="index" value="<?php echo e($i); ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger icon-btn" aria-label="Remove item" title="Remove item">🗑️</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-muted" id="empty-cart-message">Your cart is empty.</div>
                <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel p-4">
                <h5 class="mb-3">Cart Summary</h5>

                <hr>
                <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong id="cart-subtotal">$<?php echo e(number_format($subtotal,2)); ?></strong></div>
                <div class="d-flex justify-content-between mb-2"><span>Discount</span><strong id="cart-discount">- $<?php echo e(number_format($discount,2)); ?></strong></div>
                <div class="d-flex justify-content-between mb-3"><span>Total</span><strong id="cart-total">$<?php echo e(number_format($total,2)); ?></strong></div>

                <a href="<?php echo e(route('checkout.index')); ?>" id="checkout-button" class="btn btn-primary w-100 <?php echo e(count($cart) ? '' : 'disabled'); ?>">Proceed to Checkout</a>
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
<?php /**PATH /home/u543344832/domains/digiwised.com/public_html/laravelcart/resources/views/cart/index.blade.php ENDPATH**/ ?>