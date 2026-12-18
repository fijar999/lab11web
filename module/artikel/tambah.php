<?php
$db = new Database();

$pesan = "";

$judul = "";
$kategori = "";
$status = "Draft";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = $_POST["status"] ?? "Draft";
    $isi = trim($_POST["isi"] ?? "");

    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {

        $pesan = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";

    } elseif ($judul === "" || $kategori === "" || $isi === "") {

        $pesan = "Semua field wajib diisi.";

    } elseif (!in_array($status, ["Draft", "Publikasi"], true)) {

        $pesan = "Status tidak valid.";

    } else {

        if ($db->insertArtikel($judul, $kategori, $status, $isi)) {
            $db->close();
            header("Location: " . url("artikel/index"));
            exit;
        }

        $pesan = "Data gagal disimpan.";
    }
}

// Membuat object Form
$form = new Form("", "Simpan Artikel");
$form->addHidden("csrf_token", Auth::csrfToken());

$form->addField("judul", "Judul Artikel", "text", [], true, $judul);
$form->addField("kategori", "Kategori", "text", [], true, $kategori);
$form->addField("status", "Status", "select", [
    "Draft" => "Draft",
    "Publikasi" => "Publikasi"
], true, $status);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $isi);

$db->close();
?>

<h2>Tambah Artikel</h2>

<p class="alert"><?= e($pesan) ?></p>

<?php $form->displayForm(); ?>
