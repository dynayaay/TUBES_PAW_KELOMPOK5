import './bootstrap';

const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const format = (angka) => angka.toLocaleString('id-ID');

/* 1. Angka kartu dashboard menghitung naik (hanya angka murni atau "Rp 1.234") */
document.querySelectorAll('.grid > .rounded-lg p.text-xl').forEach((el) => {
    const cocok = el.textContent.trim().match(/^(Rp\s*)?(\d{1,3}(?:\.\d{3})*|\d+)$/);
    if (!cocok || kurangiGerak) return;

    const awalan = cocok[1] ?? '';
    const target = parseInt(cocok[2].replace(/\./g, ''), 10);
    if (!target) return;

    const durasi = 800;
    const mulai = performance.now();
    const langkah = (sekarang) => {
        const t = Math.min((sekarang - mulai) / durasi, 1);
        const halus = 1 - Math.pow(1 - t, 3);
        el.textContent = awalan + format(Math.round(target * halus));
        if (t < 1) requestAnimationFrame(langkah);
    };
    requestAnimationFrame(langkah);
});

/* 2. Pesan sukses/galat: klik untuk menutup, pesan sukses hilang sendiri */
const tutup = (el) => {
    el.classList.add('flash-out');
    setTimeout(() => el.remove(), 320);
};
document.querySelectorAll("main > div[class*='bg-green-50'], main > div[class*='bg-red-50']").forEach((el) => {
    el.title = 'Klik untuk menutup';
    el.addEventListener('click', () => tutup(el));
    if (el.className.includes('bg-green-50')) setTimeout(() => tutup(el), 6000);
});

/* 3. Form transaksi: tombol +/- dan total berjalan */
document.querySelectorAll('[data-qty-form]').forEach((form) => {
    const total = form.querySelector('[data-total]');
    const jumlahItem = form.querySelector('[data-items]');
    let terakhir = -1;

    const hitung = () => {
        let jumlah = 0;
        let item = 0;
        form.querySelectorAll('[data-qty-row]').forEach((baris) => {
            const input = baris.querySelector('input[type=number]');
            const qty = Math.max(0, parseInt(input.value || '0', 10) || 0);
            jumlah += qty * Number(baris.dataset.harga);
            item += qty;
            baris.classList.toggle('terpilih', qty > 0);
        });

        total.textContent = 'Rp ' + format(jumlah);
        jumlahItem.textContent = item;

        if (jumlah !== terakhir && terakhir !== -1 && !kurangiGerak) {
            total.classList.remove('bump');
            void total.offsetWidth; // memulai ulang animasi
            total.classList.add('bump');
        }
        terakhir = jumlah;
    };

    form.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-step]');
        if (!tombol) return;
        const input = tombol.closest('[data-qty-row]').querySelector('input[type=number]');
        const baru = (parseInt(input.value || '0', 10) || 0) + Number(tombol.dataset.step);
        input.value = Math.min(999, Math.max(0, baru));
        hitung();
    });
    form.addEventListener('input', hitung);
    hitung();
});

/* 4. Sidebar bisa diciutkan (diingat di browser) */
const shell = document.querySelector('[data-shell]');
const tombolCiut = document.querySelector('[data-collapse]');
if (shell && tombolCiut) {
    const KUNCI = 'wanmoein.sidebarCiut';
    let awal = false;
    try { awal = localStorage.getItem(KUNCI) === '1'; } catch (e) { /* storage dimatikan */ }
    shell.classList.toggle('ciut', awal);

    tombolCiut.addEventListener('click', () => {
        const ciut = shell.classList.toggle('ciut');
        try { localStorage.setItem(KUNCI, ciut ? '1' : '0'); } catch (e) { /* abaikan */ }
    });
}

/* 5. Cari halaman cepat: Ctrl+K */
const palet = document.querySelector('[data-palette]');
if (palet) {
    const input = palet.querySelector('[data-palette-input]');
    const daftar = palet.querySelector('[data-palette-list]');
    const halaman = [...document.querySelectorAll('.side-nav a.nav-pill')].map((a) => ({
        label: a.querySelector('.nav-label').textContent.trim(),
        href: a.href,
        ikon: a.querySelector('svg').outerHTML,
    }));
    let tampil = [];
    let dipilih = 0;

    const sorot = () => {
        daftar.querySelectorAll('li').forEach((li, i) => li.classList.toggle('dipilih', i === dipilih));
        daftar.children[dipilih]?.scrollIntoView({ block: 'nearest' });
    };

    const gambar = () => {
        daftar.replaceChildren();
        if (!tampil.length) {
            const kosong = document.createElement('li');
            kosong.className = 'kosong';
            kosong.textContent = 'Tidak ada halaman yang cocok.';
            daftar.append(kosong);
            return;
        }
        tampil.forEach((n, i) => {
            const li = document.createElement('li');
            li.setAttribute('role', 'option');
            li.insertAdjacentHTML('afterbegin', n.ikon); // ikon SVG buatan kita sendiri
            const teks = document.createElement('span');
            teks.textContent = n.label;
            li.append(teks);
            li.addEventListener('mousemove', () => {
                if (dipilih !== i) { dipilih = i; sorot(); }
            });
            li.addEventListener('click', () => { window.location.href = n.href; });
            daftar.append(li);
        });
        sorot();
    };

    const saring = () => {
        const kata = input.value.trim().toLowerCase();
        tampil = halaman.filter((n) => n.label.toLowerCase().includes(kata));
        dipilih = 0;
        gambar();
    };

    const buka = () => {
        if (palet.open) return;
        palet.showModal();
        input.value = '';
        saring();
        input.focus();
    };

    document.querySelectorAll('[data-palette-open]').forEach((b) => b.addEventListener('click', buka));
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            palet.open ? palet.close() : buka();
        }
    });
    input.addEventListener('input', saring);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') { e.preventDefault(); dipilih = Math.min(dipilih + 1, tampil.length - 1); sorot(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); dipilih = Math.max(dipilih - 1, 0); sorot(); }
        else if (e.key === 'Enter' && tampil[dipilih]) { window.location.href = tampil[dipilih].href; }
    });
    palet.addEventListener('click', (e) => { if (e.target === palet) palet.close(); });
}

/* 6. Konfirmasi hapus/batal memakai dialog sendiri, bukan confirm() bawaan browser */
const dialogYakin = document.querySelector('[data-konfirmasi]');
if (dialogYakin) {
    const pesan = dialogYakin.querySelector('[data-konfirmasi-pesan]');
    const ya = dialogYakin.querySelector('[data-konfirmasi-ya]');
    const batal = dialogYakin.querySelector('[data-konfirmasi-batal]');
    let formTertunda = null;

    document.querySelectorAll('form[onsubmit*="confirm("]').forEach((form) => {
        const cocok = form.getAttribute('onsubmit').match(/confirm\('([^']*)'\)/);
        form.dataset.pesan = cocok ? cocok[1] : 'Lanjutkan tindakan ini?';
        form.dataset.konfirmasi = '1';
        form.removeAttribute('onsubmit');
    });

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.konfirmasi) return;
        e.preventDefault();
        formTertunda = form;
        pesan.textContent = form.dataset.pesan;
        dialogYakin.showModal();
        batal.focus();
    });

    ya.addEventListener('click', () => {
        const form = formTertunda;
        formTertunda = null;
        dialogYakin.close();
        if (form) form.submit();
    });
    batal.addEventListener('click', () => { formTertunda = null; dialogYakin.close(); });
    dialogYakin.addEventListener('click', (e) => { if (e.target === dialogYakin) { formTertunda = null; dialogYakin.close(); } });
    dialogYakin.addEventListener('cancel', () => { formTertunda = null; });
}

/* 7. Baris tabel yang punya tautan "Detail" bisa diklik seluruhnya */
document.querySelectorAll('tbody tr').forEach((tr) => {
    const tautan = [...tr.querySelectorAll('a')].find((a) => /^detail$/i.test(a.textContent.trim()));
    if (!tautan) return;
    tr.classList.add('baris-klik');
    tr.addEventListener('click', (e) => {
        if (e.target.closest('a, button, input, select, form')) return;
        window.location.href = tautan.href;
    });
});

/* 8. Kotak saring cepat otomatis untuk tabel dengan 6 baris atau lebih */
document.querySelectorAll('.overflow-x-auto').forEach((bungkus) => {
    const tabel = bungkus.querySelector('table');
    if (!tabel) return;
    const baris = [...tabel.querySelectorAll('tbody tr')];
    if (baris.length < 6 || !baris.some((tr) => tr.querySelectorAll('td').length > 1)) return;

    const kotak = document.createElement('div');
    kotak.className = 'live-cari';
    const input = document.createElement('input');
    input.type = 'search';
    input.placeholder = 'Saring cepat di halaman ini...';
    input.setAttribute('aria-label', 'Saring tabel');
    const info = document.createElement('span');
    kotak.append(input, info);
    bungkus.before(kotak);

    input.addEventListener('input', () => {
        const kata = input.value.trim().toLowerCase();
        let cocok = 0;
        baris.forEach((tr) => {
            const ada = tr.textContent.toLowerCase().includes(kata);
            tr.hidden = !ada;
            if (ada) cocok++;
        });
        info.textContent = kata ? `${cocok} dari ${baris.length} baris` : '';
    });
});
