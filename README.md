# PPDB - SMK Nusantara Digital (PHP Native + MySQL)

## Cara menjalankan (XAMPP)
1. Aktifkan **Apache** dan **MySQL** di XAMPP.
2. Ekstrak folder ini ke `C:\xampp\htdocs\UJIAN_PPDB_NAMA_SISWA`.
3. Buka `http://localhost/phpmyadmin` -> tab **Import** -> pilih `database/db_ppdb.sql` -> Go.
4. Buka `http://localhost/UJIAN_PPDB_NAMA_SISWA/`.

Jika MySQL memakai password, ubah di `config/database.php`.

## Akun
- **Admin**: `http://localhost/UJIAN_PPDB_NAMA_SISWA/admin_login.php` -> username `admin`, password `admin123` (ganti setelah ujian).
- **Pendaftar**: buat akun di `register.php` (NISN + password), lalu login di `login.php`. Formulir pendaftaran hanya bisa diisi setelah login, NISN otomatis terkunci sesuai akun.

> Karena ada tabel baru (`akun_pendaftar`, `admin`), import ulang `database/db_ppdb.sql` (data lama di tabel `pendaftaran` akan terhapus).
