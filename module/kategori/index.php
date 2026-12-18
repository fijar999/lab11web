<h2>Daftar Kategori</h2>

<p>Halaman daftar kategori.</p>

<?php if (Auth::check()): ?>
    <a href="<?= e(url("kategori/tambah")) ?>">Tambah Kategori</a>
<?php endif; ?>
