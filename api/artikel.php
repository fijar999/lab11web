<?php
// REST API artikel (Praktikum 12)
//   GET    api/artikel.php          -> daftar artikel
//   GET    api/artikel.php?id=5     -> satu artikel
//   POST   api/artikel.php          -> tambah artikel      (login + token CSRF)
//   PUT    api/artikel.php?id=5     -> ganti artikel       (login + token CSRF)
//   PATCH  api/artikel.php?id=5     -> ubah sebagian       (login + token CSRF)
//   DELETE api/artikel.php?id=5     -> hapus artikel       (login + token CSRF)

// Jangan pernah mencetak error PHP ke respons: client harus menerima JSON murni.
ini_set('display_errors', '0');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

// Mengirim respons JSON lalu menghentikan skrip
function kirim($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function gagal($status, $pesan)
{
    kirim($status, ['success' => false, 'message' => $pesan]);
}

// Membaca dan memvalidasi body JSON
function bacaJson()
{
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        gagal(400, 'Body harus berupa JSON yang valid');
    }

    return $input;
}

// Mengambil ID dari query string (?id=5)
function bacaId()
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        gagal(400, 'ID tidak valid');
    }

    return $id;
}

// Panjang teks dalam karakter; tetap berjalan bila ekstensi mbstring tidak aktif
function panjangTeks($teks)
{
    return function_exists('mb_strlen') ? mb_strlen($teks, 'UTF-8') : strlen($teks);
}

// Validasi isi artikel; $data berisi seluruh field yang akan disimpan
function validasiArtikel(array $data)
{
    foreach (['judul', 'kategori', 'status', 'isi'] as $kolom) {
        if (!isset($data[$kolom]) || !is_string($data[$kolom])) {
            gagal(400, 'Field ' . $kolom . ' harus berupa teks');
        }

        $data[$kolom] = trim($data[$kolom]);
    }

    if ($data['judul'] === '' || $data['isi'] === '') {
        gagal(400, 'Judul dan isi wajib diisi');
    }

    if ($data['kategori'] === '') {
        $data['kategori'] = 'Umum';
    }

    if (panjangTeks($data['judul']) > 255 || panjangTeks($data['kategori']) > 100) {
        gagal(400, 'Judul maksimal 255 karakter dan kategori maksimal 100 karakter');
    }

    if (!in_array($data['status'], ['Draft', 'Publikasi'], true)) {
        gagal(400, 'Status harus Draft atau Publikasi');
    }

    return $data;
}

// Mengubah baris database menjadi bentuk JSON (id sebagai angka)
function bentukArtikel(array $row)
{
    return [
        'id'       => (int) $row['id'],
        'judul'    => $row['judul'],
        'kategori' => $row['kategori'],
        'status'   => $row['status'],
        'isi'      => $row['isi']
    ];
}

$method = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

// 405: method tidak didukung
if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    gagal(405, 'Method tidak diizinkan');
}

// Operasi yang mengubah data: wajib login (401) dan token CSRF (403)
if ($method !== 'GET') {

    if (!Auth::check()) {
        gagal(401, 'Silakan login terlebih dahulu');
    }

    if (!Auth::verifyCsrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
        gagal(403, 'Token keamanan tidak valid. Muat ulang halaman.');
    }
}

try {

    $db = new Database();

    /* ---------------- GET ---------------- */
    if ($method === 'GET') {

        if (isset($_GET['id'])) {
            $row = $db->getArtikel(bacaId());

            if (!$row) {
                gagal(404, 'Artikel tidak ditemukan');
            }

            kirim(200, ['success' => true, 'data' => bentukArtikel($row)]);
        }

        $data = array_map('bentukArtikel', $db->getAllArtikel());

        kirim(200, ['success' => true, 'data' => $data]);
    }

    /* ---------------- POST ---------------- */
    if ($method === 'POST') {

        $input = bacaJson();

        $data = validasiArtikel([
            'judul'    => $input['judul'] ?? '',
            'kategori' => $input['kategori'] ?? 'Umum',
            'status'   => $input['status'] ?? 'Draft',
            'isi'      => $input['isi'] ?? ''
        ]);

        if (!$db->insertArtikel($data['judul'], $data['kategori'], $data['status'], $data['isi'])) {
            gagal(500, 'Gagal menyimpan artikel');
        }

        $id = $db->lastInsertId();

        kirim(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id'      => $id,
            'data'    => bentukArtikel($db->getArtikel($id))
        ]);
    }

    /* ---------------- PUT / PATCH / DELETE (butuh ?id=) ---------------- */
    $id = bacaId();
    $lama = $db->getArtikel($id);

    if (!$lama) {
        gagal(404, 'Artikel tidak ditemukan');
    }

    if ($method === 'DELETE') {

        if (!$db->deleteArtikel($id)) {
            gagal(500, 'Gagal menghapus artikel');
        }

        kirim(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    $input = bacaJson();

    if ($method === 'PUT') {
        // PUT mengganti resource: judul dan isi wajib dikirim
        if (!array_key_exists('judul', $input) || !array_key_exists('isi', $input)) {
            gagal(400, 'PUT wajib menyertakan judul dan isi');
        }
    } else {
        // PATCH: minimal satu field yang dikenal
        if (!array_intersect(array_keys($input), ['judul', 'kategori', 'status', 'isi'])) {
            gagal(400, 'Tidak ada field yang diubah');
        }
    }

    // Field yang tidak dikirim tetap memakai nilai lama
    $data = validasiArtikel([
        'judul'    => $input['judul'] ?? $lama['judul'],
        'kategori' => $input['kategori'] ?? $lama['kategori'],
        'status'   => $input['status'] ?? $lama['status'],
        'isi'      => $input['isi'] ?? $lama['isi']
    ]);

    if (!$db->updateArtikel($id, $data['judul'], $data['kategori'], $data['status'], $data['isi'])) {
        gagal(500, 'Gagal memperbarui artikel');
    }

    kirim(200, [
        'success' => true,
        'message' => 'Artikel berhasil diperbarui',
        'data'    => bentukArtikel($db->getArtikel($id))
    ]);

} catch (Throwable $e) {
    // Detail error hanya ke log server, bukan ke client
    error_log($e->getMessage());
    gagal(500, 'Terjadi kesalahan pada server');
}
