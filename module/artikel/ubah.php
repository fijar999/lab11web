<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    echo "<p>ID artikel tidak valid.</p>";
    return;
}

$db = new Database();
$data = $db->getArtikel($id);

if (!$data) {
    $db->close();
    http_response_code(404);
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = $_POST["status"] ?? "";
    $isi = trim($_POST["isi"] ?? "");

    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {

        $pesan = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";

    } elseif ($judul === "" || $kategori === "" || $isi === "") {

        $pesan = "Semua field wajib diisi.";

    } elseif (!in_array($status, ["Draft", "Publikasi"], true)) {

        $pesan = "Status tidak valid.";

    } else {

        if ($db->updateArtikel($id, $judul, $kategori, $status, $isi)) {
            $db->close();
            header("Location: " . url("artikel/index"));
            exit;
        }

        $pesan = "Data gagal diubah.";
    }

    // Pertahankan input pengguna saat ada error
    $data["judul"] = $judul;
    $data["kategori"] = $kategori;
    $data["status"] = $status;
    $data["isi"] = $isi;
}

// Membuat object Form
$form = new Form("", "Simpan Perubahan");
$form->addHidden("csrf_token", Auth::csrfToken());

$form->addField("judul", "Judul Artikel", "text", [], true, $data["judul"]);
$form->addField("kategori", "Kategori", "text", [], true, $data["kategori"]);
$form->addField("status", "Status", "select", [
    "Draft" => "Draft",
    "Publikasi" => "Publikasi"
], true, $data["status"]);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $data["isi"]);

$db->close();
?>

<h2>Ubah Artikel</h2>

<p class="alert"><?= e($pesan) ?></p>

<?php $form->displayForm(); ?>
