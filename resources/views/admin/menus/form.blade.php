@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Menu' : 'Edit Menu')

@section('content')
@php
    $type   = old('price_type', $menu->price_type);
    $avail  = session()->hasOldInput() ? old('is_available') : $menu->is_available;
    $feat   = session()->hasOldInput() ? old('is_featured') : $menu->is_featured;
    $action = $mode === 'create' ? route('admin.menus.store') : route('admin.menus.update', $menu);
@endphp

<h2 class="page-title">{{ $mode === 'create' ? '➕ Tambah Menu' : '✏️ Edit Menu' }}</h2>

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="form-card">
    @csrf
    @if ($mode === 'edit') @method('PUT') @endif

    {{-- FOTO --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Foto Menu</label>
        <div class="photo-box" id="photoBox">
            @if ($menu->photo_url)
                <img src="{{ $menu->photo_url }}" alt="Foto menu">
            @else
                <span>📷<small>Belum ada foto</small></span>
            @endif
        </div>
        <input type="file" name="photo" id="photoInput" class="form-control" accept="image/*">
        <small class="text-muted">JPG / PNG / WebP, maksimal 6 MB. Foto otomatis dikecilkan.</small>

        @if ($menu->photo)
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_photo" id="removePhoto" value="1">
                <label class="form-check-label text-danger" for="removePhoto">Hapus foto yang ada</label>
            </div>
        @endif
    </div>

    {{-- NAMA & KATEGORI --}}
    <div class="mb-3">
        <label class="form-label fw-bold" for="name">Nama Menu</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $menu->name) }}" placeholder="Contoh: Bubur Ayam Komplit" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="category">Kategori</label>
        <select name="category" id="category" class="form-select" required>
            @foreach (config('warung.categories') as $key => $cat)
                <option value="{{ $key }}" {{ old('category', $menu->category) === $key ? 'selected' : '' }}>
                    {{ $cat['icon'] }} {{ $cat['label'] }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- JENIS HARGA --}}
    <div class="mb-3">
        <label class="form-label fw-bold d-block">Jenis Harga</label>
        <div class="type-cards">
            <input type="radio" class="btn-check" name="price_type" id="tFixed" value="fixed" {{ $type === 'fixed' ? 'checked' : '' }}>
            <label class="type-card" for="tFixed">
                <b>💵 Harga Pas</b>
                <small>Ada harga per satuan.<br>Contoh: Bubur Rp 10.000 / porsi</small>
            </label>

            <input type="radio" class="btn-check" name="price_type" id="tFlex" value="flexible" {{ $type === 'flexible' ? 'checked' : '' }}>
            <label class="type-card" for="tFlex">
                <b>🙌 Beli Berapa Pun</b>
                <small>Pelanggan bebas isi nominal.<br>Contoh: Sayur, minimal beli Rp 3.000</small>
            </label>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6">
            <label class="form-label fw-bold" for="price" id="priceLabel">Harga per satuan (Rp)</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="price" id="price" class="form-control" inputmode="numeric" min="100" step="100"
                       value="{{ old('price', $menu->price ?: '') }}" placeholder="10000" required>
            </div>
        </div>

        <div class="col-12 col-sm-6" id="unitWrap">
            <label class="form-label fw-bold" for="unit">Satuan</label>
            <input type="text" name="unit" id="unit" class="form-control" list="unitList"
                   value="{{ old('unit', $menu->unit) }}" placeholder="porsi / biji / potong">
            <datalist id="unitList">
                @foreach (config('warung.units') as $u)
                    <option value="{{ $u }}"></option>
                @endforeach
            </datalist>
        </div>
    </div>

    <div class="preview-box">
        Pelanggan akan melihat: <b id="preview">-</b>
    </div>

    {{-- DESKRIPSI --}}
    <div class="mb-3">
        <label class="form-label fw-bold" for="description">Deskripsi (opsional)</label>
        <textarea name="description" id="description" class="form-control" rows="2" maxlength="255"
                  placeholder="Contoh: Suwiran ayam, cakwe, kerupuk, bawang goreng">{{ old('description', $menu->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="sort_order">Urutan tampil</label>
        <input type="number" name="sort_order" id="sort_order" class="form-control" min="0" max="9999"
               value="{{ old('sort_order', $menu->sort_order ?? 0) }}">
        <small class="text-muted">Angka kecil tampil lebih dulu dalam kategorinya (1, 2, 3, ...).</small>
    </div>

    {{-- STATUS --}}
    <div class="switch-row">
        <div>
            <b>Tersedia hari ini</b>
            <small>Kalau mati, menu tidak tampil ke pelanggan.</small>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="is_available" value="1" {{ $avail ? 'checked' : '' }}>
        </div>
    </div>

    <div class="switch-row">
        <div>
            <b>Tandai Favorit ⭐</b>
            <small>Muncul label "Favorit" di foto menu.</small>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" {{ $feat ? 'checked' : '' }}>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('admin.menus.index') }}" class="btn btn-light border flex-fill">Batal</a>
        <button type="submit" class="btn btn-warung flex-fill">
            <i class="bi bi-check-lg"></i> {{ $mode === 'create' ? 'Simpan Menu' : 'Simpan Perubahan' }}
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    var q = function (s) { return document.querySelector(s); };
    var fmt = function (n) { return 'Rp\u00A0' + Number(n || 0).toLocaleString('id-ID'); };

    function refresh() {
        var flex = q('#tFlex').checked;
        var price = q('#price').value;
        var unit = q('#unit').value.trim() || 'porsi';

        q('#priceLabel').textContent = flex ? 'Minimal beli (Rp)' : 'Harga per satuan (Rp)';
        q('#unitWrap').classList.toggle('d-none', flex);

        q('#preview').textContent = flex
            ? 'Minimal beli ' + fmt(price) + '  (boleh beli berapa pun)'
            : fmt(price) + ' / ' + unit;
    }

    ['#tFixed', '#tFlex'].forEach(function (id) { q(id).addEventListener('change', refresh); });
    q('#price').addEventListener('input', refresh);
    q('#unit').addEventListener('input', refresh);
    refresh();

    // pratinjau foto sebelum disimpan
    q('#photoInput').addEventListener('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            q('#photoBox').innerHTML = '<img src="' + e.target.result + '" alt="Pratinjau foto">';
        };
        reader.readAsDataURL(file);
    });
})();
</script>
@endpush
