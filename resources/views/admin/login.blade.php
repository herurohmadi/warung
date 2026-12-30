<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FFB400">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin - {{ $s['name'] }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🔑</text></svg>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}?v=1" rel="stylesheet">
</head>
<body class="admin login-page">

<div class="login-card">
    <div class="login-emoji">🔑</div>
    <h1>Admin {{ $s['name'] }}</h1>
    <p>Masukkan passkey untuk mengelola menu.</p>

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf

        <div class="input-group mb-2">
            <input type="password" name="passkey" id="passkey" class="form-control form-control-lg @error('passkey') is-invalid @enderror"
                   placeholder="Passkey" autocomplete="current-password" autofocus required>
            <button type="button" class="btn btn-light border" id="togglePass" aria-label="Lihat passkey">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('passkey')
            <div class="text-danger fw-bold small mb-2">{{ $message }}</div>
        @enderror

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" checked>
            <label class="form-check-label" for="remember">Ingat saya di HP ini (30 hari)</label>
        </div>

        <button type="submit" class="btn btn-warung w-100 py-2">Masuk</button>
    </form>

    <a href="{{ route('home') }}" class="back-link">← Kembali ke situs</a>
</div>

<script>
    document.getElementById('togglePass').addEventListener('click', function () {
        var input = document.getElementById('passkey');
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
</script>
</body>
</html>
