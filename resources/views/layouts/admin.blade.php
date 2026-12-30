<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#FFB400">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') - {{ $s['name'] }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚙️</text></svg>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}?v=4" rel="stylesheet">
</head>
<body class="admin">

<header class="admin-top">
    <div>
        <div class="admin-title">⚙️ Admin</div>
        <small>{{ $s['name'] }}</small>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="btn-view">
        <i class="bi bi-box-arrow-up-right"></i> Lihat Situs
    </a>
</header>

<main class="admin-wrap">
    @if (session('success'))
        <div class="alert alert-success py-2 fw-bold"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            <b><i class="bi bi-exclamation-triangle-fill"></i> Ada yang perlu diperbaiki:</b>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

{{-- Modal konfirmasi / informasi (konsisten di seluruh admin) --}}
<div class="modal fade" id="appModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-app">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="appModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="modal-icon info" id="appModalIcon">ℹ️</div>
                <div id="appModalMessage"></div>
            </div>
            <div class="modal-footer" id="appModalFooter">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal" id="appModalCancel">Batal</button>
                <button type="button" class="btn btn-warung" id="appModalOk">Oke</button>
            </div>
        </div>
    </div>
</div>

<nav class="admin-nav">
    <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.index') ? 'active' : '' }}">
        <i class="bi bi-list-check"></i>Menu
    </a>
    <a href="{{ route('admin.menus.create') }}" class="nav-add">
        <span class="fab"><i class="bi bi-plus-lg"></i></span>Tambah
    </a>
    <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <i class="bi bi-gear-fill"></i>Pengaturan
    </a>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit"><i class="bi bi-box-arrow-right"></i>Keluar</button>
    </form>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const modalEl = document.getElementById('appModal');
    if (!modalEl) return;
    const modal = new bootstrap.Modal(modalEl);
    const titleEl = document.getElementById('appModalTitle');
    const msgEl = document.getElementById('appModalMessage');
    const iconEl = document.getElementById('appModalIcon');
    const okEl = document.getElementById('appModalOk');
    const cancelEl = document.getElementById('appModalCancel');
    let onOk = null;
    let onCancel = null;

    window.showAppModal = function (opts) {
        const o = Object.assign({
            title: 'Info',
            message: '',
            icon: 'ℹ️',
            tone: 'info',
            okText: 'Oke',
            cancelText: 'Tutup',
            showCancel: false,
            okClass: 'btn btn-warung',
            onOk: null,
            onCancel: null,
        }, opts || {});
        titleEl.textContent = o.title;
        msgEl.textContent = o.message;
        iconEl.textContent = o.icon;
        iconEl.className = 'modal-icon ' + (o.tone || 'info');
        okEl.textContent = o.okText;
        okEl.className = o.okClass;
        cancelEl.textContent = o.cancelText;
        cancelEl.style.display = o.showCancel ? '' : 'none';
        onOk = typeof o.onOk === 'function' ? o.onOk : null;
        onCancel = typeof o.onCancel === 'function' ? o.onCancel : null;
        modal.show();
    };

    okEl.addEventListener('click', function () {
        const cb = onOk; onOk = null; onCancel = null;
        modal.hide();
        if (cb) cb();
    });
    modalEl.addEventListener('hidden.bs.modal', function () {
        const cb = onCancel; onCancel = null; onOk = null;
        if (cb) cb();
    });

    // Konfirmasi form via data-confirm (menggantikan onsubmit="return confirm(...)")
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('form[data-confirm]');
        if (!form || form.dataset.confirmed === '1') return;
        e.preventDefault();
        const tone = form.dataset.confirmTone || 'warn';
        window.showAppModal({
            title: form.dataset.confirmTitle || 'Konfirmasi',
            message: form.dataset.confirm,
            icon: form.dataset.confirmIcon || (tone === 'danger' ? '⚠️' : '❓'),
            tone: tone,
            okText: form.dataset.confirmOk || 'Ya, lanjutkan',
            cancelText: 'Batal',
            showCancel: true,
            okClass: tone === 'danger' ? 'btn btn-danger-warung' : 'btn btn-warung',
            onOk: function () {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    }, true);
})();
</script>
@stack('scripts')
</body>
</html>
