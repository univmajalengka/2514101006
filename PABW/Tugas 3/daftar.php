<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran | Sekolah Kalcer</title>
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
                    <a class="nav-pill-link" href="index.php">Beranda</a>
                    <a class="nav-pill-link active" href="daftar.php">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Header -->
        <header class="hero-banner hero-compact">
            <div class="container">
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item">
                            <a href="index.php" class="text-white-50 text-decoration-none">Beranda</a>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Daftar</li>
                    </ol>
                </nav>
                <h1 class="h2 fw-bold mb-1">Formulir Pendaftaran Siswa Baru</h1>
                <p class="text-white-50 mb-0">Sekolah Kalcer &middot; Tahun Ajaran 2026/2027</p>
            </div>
        </header>

        <!-- Form Card -->
        <div class="container content-overlap pb-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">
                    <div class="card-modern animate-fade-up">
                        <div class="form-card-header d-flex align-items-center gap-3">
                            <div class="stat-icon stat-icon-indigo">
                                <i class="bi bi-person-vcard-fill"></i>
                            </div>
                            <div>
                                <h2 class="h5 fw-bold mb-0">Data Calon Siswa</h2>
                                <p class="text-secondary small mb-0">Isi semua kolom yang bertanda <span class="text-danger fw-bold">*</span>.</p>
                            </div>
                        </div>

                        <div class="p-4 p-md-5">
                            <form action="proses-daftar.php" method="POST" id="formPendaftaran" class="needs-validation" novalidate>
                                <fieldset class="border-0 p-0 m-0">
                                    <!-- Nama -->
                                    <div class="mb-4">
                                        <label for="nama" class="form-label form-label-modern">
                                            Nama Lengkap <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group input-group-modern has-validation">
                                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama lengkap" maxlength="64" required>
                                            <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                                        </div>
                                    </div>

                                    <!-- Jenis Kelamin -->
                                    <div class="mb-4">
                                        <span class="form-label form-label-modern d-block">
                                            Jenis Kelamin <span class="text-danger">*</span>
                                        </span>
                                        <div class="row g-3">
                                            <div class="col-sm-6">
                                                <div class="gender-option">
                                                    <input type="radio" id="jk_laki" name="jenis_kelamin" value="laki-laki" required>
                                                    <label class="gender-card" for="jk_laki">
                                                        <span class="gender-icon"><i class="bi bi-gender-male"></i></span>
                                                        <span class="fw-semibold text-dark">Laki-laki</span>
                                                        <i class="bi bi-check-circle-fill gender-check"></i>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="gender-option">
                                                    <input type="radio" id="jk_perempuan" name="jenis_kelamin" value="perempuan" required>
                                                    <label class="gender-card" for="jk_perempuan">
                                                        <span class="gender-icon"><i class="bi bi-gender-female"></i></span>
                                                        <span class="fw-semibold text-dark">Perempuan</span>
                                                        <i class="bi bi-check-circle-fill gender-check"></i>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="genderFeedback" class="text-danger small mt-2 d-none">
                                            Pilih jenis kelamin terlebih dahulu.
                                        </div>
                                    </div>

                                    <!-- Agama & Sekolah Asal -->
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-5">
                                            <label for="agama" class="form-label form-label-modern">
                                                Agama <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select form-select-modern" id="agama" name="agama" required>
                                                <option value="" selected disabled>Pilih agama...</option>
                                                <option value="Islam">Islam</option>
                                                <option value="Kristen">Kristen</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Budha">Budha</option>
                                                <option value="Atheis">Atheis</option>
                                            </select>
                                            <div class="invalid-feedback">Pilih agama terlebih dahulu.</div>
                                        </div>
                                        <div class="col-md-7">
                                            <label for="sekolah_asal" class="form-label form-label-modern">
                                                Sekolah Asal <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group input-group-modern has-validation">
                                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                                <input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" placeholder="Nama sekolah asal" maxlength="64" required>
                                                <div class="invalid-feedback">Sekolah asal wajib diisi.</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Alamat -->
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label for="alamat" class="form-label form-label-modern">
                                                Alamat <span class="text-danger">*</span>
                                            </label>
                                            <small class="text-secondary" id="alamatCounter">0 / 255</small>
                                        </div>
                                        <textarea class="form-control form-control-modern" id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap" maxlength="255" required></textarea>
                                        <div class="invalid-feedback">Alamat wajib diisi.</div>
                                    </div>

                                    <hr class="my-4 border-secondary-subtle">

                                    <div class="d-flex flex-column-reverse flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2">
                                        <div class="d-flex gap-2">
                                            <a href="index.php" class="btn btn-light border fw-semibold px-3 py-2 rounded-3">
                                                <i class="bi bi-arrow-left me-1"></i>Kembali
                                            </a>
                                            <button type="reset" class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3" id="btnReset">
                                                Reset
                                            </button>
                                        </div>
                                        <button type="submit" name="daftar" value="Daftar" class="btn btn-brand px-4 py-2">
                                            <i class="bi bi-check2-circle me-1"></i>Daftar
                                        </button>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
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
            const form = document.getElementById('formPendaftaran');
            const alamat = document.getElementById('alamat');
            const counter = document.getElementById('alamatCounter');
            const genderRadios = document.querySelectorAll('input[name="jenis_kelamin"]');
            const genderFeedback = document.getElementById('genderFeedback');
            const btnReset = document.getElementById('btnReset');

            function updateCounter() {
                counter.textContent = alamat.value.length + ' / 255';
            }

            function isGenderSelected() {
                return Array.from(genderRadios).some(function (r) { return r.checked; });
            }

            alamat.addEventListener('input', updateCounter);

            genderRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (isGenderSelected()) {
                        genderFeedback.classList.add('d-none');
                    }
                });
            });

            btnReset.addEventListener('click', function () {
                form.classList.remove('was-validated');
                genderFeedback.classList.add('d-none');
                setTimeout(updateCounter, 0);
            });

            form.addEventListener('submit', function (event) {
                const genderOk = isGenderSelected();
                genderFeedback.classList.toggle('d-none', genderOk);

                if (!form.checkValidity() || !genderOk) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');
            });
        })();
    </script>
</body>
</html>
