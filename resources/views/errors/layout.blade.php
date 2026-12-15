<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — {{ config('leather.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-cream">
<div class="container min-vh-100 d-flex flex-column align-items-center justify-content-center text-center py-5">
    <div class="display-3 fw-bold text-brand">@yield('code')</div>
    <h1 class="h4 mt-2">@yield('heading')</h1>
    <p class="text-muted" style="max-width: 480px">@yield('message')</p>
    <div class="d-flex gap-2 flex-wrap justify-content-center">
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary">Ke Katalog</a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Ke Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
        @endauth
    </div>
</div>
</body>
</html>
