<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        // Pastikan error mysqli selalu berupa exception (perilaku PHP 8.1+),
        // termasuk di PHP 8.0 ke bawah.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
        } catch (mysqli_sql_exception $e) {
            // Detail error hanya masuk log, tidak ditampilkan ke pengguna
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Query mentah (bawaan Modul 10). Jangan memasukkan input pengguna ke sini;
    // gunakan method ber-prepared statement di bawah.
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------------- USERS (Modul 10) ---------------- */

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    /* ---------------- AUTH (Modul 11) ---------------- */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    // Registrasi publik selalu menghasilkan role "user"
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);

        return $stmt->execute();
    }

    /* ---------------- ARTIKEL ---------------- */

    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT * FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, isi)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $judul, $kategori, $status, $isi);

        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $status, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel
             SET judul = ?, kategori = ?, status = ?, isi = ?
             WHERE id = ?"
        );

        $stmt->bind_param("ssssi", $judul, $kategori, $status, $isi, $id);

        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // ID baris terakhir yang di-INSERT (dipakai endpoint API)
    public function lastInsertId()
    {
        return (int) $this->conn->insert_id;
    }

    public function close()
    {
        $this->conn->close();
    }
}

?>
