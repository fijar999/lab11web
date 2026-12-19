// Praktikum 12: Fetch API untuk daftar artikel (GET) dan simpan/ubah/hapus (POST/PUT/DELETE).
// Semua data dari server ditampilkan dengan textContent, bukan innerHTML,
// sehingga karakter HTML tampil sebagai teks dan tidak dieksekusi.
(function () {
    'use strict';

    const container = document.getElementById('daftar-artikel');
    if (!container) {
        return;
    }

    const API_URL = container.dataset.api;
    const CSRF_TOKEN = container.dataset.csrf;
    const SUDAH_LOGIN = container.dataset.login === '1';

    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-api');
    const tombolSimpan = document.getElementById('tombol-simpan');
    const tombolBatal = document.getElementById('tombol-batal');

    let idDiubah = null; // null = mode tambah, angka = mode ubah (PUT)

    // Mengirim request ke API dan mengembalikan {response, result}
    async function panggilApi(method, url, payload) {
        const options = { method: method, headers: {} };

        if (method !== 'GET') {
            options.headers['X-CSRF-Token'] = CSRF_TOKEN;
        }

        if (payload !== undefined) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(payload);
        }

        let response;
        try {
            response = await fetch(url, options);
        } catch (error) {
            // Jaringan putus / server mati
            throw new Error('Tidak dapat terhubung ke server');
        }

        let result;
        try {
            result = await response.json();
        } catch (error) {
            throw new Error('Respons server bukan JSON (HTTP ' + response.status + ')');
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'HTTP ' + response.status);
        }

        return result;
    }

    function buatTombol(teks, aksi) {
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.textContent = teks;
        tombol.addEventListener('click', aksi);
        return tombol;
    }

    function tampilkanArtikel(artikel) {
        const item = document.createElement('article');
        item.className = 'artikel-item';

        const judul = document.createElement('h3');
        const meta = document.createElement('small');
        const isi = document.createElement('p');

        judul.textContent = artikel.judul;
        meta.textContent = artikel.kategori + ' | ' + artikel.status;
        isi.textContent = artikel.isi;

        item.append(judul, meta, isi);

        if (SUDAH_LOGIN) {
            item.append(
                buatTombol('Ubah', () => mulaiUbah(artikel)),
                ' ',
                buatTombol('Hapus', () => hapusArtikel(artikel))
            );
        }

        container.appendChild(item);
    }

    // GET: ambil dan tampilkan daftar (loading, kosong, error)
    async function loadArtikel() {
        container.textContent = 'Memuat data...';

        try {
            const result = await panggilApi('GET', API_URL);

            container.replaceChildren();

            if (result.data.length === 0) {
                container.textContent = 'Belum ada artikel.';
                return;
            }

            result.data.forEach(tampilkanArtikel);
        } catch (error) {
            container.textContent = 'Gagal memuat data: ' + error.message;
            console.error(error);
        }
    }

    function resetForm() {
        form.reset();
        idDiubah = null;
        tombolSimpan.textContent = 'Simpan Artikel';
        tombolBatal.hidden = true;
    }

    function mulaiUbah(artikel) {
        idDiubah = artikel.id;
        document.getElementById('judul').value = artikel.judul;
        document.getElementById('kategori').value = artikel.kategori;
        document.getElementById('status').value = artikel.status;
        document.getElementById('isi').value = artikel.isi;
        tombolSimpan.textContent = 'Perbarui Artikel';
        tombolBatal.hidden = false;
        pesan.textContent = 'Mengubah artikel #' + artikel.id;
        form.scrollIntoView({ behavior: 'smooth' });
    }

    // DELETE
    async function hapusArtikel(artikel) {
        if (!window.confirm('Hapus artikel "' + artikel.judul + '"?')) {
            return;
        }

        try {
            const result = await panggilApi('DELETE', API_URL + '?id=' + artikel.id);
            pesan.textContent = result.message;
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    }

    // POST (tambah) atau PUT (ubah) tanpa reload halaman
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            kategori: document.getElementById('kategori').value.trim(),
            status: document.getElementById('status').value,
            isi: document.getElementById('isi').value.trim()
        };

        pesan.textContent = 'Mengirim data...';

        try {
            const result = idDiubah === null
                ? await panggilApi('POST', API_URL, payload)
                : await panggilApi('PUT', API_URL + '?id=' + idDiubah, payload);

            pesan.textContent = result.message;
            resetForm();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });

    tombolBatal.addEventListener('click', () => {
        resetForm();
        pesan.textContent = '';
    });

    // Dengan atribut defer, DOM sudah siap saat skrip berjalan; tetap dijaga
    // agar loadArtikel() hanya dipanggil satu kali.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadArtikel);
    } else {
        loadArtikel();
    }
})();
