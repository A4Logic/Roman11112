<div id="code-popup" style="display:none;">
  <div class="card p-3">
    <h5>Have a code?</h5>
    <input id="redeem_code_input" class="form-control" placeholder="Enter your code" />
    <div class="mt-2">
      <button id="redeem_btn" class="btn btn-primary">Apply</button>
      <button id="popup_add_to_cart" class="btn btn-secondary">Add to Cart</button>
      <button id="popup_buy_packages" class="btn btn-link">Buy packages</button>
    </div>
    <div id="redeem_msg" class="mt-2 text-danger"></div>
  </div>
</div>

<script>
document.getElementById('redeem_btn').addEventListener('click', async () => {
  const code = document.getElementById('redeem_code_input').value.trim();
  if(!code) return document.getElementById('redeem_msg').innerText='Please enter a code';
  const res = await fetch('{{ route('code.redeem') }}', {
    method:'POST',
    headers:{'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')},
    body: JSON.stringify({code})
  });
  const data = await res.json();
  if(res.ok && data.ok) {
    document.getElementById('redeem_msg').innerText = 'Code applied — expires at '+data.expires_at;
    setTimeout(()=>location.reload(),700);
  } else {
    document.getElementById('redeem_msg').innerText = data.message || 'Invalid code';
  }
});

document.getElementById('popup_buy_packages').addEventListener('click', () => {
  location.href = '{{ route('packages.index') }}';
});
</script>
