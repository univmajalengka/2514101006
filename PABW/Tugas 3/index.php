<?php
require_once("koneksi.php");

$daftar_siswa    = [];
$error_query     = "";
$total_laki      = 0;
$total_perempuan = 0;

try {
    $result = mysqli_query($db, "SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal FROM calon_siswa ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        $daftar_siswa[] = $row;
        if (strtolower($row['jenis_kelamin']) === 'laki-laki') {
            $total_laki++;
        } elseif (strtolower($row['jenis_kelamin']) === 'perempuan') {
            $total_perempuan++;
        }
    }
    mysqli_free_result($result);
} catch (mysqli_sql_exception $e) {
    $error_query = $e->getMessage();
}
mysqli_close($db);

$total_siswa = count($daftar_siswa);

function get_initials(string $nama): string {
    $parts = preg_split('/\s+/', trim($nama));
    if (!$parts || $parts[0] === '') {
        return '?';
    }
    $first = strtoupper(substr($parts[0], 0, 1));
    $second = count($parts) > 1 ? strtoupper(substr($parts[1], 0, 1)) : '';
    return $first . $second;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB | Sekolah Kalcer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-ppdb sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="index.php">
                <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                <span class="d-flex flex-column lh-sm">
                    <span class="fw-bold text-dark fs-6">Sekolah Kalcer</span>
                    <small class="text-secondary" style="font-size: 0.72rem;">PPDB 2026/2027</small>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse mt-2 mt-lg-0" id="mainNav">
                <div class="ms-auto d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                    <a class="nav-pill-link active" href="index.php">Beranda</a>
                    <a class="nav-pill-link" href="daftar.php">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Banner -->
        <header class="hero-banner">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="hero-badge mb-3">Tahun Ajaran 2026 / 2027</span>
                        <h1 class="display-6 fw-bold mb-2">Pendaftaran Siswa Baru Sekolah Kalcer</h1>
                        <p class="mb-0 text-white-50">Data pendaftar dan formulir pendaftaran siswa baru.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="daftar.php" class="btn btn-hero-light">
                            <i class="bi bi-plus-circle-fill me-2"></i>Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="container content-overlap pb-5">
            <?php if (isset($_GET['status'])): ?>
                <?php if ($_GET['status'] === 'sukses'): ?>
                    <div class="alert alert-success alert-modern alert-dismissible fade show d-flex align-items-center gap-3 mb-4 animate-fade-up" role="alert">
                        <i class="bi bi-check-circle-fill fs-4 flex-shrink-0"></i>
                        <div>
                            <div class="fw-bold">Pendaftaran Berhasil</div>
                            <div class="small">Data calon siswa sudah tersimpan.</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php elseif ($_GET['status'] === 'gagal'): ?>
                    <div class="alert alert-danger alert-modern alert-dismissible fade show d-flex align-items-center gap-3 mb-4 animate-fade-up" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0"></i>
                        <div>
                            <div class="fw-bold">Pendaftaran Gagal</div>
                            <div class="small">Pastikan semua kolom sudah diisi dengan benar.</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Stat Cards -->
            <div class="row g-3 g-md-4 mb-4 animate-fade-up">
                <div class="col-md-4">
                    <div class="card-modern stat-card p-4 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon stat-icon-indigo">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <div class="text-secondary small fw-semibold">Total Pendaftar</div>
                                <div class="fs-2 fw-bold lh-1 mt-1"><?= $total_siswa ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-modern stat-card p-4 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon stat-icon-sky">
                                <i class="bi bi-gender-male"></i>
                            </div>
                            <div>
                                <div class="text-secondary small fw-semibold">Laki-laki</div>
                                <div class="fs-2 fw-bold lh-1 mt-1"><?= $total_laki ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-modern stat-card p-4 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon stat-icon-rose">
                                <i class="bi bi-gender-female"></i>
                            </div>
                            <div>
                                <div class="text-secondary small fw-semibold">Perempuan</div>
                                <div class="fs-2 fw-bold lh-1 mt-1"><?= $total_perempuan ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card-modern animate-fade-up">
                <div class="p-4 border-bottom d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <h2 class="h5 fw-bold mb-0">Daftar Calon Siswa</h2>
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1" id="rowCountBadge">
                            <?= $total_siswa ?> siswa
                        </span>
                    </div>
                    <?php if ($total_siswa > 0): ?>
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="search" id="searchInput" class="form-control" placeholder="Cari nama, sekolah, alamat...">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-0">
                    <?php if ($error_query !== ''): ?>
                        <div class="p-4">
                            <div class="alert alert-danger alert-modern mb-0 d-flex align-items-center gap-2">
                                <i class="bi bi-database-x fs-5"></i>
                                <span>Gagal memuat data: <?= htmlspecialchars($error_query, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </div>
                    <?php elseif ($total_siswa === 0): ?>
                        <div class="text-center py-5 px-4">
                            <div class="empty-state-icon mb-3">
                                <i class="bi bi-inbox"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-1">Belum ada pendaftar</h3>
                            <p class="text-secondary small mb-0">Data calon siswa akan muncul di sini setelah pendaftaran dikirim.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-modern mb-0" id="siswaTable">
                                <thead>
                                    <tr>
                                        <th class="ps-4" style="width: 64px;">No</th>
                                        <th>Nama</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Agama</th>
                                        <th>Sekolah Asal</th>
                                        <th class="pe-4">Alamat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($daftar_siswa as $index => $siswa): ?>
                                        <?php
                                            $is_male  = strtolower($siswa['jenis_kelamin']) === 'laki-laki';
                                            $initials = get_initials($siswa['nama']);
                                        ?>
                                        <tr class="siswa-row">
                                            <td class="ps-4 text-secondary fw-semibold"><?= $index + 1 ?></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="avatar-circle <?= $is_male ? 'avatar-male' : 'avatar-female' ?>">
                                                        <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                    <span class="fw-semibold text-dark">
                                                        <?= htmlspecialchars($siswa['nama'], ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($is_male): ?>
                                                    <span class="badge-soft-male">Laki-laki</span>
                                                <?php else: ?>
                                                    <span class="badge-soft-female">Perempuan</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge-soft-neutral">
                                                    <?= htmlspecialchars($siswa['agama'], ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </td>
                                            <td class="fw-medium text-dark">
                                                <?= htmlspecialchars($siswa['sekolah_asal'], ENT_QUOTES, 'UTF-8') ?>
                                            </td>
                                            <td class="pe-4 text-secondary small" style="max-width: 260px;">
                                                <?= htmlspecialchars($siswa['alamat'], ENT_QUOTES, 'UTF-8') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div id="noSearchResult" class="text-center py-5 px-4 d-none">
                            <div class="fw-semibold">Data tidak ditemukan</div>
                            <div class="text-secondary small">Coba kata kunci lain.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-ppdb py-3 mt-auto">
        <div class="container text-center">
            &copy; <?= date('Y') ?> <strong>Sekolah Kalcer</strong>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        (function () {
            const searchInput = document.getElementById('searchInput');
            if (!searchInput) return;

            const rows = document.querySelectorAll('#siswaTable tbody tr.siswa-row');
            const noResult = document.getElementById('noSearchResult');
            const badge = document.getElementById('rowCountBadge');

            searchInput.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach(function (row) {
                    const match = row.textContent.toLowerCase().includes(q);
                    row.classList.toggle('d-none', !match);
                    if (match) visible++;
                });

                badge.textContent = visible + ' siswa';
                noResult.classList.toggle('d-none', visible > 0);
            });
        })();
    </script>
</body>
</html>
