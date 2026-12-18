<?php

require_once __DIR__ . '/../class/Database.php';

try {

    $db = new Database();

    // Menghapus user uji milik uji_database.php berdasarkan email.
    // (Tidak memakai id tetap seperti id=1, karena id=1 bisa jadi akun admin Anda.)
    $user = $db->findUserByEmail("fachmi@gmail.com");

    if ($user && $db->deleteUser((int)$user["id"])) {
        echo "Data user berhasil dihapus.";
    } else {
        echo "Data user tidak ditemukan atau gagal dihapus.";
    }

    $db->close();

} catch (Throwable $e) {

    echo "Error: " . htmlspecialchars($e->getMessage());

}

?>
