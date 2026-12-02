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
