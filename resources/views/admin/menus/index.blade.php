@extends('layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
<div class="stat-row">
    <div class="stat"><b id="stTotal">{{ $stats['total'] }}</b><small>Total Menu</small></div>
    <div class="stat ok"><b id="stOn">{{ $stats['on'] }}</b><small>Tersedia</small></div>
    <div class="stat off"><b id="stOff">{{ $stats['total'] - $stats['on'] }}</b><small>Kosong</small></div>
</div>

<div class="tip-box">
    💡 <b>Tiap pagi:</b> tekan <b>Kosongkan Semua</b>, lalu nyalakan switch menu yang ada hari ini. Menu yang kosong tidak tampil ke pelanggan.
</div>

<div class="bulk-row">
    <form method="POST" action="{{ route('admin.menus.bulk') }}"
          data-confirm="Tandai SEMUA menu sebagai tersedia? Semua menu akan tampil ke pelanggan."
          data-confirm-title="Semua Tersedia?"
          data-confirm-icon="✅"
          data-confirm-tone="info"
          data-confirm-ok="Ya, aktifkan semua">
        @csrf
        <input type="hidden" name="action" value="all_on">
        <button type="submit" class="btn btn-sm btn-outline-success"><i class="bi bi-check2-all"></i> Semua Tersedia</button>
    </form>
    <form method="POST" action="{{ route('admin.menus.bulk') }}"
          data-confirm="Tandai SEMUA menu sebagai kosong? Setelah itu kamu bisa menyalakan menu yang ada hari ini."
          data-confirm-title="Kosongkan Semua?"
          data-confirm-icon="⚠️"
          data-confirm-tone="danger"
          data-confirm-ok="Ya, kosongkan semua">
        @csrf
        <input type="hidden" name="action" value="all_off">
        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i> Kosongkan Semua</button>
    </form>
</div>

<div class="tools">
    <input type="search" id="admSearch" class="form-control" placeholder="Cari menu...">
    <select id="admCat" class="form-select">
        <option value="">Semua kategori</option>
        @foreach (config('warung.categories') as $key => $cat)
            <option value="{{ $key }}">{{ $cat['icon'] }} {{ $cat['label'] }}</option>
        @endforeach
    </select>
</div>

@foreach (config('warung.categories') as $key => $cat)
    @php $list = $menus->get($key, collect()); @endphp
    <div class="adm-group" data-cat="{{ $key }}">
        <h3>{{ $cat['icon'] }} {{ $cat['label'] }} <span>{{ $list->count() }}</span></h3>

        @forelse ($list as $m)
            <div class="adm-item {{ $m->is_available ? '' : 'is-off' }}" data-name="{{ \Illuminate\Support\Str::lower($m->name) }}">
                <div class="adm-thumb">
                    @if ($m->photo_url)
                        <img src="{{ $m->photo_url }}" alt="{{ $m->name }}" loading="lazy">
                    @else
                        <span>{{ $cat['icon'] }}</span>
                    @endif
                </div>

                <div class="adm-info">
                    <div class="adm-name">{{ $m->name }}</div>
                    <div class="adm-price">{{ $m->price_text }}</div>
                    <div class="adm-badges">
                        @if ($m->isFlexible()) <span class="bdg bdg-flex">Beli berapa pun</span> @endif
                        @if ($m->is_featured) <span class="bdg bdg-fav">⭐ Favorit</span> @endif
                        @unless ($m->photo) <span class="bdg bdg-nophoto">Tanpa foto</span> @endunless
                    </div>
                </div>

                <div class="adm-ctrl">
                    <div class="form-check form-switch">
                        <input class="form-check-input js-toggle" type="checkbox" role="switch"
                               data-url="{{ route('admin.menus.toggle', $m) }}"
                               aria-label="Tersedia hari ini"
                               {{ $m->is_available ? 'checked' : '' }}>
                    </div>
                    <div class="adm-btns">
                        <a href="{{ route('admin.menus.edit', $m) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                        <form method="POST" action="{{ route('admin.menus.destroy', $m) }}"
                              data-confirm="Hapus menu &quot;{{ $m->name }}&quot;? Tindakan ini tidak bisa dibatalkan."
                              data-confirm-title="Hapus Menu?"
                              data-confirm-icon="🗑️"
                              data-confirm-tone="danger"
                              data-confirm-ok="Ya, hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus"><i class="bi bi-trash3-fill"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="adm-empty">Belum ada menu di kategori ini. <a href="{{ route('admin.menus.create') }}">Tambah menu</a></div>
        @endforelse
    </div>
@endforeach

<div id="admNoResult" class="adm-empty d-none">Menu tidak ditemukan.</div>
@endsection

@push('scripts')
<script>
(function () {
    var token = document.querySelector('meta[name="csrf-token"]').content;

    function countStats() {
        var rows = document.querySelectorAll('.adm-item');
        var off = document.querySelectorAll('.adm-item.is-off').length;
        document.getElementById('stTotal').textContent = rows.length;
        document.getElementById('stOn').textContent = rows.length - off;
        document.getElementById('stOff').textContent = off;
    }

    document.querySelectorAll('.js-toggle').forEach(function (sw) {
        sw.addEventListener('change', async function () {
            var row = sw.closest('.adm-item');
            sw.disabled = true;
            try {
                var res = await fetch(sw.dataset.url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('gagal');
                var data = await res.json();
                sw.checked = data.available;
                row.classList.toggle('is-off', !data.available);
            } catch (e) {
                sw.checked = !sw.checked;
                window.showAppModal({
                    title: 'Gagal Mengubah',
                    message: 'Status menu gagal diubah. Muat ulang halaman lalu coba lagi.',
                    icon: '⚠️',
                    tone: 'danger',
                    okText: 'Mengerti',
                    okClass: 'btn btn-danger-warung'
                });
            }
            sw.disabled = false;
            countStats();
        });
    });

    function applyFilter() {
        var q = document.getElementById('admSearch').value.trim().toLowerCase();
        var cat = document.getElementById('admCat').value;
        var any = false;

        document.querySelectorAll('.adm-group').forEach(function (g) {
            var catOk = !cat || g.dataset.cat === cat;
            var visible = 0;
            g.querySelectorAll('.adm-item').forEach(function (r) {
                var ok = !q || r.dataset.name.indexOf(q) !== -1;
                r.classList.toggle('d-none', !ok);
                if (ok) visible++;
            });
            g.classList.toggle('d-none', !catOk || (q !== '' && visible === 0));
            if (catOk && visible > 0) any = true;
        });

        document.getElementById('admNoResult').classList.toggle('d-none', !(q !== '' && !any));
    }

    document.getElementById('admSearch').addEventListener('input', applyFilter);
    document.getElementById('admCat').addEventListener('change', applyFilter);
})();
</script>
@endpush
