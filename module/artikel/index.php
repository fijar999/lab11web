<?php
$db = new Database();

try {
    $artikel = $db->getAllArtikel();
} finally {
    $db->close();
}
?>
<h2>Daftar Artikel</h2>

<?php if (Auth::check()): ?>
    <p><a href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a></p>
<?php endif; ?>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
        <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
    </tr>

    <?php if (!$artikel): ?>
        <tr><td colspan="<?= Auth::check() ? 5 : 4 ?>">Belum ada artikel.</td></tr>
    <?php endif; ?>

    <?php $no = 1; ?>
    <?php foreach ($artikel as $data): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($data["judul"]) ?></td>
            <td><?= e($data["kategori"]) ?></td>
            <td><?= e($data["status"]) ?></td>
            <?php if (Auth::check()): ?>
                <td>
                    <a href="<?= e(url("artikel/ubah")) ?>?id=<?= (int)$data["id"] ?>">Ubah</a>
                    |
                    <form class="inline-form" method="post"
                          action="<?= e(url("artikel/hapus")) ?>"
                          onsubmit="return confirm('Yakin ingin menghapus artikel?')">
                        <input type="hidden" name="id" value="<?= (int)$data["id"] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>
