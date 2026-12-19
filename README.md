# Lab10Web - Praktikum 10, 11, dan 12

Praktikum 11 melanjutkan base project Praktikum 10 (PHP OOP + framework modular)
dengan autentikasi dan manajemen sesi. Praktikum 12 menambahkan REST API (JSON) dan
Fetch/AJAX. Fitur Praktikum 10 dan 11 tetap berjalan.

## Deskripsi
- Class `Database`, `Form`, dan `Auth`; front controller `index.php` dengan routing whitelist.
- CRUD artikel dan modul kategori.
- **Praktikum 11:** registrasi (`password_hash()`), login (`password_verify()` +
  `session_regenerate_id(true)`), logout, dashboard dan profil terproteksi, serta
  pembatasan route berdasarkan login dan role `admin`.
- **Praktikum 12:** REST API artikel (`api/artikel.php`) dengan respons JSON dan status HTTP yang sesuai,
  serta halaman demo Fetch (`/artikel/api-demo`) untuk melihat, menambah, mengubah, dan menghapus
  artikel tanpa reload.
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
│   ├── artikel/    index, tambah, ubah, hapus, api-demo [P12]
│   ├── kategori/   index, tambah, ubah
│   ├── auth/       register, login, logout   [P11]
│   ├── dashboard/  index, profil             [P11]
│   └── admin/      kelola                    [P11]
├── api/          artikel.php                      [P12]
├── assets/js/    artikel-api.js                   [P12]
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
| `/artikel/api-demo` | demo Fetch ke REST API | publik (menyimpan butuh login) |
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

## Dokumentasi REST API (Praktikum 12)
Endpoint: `http://localhost/NAMA_FOLDER/api/artikel.php` (contoh: `http://localhost/lab11_php_oop/api/artikel.php`).
Semua respons berformat JSON (`Content-Type: application/json; charset=utf-8`) dengan bentuk
`{"success": true|false, "message": "...", "data": ...}`.

| Method | URL | Fungsi | Login + token CSRF | Status |
|---|---|---|---|---|
| GET | `api/artikel.php` | daftar artikel | tidak | 200 |
| GET | `api/artikel.php?id=5` | satu artikel | tidak | 200, 404, 400 |
| POST | `api/artikel.php` | tambah artikel | ya | 201, 400, 401, 403 |
| PUT | `api/artikel.php?id=5` | ganti artikel (`judul` dan `isi` wajib) | ya | 200, 400, 401, 403, 404 |
| PATCH | `api/artikel.php?id=5` | ubah sebagian field | ya | 200, 400, 401, 403, 404 |
| DELETE | `api/artikel.php?id=5` | hapus artikel | ya | 200, 400, 401, 403, 404 |

Method lain menghasilkan 405 (dengan header `Allow`). Kesalahan database menghasilkan 500 dengan pesan
umum; detailnya hanya ditulis ke log server.

**Request POST / PUT** (`Content-Type: application/json`):
```json
{"judul": "Belajar API", "isi": "Isi artikel", "kategori": "Web", "status": "Publikasi"}
```
`kategori` (bawaan `Umum`) dan `status` (`Draft` atau `Publikasi`, bawaan `Draft`) opsional.
Batas: judul maksimal 255 karakter, kategori maksimal 100 karakter.

**Response 201** (POST berhasil):
```json
{"success": true, "message": "Artikel berhasil ditambahkan", "id": 7,
 "data": {"id": 7, "judul": "Belajar API", "kategori": "Web", "status": "Publikasi", "isi": "Isi artikel"}}
```
**Response 401** (belum login): `{"success": false, "message": "Silakan login terlebih dahulu"}`

**Autentikasi dan keamanan:** endpoint tulis memakai session cookie dari Praktikum 11. Karena itu setiap
request POST/PUT/PATCH/DELETE wajib mengirim header `X-CSRF-Token` (token tersedia di atribut
`data-csrf` pada halaman `/artikel/api-demo`). Tanpa login -> 401; token salah -> 403. Input divalidasi di
server, query memakai prepared statement, dan frontend menampilkan data dengan `textContent` sehingga HTML
tidak dieksekusi. Respons tidak memuat `password_hash` atau data sensitif.

## Pengujian API (Praktikum 12)
1. Buka `.../api/artikel.php` di browser -> JSON murni, status 200.
2. Buka `.../artikel/api-demo` tanpa login lalu kirim form -> pesan "Silakan login terlebih dahulu" (401).
3. Login, kirim form dengan data valid -> 201, artikel muncul tanpa reload, cek tabel `artikel` di phpMyAdmin.
4. Gunakan DevTools (Network dan Console) untuk memeriksa URL, method, status, payload, dan response.
5. Uji tombol Ubah (PUT) dan Hapus (DELETE) pada halaman demo.
6. Uji input kosong (400) dan method tak didukung (405) lewat tab Console, misalnya:
   ```js
   const t = document.getElementById('daftar-artikel').dataset.csrf;
   fetch(document.getElementById('daftar-artikel').dataset.api, {method:'POST',
     headers:{'Content-Type':'application/json','X-CSRF-Token':t}, body:'{"judul":"","isi":""}'})
     .then(r => r.json().then(j => console.log(r.status, j)));
   ```
