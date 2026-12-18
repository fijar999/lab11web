<?php
$user = Auth::user();
?>

<h2>Dashboard Pengguna</h2>

<p>Selamat datang, <?= e($user["nama"]) ?>!</p>
<p>Email: <?= e($user["email"]) ?></p>
<p>Role: <?= e($user["role"]) ?></p>

<a href="<?= e(url("auth/logout")) ?>">Logout</a>
