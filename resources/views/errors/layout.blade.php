<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('kode') | PACU!</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pacu.css') }}">
</head>
<body class="d-flex align-items-center justify-content-center p-3 pacu-guest">
    <div class="card pacu-card shadow-lg">
        <div class="card-body p-4 p-md-5 text-center">
            <div class="pacu-error-kode">@yield('kode')</div>
            <h1 class="h4 fw-bold mt-2">@yield('judul')</h1>
            <p class="text-muted">@yield('pesan')</p>
            <a href="{{ url('/') }}" class="btn btn-pacu mt-2">Kembali ke beranda</a>
        </div>
    </div>
</body>
</html>
