<nav>
    <h3>Menu</h3>

    <a href="<?= e(url("artikel/index")) ?>">Daftar Artikel</a>
    <a href="<?= e(url("artikel/api-demo")) ?>">Demo API (Fetch)</a>
    <a href="<?= e(url("kategori/index")) ?>">Daftar Kategori</a>

    <?php if (Auth::check()): ?>
        <a href="<?= e(url("dashboard/index")) ?>">Dashboard</a>
        <a href="<?= e(url("dashboard/profil")) ?>">Profil</a>
        <a href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a>
        <a href="<?= e(url("kategori/tambah")) ?>">Tambah Kategori</a>

        <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
            <a href="<?= e(url("admin/kelola")) ?>">Kelola Admin</a>
        <?php endif; ?>

        <a href="<?= e(url("auth/logout")) ?>">Logout</a>
    <?php else: ?>
        <a href="<?= e(url("auth/login")) ?>">Login</a>
        <a href="<?= e(url("auth/register")) ?>">Registrasi</a>
    <?php endif; ?>
</nav>
