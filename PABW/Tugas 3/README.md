<h1 align="center">🏫 PPDB Sekolah Kalcer</h1>

<p align="center">
  Tugas 3 &nbsp;•&nbsp; PABW &nbsp;•&nbsp; Menangani Error di Aplikasi (Guidelines &amp; Best Practices)
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Bootstrap_5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5">
  <img src="https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" alt="XAMPP">
</p>

---

## 👤 Identitas Mahasiswa

- **Nama:** Edrick Andreas
- **NPM:** 2514101006
- **Program Studi:** Informatika
- **Fakultas:** Teknik
- **Universitas:** Universitas Majalengka
- **Mata Kuliah:** Pengembangan Aplikasi Berbasis Web (PABW)
- **Lingkungan Uji:** XAMPP (PHP 8.2.12 & MariaDB 10.4.32)

---

## 📝 Deskripsi Tugas

Tugas materi **Menulis Kode dengan Prinsip Sesuai Guidelines dan Best Practices (Menangani Error di Aplikasi)**:
1. Menjalankan kode program pendaftaran siswa baru yang terdiri dari `Form-daftar.php`, `Proses-pendaftaran-2.php`, `Koneksi.php`, dan `calon_siswa.sql`, lalu mendeteksi seluruh error beserta cara memperbaikinya.
2. Menguraikan *error message* yang teridentifikasi lengkap dengan jenis error, penyebab, penjelasan, dan perbaikan kodenya.
3. Merapikan penamaan file, menambahkan halaman tujuan redirect (`index.php`), dan memperbarui tampilan antarmuka menggunakan **Bootstrap 5** dengan tema **Sekolah Kalcer**.

---

## 🔍 Dokumentasi Deteksi dan Perbaikan Error

Berikut rincian seluruh error dan pelanggaran *best practices* yang ditemukan saat menjalankan kode awal dari soal pada XAMPP (PHP 8.2.12 & MariaDB 10.4.32):

### 1. Error Syntax (Variabel Tanpa Tanda Dollar `$`)
- **File:** `Proses-pendaftaran-2.php` → kini `proses-daftar.php`
- **Baris (Est):** 13
- **Jenis Error:** Syntax Error (*Fatal / Parse Error*)
- **Kode Awal:**
  ```php
  sekolah = $_POST['sekolah_asal'];
  ```
- **Pesan Error:**
  ```text
  Parse error: syntax error, unexpected token "=" in proses-pendaftaran-2.php on line 13
  ```
- **Penyebab:** Variabel `sekolah` didefinisikan tanpa tanda dollar (`$`) di depannya. Di PHP, seluruh nama variabel wajib diawali tanda `$`.
- **Perbaikan:** Menambahkan tanda `$` sebelum nama variabel serta `trim()` dan operator *null coalescing* (`?? ''`) untuk mencegah warning jika input tidak terkirim.
- **Kode Baru:**
  ```php
  $sekolah = trim($_POST['sekolah_asal'] ?? '');
  ```

---

### 2. Error Runtime (Koneksi Database — Password Salah & Exception PHP 8+)
- **File:** `Koneksi.php` → kini `koneksi.php`
- **Baris (Est):** 5 & 8
- **Jenis Error:** Runtime Error (*Database Connection Error*)
- **Kode Awal:**
  ```php
  $password = "12345";
  $db = mysqli_connect($server, $user, $password, $nama_database);
  ```
- **Pesan Error:**
  ```text
  Fatal error: Uncaught mysqli_sql_exception: Access denied for user 'root'@'localhost' (using password: YES)
  ```
  *(Pada PHP versi 7.x: `Warning: mysqli_connect(): (HY000/1045): Access denied for user 'root'@'localhost'`)*
- **Penyebab:** Password database di-hardcode menjadi `"12345"`, sedangkan pada konfigurasi default XAMPP password akun `root` kosong (`""`). Selain itu, pada PHP 8.1+, kegagalan `mysqli_connect()` langsung melempar exception `mysqli_sql_exception` sehingga blok `if (!$db)` tidak sempat dijalankan jika tidak dibungkus `try...catch`.
- **Perbaikan:** Mengubah `$password` menjadi `""`, mengatur charset `utf8mb4`, dan membungkus koneksi dalam blok `try...catch`.
- **Kode Baru:**
  ```php
  $password = "";
  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

  try {
      $db = mysqli_connect($server, $user, $password, $nama_database);
      mysqli_set_charset($db, "utf8mb4");
  } catch (mysqli_sql_exception $e) {
      die("Gagal terhubung dengan database: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
  }
  ```

---

### 3. Error Runtime & Setup Database (Database Belum Dibuat / Tidak Dipilih)
- **File:** `Koneksi.php` & `calon_siswa.sql` → kini `database.sql`
- **Baris (Est):** `koneksi.php` baris 8 / `calon_siswa.sql` baris 1–11
- **Jenis Error:** Runtime Error / Database Setup Error
- **Kode Awal:**
  ```sql
  CREATE TABLE `calon_siswa` (
    ...
  ) COLLATE='latin1_swedish_ci' ENGINE=InnoDB AUTO_INCREMENT=13;
  ```
- **Pesan Error:**
  ```text
  Fatal error: Uncaught mysqli_sql_exception: Unknown database 'pendaftaran_siswa'
  #1046 - No database selected (saat script SQL dijalankan sebelum memilih database)
  ```
- **Penyebab:** Database `pendaftaran_siswa` belum dibuat di server MySQL XAMPP, dan script `calon_siswa.sql` tidak menyertakan perintah `CREATE DATABASE` serta `USE`. Selain itu `AUTO_INCREMENT=13` membuat ID pendaftar pertama langsung melompat ke 13 dan collation `latin1_swedish_ci` kurang direkomendasikan dibanding `utf8mb4_unicode_ci`.
- **Perbaikan:** Menambahkan `CREATE DATABASE IF NOT EXISTS pendaftaran_siswa` dan `USE pendaftaran_siswa;`, mengganti charset/collation ke `utf8mb4_unicode_ci`, serta mengatur `AUTO_INCREMENT=1` di `database.sql`.
- **Kode Baru:** Lihat file `database.sql`.

---

### 4. Error 404 Not Found (Halaman Redirect `index.php` Belum Ada & Typo Komentar)
- **File:** `Proses-pendaftaran-2.php` → kini `proses-daftar.php`
- **Baris (Est):** 21–25
- **Jenis Error:** Missing Resource (404) / Logic Error & Typo Komentar
- **Kode Awal:**
  ```php
  if( $query ) {
      // kalau berhasil alihkan ke halaman index.php dengan status=sukses
      header('Location: index.php?status=sukses');
  } else {
      // kalau gagal alihkan ke halaman indek.ph dengan status=gagal
      header('Location: index.php?status=gagal');
  }
  ```
- **Pesan Error:**
  ```text
  404 Object not found! (saat redirect ke index.php?status=sukses atau index.php?status=gagal)
  ```
- **Penyebab:**
  1. File `index.php` sebagai tujuan redirect tidak tersedia pada 3 file awal di soal.
  2. Tidak ada perintah `exit;` setelah `header('Location: ...')` sehingga eksekusi skrip tidak langsung berhenti saat redirect.
  3. Terdapat typo pada komentar blok `else` tertulis `indek.ph` yang seharusnya `index.php`.
- **Perbaikan:** Membuat file `index.php` untuk menampilkan status pendaftaran (`sukses`/`gagal`) dan daftar calon siswa, memperbaiki typo komentar, serta menambahkan `exit;` setelah setiap `header('Location: ...')`.
- **Kode Baru:**
  ```php
  if ($execute) {
      // Kalau berhasil alihkan ke halaman index.php dengan status=sukses
      header('Location: index.php?status=sukses');
      exit;
  } else {
      // Kalau gagal alihkan ke halaman index.php dengan status=gagal
      header('Location: index.php?status=gagal');
      exit;
  }
  ```

---

### 5. Error Syntax Markup HTML (`<DOCTYPE >`) & Warning `Undefined array key`
- **File:** `Form-daftar.php` → kini `daftar.php`
- **Baris (Est):** 1 & 16–43
- **Jenis Error:** Syntax Error (HTML Markup) & Runtime Warning (PHP 8+)
- **Kode Awal:**
  ```html
  <DOCTYPE >
  ...
  <label for="nama">Nama: </label>
  <input type="text" name="nama" placeholder="nama lengkap" />
  <label><input type="radio" name="jenis_kelamin" value="laki-laki"> Laki-laki</label>
  ```
- **Pesan Error:**
  - Deklarasi `<DOCTYPE >` tidak valid sehingga browser merender halaman dalam *Quirks Mode*.
  - `Warning: Undefined array key "jenis_kelamin"` jika tombol Daftar diklik tanpa memilih salah satu radio button jenis kelamin.
- **Penyebab:** Penulisan deklarasi HTML5 kurang `!` dan `html`. Selain itu, atribut `for` pada `<label>` tidak punya pasangan `id` pada input, dan belum ada atribut `required` maupun validasi input di sisi server.
- **Perbaikan:** Mengubah baris 1 menjadi `<!DOCTYPE html>`, menambahkan `lang="id"` dan `<meta charset="UTF-8">`, melengkapi atribut `id`, `maxlength`, dan `required`, serta menambahkan validasi sisi server di `proses-daftar.php`.
- **Kode Baru:** Lihat file `daftar.php` dan `proses-daftar.php`.

---

### 6. Security Vulnerability (SQL Injection) & Standar SQL (`VALUE` → `VALUES`)
- **File:** `Proses-pendaftaran-2.php` → kini `proses-daftar.php`
- **Baris (Est):** 16–17
- **Jenis Error:** Security Vulnerability / Poor Practice
- **Kode Awal:**
  ```php
  $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUE ('$nama', '$alamat', '$jk', '$agama', '$sekolah')";
  $query = mysqli_query($db, $sql);
  ```
- **Pesan Error:** Jika input mengandung tanda kutip tunggal (misalnya nama `Ma'ruf`), muncul:
  ```text
  Fatal error: Uncaught mysqli_sql_exception: You have an error in your SQL syntax...
  ```
  Selain itu aplikasi rentan terhadap serangan **SQL Injection**.
- **Penyebab:** Menggunakan interpolasi variabel langsung ke dalam string SQL tanpa parameter binding dan memakai keyword non-standar `VALUE` alih-alih `VALUES`.
- **Perbaikan:** Mengimplementasikan **Prepared Statements** (`mysqli_prepare`, `mysqli_stmt_bind_param`, `mysqli_stmt_execute`, `mysqli_stmt_close`) dengan keyword standar `VALUES (?, ?, ?, ?, ?)`, serta menggunakan `htmlspecialchars()` saat menampilkan data di `index.php` untuk mencegah XSS.
- **Kode Baru:**
  ```php
  $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($db, $sql);
  mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
  $execute = mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);
  ```

---

### 7. Guidelines & Portability (Penamaan File & Pemakaian `require_once`)
- **File:** Seluruh file PHP
- **Jenis Error:** Portability / Coding Guidelines Issue
- **Penyebab:** Instruksi awal menuliskan nama file berawalan huruf besar (`Form-daftar.php`, `Proses-pendaftaran-2.php`, `Koneksi.php`) sedangkan kode memanggilnya dengan huruf kecil (`proses-pendaftaran-2.php`, `koneksi.php`). Di server Linux yang *case-sensitive* hal ini menyebabkan error `404 Not Found` atau `Failed to open stream`. Selain itu, `include("koneksi.php")` tidak langsung menghentikan program jika file koneksi gagal dimuat.
- **Perbaikan:** Menyeragamkan seluruh nama file menjadi huruf kecil yang ringkas dan mengganti `include()` dengan `require_once("koneksi.php")`.

---

## 📂 Struktur Folder

| File Saat Ini | Nama Awal di Soal | Keterangan |
| --- | --- | --- |
| `index.php` | *(tambahan)* | Halaman beranda, ringkasan jumlah pendaftar, notifikasi status, & tabel pendaftar |
| `daftar.php` | `Form-daftar.php` | Formulir pendaftaran siswa baru (Bootstrap 5) |
| `proses-daftar.php` | `Proses-pendaftaran-2.php` | Validasi input & simpan data dengan Prepared Statements |
| `koneksi.php` | `Koneksi.php` | Koneksi database `pendaftaran_siswa` dengan `try...catch` |
| `database.sql` | `calon_siswa.sql` | Script SQL untuk membuat database & tabel `calon_siswa` |
| `assets/css/style.css` | *(tambahan)* | Styling kustom Bootstrap 5 untuk **Sekolah Kalcer** |
| `README.md` | *(dokumentasi)* | Laporan analisis deteksi & perbaikan error |

```text
Tugas 3/
├── assets/
│   └── css/
│       └── style.css
├── daftar.php
├── database.sql
├── index.php
├── koneksi.php
├── proses-daftar.php
└── README.md
```

---

## 🚀 Cara Menjalankan di XAMPP

1. Letakkan isi folder `Tugas 3` ke dalam direktori `htdocs` XAMPP (misalnya `C:\xampp\htdocs\Tugas3PABW`).
2. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, lalu impor file `database.sql` (akan otomatis membuat database `pendaftaran_siswa` dan tabel `calon_siswa`).
4. Buka browser dan akses:
   ```text
   http://localhost/Tugas3PABW/
   ```
   atau langsung ke formulir pendaftaran:
   ```text
   http://localhost/Tugas3PABW/daftar.php
   ```
