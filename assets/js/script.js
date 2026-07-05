/* =====================================================
   TOKO ONLINE - SCRIPT UTAMA
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Toggle Navbar Mobile (halaman pengguna) ---------- */
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            navMenu.classList.toggle('open');
        });
    }

    /* ---------- Toggle Sidebar (halaman admin) ---------- */
    const adminToggle = document.getElementById('adminToggle');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (adminToggle && sidebar) {
        adminToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }
    if (backdrop && sidebar) {
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        });
    }

    /* ---------- Pencarian & Filter Produk (client-side) ---------- */
    const searchInput = document.getElementById('searchInput');
    const chips = document.querySelectorAll('.chip');
    const productGrid = document.getElementById('productGrid');

    function filterProduk() {
        if (!productGrid) return;
        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const activeChip = document.querySelector('.chip.active');
        const kategori = activeChip ? activeChip.dataset.kategori : 'Semua';

        const cards = productGrid.querySelectorAll('.product-card');
        let tampil = 0;

        cards.forEach(function (card) {
            const nama = (card.dataset.nama || '').toLowerCase();
            const kat = card.dataset.kategori || '';
            const cocokNama = nama.includes(keyword);
            const cocokKat = (kategori === 'Semua') || (kat === kategori);

            if (cocokNama && cocokKat) {
                card.style.display = '';
                tampil++;
            } else {
                card.style.display = 'none';
            }
        });

        // Tampilkan / sembunyikan pesan "produk tidak ditemukan"
        const noResult = document.getElementById('noResult');
        if (noResult) noResult.style.display = (tampil === 0) ? 'block' : 'none';
    }

    if (searchInput) searchInput.addEventListener('input', filterProduk);

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            filterProduk();
        });
    });

    // Terapkan filter sekali saat halaman dibuka (mendukung ?cari= & ?kategori=)
    if (productGrid) filterProduk();

    /* ---------- Kontrol Jumlah (qty) di halaman detail ---------- */
    const qtyControls = document.querySelectorAll('.qty-control');
    qtyControls.forEach(function (ctrl) {
        const input = ctrl.querySelector('input');
        const btnMin = ctrl.querySelector('.qty-minus');
        const btnPlus = ctrl.querySelector('.qty-plus');
        const max = parseInt(input.getAttribute('max')) || 9999;

        if (btnMin) btnMin.addEventListener('click', function () {
            let v = parseInt(input.value) || 1;
            if (v > 1) input.value = v - 1;
        });
        if (btnPlus) btnPlus.addEventListener('click', function () {
            let v = parseInt(input.value) || 1;
            if (v < max) input.value = v + 1;
        });
        input.addEventListener('change', function () {
            let v = parseInt(input.value) || 1;
            if (v < 1) v = 1;
            if (v > max) v = max;
            input.value = v;
        });
    });

    /* ---------- Modal Konfirmasi Hapus Produk (admin) ---------- */
    const modal = document.getElementById('deleteModal');
    const modalText = document.getElementById('deleteModalText');
    const modalConfirm = document.getElementById('deleteModalConfirm');
    const modalCancel = document.getElementById('deleteModalCancel');

    document.querySelectorAll('.btn-delete-produk').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = btn.dataset.id;
            const nama = btn.dataset.nama;
            if (modalText) modalText.textContent = 'Yakin ingin menghapus produk "' + nama + '"? Tindakan ini tidak bisa dibatalkan.';
            if (modalConfirm) modalConfirm.href = 'hapus_produk.php?id=' + id;
            if (modal) modal.classList.add('show');
        });
    });
    function tutupModal() { if (modal) modal.classList.remove('show'); }
    if (modalCancel) modalCancel.addEventListener('click', tutupModal);
    if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) tutupModal(); });

    /* ---------- Preview Gambar saat Upload (admin) ---------- */
    const fileInput = document.getElementById('gambarInput');
    const preview = document.getElementById('imgPreview');
    const uploadArea = document.getElementById('uploadArea');

    if (uploadArea && fileInput) {
        uploadArea.addEventListener('click', function () { fileInput.click(); });
    }

    if (fileInput && preview) {
        fileInput.addEventListener('change', function () {
            const file = fileInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                // Tampilkan preview & GANTI kotak upload dengan gambar yang dipilih
                preview.innerHTML =
                    '<img src="' + ev.target.result + '" alt="Preview gambar">' +
                    '<div style="display:flex;gap:8px;margin-top:10px">' +
                        '<button type="button" class="btn btn-outline btn-sm" id="gantiGambar">Ganti Gambar</button>' +
                        '<button type="button" class="btn btn-danger btn-sm" id="hapusGambar">Hapus</button>' +
                    '</div>';
                if (uploadArea) uploadArea.style.display = 'none';

                // Tombol "Ganti Gambar" -> buka kembali pemilih file
                const ganti = document.getElementById('gantiGambar');
                if (ganti) ganti.addEventListener('click', function () { fileInput.click(); });

                // Tombol "Hapus" -> batalkan pilihan & munculkan lagi kotak upload
                const hapus = document.getElementById('hapusGambar');
                if (hapus) hapus.addEventListener('click', function () {
                    fileInput.value = '';
                    preview.innerHTML = '';
                    if (uploadArea) uploadArea.style.display = '';
                });
            };
            reader.readAsDataURL(file);
        });
    }

    /* ---------- Tombol Cetak Invoice ---------- */
    const printBtn = document.getElementById('printInvoice');
    if (printBtn) {
        printBtn.addEventListener('click', function () { window.print(); });
    }

    /* ---------- Auto-hilang alert sukses setelah 5 detik ---------- */
    document.querySelectorAll('.alert.auto-dismiss').forEach(function (al) {
        setTimeout(function () {
            al.style.transition = 'opacity .4s, transform .4s';
            al.style.opacity = '0';
            al.style.transform = 'translateY(-8px)';
            setTimeout(() => al.remove(), 400);
        }, 5000);
    });
});

/* ---------- Konfirmasi sederhana (dipakai inline bila perlu) ---------- */
function konfirmasi(pesan) {
    return confirm(pesan || 'Apakah Anda yakin?');
}

/* =====================================================
   FITUR INTERAKTIF TAMBAHAN — Toko Pan
   (toast, AJAX add-to-cart, scroll-reveal, count-up,
    back-to-top, navbar elevation, lightbox, validasi)
   ===================================================== */
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Sistem Notifikasi Toast ---------- */
    function toastHost() {
        let h = document.getElementById('tpToastHost');
        if (!h) { h = document.createElement('div'); h.id = 'tpToastHost'; h.className = 'tp-toast-host'; document.body.appendChild(h); }
        return h;
    }
    function tpToast(pesan, tipe) {
        tipe = tipe || 'success';
        const ic = { success: '\u2713', warning: '!', danger: '\u2715', info: 'i' };
        const t = document.createElement('div');
        t.className = 'tp-toast tp-toast-' + tipe;
        t.innerHTML = '<span class="tp-toast-ico">' + (ic[tipe] || 'i') + '</span><span>' + pesan + '</span>';
        toastHost().appendChild(t);
        requestAnimationFrame(function () { t.classList.add('show'); });
        setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 350); }, 3200);
    }
    window.tpToast = tpToast;

    /* ---------- Update badge jumlah keranjang di navbar ---------- */
    function updateCartBadge(n) {
        const link = document.querySelector('.nav-menu a.cart-link');
        if (!link) return;
        let badge = link.querySelector('.cart-count');
        if (n > 0) {
            if (!badge) { badge = document.createElement('span'); badge.className = 'cart-count'; link.appendChild(badge); }
            badge.textContent = n;
            badge.classList.remove('pop'); void badge.offsetWidth; badge.classList.add('pop');
        } else if (badge) { badge.remove(); }
    }

    /* ---------- Tambah ke Keranjang via AJAX (tanpa reload) ---------- */
    document.querySelectorAll('a[href*="aksi=tambah"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            if (link.dataset.loading === '1') return;
            link.dataset.loading = '1';
            const original = link.innerHTML;
            link.classList.add('is-loading');

            fetch(link.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (d.login) {
                        tpToast('Silakan login dulu untuk berbelanja', 'info');
                        setTimeout(function () { window.location.href = 'login.php'; }, 950);
                        return;
                    }
                    if (d.ok) {
                        updateCartBadge(d.jumlah_keranjang);
                        tpToast(d.pesan || 'Ditambahkan ke keranjang', d.tipe || 'success');
                        link.innerHTML = '\u2713 Ditambahkan';
                        link.classList.add('added');
                        setTimeout(function () { link.innerHTML = original; link.classList.remove('added'); }, 1400);
                    } else {
                        tpToast(d.pesan || 'Gagal menambahkan produk', d.tipe || 'danger');
                        link.innerHTML = original;
                    }
                })
                .catch(function () { window.location.href = link.href; })
                .finally(function () { link.classList.remove('is-loading'); delete link.dataset.loading; });
        });
    });

    /* ---------- Animasi Muncul saat Scroll (scroll reveal) ---------- */
    if ('IntersectionObserver' in window) {
        const targets = document.querySelectorAll('.feature, .section-head, .panel, .stat-card, .order-recap');
        targets.forEach(function (el) { el.classList.add('js-reveal'); });
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('revealed'); io.unobserve(en.target); }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
        targets.forEach(function (el) { io.observe(el); });
    }

    /* ---------- Angka Statistik Menghitung Naik (count-up) ---------- */
    document.querySelectorAll('.hero-stats .stat b').forEach(function (el) {
        const m = el.textContent.trim().match(/^(\d+)(.*)$/);
        if (!m) return;
        const target = parseInt(m[1], 10); const suffix = m[2] || '';
        if (!target) return;
        const dur = 1100, start = performance.now();
        function step(now) {
            const t = Math.min(1, (now - start) / dur);
            const val = Math.floor((1 - Math.pow(1 - t, 3)) * target);
            el.textContent = val + suffix;
            if (t < 1) requestAnimationFrame(step); else el.textContent = target + suffix;
        }
        requestAnimationFrame(step);
    });

    /* ---------- Navbar Mengangkat saat di-scroll ---------- */
    const nav = document.querySelector('.navbar');
    if (nav) {
        const onScrollNav = function () { nav.classList.toggle('scrolled', window.scrollY > 8); };
        onScrollNav();
        window.addEventListener('scroll', onScrollNav, { passive: true });
    }

    /* ---------- Tombol Kembali ke Atas ---------- */
    const toTop = document.createElement('button');
    toTop.className = 'tp-totop';
    toTop.setAttribute('aria-label', 'Kembali ke atas');
    toTop.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>';
    document.body.appendChild(toTop);
    toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    window.addEventListener('scroll', function () { toTop.classList.toggle('show', window.scrollY > 420); }, { passive: true });

    /* ---------- Lightbox Gambar Produk (halaman detail) ---------- */
    const detailImg = document.querySelector('.detail-img img');
    if (detailImg) {
        detailImg.style.cursor = 'zoom-in';
        detailImg.addEventListener('click', function () {
            const ov = document.createElement('div');
            ov.className = 'tp-lightbox';
            ov.innerHTML = '<img src="' + detailImg.src + '" alt="">';
            document.body.appendChild(ov);
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () { ov.classList.add('show'); });
            function close() { ov.classList.remove('show'); document.body.style.overflow = ''; setTimeout(function () { ov.remove(); }, 250); }
            ov.addEventListener('click', close);
            document.addEventListener('keydown', function esc(e) { if (e.key === 'Escape') { close(); document.removeEventListener('keydown', esc); } });
        });
    }

    /* ---------- Validasi Cocok Password (halaman daftar) ---------- */
    const pw = document.querySelector('input[name="password"]');
    const cf = document.querySelector('input[name="konfirmasi"]');
    if (pw && cf) {
        const hint = document.createElement('div');
        hint.className = 'tp-hint';
        cf.parentNode.appendChild(hint);
        function cek() {
            if (!cf.value) { hint.textContent = ''; hint.className = 'tp-hint'; return; }
            if (pw.value === cf.value) { hint.textContent = '\u2713 Password cocok'; hint.className = 'tp-hint ok'; }
            else { hint.textContent = '\u2715 Password belum cocok'; hint.className = 'tp-hint err'; }
        }
        pw.addEventListener('input', cek);
        cf.addEventListener('input', cek);
    }

});
