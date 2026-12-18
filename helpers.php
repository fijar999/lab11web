<?php
// Fungsi bantu yang dipakai oleh front controller, template, dan modul.

// BASE_URL dideteksi otomatis dari lokasi index.php,
// sehingga nama folder proyek tidak perlu ditulis manual di banyak file.
// Contoh: http://localhost/lab10_php_oop/  ->  BASE_URL = "/lab10_php_oop"
if (!defined("BASE_URL")) {
    $__base = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
    define("BASE_URL", rtrim($__base, "/"));
}

// Membuat URL internal, contoh: url("artikel/tambah")
function url($path = "")
{
    return BASE_URL . "/" . ltrim($path, "/");
}

// Mengamankan output HTML (mencegah XSS)
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
