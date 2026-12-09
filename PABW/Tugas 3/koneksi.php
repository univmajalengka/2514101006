<?php
// Konfigurasi koneksi database MySQL (default XAMPP)
$server        = "localhost";
$user          = "root";
$password      = ""; // PERBAIKAN: Password default XAMPP kosong (sebelumnya "12345")
$nama_database = "pendaftaran_siswa";

// Mengaktifkan mode exception pada mysqli agar error koneksi tertangani dengan rapi (PHP 8+)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = mysqli_connect($server, $user, $password, $nama_database);
    mysqli_set_charset($db, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Gagal terhubung dengan database: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>
