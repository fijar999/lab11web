<?php

class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: " . url("auth/login"));
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            include __DIR__ . "/../template/header.php";
            echo "<h2>403 - Akses Ditolak</h2>";
            echo "<p>Anda tidak memiliki hak akses ke halaman ini.</p>";
            include __DIR__ . "/../template/footer.php";
            exit;
        }
    }

    // Token CSRF: melindungi aksi tambah/ubah/hapus dari permintaan palsu
    public static function csrfToken()
    {
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }

        return $_SESSION["csrf_token"];
    }

    public static function verifyCsrf($token)
    {
        return is_string($token)
            && !empty($_SESSION["csrf_token"])
            && hash_equals($_SESSION["csrf_token"], $token);
    }
}

?>
