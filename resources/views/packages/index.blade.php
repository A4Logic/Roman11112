<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Packages</h3>
        <a href="{{ url('/#plans') }}" class="btn btn-outline-secondary">Back to Plans</a>
    </div>

    <div class="row g-3">
        @foreach($packages as $p)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5>{{ $p->name }}</h5>
                        <p class="text-muted">{{ $p->description }}</p>
                        <p class="fw-bold mt-auto mb-1">${{ number_format($p->price,2) }}</p>
                        <p class="text-muted mb-3">{{ $p->duration_months }} month{{ $p->duration_months > 1 ? 's' : '' }} • {{ $p->download_limit }} CV downloads</p>
                        <form method="POST" action="{{ route('packages.buy') }}">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $p->id }}">
                            <button class="btn btn-success w-100">Buy package</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>
