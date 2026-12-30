<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FFB400">
    <meta name="description" content="{{ $s['name'] }} - bubur, sayur matang, gorengan dan lauk. Buka {{ str_replace(':', '.', $s['open']) }} - {{ str_replace(':', '.', $s['close']) }}. Bisa diantar atau pesan lewat WhatsApp.">
    <title>@yield('title', $s['name'])</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍲</text></svg>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/warung.css') }}?v=8" rel="stylesheet">
</head>
<body>

    @yield('content')

    <script>
        window.WARUNG = {{ Illuminate\Support\Js::from(['wa' => $s['whatsapp'], 'name' => $s['name'], 'open' => $s['open'], 'close' => $s['close'], 'flexStep' => config('warung.flex_step')]) }};
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/warung.js') }}?v=9"></script>
</body>
</html>
