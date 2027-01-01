<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('leather.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="w-100" style="max-width: 400px">
        <div class="text-center mb-4">
            <div class="fs-3 brand-logo text-brand"><i class="bi bi-bag-fill"></i> {{ config('leather.name') }}</div>
            <div class="text-muted">Masuk untuk pemilik dan kasir</div>
        </div>

        <div class="card panel">
            <div class="card-body p-4">
                @include('layouts.partials.alerts')

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               class="form-control @error('username') is-invalid @enderror" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false">
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('catalog.index') }}" class="small"><i class="bi bi-arrow-left"></i> Kembali ke katalog</a>
        </div>
    </div>
</div>
</body>
</html>
