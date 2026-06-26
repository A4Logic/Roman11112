
@section('content')
<div class="container d-flex justify-content-center">
    <div class="card p-4" style="max-width:420px;width:100%;">
        <h4 class="mb-3 text-center">Download PDF</h4>

        {{-- Error Message --}}
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <p class="text-muted text-center">Enter your code or buy a package</p>

        {{-- Code Form --}}
        <div id="code-section">
            <input type="text" id="redeemCode" class="form-control mb-2" placeholder="Enter redeem code">
            <button class="btn btn-primary w-100" onclick="applyCode()">Apply Code</button>

            <div id="codeMsg" class="mt-2"></div>
        </div>

        <hr>

        {{-- Buy Package Button --}}
        <a href="{{ route('packages.index') }}" class="btn btn-outline-dark w-100">
            Buy Package
        </a>
    </div>
</div>

<script>
function applyCode() {
    let code = document.getElementById('redeemCode').value;
    let msg = document.getElementById('codeMsg');
    msg.innerHTML = "Checking...";

    fetch("{{ route('code.redeem') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ code: code })
    })
    .then(res => res.json().then(data => ({ status: res.status, data })))
    .then(res => {
        if (res.status === 200) {
            msg.innerHTML = "<span class='text-success'>Code Accepted! Redirecting...</span>";

            setTimeout(() => {
                window.location.href = "{{ route('download.pdf') }}";
            }, 800);
        } else {
            msg.innerHTML = "<span class='text-danger'>" + res.data.message + "</span>";
        }
    });
}
</script>

