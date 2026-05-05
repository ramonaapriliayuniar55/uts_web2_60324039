# Sistem Pengelolaan Kategori Buku

**Nama:** Ramona Aprilia Yuniar
**NIM:** 60324039

---

##  Gambaran Aplikasi

Aplikasi ini dibuat untuk membantu pengelolaan data kategori buku secara sederhana.
Pengguna dapat menambahkan, melihat, mengubah, dan menghapus data kategori melalui antarmuka berbasis web.

### Teknologi yang digunakan:

* PHP (Native)
* MySQL
* Bootstrap

### Fitur:

* Menampilkan daftar kategori
* Menambahkan kategori baru
* Mengedit kategori
* Menghapus kategori
* Validasi input form
* Keamanan menggunakan prepared statement

---

## Cara Instalasi dan Menjalankan

### 1. Persiapan

Pastikan sudah terinstall:

* XAMPP / Laragon
* Web Browser (Chrome / Edge)
* PHP & MySQL

---

### 2. Menyimpan Project

Letakkan folder project ke:

```
C:\xampp\htdocs\uts_60324039
```

---

### 3. Membuat Database

Buka phpMyAdmin:

```
http://localhost/phpmyadmin
```

Jalankan SQL berikut:

```sql
CREATE DATABASE uts_perpustakaan_60324039;

USE uts_perpustakaan_60324039;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    kode_kategori VARCHAR(10) UNIQUE NOT NULL,
    nama_kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    status ENUM('Aktif', 'Nonaktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

### 4. Konfigurasi Database

Buka file:

```
config/database.php
```

Isi konfigurasi:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uts_perpustakaan_60324039');
```

---

### 5. Menjalankan Aplikasi

Buka browser:

```
http://localhost/uts_60324039/index.php
```

---

## Struktur Direktori

```
uts_60324039/
│
├── config/
│   └── database.php
│
├── index.php
├── create.php
├── edit.php
├── delete.php
│
└── README.md
```

---

## Repository GitHub

https://github.com/ramonaapriliayuniar55/uts_web2_60324039
