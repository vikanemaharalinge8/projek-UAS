<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once 'config/config.php';
$conn = getConnection();
if (!$conn) {
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Home | Penjahit Harapan Kita</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="user/style.css">
</head>

<body>

    <header class="site-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">

                <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                    <span class="logo">HK</span>
                    <div>
                        <div class="fw-semibold">Penjahit Harapan Kita</div>
                        <small class="text-muted">Studio Jahit & Desain Busana</small>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    ☰
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">

                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="user/layanan.php">Layanan</a></li>

                        <?php if (isLoggedIn()): ?>
                            <li class="nav-item"><a class="nav-link" href="user/pemesanan.php">Pesan Sekarang</a></li>
                            <li class="nav-item"><a class="nav-link" href="user/konfirmasi.php">Pesanan Saya</a></li>
                            <li class="nav-item">
                                <a href="user/logout.php" class="btn btn-outline-dark btn-sm">Logout</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a href="user/login.php" class="btn primary btn-sm">Login / Daftar</a>
                            </li>
                        <?php endif; ?>
                        
                        <li class="nav-item">
                            <a href="user/kontak.php" class="btn btn-outline-secondary btn-sm">Kontak</a>
                        </li>
                        <li class="nav-item">
                            <a href="admin/login.php" class="btn btn-outline-secondary btn-sm">Admin</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center gy-4">

                <div class="col-lg-6">
                    <p class="eyebrow">Studio Jahit Premium</p>
                    <h1><b>Selamat Datang di <span>Penjahit Harapan Kita</b></span></h1>
                    <p class="lead">
                        Kami menghadirkan layanan jahit baju, permak, dan custom desain
                        dengan hasil rapi dan tepat waktu.
                    </p>

                    <div class="d-flex gap-2 flex-wrap">
                        <?php if (isLoggedIn()): ?>
                            <a href="user/pemesanan.php" class="btn primary">Pesan Sekarang</a>
                        <?php else: ?>
                            <a href="user/login.php" class="btn primary">Login dengan Email</a>
                        <?php endif; ?>
                        <a href="user/layanan.php" class="btn btn-outline-dark">Lihat Layanan</a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-card">
                        <p class="card-title">Info Singkat Workshop</p>
                        <ul>
                            <li>Pengalaman lebih dari 15 tahun</li>
                            <li>Pengerjaan cepat & presisi</li>
                            <li>Konsultasi desain gratis</li>
                        </ul>

                        <div class="d-flex gap-4 mt-3">
                            <div>
                                <?php
                                $total = 0;
                                try {
                                    $result = $conn?->query("SELECT COUNT(*) as total FROM pesanan WHERE status='selesai'");
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        $total = $row['total'] ?? 0;
                                    }
                                } catch (Exception $e) {
                                    $total = 1200;
                                }
                                ?>
                                <p class="metric">+<?= $total ?></p>
                                <p class="metric-label">Pesanan Selesai</p>
                            </div>

                            <div>
                                <p class="metric">98%</p>
                                <p class="metric-label">Kepuasan Klien</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="section featured-products">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Produk Unggulan</p>
                <h2>Kebaya Modern & Atasan Wanita</h2>
                <p>Koleksi terbaik kami untuk kebutuhan Anda</p>
            </div>
            <div class="row g-5">

                <div class="col-lg-12">
                    <div class="featured-card">
                        <div class="featured-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/kebaya%20modren.jpg" alt="Jas">
                        </div>
                        <div class="featured-content">
                            <h3>Kebaya Modern</h3>
                            <p>
                                Kebaya modern dengan desain elegan yang memadukan unsur tradisional dan sentuhan masa kini.
                                Cocok digunakan untuk acara formal, pesta, wisuda, maupun acara adat.
                            </p>
                            <ul class="feature-list">
                                <li>✓ Desain modern & elegan</li>
                                <li>✓ Bahan nyaman dan tidak panas</li>
                                <li>✓ Jahitan rapi dan detail halus</li>
                                <li>✓ Bisa custom model & ukuran</li>
                            </ul>
                            <?php if (isLoggedIn()): ?>
                                <a href="user/pemesanan.php" class="btn primary">Pesan Sekarang</a>
                            <?php else: ?>
                                <a href="user/login.php" class="btn primary">Login untuk Pesan</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="featured-card">
                        <div class="featured-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/atasan%20wanita.jpg" alt="Casual">
                        </div>
                        <div class="featured-content">
                            <h3>Atasan Wanita</h3>
                            <p>
                                Atasan wanita dengan model kekinian yang nyaman dipakai untuk berbagai aktivitas,
                                baik santai maupun semi formal, dengan kualitas jahitan terbaik.
                            </p>
                            <ul class="feature-list">
                                <li>✓ Model trendy & up to date</li>
                                <li>✓ Bahan lembut dan nyaman dipakai</li>
                                <li>✓ Cocok untuk kerja maupun santai</li>
                                <li>✓ Bisa request ukuran & desain</li>
                            </ul>

                            <?php if (isLoggedIn()): ?>
                                <a href="user/pemesanan.php" class="btn primary">Pesan Sekarang</a>
                            <?php else: ?>
                                <a href="user/login.php" class="btn primary">Login untuk Pesan</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="section portfolio-section">
        <div class="container">
            <div class="section-head text-center mb-5">
                <p class="eyebrow">Portfolio Kami</p>
                <h2>Hasil Karya Terbaik Kami</h2>
                <p>Lihat beberapa hasil jahitan kami</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/gaun%20pesta.jpg" style="width: 400px; height: 400px;" alt="Gaun Pesta" onerror="this.style.background='linear-gradient(135deg, #667eea 0%, #764ba2 100%)'; this.innerHTML='👗'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center'; this.style.fontSize='4rem';" />
                        </div>
                        <h3>Gaun Pesta</h3>
                        <p>Gaun pesta elegan dengan detail bordir halus dan potongan yang sempurna</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/kebaya%20modren.jpg" style="width: 400px; height: 400px;" alt="Kebaya Modern" onerror="this.style.background='linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'; this.innerHTML='👘'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center'; this.style.fontSize='4rem';" />
                        </div>
                        <h3>Kebaya Modern</h3>
                        <p>Kebaya dengan desain modern, nyaman dipakai untuk acara formal</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/jas%20formal.jpg" style="width: 400px; height: 400px;" alt="Kebaya Modern" onerror="this.style.background='linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'; this.innerHTML='👘'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center'; this.style.fontSize='4rem';" />
                        </div>
                        <h3>Jas Formal</h3>
                        <p>Jas pria dengan potongan sempurna, cocok untuk acara penting</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/baju%20casual.jpg" style="width: 400px; height: 400px;" alt="Kebaya Modern" onerror="this.style.background='linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'; this.innerHTML='👘'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center'; this.style.fontSize='4rem';" />
                        </div>
                        <h3>Baju Casual</h3>
                        <p>Pakaian sehari-hari yang stylish dan nyaman untuk aktivitas</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/atasan%20wanita.jpg" style="width: 400px; height: 400px;" alt="Kebaya Modern" onerror="this.style.background='linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'; this.innerHTML='👘'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center'; this.style.fontSize='4rem';" />
                        </div>
                        <h3>Atasan Wanita</h3>
                        <p>Blouse dan atasan dengan model terbaru, bahan berkualitas</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <img src="http://vikanemaharalingee.si2023.site/assets/seragam.jpg" style="width: 400px; height: 400px;" alt="Kebaya Modern" onerror="this.style.background='linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'; this.innerHTML='👘'; this.style.display='flex'; this.style.alignItems='center'; this.style.justifyContent='center'; this.style.fontSize='4rem';" />
                        </div>
                        <h3>Seragam</h3>
                        <p>Seragam sekolah dan kerja berkualitas dengan jahitan rapi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Cara Pemesanan</p>
                <h2><b>Pesan dengan Mudah dalam 3 Langkah</b></h2>
                <p>Proses pemesanan yang sederhana dan cepat</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <article class="card" style="height :240px">
                        <div class="step-number">1</div>
                        <h5 style="margin-bottom:20px"><b>Login / Daftar</b></h5>
                        <p>Buat akun atau login jika sudah memiliki akun</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="card" style="height :240px">
                        <div class="step-number">2</div>
                        <h5 style="margin-bottom:20px"><b>Pilih Layanan</b></h5>
                        <p>Pilih jenis layanan yang Anda butuhkan</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="card" style="height :240px">
                        <div class="step-number">3</div>
                        <h5 style="margin-bottom:20px"><b>Isi Form Pesanan</b></h5>
                        <p>Isi detail pesanan Anda dengan mudah</p>
                    </article>
                </div>
            </div>
        </div>
    </section>


    <footer class="site-footer">
        <div class="container">
            <p>© <span id="year"></span> Penjahit Harapan Kita. Vika Nemahara Linge.</p>
            <p>Studio buka setiap hari Senin–Sabtu • 09.00–19.00 WIB</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>

</body>

</html>

<?php if ($conn) $conn->close(); ?>