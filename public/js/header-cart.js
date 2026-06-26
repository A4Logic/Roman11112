(function () {
    var cartToastTimer;

    function getToast() {
        var toast = document.getElementById('cart-toast');
        if (toast) return toast;

        toast = document.createElement('div');
        toast.id = 'cart-toast';
        toast.className = 'cart-toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        document.body.appendChild(toast);
        return toast;
    }

    function showCartToast(message, isError) {
        var toast = getToast();
        toast.textContent = message || 'Added to cart';
        toast.classList.toggle('is-error', !!isError);
        toast.classList.add('is-visible');
        clearTimeout(cartToastTimer);
        cartToastTimer = setTimeout(function () {
            toast.classList.remove('is-visible');
        }, 2500);
    }

    function refreshHeaderCart(html) {
        if (!html) return;
        var oldCart = document.querySelector('.cart-hover');
        if (!oldCart) return;

        var holder = document.createElement('div');
        holder.innerHTML = html.trim();
        var newCart = holder.firstElementChild;
        if (newCart) oldCart.replaceWith(newCart);
    }

    function money(value) {
        return '$' + Number(value || 0).toFixed(2);
    }

	    function updateOpenCart(form, input, data) {
	        var cart = form.closest('.cart-hover');
	        var row = form.closest('.cart-dropdown-item');
	        var badge = cart ? cart.querySelector('.cart-count-badge') : document.querySelector('.cart-count-badge');
	        var headerCount = cart ? cart.querySelector('.cart-dropdown-header strong') : null;
	        var itemTotal = row ? row.querySelector('.mini-cart-item-total') : null;
	        var cartTotal = cart ? cart.querySelector('.mini-cart-total strong') : null;
	        var coveredNote = row ? row.querySelector('.mini-cart-covered-note') : null;
	        var chargedNote = row ? row.querySelector('.mini-cart-charged-note') : null;
	        var covered = Number(data.coveredQty || 0);
	        var charged = Number(data.chargedQty || 0);
	        var hasCoverage = !!data.coveredByPackageCode && covered > 0;

	        if (badge && typeof data.cartCount !== 'undefined') badge.textContent = data.cartCount;
	        if (headerCount && typeof data.cartCount !== 'undefined') headerCount.textContent = data.cartCount;
	        if (input && typeof data.qty !== 'undefined') input.value = data.qty;
	        if (itemTotal && typeof data.itemSubtotal !== 'undefined') itemTotal.textContent = money(data.itemSubtotal);
	        if (cartTotal && typeof data.total !== 'undefined') cartTotal.textContent = money(data.total);
	        if (coveredNote) {
	            coveredNote.textContent = covered + ' covered by code';
	            coveredNote.classList.toggle('d-none', !hasCoverage);
	        }
	        if (chargedNote) {
	            chargedNote.textContent = charged + ' charged';
	            chargedNote.classList.toggle('d-none', !(hasCoverage && charged > 0));
	        }
	    }

    function sendCartForm(form) {
        return fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(form),
            credentials: 'same-origin'
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('Unable to update cart.');
            }
            return response.json();
        });
    }

    document.addEventListener('submit', function (event) {
        var form = event.target.closest('.js-add-to-cart-form, .package-add-form, .mini-cart-remove-form');
        if (!form) return;

        event.preventDefault();
        var button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
            button.dataset.originalText = button.textContent;
            button.textContent = form.classList.contains('mini-cart-remove-form') ? '...' : 'Adding...';
        }

        sendCartForm(form).then(function (data) {
            if (!data.ok) throw new Error(data.message || 'Unable to update cart.');
            refreshHeaderCart(data.cartHtml);
            showCartToast(data.message || 'Added to cart');
        }).catch(function (error) {
            showCartToast(error.message || 'Unable to update cart.', true);
        }).finally(function () {
            if (button) {
                button.disabled = false;
                button.textContent = button.dataset.originalText || 'Submit';
            }
        });
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('.mini-cart-qty-btn');
        if (!button) return;

        var form = button.closest('.mini-cart-update-form');
        var input = form.querySelector('input[name="qty"]');
        var current = Math.max(1, parseInt(input.value || '1', 10));
        var next = current + parseInt(button.dataset.delta || '0', 10);
        if (next < 1) next = 1;
        if (next === current) return;

        input.value = next;
        sendCartForm(form).then(function (data) {
            if (!data.ok) throw new Error(data.message || 'Unable to update cart.');
            updateOpenCart(form, input, data);
        }).catch(function (error) {
            input.value = current;
            showCartToast(error.message || 'Unable to update cart.', true);
        });
    });
})();
