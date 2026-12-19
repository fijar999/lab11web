<?php

session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();
ob_start(); // memungkinkan header("Location: ...") dipakai di dalam modul

require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Mengambil path dari URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

// Memisahkan path menjadi beberapa bagian
$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan modul dan halaman
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Daftar halaman yang diizinkan (whitelist)
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",

    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];

// Halaman yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "kategori/tambah",
    "kategori/ubah",
    "admin/kelola"
];

// Halaman yang khusus role admin
$adminRoutes = [
    "admin/kelola"
];

if (isset($routes[$routeKey])) {

    if (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }

    if (in_array($routeKey, $adminRoutes, true)) {
        Auth::requireRole("admin");
    }
}

// Memanggil template header
include __DIR__ . "/template/header.php";

// Memeriksa route
if (isset($routes[$routeKey])) {

    try {
        require $routes[$routeKey];
    } catch (Throwable $e) {
        // Detail error hanya ke log, pengguna hanya melihat pesan umum
        error_log($e->getMessage());
        http_response_code(500);
        echo "<h2>500 - Terjadi Kesalahan</h2>";
        echo "<p>Permintaan tidak dapat diproses. Periksa koneksi dan struktur database.</p>";
    }

} else {
    http_response_code(404);
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
}

// Memanggil template footer
include __DIR__ . "/template/footer.php";

ob_end_flush();

?>
