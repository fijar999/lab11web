<?php

if (Auth::check()) {
    header("Location: " . url("dashboard/index"));
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $db = null;

    try {

        $db = new Database();
        $user = $db->findUserByEmail($email);

        // password_hash bisa NULL untuk akun lama (Modul 10) => dianggap gagal login
        if ($user && password_verify($password, $user["password_hash"] ?? "")) {

            session_regenerate_id(true);

            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];

            header("Location: " . url("dashboard/index"));
            exit;
        }

        $pesan = "Email atau password tidak sesuai.";

    } catch (Throwable $e) {

        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";

    } finally {

        if ($db instanceof Database) {
            $db->close();
        }
    }
}

?>

<h2>Login Pengguna</h2>

<p class="alert"><?= e($pesan) ?></p>

<form method="post">

    <label>Email</label><br>
    <input type="email" name="email" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Login</button>

</form>

<p>
    Belum punya akun?
    <a href="<?= e(url("auth/register")) ?>">Registrasi di sini</a>
</p>
