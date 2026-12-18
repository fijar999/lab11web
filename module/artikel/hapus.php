<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<p>Metode tidak diizinkan. Gunakan tombol Hapus pada daftar artikel.</p>";
    return;
}

if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
    http_response_code(403);
    echo "<p>Token keamanan tidak valid.</p>";
    return;
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    echo "<p>ID artikel tidak valid.</p>";
    return;
}

$db = new Database();
$berhasil = $db->deleteArtikel($id);
$db->close();

if ($berhasil) {
    header("Location: " . url("artikel/index"));
    exit;
}

echo "<p>Data artikel gagal dihapus.</p>";
