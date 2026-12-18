<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    // 1. Menambahkan data (email unik, jadi bisa gagal jika sudah ada)
    echo "<h3>Menambahkan data</h3>";

    try {
        $db->insertUser("Fijar", "fijar@gmail.com");
        echo "Data berhasil ditambahkan!";
    } catch (mysqli_sql_exception $e) {
        echo "Data tidak ditambahkan (email kemungkinan sudah terdaftar).";
    }

    // 2. Menampilkan seluruh data
    echo "<h3>Daftar Pengguna:</h3>";

    $users = $db->getAllUsers();

    foreach ($users as $user) {
        echo "ID: " . $user["id"] . "<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br>";
        echo "<hr>";
    }

    // 3. Menghapus data uji berdasarkan email
    // (bukan id=1, karena id=1 bisa jadi akun admin yang sudah didaftarkan)
    $uji = $db->findUserByEmail("fijar@gmail.com");
    $hasil = $uji ? $db->deleteUser((int)$uji["id"]) : false;

    if ($hasil) {
        echo "<h3>Data uji berhasil dihapus!</h3>";
    } else {
        echo "<h3>Data uji tidak ditemukan / gagal dihapus!</h3>";
    }

    $db->close();

} catch (Throwable $e) {
    echo htmlspecialchars($e->getMessage());
}

?>
