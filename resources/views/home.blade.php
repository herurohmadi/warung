@extends('layouts.app')

@section('title', $s['name'] . ' - Bubur, Sayur Matang, Gorengan & Lauk')

@section('content')
<div class="app-shell">

    {{-- ============ BERANDA ============ --}}
    <section id="beranda" class="hero">
        <div class="hero-top">
            <div class="brand">🍲 {{ $s['name'] }}</div>
            <span id="statusBadge" class="status-badge">Memuat...</span>
        </div>

        <h1>{{ $s['tagline'] }}</h1>
        <p>Bubur, sayur matang, gorengan &amp; lauk segar. Masak tiap pagi, langsung santap.</p>

        <div class="hero-actions">
            <a href="#menu" class="btn btn-warung">Lihat Menu <i class="bi bi-arrow-right"></i></a>
            <a href="https://wa.me/{{ $s['whatsapp'] }}" target="_blank" rel="noopener" class="btn btn-light-warung">
                <i class="bi bi-whatsapp"></i> Chat WA
            </a>
        </div>
        <div class="hero-emoji">🥣</div>
    </section>

    <div class="perks">
        <div><span>🛵</span><b>Antar Gratis</b><small>Jarak dekat</small></div>
        <div><span>🕓</span><b>{{ str_replace(':', '.', $s['open']) }} - {{ str_replace(':', '.', $s['close']) }}</b><small>Setiap hari</small></div>
        <div><span>💰</span><b>Bebas Nominal</b><small>Sayur &amp; lauk</small></div>
    </div>

    @if (!empty($s['announcement']))
        <div class="announce">📢 {{ $s['announcement'] }}</div>
    @endif

    {{-- ============ MENU ============ --}}
    <section id="menu" class="section">
        <div class="section-head">
            <h2>Menu Hari Ini</h2>
            <small>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</small>
        </div>

        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" id="menuSearch" placeholder="Cari menu... (misal: bubur, tempe)" autocomplete="off">
        </div>

        <div class="cat-tabs">
            <button type="button" class="cat-tab active" data-cat="semua">Semua</button>
            @foreach (config('warung.categories') as $key => $cat)
                <button type="button" class="cat-tab" data-cat="{{ $key }}">{{ $cat['icon'] }} {{ $cat['label'] }}</button>
            @endforeach
        </div>

        @foreach (config('warung.categories') as $key => $cat)
            @php $list = $menus->get($key, collect()); @endphp
            <div class="menu-group" data-cat="{{ $key }}">
                <h3 class="group-title">{{ $cat['icon'] }} {{ $cat['label'] }}</h3>

                @forelse ($list as $m)
                    @php $flex = $m->isFlexible(); @endphp
                    <div class="menu-item"
                         data-id="{{ $m->id }}"
                         data-name="{{ $m->name }}"
                         data-type="{{ $m->price_type }}"
                         data-price="{{ $m->price }}"
                         data-unit="{{ $m->unit }}"
                         data-desc="{{ $m->description }}"
                         data-photo="{{ $m->photo_url }}"
                         data-cat-label="{{ $cat['label'] }}"
                         data-icon="{{ $cat['icon'] }}">

                        <div class="menu-top" data-detail>
                            <div class="menu-photo">
                                @if ($m->photo_url)
                                    <img src="{{ $m->photo_url }}" alt="{{ $m->name }}" loading="lazy">
                                @else
                                    <span>{{ $cat['icon'] }}</span>
                                @endif
                                @if ($m->is_featured)
                                    <em class="badge-fav">⭐ Favorit</em>
                                @endif
                            </div>
                            <div class="menu-info">
                                <div class="menu-name">{{ $m->name }}</div>
                                @if ($m->description)
                                    <div class="menu-desc">{{ $m->description }}</div>
                                @endif
                                <div class="menu-price">
                                    @if ($flex)
                                        <small>Minimal beli</small> <span class="text-nowrap">Rp&nbsp;{{ number_format($m->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-nowrap">Rp&nbsp;{{ number_format($m->price, 0, ',', '.') }}</span> <small>/ {{ $m->unit }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="menu-bottom">
                            <span class="flex-hint">
                                @if ($flex)
                                    💡 Beli berapa pun boleh
                                @else
                                    Ketuk foto untuk detail
                                @endif
                            </span>
                            <div class="stepper">
                                <button type="button" class="qty-btn" data-act="minus" aria-label="Kurangi">−</button>
                                <span class="qty" data-qty>0</span>
                                <button type="button" class="qty-btn" data-act="plus" aria-label="Tambah">+</button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="menu-empty">Belum ada menu hari ini.</div>
                @endforelse
            </div>
        @endforeach

        <div id="noResult" class="menu-empty d-none">Menu tidak ditemukan. Coba kata lain ya 🙂</div>
    </section>

    {{-- ============ INFO ============ --}}
    <section id="info" class="section">
        <div class="section-head"><h2>Info Warung</h2></div>

        <div class="info-card">
            <div class="info-icon bg-sun">🕓</div>
            <div>
                <b>Jam Buka</b>
                <p>Setiap hari, pukul {{ str_replace(':', '.', $s['open']) }} - {{ str_replace(':', '.', $s['close']) }} WIB. Datang lebih pagi biar kebagian lauk favorit!</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon bg-leaf">🛵</div>
            <div>
                <b>Antar ke Rumah</b>
                <p>{{ $s['delivery_note'] }}</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon bg-coral">📍</div>
            <div>
                <b>Datang Langsung</b>
                <p>{{ $s['address'] }}</p>
                @if (!empty($s['maps_url']))
                    <a href="{{ $s['maps_url'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-maps">
                        <i class="bi bi-geo-alt-fill"></i> Buka di Google Maps
                    </a>
                @endif
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon bg-sun">💰</div>
            <div>
                <b>Beli Sesuka Hati</b>
                <p>Menu bertanda <b>"Minimal beli"</b> (biasanya sayur &amp; lauk) boleh dibeli berapa pun nominalnya, mulai dari harga minimal. Contoh: sayur Rp 3.000 pun boleh.</p>
            </div>
        </div>

        <div class="howto">
            <h3>Cara Pesan</h3>
            <ol>
                <li>Pilih menu, tekan <b>+</b> (atau ketuk foto untuk lihat detail).</li>
                <li>Tekan tombol hijau <b>Pesan</b>, isi nama dan pilih diantar / ambil sendiri.</li>
                <li>Tekan <b>Kirim via WhatsApp</b>, pesanan langsung masuk ke kami.</li>
                <li>Atau datang langsung ke warung, tinggal sebut pesanannya 😊</li>
            </ol>
        </div>

        <a href="https://wa.me/{{ $s['whatsapp'] }}" target="_blank" rel="noopener" class="btn btn-warung w-100 mt-2">
            <i class="bi bi-whatsapp"></i> Tanya / Pesan via WhatsApp
        </a>

        <p class="footer-note">© {{ date('Y') }} {{ $s['name'] }} · Sarapan enak, hari jadi semangat 🌞</p>
    </section>

    {{-- ============ BAR KERANJANG ============ --}}
    <button type="button" id="cartBar" class="cart-bar d-none" data-bs-toggle="offcanvas" data-bs-target="#cartSheet">
        <span><i class="bi bi-bag-check-fill"></i> <b id="barCount">0 item</b></span>
        <span class="text-nowrap"><b id="barTotal">Rp&nbsp;0</b> <i class="bi bi-chevron-up"></i></span>
    </button>

    {{-- ============ MENU BAWAH (SEPERTI ANDROID) ============ --}}
    <nav class="bottom-nav">
        <a href="#beranda" class="nav-item active" data-target="beranda">
            <i class="bi bi-house-heart-fill"></i>Beranda
        </a>
        <a href="#menu" class="nav-item" data-target="menu">
            <i class="bi bi-grid-fill"></i>Menu
        </a>
        <button type="button" class="nav-item nav-order" data-bs-toggle="offcanvas" data-bs-target="#cartSheet">
            <span class="nav-fab">
                <i class="bi bi-bag-heart-fill"></i>
                <em id="navBadge" class="nav-badge d-none">0</em>
            </span>
            Pesan
        </button>
        <a href="#info" class="nav-item" data-target="info">
            <i class="bi bi-info-circle-fill"></i>Info
        </a>
    </nav>
</div>

{{-- ============ DETAIL MENU ============ --}}
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-app">
        <div class="modal-content detail-content">
            <button type="button" class="btn-close detail-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            <div class="detail-photo" id="dPhoto"></div>
            <div class="modal-body">
                <span class="detail-cat" id="dCat"></span>
                <h4 id="dName"></h4>
                <div class="detail-price" id="dPrice"></div>
                <p class="detail-desc" id="dDesc"></p>

                {{-- menu harga pas: pilih jumlah --}}
                <div id="dFixed" class="d-flex justify-content-between align-items-center">
                    <b>Jumlah (<span id="dUnit"></span>)</b>
                    <div class="stepper">
                        <button type="button" class="qty-btn" id="dMinus" data-act="minus">−</button>
                        <span class="qty" id="dQty">0</span>
                        <button type="button" class="qty-btn" id="dPlus" data-act="plus">+</button>
                    </div>
                </div>

                {{-- menu beli berapa pun: isi nominal --}}
                <div id="dFlex" class="d-none">
                    <label class="form-label fw-bold" for="dAmount">Mau beli berapa rupiah?</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" id="dAmount" class="form-control" inputmode="numeric" step="500" min="0" placeholder="0">
                    </div>
                    <small class="text-muted d-block mt-1" id="dAmountHint"></small>
                    <div class="chips" id="dChips"></div>
                </div>

                <div class="detail-total" id="dTotal"></div>
            </div>
            <div class="modal-footer detail-footer">
                <button type="button" class="btn btn-clear d-none" id="dClear">Hapus</button>
                <button type="button" class="btn btn-warung flex-grow-1" data-bs-dismiss="modal">Selesai</button>
            </div>
        </div>
    </div>
</div>

{{-- ============ LEMBAR PESANAN ============ --}}
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="cartSheet">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">🛍️ Pesanan Kamu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
        <div id="closedNote" class="alert alert-warning py-2 small d-none">
            Warung sedang tutup. Pesanan tetap bisa dikirim dan akan dibalas saat buka pukul {{ str_replace(':', '.', $s['open']) }}.
        </div>

        <div id="cartEmpty" class="text-center text-muted py-4">
            Belum ada pesanan. Yuk pilih menu dulu 😋
        </div>

        <div id="cartList"></div>

        <div id="cartForm" class="d-none">
            <div class="cart-total">
                <span>Total</span><b id="cartTotal" class="text-nowrap">Rp&nbsp;0</b>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold" for="custName">Nama</label>
                <input type="text" id="custName" class="form-control" placeholder="Nama kamu">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold d-block">Cara Terima Pesanan</label>
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="method" id="mAntar" value="antar" checked>
                    <label class="btn btn-outline-success" for="mAntar">🛵 Diantar</label>
                    <input type="radio" class="btn-check" name="method" id="mAmbil" value="ambil">
                    <label class="btn btn-outline-success" for="mAmbil">🏃 Ambil Sendiri</label>
                </div>
            </div>

            <div class="mb-3" id="addrWrap">
                <label class="form-label fw-bold" for="custAddr">Alamat Pengantaran</label>
                <textarea id="custAddr" class="form-control" rows="2" placeholder="Contoh: Whuwhud Jangkri, Genting RT 06, Tirtomulyo, Kretek"></textarea>
                <div class="d-flex gap-2 align-items-start mt-2 flex-wrap gps-row">
                    <button type="button" id="btnGps" class="btn btn-sm btn-maps">
                        <i class="bi bi-geo-alt-fill"></i> Gunakan lokasi saya (GPS)
                    </button>
                    <small id="gpsStatus" class="text-muted fw-semibold"></small>
                </div>
                <input type="hidden" id="custMapsLink" value="">
                <small class="text-muted d-block mt-2">{{ $s['delivery_note'] }}</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold" for="custNote">Catatan (opsional)</label>
                <input type="text" id="custNote" class="form-control" placeholder="Contoh: bubur tanpa seledri">
            </div>

            <button type="button" id="sendWa" class="btn btn-warung w-100 py-2">
                <i class="bi bi-whatsapp"></i> Kirim Pesanan via WhatsApp
            </button>
        </div>
    </div>
</div>

{{-- ============ MODAL INFORMASI / KONFIRMASI ============ --}}
<div class="modal fade" id="appModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-app">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="appModalTitle">Info</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="modal-icon info" id="appModalIcon">ℹ️</div>
                <div id="appModalMessage"></div>
            </div>
            <div class="modal-footer" id="appModalFooter">
                <button type="button" class="btn btn-warung" data-bs-dismiss="modal" id="appModalOk">Oke</button>
            </div>
        </div>
    </div>
</div>
@endsection
