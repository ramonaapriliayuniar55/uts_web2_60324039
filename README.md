# Sistem Pengelolaan Kategori Buku

* **Nama:** Ramona Aprilia Yuniar
* **NIM:** 60324039

---

## Gambaran Aplikasi

Aplikasi ini dibuat untuk membantu pengelolaan data kategori buku secara sederhana.
Pengguna dapat menambahkan, melihat, mengubah, dan menghapus data kategori melalui antarmuka berbasis web.

Aplikasi dikembangkan menggunakan:

* PHP (Native)
* MySQL
* Bootstrap (untuk tampilan)

Fitur yang tersedia:

* Menampilkan daftar kategori
* Menambahkan data kategori baru
* Mengedit data kategori
* Menghapus data kategori
* Validasi input pada form
* Keamanan query menggunakan prepared statement

---

## Cara Instalasi dan Menjalankan

### 1. Persiapan

Pastikan perangkat sudah terpasang:

* XAMPP / Laragon
* Web browser (Chrome/Edge)
* PHP & MySQL

---

### 2. Menyimpan Project

Letakkan folder project ke dalam direktori:

```C:\xampp\htdocs\uts_60324039
```
### 3. Membuat Database

Buka phpMyAdmin melalui:

```"http://localhost/phpmyadmin"
```

Kemudian jalankan perintah SQL berikut:

```sql id="r7x8bn"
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

### 4. Konfigurasi Koneksi Database

Buka file:

```"config/database.php"
```

Sesuaikan dengan konfigurasi MySQL di komputer:

```php id="s8x9df"
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uts_perpustakaan_60324039');
```

---

### 5. Menjalankan Aplikasi

Buka browser dan akses:

```"http://localhost/uts_60324039/index.php"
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

link GitHub :

```"https://github.com/username/uts-kategori-buku"
```
