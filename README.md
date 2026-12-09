# Sistem Penggajian Karyawan

## Deskripsi
Sistem Penggajian Karyawan merupakan aplikasi berbasis web yang dibuat menggunakan PHP dan MySQL untuk membantu proses pengelolaan data karyawan dan perhitungan gaji.

## Fitur Aplikasi
1. Menambahkan data karyawan.
2. Mengelola data jabatan.
3. Menghitung gaji pokok karyawan.
4. Menghitung tunjangan berdasarkan jabatan.
5. Menghitung potongan berdasarkan jumlah hari alpa.
6. Menghitung total gaji bersih.
7. Menampilkan laporan penggajian berdasarkan bulan dan tahun.
8. Mencetak laporan penggajian.

## Teknologi yang Digunakan
- PHP
- MySQL
- HTML
- CSS
- Bootstrap 5
- XAMPP
- Visual Studio Code

## Struktur Folder
```text
Penggajian_Sederhana/
│
├── config/
│   ├── classes/
│   │   └── penggajian.php
│   └── koneksi.php
│
├── pages/
│   ├── edit_jabatan.php
│   ├── jabatan.php
│   └── laporan_gaji.php
│
├── index.php
└── test_koneksi.php
```

## Cara Menjalankan Aplikasi
1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Letakkan folder project di dalam `htdocs`.
4. Siapkan database MySQL bernama `db_penggajian`.
5. Sesuaikan konfigurasi database pada file `config/koneksi.php`.
6. Buka browser.
7. Akses aplikasi melalui:

```text
http://localhost/Penggajian_Sederhana/
```

## Tujuan
Aplikasi ini dibuat sebagai tugas akhir mata kuliah Pemrograman PHP untuk menerapkan konsep pemrograman berorientasi objek (OOP), pengelolaan database, dan pengembangan aplikasi berbasis web.

---
**Project:** Sistem Penggajian Karyawan  
**Bahasa Pemrograman:** PHP  
**Database:** MySQL
