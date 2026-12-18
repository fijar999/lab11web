-- Migrasi: tabel `users` LAMA dari Modul 10 (hanya id, nama, email) di database latihan_oop.
-- Khusus MariaDB (bawaan XAMPP) karena memakai "IF NOT EXISTS" pada ADD COLUMN.
-- Jika memakai MySQL, jalankan baris ADD COLUMN satu per satu hanya untuk kolom yang belum ada.
USE latihan_oop;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Tabel artikel belum ada di Modul 10:
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Draft',
    isi TEXT NOT NULL
) ENGINE=InnoDB;

-- DISARANKAN: jadikan email unik agar tidak ada akun ganda.
-- Langkah 1 menghapus email ganda dari uji coba lama (yang id-nya terkecil dipertahankan),
-- langkah 2 memasang aturan UNIQUE. Jalankan sekali saja (langkah 2 error jika UNIQUE sudah ada).
DELETE u1 FROM users u1
    JOIN users u2 ON u1.email = u2.email AND u1.id > u2.id;
ALTER TABLE users ADD UNIQUE (email);

-- Setelah mendaftar lewat halaman Registrasi, jadikan satu akun sebagai admin:
-- UPDATE users SET role = 'admin' WHERE email = 'email-yang-anda-daftarkan@example.com';
