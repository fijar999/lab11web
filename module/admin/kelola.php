<?php
$user = Auth::user();
?>
<h2>Halaman Khusus Admin</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>
<p>Halaman ini hanya dapat dibuka oleh pengguna dengan role <strong>admin</strong>.</p>
<p>Role akun kamu: <?= e($user["role"]) ?></p>
