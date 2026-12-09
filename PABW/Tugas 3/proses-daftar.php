<?php
require_once("koneksi.php");

// Cek apakah tombol daftar sudah diklik dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['daftar'])) {

    // Ambil dan bersihkan data dari formulir (mencegah Undefined array key)
    $nama    = trim($_POST['nama'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');
    $jk      = trim($_POST['jenis_kelamin'] ?? '');
    $agama   = trim($_POST['agama'] ?? '');
    $sekolah = trim($_POST['sekolah_asal'] ?? ''); // PERBAIKAN: Menambahkan tanda $

    // Validasi input sisi server
    $daftar_jk    = ['laki-laki', 'perempuan'];
    $daftar_agama = ['Islam', 'Kristen', 'Hindu', 'Budha', 'Atheis'];

    if (
        $nama === '' ||
        $alamat === '' ||
        $sekolah === '' ||
        !in_array($jk, $daftar_jk, true) ||
        !in_array($agama, $daftar_agama, true)
    ) {
        header('Location: index.php?status=gagal');
        exit;
    }

    // Buat query dengan Prepared Statement (PERBAIKAN: VALUES & pencegahan SQL Injection)
    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)";

    try {
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
        $execute = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($db);

        // Apakah query simpan berhasil?
        if ($execute) {
            // Kalau berhasil alihkan ke halaman index.php dengan status=sukses
            header('Location: index.php?status=sukses');
            exit;
        } else {
            // Kalau gagal alihkan ke halaman index.php dengan status=gagal
            header('Location: index.php?status=gagal');
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        header('Location: index.php?status=gagal');
        exit;
    }
} else {
    die("Akses dilarang...");
}
?>
