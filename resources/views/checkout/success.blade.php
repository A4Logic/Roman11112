<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width:720px;">
        <div class="card-body p-4 p-md-5 text-center">
            <h2 class="text-success mb-3">Payment Successful 🎉</h2>

            @if(!empty($code))
                <p class="mb-1">Your package code is:</p>
                <h3 class="display-6 fw-bold">{{ $code->code }}</h3>
                <p class="text-muted">You can use this code in the download popup.</p>
            @endif

            @if(!empty($templatePurchased))
                <div class="alert alert-info mt-3">
                    Single template purchase is active for template: <strong>{{ $templateId }}</strong><br>
                    You can download this template now (1 time).
                </div>
            @endif

            <div class="mt-4 d-flex gap-2 justify-content-center flex-wrap">
                @if(!empty($templatePurchased))
                    <a href="{{ url('/customize?template=' . urlencode($templateId)) }}" class="btn btn-success">Download Your Template Now</a>
                @endif
                <a href="{{ url('/template') }}" class="btn btn-primary">Browse Templates</a>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary">Back to Home</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
