# Sistem Informasi Pendaftaran Magang (SIPMAG)

## Deskripsi

Sistem Informasi Pendaftaran Magang (SIPMAG) merupakan aplikasi berbasis web yang dikembangkan menggunakan **Framework CodeIgniter 4** untuk mempermudah proses pendaftaran magang secara online. Sistem ini menyediakan layanan bagi calon peserta magang untuk melakukan registrasi akun, mengajukan pendaftaran magang, memantau status pendaftaran, serta mengunduh bukti pendaftaran.

Selain itu, sistem juga menyediakan halaman administrator yang digunakan untuk mengelola data pendaftar, posisi magang, proses seleksi, serta konfigurasi sistem seperti integrasi **Cloudflare Turnstile CAPTCHA** dan **Wablas WhatsApp API**.

Aplikasi menerapkan beberapa mekanisme keamanan seperti enkripsi credential API, password hashing, validasi CAPTCHA, serta penyimpanan encryption key pada file `.env` sehingga informasi sensitif tidak ikut tersimpan di repository.

---

# Teknologi yang Digunakan

- PHP 8.5.4
- CodeIgniter 4
- MySQL / MariaDB
- Bootstrap 5
- JavaScript
- DomPDF
- Cloudflare Turnstile CAPTCHA
- Wablas WhatsApp API

---

# Fitur Sistem

## Admin

- Login Admin
- Dashboard Admin
- Mengelola Data Pendaftar
- Mengelola Posisi Magang
- Mengelola Status Pendaftaran Magang
- Mengubah status menjadi Diproses, Diterima, atau Ditolak
- Mengelola Pengaturan Sistem
- Mengaktifkan atau menonaktifkan Cloudflare Turnstile
- Mengaktifkan atau menonaktifkan Wablas API
- Logout

---

## Pendaftar

- Registrasi akun
- Login
- Mengisi formulir pendaftaran magang
- Memilih posisi magang
- Melihat status pendaftaran
- Mengunduh bukti pendaftaran dalam format PDF
- Logout

---

# Persyaratan Sistem

Pastikan perangkat telah memenuhi kebutuhan berikut:

- PHP 8.1 atau lebih baru
- Composer
- MySQL / MariaDB
- Apache / Nginx (Laragon, XAMPP, dll.)
- Git

---

# Cara Instalasi

## 1. Clone Repository

```bash
git clone <url_repository>
```

Masuk ke folder project

```bash
cd nama-project
```

---

## 2. Install Dependency

Jalankan

```bash
composer install
```

Tunggu hingga proses instalasi selesai.

---

## 3. Konfigurasi Environment

Salin file environment

Linux / Mac

```bash
cp env .env
```

Windows

```bash
copy env .env
```

Kemudian buka file `.env`.

Atur Base URL

```ini
app.baseURL = 'http://localhost:8080'
```

Konfigurasi database

```ini
database.default.hostname = localhost
database.default.database = pendaftaran_magang
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Tambahkan Encryption Key

```ini
encryption.key = isi_dengan_encryption_key
```

> **Catatan**
>
> File `.env` tidak disertakan pada repository karena berisi konfigurasi dan informasi sensitif.

---

## 4. Membuat Database

Buat database baru

```
pendaftaran_magang
```

Kemudian import file database (`.sql`) yang telah disediakan.

---

## 5. Menjalankan Aplikasi

Jalankan server CodeIgniter

```bash
php spark serve
```

Akses aplikasi melalui browser

```
http://localhost:8080
```

---

# Konfigurasi Sistem

Konfigurasi layanan pihak ketiga dilakukan melalui halaman **Pengaturan** pada akun administrator.

Konfigurasi yang tersedia meliputi:

- Cloudflare Turnstile Site Key
- Cloudflare Turnstile Secret Key
- Wablas Token
- Wablas Secret
- Status Cloudflare Turnstile
- Status Wablas API

Credential API yang disimpan melalui halaman pengaturan akan dienkripsi sebelum disimpan ke database.

---

# Struktur Folder

```
app/
public/
vendor/
writable/
.env
composer.json
```

---

# Keamanan Sistem

Aplikasi menerapkan beberapa mekanisme keamanan, antara lain:

- Password pengguna disimpan menggunakan `password_hash()`.
- Validasi CAPTCHA menggunakan Cloudflare Turnstile.
- Credential API (Cloudflare Turnstile dan Wablas API) dienkripsi sebelum disimpan ke database.
- Encryption key dipisahkan ke dalam file `.env`.
- File `.env` tidak disertakan pada repository melalui `.gitignore`.
- Session digunakan sebagai mekanisme autentikasi pengguna.
- Credential API hanya dapat dikelola oleh administrator.

---

# Alur Penggunaan

## Pendaftar

1. Membuat akun.
2. Login ke sistem.
3. Mengisi formulir pendaftaran magang.
4. Memilih posisi magang.
5. Mengirim formulir pendaftaran.
6. Sistem mengirim notifikasi WhatsApp (jika Wablas diaktifkan).
7. Melihat status pendaftaran.
8. Mengunduh bukti pendaftaran dalam format PDF.

---

## Administrator

1. Login sebagai admin.
2. Mengelola posisi magang.
3. Melihat data pendaftar.
4. Memverifikasi pendaftaran.
5. Mengubah status pendaftaran.
6. Mengelola konfigurasi CAPTCHA.
7. Mengelola konfigurasi Wablas API.

---

# Catatan

- Cloudflare Turnstile dapat diaktifkan atau dinonaktifkan melalui menu Pengaturan.
- Wablas API dapat diaktifkan atau dinonaktifkan melalui menu Pengaturan.
- Bukti pendaftaran dapat diunduh dalam format PDF setelah pendaftaran berhasil.
- Informasi sensitif seperti encryption key tidak disimpan pada source code.

---

# Pengembang

Sistem Informasi Pendaftaran Magang (SIPMAG)

Dikembangkan menggunakan Framework CodeIgniter 4 sebagai aplikasi pengelolaan pendaftaran magang berbasis web.
