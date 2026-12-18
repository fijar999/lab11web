<?php

require_once __DIR__ . '/../class/Database.php';

try {

    // Membuat object Database
    $db = new Database();

    echo "<h2>Koneksi Database Berhasil</h2>";

    // Menambahkan data (email bersifat unik, jadi bisa gagal jika sudah ada)
    try {
        $hasil = $db->insertUser("Fachmi", "fachmi@gmail.com");
        echo $hasil ? "Data berhasil ditambahkan.<br>" : "Data gagal ditambahkan.<br>";
    } catch (mysqli_sql_exception $e) {
        echo "Data tidak ditambahkan (email kemungkinan sudah terdaftar).<br>";
    }

    // Membaca data
    echo "<h3>Daftar User</h3>";

    $users = $db->getAllUsers();

    foreach ($users as $user) {
        echo "ID: " . htmlspecialchars($user["id"]) . "<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br>";
        echo "<hr>";
    }

    // Menutup koneksi
    $db->close();

} catch (Throwable $e) {

    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());

}

?>
