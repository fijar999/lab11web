# Lab10Web - Praktikum 10 dan 11

Praktikum 11 melanjutkan base project Praktikum 10 (PHP OOP + framework modular)
dengan autentikasi dan manajemen sesi. Fitur Praktikum 10 tetap berjalan.

## Deskripsi
- Class `Database`, `Form`, dan `Auth`; front controller `index.php` dengan routing whitelist.
- CRUD artikel dan modul kategori.
- **Praktikum 11:** registrasi (`password_hash()`), login (`password_verify()` +
  `session_regenerate_id(true)`), logout, dashboard dan profil terproteksi, serta
  pembatasan route berdasarkan login dan role `admin`.
- Tambahan keamanan: tambah/ubah/hapus artikel memakai token CSRF; hapus hanya lewat POST.

## Kebutuhan perangkat
PHP 8.x (MySQLi), Apache dengan `mod_rewrite`, MySQL/MariaDB (XAMPP/Laragon).

## Instalasi dan konfigurasi database
1. Letakkan folder ini di `C:\xampp\htdocs\lab10_php_oop\`, nyalakan Apache dan MySQL.
2. Siapkan database `latihan_oop` (sesuaikan `config.php` bila berbeda):
   - Instalasi baru: impor `database/schema.sql`.
   - Sudah punya tabel `users` dari Praktikum 10: jalankan `database/migrasi_users.sql`.
3. Buka `http://localhost/lab10_php_oop/`.

Jika nama folder berbeda, ubah `RewriteBase` di `.htaccess`; tautan aplikasi menyesuaikan otomatis.

## Skema tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PK, auto increment | |
| `nama` | VARCHAR(100) | |
| `email` | VARCHAR(120), UNIQUE | |
| `password_hash` | VARCHAR(255), NULL | hasil `password_hash()`; NULL untuk akun lama Praktikum 10 (tidak bisa login) |
| `role` | VARCHAR(20), default `user` | `user` atau `admin` |

`password_hash` dibuat boleh NULL agar `form_input.php` (Praktikum 10, hanya nama + email)
dan data lama tetap bisa dipakai. Tabel `artikel`: `id`, `judul`, `kategori`, `status`, `isi`.

## Akun uji dan role
- Buat akun lewat menu Registrasi. Registrasi publik selalu memberi role `user`.
- Untuk menguji admin, ubah role lewat phpMyAdmin lalu login ulang:
  ```sql
  UPDATE users SET role = 'admin' WHERE email = 'email-yang-anda-daftarkan@example.com';
  ```
- Tidak ada password asli yang disimpan di repository.

## Struktur folder
```
lab10_php_oop/
├── .htaccess, config.php, helpers.php, index.php
├── class/        Database.php, Form.php, Auth.php [P11]
├── module/
│   ├── artikel/    index, tambah, ubah, hapus
│   ├── kategori/   index, tambah, ubah
│   ├── auth/       register, login, logout   [P11]
│   ├── dashboard/  index, profil             [P11]
│   └── admin/      kelola                    [P11]
├── template/     header, sidebar, footer
├── database/     schema.sql, migrasi_users.sql
└── latihan1/ latihan2/ latihan3/ pengayaan/ + form_input.php, test_*.php (Praktikum 10)
```

## Daftar route
| Route | Keterangan | Akses |
|---|---|---|
| `/artikel/index` | daftar artikel | publik |
| `/artikel/tambah`, `/artikel/ubah?id=ID` | tambah / ubah | login |
| `/artikel/hapus` | hapus (POST + token) | login |
| `/kategori/index` | daftar kategori | publik |
| `/kategori/tambah`, `/kategori/ubah` | halaman kategori | login |
| `/auth/register`, `/auth/login`, `/auth/logout` | autentikasi | publik |
| `/dashboard/index`, `/dashboard/profil` | dashboard dan profil | login |
| `/admin/kelola` | halaman admin | role admin |

## Pengujian (skenario modul 11)
1. Registrasi dengan data kosong / email tidak valid / password < 8 karakter / email sudah dipakai -> ditolak.
2. Registrasi valid -> cek `users.password_hash` berisi hash (awalan `$2y$`), bukan password asli.
3. Login salah -> pesan umum; login benar -> dashboard; refresh -> tetap login.
4. Logout lalu buka `/dashboard/index` -> diarahkan ke login.
5. Buka `/rute/tidak-ada` -> 404.
6. Login sebagai `user`, buka `/admin/kelola` -> 403; ubah role jadi `admin`, login ulang -> terbuka.
