# ProBite CRUD — Fullstack PHP + PDO

Aplikasi CRUD fullstack berbasis **PHP** dan **PDO** (mendukung **SQLite** secara bawaan maupun **MySQL** via `.env`) dengan case **Manajemen Menu & Target Nutrisi ProBite**, mereferensikan arsitektur backend `PWEB-PHP`.

## Fitur & Logika Utama
- **Post / Redirect / Get (HTTP 303):** Mencegah pengiriman ulang form (`POST`) saat halaman di-refresh.
- **Keamanan Server-Side:** Validasi panjang string, tipe integer, daftar opsi valid (`in_array`), penolakan input array, verifikasi **CSRF token** (`hash_equals`), **PDO prepared statements** (`ATTR_EMULATE_PREPARES => false`), isolasi data per sesi via `workspace_id`, escaping wildcard `LIKE`, serta output aman lewat `htmlspecialchars()`.
- **Operasi CRUD Lengkap:** Ringkasan & statistik (`index.php`), daftar dengan pencarian, filter kategori, dan paginasi 8 baris (`list-menu.php`), tambah (`form-tambah.php` -> `proses-tambah.php`), edit (`form-edit.php` -> `proses-edit.php`), detail (`detail.php`), dan konfirmasi hapus (`hapus.php`).

## Cara Menjalankan
### 1. Built-in Server PHP (SQLite Otomatis)
```bash
php -S localhost:8000 -t public
```
Buka `http://localhost:8000` di browser. File database SQLite akan otomatis dibuat di `storage/probite.sqlite`.

### 2. Menggunakan MySQL (Opsional)
1. Impor skema `database/mysql.sql` ke MySQL.
2. Salin `.env.example` menjadi `.env` dan atur `DB_DRIVER=mysql`, `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
