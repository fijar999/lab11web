<style>
    .artikel-item { background: white; border: 1px solid #ccc; padding: 10px 15px; margin-bottom: 10px; }
    .artikel-item h3 { margin: 0 0 4px; }
    .artikel-item button { padding: 5px 12px; }
</style>

<h2>Daftar Artikel dari API</h2>

<?php if (!Auth::check()): ?>
    <p class="alert">Anda belum login. Daftar artikel tetap tampil, tetapi menyimpan artikel
        akan ditolak API (401).
        <a href="<?= e(url("auth/login")) ?>">Login</a></p>
<?php endif; ?>

<div id="daftar-artikel" aria-live="polite"
     data-api="<?= e(url("api/artikel.php")) ?>"
     data-csrf="<?= e(Auth::csrfToken()) ?>"
     data-login="<?= Auth::check() ? "1" : "0" ?>">
    Data akan dimuat...
</div>

<h3>Tambah / Ubah Artikel (tanpa reload)</h3>

<form id="form-artikel">
    <label>Judul</label>
    <input type="text" id="judul" maxlength="255" required>

    <label>Kategori</label>
    <input type="text" id="kategori" maxlength="100" placeholder="Umum">

    <label>Status</label>
    <select id="status">
        <option value="Draft">Draft</option>
        <option value="Publikasi">Publikasi</option>
    </select>

    <label>Isi</label>
    <textarea id="isi" rows="4" required></textarea>

    <button type="submit" id="tombol-simpan">Simpan Artikel</button>
    <button type="button" id="tombol-batal" hidden>Batal</button>
</form>

<p id="pesan-api" aria-live="polite"></p>

<script src="<?= e(url("assets/js/artikel-api.js")) ?>" defer></script>
