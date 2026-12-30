@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<h2 class="page-title">⚙️ Pengaturan Warung</h2>

<form method="POST" action="{{ route('admin.settings.update') }}" class="form-card">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label fw-bold" for="name">Nama Warung</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $s['name']) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="tagline">Slogan (judul besar di beranda)</label>
        <input type="text" name="tagline" id="tagline" class="form-control" value="{{ old('tagline', $s['tagline']) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="announcement">Pengumuman hari ini (opsional)</label>
        <input type="text" name="announcement" id="announcement" class="form-control" maxlength="200"
               value="{{ old('announcement', $s['announcement']) }}"
               placeholder="Contoh: Hari ini ada ayam bakar! Libur hari Minggu.">
        <small class="text-muted">Tampil sebagai kotak pengumuman di beranda. Kosongkan kalau tidak ada.</small>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6">
            <label class="form-label fw-bold" for="open">Jam Buka</label>
            <input type="time" name="open" id="open" class="form-control" value="{{ old('open', $s['open']) }}" required>
        </div>
        <div class="col-6">
            <label class="form-label fw-bold" for="close">Jam Tutup</label>
            <input type="time" name="close" id="close" class="form-control" value="{{ old('close', $s['close']) }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="whatsapp">Nomor WhatsApp Pesanan</label>
        <input type="tel" name="whatsapp" id="whatsapp" class="form-control" inputmode="numeric"
               value="{{ old('whatsapp', $s['whatsapp']) }}" placeholder="08123456789" required>
        <small class="text-muted">Boleh ditulis 08xxx atau 62xxx, otomatis dirapikan.</small>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="address">Alamat Warung</label>
        <textarea name="address" id="address" class="form-control" rows="2" required>{{ old('address', $s['address']) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="maps_url">Link Google Maps (opsional)</label>
        <input type="url" name="maps_url" id="maps_url" class="form-control"
               value="{{ old('maps_url', $s['maps_url']) }}" placeholder="https://maps.app.goo.gl/...">
        <small class="text-muted">Buka Google Maps, cari lokasi warung, tekan Bagikan, lalu salin link-nya.</small>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold" for="delivery_note">Info Pengantaran</label>
        <textarea name="delivery_note" id="delivery_note" class="form-control" rows="2" maxlength="255">{{ old('delivery_note', $s['delivery_note']) }}</textarea>
    </div>

    <button type="submit" class="btn btn-warung w-100 py-2">
        <i class="bi bi-check-lg"></i> Simpan Pengaturan
    </button>
</form>

<div class="tip-box mt-3">
    🔑 <b>Ganti passkey admin:</b> buka file <code>.env</code> di folder project, ubah baris <code>ADMIN_PASSKEY=...</code>,
    lalu jalankan <code>php artisan config:clear</code>.
</div>
@endsection
