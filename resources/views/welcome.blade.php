<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body text-body">
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">{{ config('app.name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Portfolio</a></li>
                <li class="nav-item"><a class="nav-link" href="#">AI</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1 class="display-5 fw-bold">Finora</h1>
            <p class="lead text-secondary">
                Premium yatırım takip platformu: kripto, hisse, portföy ve AI içgörüler.
            </p>
            <div class="d-flex gap-2">
                <a class="btn btn-primary btn-lg" href="#">Dashboard (yakında)</a>
                <a class="btn btn-outline-secondary btn-lg" href="#">Portfolio (yakında)</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="p-4 rounded-4 border bg-body-tertiary">
                <div class="small text-secondary mb-2">Hızlı bakış</div>
                <ul class="mb-0">
                    <li>Canlı kripto fiyatları</li>
                    <li>Canlı hisse fiyatları</li>
                    <li>AI market yorumları</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Crypto</h5>
                    <p class="card-text text-secondary">Bitcoin, Ethereum ve binlerce coin.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Stocks</h5>
                    <p class="card-text text-secondary">Global hisseler, takip listeleri.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">AI Insights</h5>
                    <p class="card-text text-secondary">Soru sor, veriye dayalı içgörü al.</p>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
