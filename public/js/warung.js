(function () {
    const W = window.WARUNG;
    const STEP = parseInt(W.flexStep, 10) || 1000;
    const $ = (id) => document.getElementById(id);
    const rupiah = (n) => 'Rp\u00A0' + Number(n).toLocaleString('id-ID');
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    /* ========== STATUS BUKA / TUTUP ========== */
    function updateStatus() {
        const parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hour12: false,
        }).formatToParts(new Date());
        const h = parseInt(parts.find((p) => p.type === 'hour').value, 10) % 24;
        const m = parseInt(parts.find((p) => p.type === 'minute').value, 10);
        const now = h * 60 + m;
        const toMin = (s) => { const [a, b] = s.split(':'); return +a * 60 + +b; };
        const open = toMin(W.open), close = toMin(W.close);
        const el = $('statusBadge');
        let isOpen = false;

        if (now >= open && now < close) {
            isOpen = true;
            el.textContent = '🟢 Buka sekarang · tutup ' + W.close.replace(':', '.');
            el.className = 'status-badge open';
        } else if (now < open) {
            el.textContent = '🟡 Buka pukul ' + W.open.replace(':', '.');
            el.className = 'status-badge';
        } else {
            el.textContent = '🔴 Tutup · buka besok ' + W.open.replace(':', '.');
            el.className = 'status-badge closed';
        }
        $('closedNote').classList.toggle('d-none', isOpen);
    }
    updateStatus();
    setInterval(updateStatus, 60000);

    /* ========== DATA MENU (dibaca dari halaman) ========== */
    const items = {};
    document.querySelectorAll('.menu-item').forEach((el) => {
        const d = el.dataset;
        items[d.id] = {
            id: d.id,
            name: d.name,
            type: d.type,                 // 'fixed' atau 'flexible'
            price: parseInt(d.price, 10), // harga satuan / minimal beli
            unit: d.unit,
            desc: d.desc || '',
            photo: d.photo || '',
            cat: d.catLabel || '',
            icon: d.icon || '🍽️',
        };
    });

    const isFlex = (id) => items[id].type === 'flexible';
    const priceText = (it) => it.type === 'flexible'
        ? 'Minimal beli ' + rupiah(it.price)
        : rupiah(it.price) + ' / ' + it.unit;

    /* ========== KERANJANG ==========
       cart[id] = jumlah (menu harga pas)  ATAU  nominal rupiah (menu beli berapa pun) */
    let cart = {};
    try { cart = JSON.parse(sessionStorage.getItem('cart2') || '{}'); } catch (e) { cart = {}; }
    Object.keys(cart).forEach((id) => {
        const it = items[id];
        if (!it || typeof cart[id] !== 'number' || !isFinite(cart[id]) || cart[id] <= 0) {
            delete cart[id];
            return;
        }
        if (it.type === 'flexible') {
            // Selaraskan dengan harga minimal terbaru bila harga di admin berubah.
            if (cart[id] < it.price) cart[id] = it.price;
        } else {
            cart[id] = Math.max(1, Math.floor(cart[id]));
        }
    });

    const subtotal = (id) => isFlex(id) ? cart[id] : cart[id] * items[id].price;
    const valText = (id) => {
        const v = cart[id] || 0;
        return (isFlex(id) && v) ? rupiah(v) : String(v);
    };

    function save() {
        try { sessionStorage.setItem('cart2', JSON.stringify(cart)); } catch (e) {}
    }

    function setVal(id, v) {
        if (v <= 0) delete cart[id]; else cart[id] = v;
        render();
    }

    function change(id, dir) {
        const it = items[id];
        if (!it) return;
        let v = cart[id] || 0;
        if (it.type === 'flexible') {
            if (dir > 0) v = v === 0 ? it.price : v + STEP;
            else v = v <= it.price ? 0 : v - STEP;
        } else {
            v = Math.max(0, v + dir);
        }
        setVal(id, v);
    }

    function rowHtml(id) {
        const it = items[id];
        const line = isFlex(id)
            ? 'Beli bebas · minimal ' + rupiah(it.price)
            : cart[id] + ' ' + it.unit + ' × ' + rupiah(it.price);
        return '<div class="cart-row">' +
            '<div class="cart-name"><strong>' + esc(it.name) + '</strong><small>' + esc(line) + '</small></div>' +
            '<div class="cart-right"><div class="stepper stepper-sm">' +
            '<button type="button" class="qty-btn" data-act="minus" data-id="' + id + '">−</button>' +
            '<span class="qty">' + esc(valText(id)) + '</span>' +
            '<button type="button" class="qty-btn" data-act="plus" data-id="' + id + '">+</button>' +
            '</div><div class="cart-sub">' + rupiah(subtotal(id)) + '</div></div></div>';
    }

    function render() {
        const ids = Object.keys(cart);
        const count = ids.reduce((s, id) => s + (isFlex(id) ? 1 : cart[id]), 0);
        const total = ids.reduce((s, id) => s + subtotal(id), 0);

        document.querySelectorAll('.menu-item').forEach((el) => {
            const id = el.dataset.id;
            el.querySelector('[data-qty]').textContent = valText(id);
            el.classList.toggle('in-cart', !!cart[id]);
        });

        $('cartBar').classList.toggle('d-none', count === 0);
        $('barCount').textContent = count + ' item';
        $('barTotal').textContent = rupiah(total);
        $('navBadge').textContent = count;
        $('navBadge').classList.toggle('d-none', count === 0);

        $('cartList').innerHTML = ids.map(rowHtml).join('');
        $('cartEmpty').classList.toggle('d-none', count > 0);
        $('cartForm').classList.toggle('d-none', count === 0);
        $('cartTotal').textContent = rupiah(total);

        renderModal();
        save();
    }

    /* ========== DETAIL MENU (MODAL) ========== */
    const modal = new bootstrap.Modal($('detailModal'));
    let currentId = null;

    function buildChips(it) {
        const base = [it.price, 5000, 10000, 15000, 20000];
        const vals = [...new Set(base.filter((v) => v >= it.price))].sort((a, b) => a - b).slice(0, 4);
        $('dChips').innerHTML = vals.map((v) =>
            '<button type="button" class="chip" data-chip="' + v + '">' + rupiah(v) + '</button>').join('');
    }

    function openDetail(id) {
        const it = items[id];
        if (!it) return;
        currentId = id;

        $('dPhoto').innerHTML = it.photo
            ? '<img src="' + esc(it.photo) + '" alt="' + esc(it.name) + '">'
            : '<span>' + esc(it.icon) + '</span>';
        $('dCat').textContent = it.cat;
        $('dName').textContent = it.name;
        $('dPrice').textContent = priceText(it);
        $('dDesc').textContent = it.desc;
        $('dDesc').classList.toggle('d-none', !it.desc);

        const flex = it.type === 'flexible';
        $('dFixed').classList.toggle('d-none', flex);
        $('dFlex').classList.toggle('d-none', !flex);
        $('dMinus').dataset.id = id;
        $('dPlus').dataset.id = id;
        $('dUnit').textContent = it.unit;

        if (flex) {
            $('dAmountHint').textContent = 'Minimal ' + rupiah(it.price) + '. Boleh beli berapa pun di atas itu.';
            buildChips(it);
        }

        renderModal();
        modal.show();
    }

    function renderModal() {
        if (!currentId) return;
        const v = cart[currentId] || 0;

        if (isFlex(currentId)) {
            if (document.activeElement !== $('dAmount')) $('dAmount').value = v || '';
            document.querySelectorAll('#dChips .chip').forEach((c) =>
                c.classList.toggle('active', parseInt(c.dataset.chip, 10) === v));
        } else {
            $('dQty').textContent = v;
        }

        $('dTotal').textContent = v ? 'Subtotal: ' + rupiah(subtotal(currentId)) : '';
        $('dClear').classList.toggle('d-none', !v);
    }

    $('detailModal').addEventListener('hidden.bs.modal', () => { currentId = null; });

    $('dAmount').addEventListener('change', () => {
        if (!currentId) return;
        const it = items[currentId];
        const raw = parseInt($('dAmount').value, 10);
        if (!raw || raw <= 0) { setVal(currentId, 0); return; }
        let v = Math.ceil(raw / 500) * 500;
        if (v < it.price) v = it.price;
        $('dAmount').value = v;
        setVal(currentId, v);
    });

    /* ========== KLIK (tombol + / -, chip, detail, hapus) ========== */
    document.addEventListener('click', (e) => {
        const act = e.target.closest('[data-act]');
        if (act) {
            const row = act.closest('.menu-item');
            const id = act.dataset.id || (row && row.dataset.id);
            if (id) change(id, act.dataset.act === 'plus' ? 1 : -1);
            return;
        }

        const chip = e.target.closest('[data-chip]');
        if (chip && currentId) {
            setVal(currentId, parseInt(chip.dataset.chip, 10));
            return;
        }

        if (e.target.closest('#dClear') && currentId) {
            setVal(currentId, 0);
            return;
        }

        const det = e.target.closest('[data-detail]');
        if (det) {
            const row = det.closest('.menu-item');
            if (row) openDetail(row.dataset.id);
        }
    });

    /* ========== CARI + FILTER KATEGORI ========== */
    let activeCat = 'semua';

    function applyFilter() {
        const q = $('menuSearch').value.trim().toLowerCase();
        let anyVisible = false;

        document.querySelectorAll('.menu-group').forEach((g) => {
            const tabOk = activeCat === 'semua' || g.dataset.cat === activeCat;
            let visible = 0;

            g.querySelectorAll('.menu-item').forEach((el) => {
                const hay = (el.dataset.name + ' ' + (el.dataset.desc || '')).toLowerCase();
                const ok = !q || hay.includes(q);
                el.classList.toggle('d-none', !ok);
                if (ok) visible++;
            });

            g.classList.toggle('d-none', !tabOk || (q !== '' && visible === 0));
            if (tabOk && visible > 0) anyVisible = true;
        });

        $('noResult').classList.toggle('d-none', !(q !== '' && !anyVisible));
    }

    $('menuSearch').addEventListener('input', applyFilter);
    document.querySelectorAll('.cat-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.cat-tab').forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            activeCat = tab.dataset.cat;
            applyFilter();
        });
    });

    /* ========== MENU BAWAH AKTIF SAAT SCROLL ========== */
    const navLinks = document.querySelectorAll('.nav-item[data-target]');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                navLinks.forEach((l) =>
                    l.classList.toggle('active', l.dataset.target === entry.target.id));
            }
        });
    }, { rootMargin: '-40% 0px -50% 0px' });
    ['beranda', 'menu', 'info'].forEach((id) => observer.observe($(id)));

    /* ========== MODAL INFORMASI (PENGGANTI ALERT) ========== */
    const appModalEl = $('appModal');
    const appModal = appModalEl ? new bootstrap.Modal(appModalEl) : null;
    let appModalOnHidden = null;

    function showInfoModal({ title = 'Perlu Dicek', message = '', icon = 'ℹ️', tone = 'info', okText = 'Oke', onOk = null }) {
        if (!appModalEl || !appModal) {
            window.alert(message); // fallback sangat jarang, jika markup modal tidak ada
            if (onOk) onOk();
            return;
        }
        $('appModalTitle').textContent = title;
        $('appModalMessage').textContent = message;
        $('appModalIcon').textContent = icon;
        $('appModalIcon').className = 'modal-icon ' + (tone || 'info');
        $('appModalOk').textContent = okText;
        appModalOnHidden = typeof onOk === 'function' ? onOk : null;
        appModal.show();
    }

    if (appModalEl) {
        appModalEl.addEventListener('hidden.bs.modal', () => {
            if (appModalOnHidden) {
                const cb = appModalOnHidden;
                appModalOnHidden = null;
                cb();
            }
        });
    }

    /* ========== FORM PESANAN ========== */
    const addrWrap = $('addrWrap');
    const btnGps = $('btnGps');
    const gpsStatus = $('gpsStatus');
    const custMapsLink = $('custMapsLink');

    function setGpsStatus(text, tone) {
        if (!gpsStatus) return;
        gpsStatus.textContent = text || '';
        gpsStatus.className = 'fw-semibold small ' + (tone === 'ok' ? 'text-success' : tone === 'err' ? 'text-danger' : 'text-muted');
    }

    document.querySelectorAll('input[name="method"]').forEach((r) => {
        r.addEventListener('change', () => {
            const isAntar = r.value === 'antar' && r.checked;
            addrWrap.classList.toggle('d-none', !isAntar);
            if (!isAntar) setGpsStatus('', '');
        });
    });

    if (btnGps) {
        btnGps.addEventListener('click', () => {
            if (!navigator.geolocation) {
                showInfoModal({
                    title: 'GPS tidak tersedia',
                    message: 'Perangkat/browser kamu tidak mendukung lokasi GPS. Silakan isi alamat manual ya.',
                    icon: '📍',
                    tone: 'warn',
                    okText: 'Oke'
                });
                return;
            }

            const original = btnGps.innerHTML;
            btnGps.disabled = true;
            btnGps.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Mengambil lokasi...';
            setGpsStatus('Sedang mengambil lokasi kamu...', '');

            navigator.geolocation.getCurrentPosition(async (pos) => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                const mapsLink = 'https://www.google.com/maps?q=' + lat + ',' + lng;
                custMapsLink.value = mapsLink;

                // coba isi alamat otomatis lewat reverse geocoding (OpenStreetMap/Nominatim)
                try {
                    const res = await fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lng) + '&accept-language=id');
                    if (res.ok) {
                        const data = await res.json();
                        const a = data.address || {};
                        const parts = [
                            a.road || a.hamlet || a.neighbourhood || a.village || '',
                            a.village && a.village !== (a.road || a.hamlet || a.neighbourhood) ? a.village : '',
                            a.suburb || a.city_district || '',
                            a.city || a.town || a.county || ''
                        ].filter(Boolean);
                        // buang duplikat berurutan
                        const uniq = parts.filter((p, i) => p && p !== parts[i - 1]);
                        if (uniq.length && !$('custAddr').value.trim()) {
                            $('custAddr').value = uniq.join(', ');
                        } else if (data.display_name && !$('custAddr').value.trim()) {
                            $('custAddr').value = data.display_name;
                        }
                    }
                } catch (e) {
                    // abaikan, link maps tetap tersimpan
                }

                if (!$('custAddr').value.trim()) {
                    $('custAddr').value = 'Lokasi GPS terlampir (lihat link Google Maps)';
                }

                setGpsStatus('Lokasi berhasil ditambahkan. Link Google Maps akan ikut dikirim ke WhatsApp.', 'ok');
                btnGps.disabled = false;
                btnGps.innerHTML = original;
            }, (err) => {
                let msg = 'Gagal mengambil lokasi. Silakan isi alamat manual ya.';
                if (err && err.code === 1) msg = 'Izin lokasi ditolak. Aktifkan izin lokasi di browser, lalu coba lagi.';
                else if (err && err.code === 2) msg = 'Lokasi tidak tersedia. Pastikan GPS aktif, lalu coba lagi.';
                else if (err && err.code === 3) msg = 'Permintaan lokasi habis waktu. Coba lagi ya.';
                setGpsStatus(msg, 'err');
                btnGps.disabled = false;
                btnGps.innerHTML = original;
            }, { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 });
        });
    }

    $('sendWa').addEventListener('click', () => {
        const ids = Object.keys(cart);
        if (!ids.length) return;

        const name = $('custName').value.trim();
        const method = document.querySelector('input[name="method"]:checked').value;
        const addr = $('custAddr').value.trim();
        const mapsLink = ($('custMapsLink') ? $('custMapsLink').value.trim() : '');
        const note = $('custNote').value.trim();

        if (!name) {
            showInfoModal({
                title: 'Nama belum diisi',
                message: 'Isi nama dulu ya 🙂 supaya kami tahu pesanan ini atas nama siapa.',
                icon: '✍️',
                tone: 'warn',
                okText: 'Isi Nama',
                onOk: () => $('custName').focus(),
            });
            return;
        }
        if (method === 'antar' && !addr && !mapsLink) {
            showInfoModal({
                title: 'Alamat belum diisi',
                message: 'Isi alamat pengantaran ya 🙂 atau gunakan tombol "Gunakan lokasi saya (GPS)".',
                icon: '📍',
                tone: 'warn',
                okText: 'Isi Alamat',
                onOk: () => $('custAddr').focus(),
            });
            return;
        }

        let total = 0;
        let msg = 'Halo *' + W.name + '*, saya mau pesan:\n\n';
        msg += '*Detail Pesanan:*\n';
        ids.forEach((id, idx) => {
            const it = items[id];
            const sub = subtotal(id);
            total += sub;
            const line = isFlex(id)
                ? 'beli ' + rupiah(sub)
                : cart[id] + ' ' + it.unit + ' x ' + rupiah(it.price) + ' = ' + rupiah(sub);
            msg += (idx + 1) + '. ' + it.name + ' (' + line + ')\n';
        });

        msg += '\n*Total: ' + rupiah(total) + '*\n';
        msg += '--------------------------\n';
        msg += '*Data Pemesan:*\n';
        msg += '• Nama: ' + name + '\n';
        msg += '• Cara terima: ' + (method === 'antar' ? 'Diantar ke alamat' : 'Ambil sendiri di warung') + '\n';
        if (method === 'antar') {
            if (addr) msg += '• Alamat: ' + addr + '\n';
            if (mapsLink) msg += '• Titik lokasi (Google Maps): ' + mapsLink + '\n';
        }
        if (note) msg += '• Catatan: ' + note + '\n';
        msg += '--------------------------\n';
        msg += 'Mohon diproses ya. Terima kasih 🙏';

        const win = window.open('https://wa.me/' + W.wa + '?text=' + encodeURIComponent(msg), '_blank');
        if (!win) {
            showInfoModal({
                title: 'Popup diblokir',
                message: 'Izinkan popup untuk situs ini, lalu tekan tombol kirim sekali lagi.',
                icon: '⚠️',
                tone: 'warn',
                okText: 'Mengerti'
            });
            return;
        }

        // Kosongkan keranjang agar pesanan yang sama tidak terkirim dua kali.
        cart = {};
        save();
        render();

        const sheet = document.getElementById('cartSheet');
        if (sheet && window.bootstrap && bootstrap.Offcanvas) {
            const oc = bootstrap.Offcanvas.getInstance(sheet);
            if (oc) oc.hide();
        }
    });

    render();
})();
