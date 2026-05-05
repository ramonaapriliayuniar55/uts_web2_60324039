# Aplikasi Sistem Pengelolaan Kategori Buku (PHP & MySQL)

## Identitas
- **Nama** : Ramona Aprilia Yuniar 
- **NIM**  : 60324039  


## Deskripsi Aplikasi
Aplikasi ini dibuat untuk membantu pengelolaan data kategori buku secara sederhana.  
Pengguna dapat menambahkan, melihat, mengubah, dan menghapus data kategori melalui antarmuka berbasis web..


## Fitur Aplikasi
- Menampilkan daftar kategori
- Menambah data kategori
- Mengedit data kategori
- Menghapus data kategori
- Koneksi database menggunakan MySQLi
- Struktur folder modular dan rapi


## Cara Instalasi dan Menjalankan Aplikasi
Pastikan perangkat telah terinstall:
- PHP 8
- MySQL
- Laragon
- Web Browser (Chrome / Firefox)


## Struktur Folder Project

```text
UTS-60324003/
├── config/
│   └── database.php        # Konfigurasi koneksi database MySQL
│
├── index.php               # Halaman list data anggota (READ)
├── create.php              # Form & proses tambah anggota (CREATE)
├── edit.php                # Form & proses edit anggota (UPDATE)
├── delete.php              # Proses hapus anggota (DELETE)
│
├── database_backup.sql     # File export database
└── README.md               # Dokumentasi project
```

### Link Repository
Link repository menggunakan Git:
```bash
 git clone https://github.com/ramonaapriliayuniar55/uts_web2_60324039.git