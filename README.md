# Aplikasi PPDB — SMK PGRI 2 Ponorogo

Aplikasi asesmen MPKK RPL menggunakan **PHP Native, MySQL, HTML, CSS, Bootstrap 5, dan JavaScript**. Tidak menggunakan Laravel atau framework PHP.

## Fitur
- Halaman utama berisi informasi PPDB serta pilihan jurusan RPL dan TKJ.
- Formulir dengan seluruh field sesuai jobsheet.
- Validasi JavaScript di browser dan validasi PHP di server.
- NISN harus tepat 10 angka dan tidak boleh terdaftar dua kali.
- Nomor HP hanya angka (8–15 digit).
- Modal Bootstrap untuk meninjau dan menyetujui ringkasan data sebelum dikirim.
- Data disimpan ke MySQL menggunakan PDO prepared statement.
- Halaman hasil setelah data berhasil tersimpan.
- Font Lexend dengan ukuran teks utama minimal 18px, desain responsif, serta animasi interaksi.

## Cara menjalankan di XAMPP
1. Ekstrak folder `PPDB_Pak_Ibnu` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, lalu aktifkan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu impor file `PPDB_Pak_Ibnu/database/db_ppdb.sql`.
   - File SQL otomatis membuat database `db_ppdb` dan tabel `pendaftaran`.
5. Pastikan konfigurasi pada `config/database.php` sesuai XAMPP. Default XAMPP: user `root`, password kosong.
6. Buka `http://localhost/PPDB_Pak_Ibnu/` di browser.

## Struktur folder
```text
PPDB_Pak_Ibnu/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/database.php
├── database/db_ppdb.sql
├── includes/
│   ├── bootstrap.php
│   ├── header.php
│   └── footer.php
├── index.php
├── form.php
├── save.php
├── result.php
└── README.md
```

## Event JavaScript yang diterapkan
- `onclick`: tombol menyetujui pengiriman pada modal konfirmasi.
- `onchange`: perubahan pilihan jurusan menampilkan keterangannya.
- `oninput`: pemeriksaan nama, NISN, dan nomor HP ketika diketik.
- `onsubmit`: validasi formulir sebelum modal konfirmasi muncul.
- `onkeyup`: penghitung digit NISN ketika tombol keyboard dilepas.

## Struktur database
Database: `db_ppdb`  
Tabel: `pendaftaran`

Kolom: `id`, `nama_lengkap`, `nisn`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `asal_sekolah`, `no_hp`, `jurusan`, dan `tanggal_daftar`.

## Catatan
Bootstrap 5 dan font Lexend dimuat dari CDN, sehingga koneksi internet diperlukan agar keduanya tampil sesuai desain. Aplikasi tetap menggunakan PHP dan MySQL lokal melalui XAMPP. Untuk pengujian, gunakan data contoh/fiktif, bukan data pribadi orang lain.
