<?php
require_once '../config/config.php';
$conn = getConnection();

$layanan_result = null;
if ($conn) {
    $layanan_query = "SELECT * FROM layanan WHERE status = 'aktif' ORDER BY id";
    $layanan_result = $conn->query($layanan_query);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Layanan | Penjahit Harapan Kita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">

                <a class="navbar-brand d-flex align-items-center gap-2" href="../index.php">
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

                        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li>

                        <?php if (isLoggedIn()): ?>
                            <li class="nav-item"><a class="nav-link" href="pemesanan.php">Pesan Sekarang</a></li>
                            <li class="nav-item"><a class="nav-link" href="konfirmasi.php">Pesanan Saya</a></li>
                            <li class="nav-item">
                                <a href="logout.php" class="btn btn-outline-dark btn-sm">Logout</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a href="login.php" class="btn btn-dark btn-sm">Login / Daftar</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a href="kontak.php" class="btn btn-outline-secondary btn-sm">Kontak</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="section">
            <div class="container">
                <div class="section-head text-center">
                    <p class="eyebrow">Layanan Kami</p>
                    <h2>Solusi Lengkap untuk Semua Kebutuhan Jahit Anda</h2>
                    <p>
                        Kami melayani pesanan satuan maupun produksi terbatas dengan
                        kualitas yang konsisten dan proses kerja profesional.
                    </p>
                </div>

                <div class="row g-4">
                    <?php if ($layanan_result && $layanan_result->num_rows > 0): ?>
                        <?php while ($layanan = $layanan_result->fetch_assoc()): ?>
                            <div class="col-12 col-md-6 col-lg-4">
                                <article class="card h-100">
                                    <h3><?php echo htmlspecialchars($layanan['nama_layanan']); ?></h3>

                                    <p><?php echo htmlspecialchars($layanan['deskripsi']); ?></p>

                                    <div class="my-3">
                                        <strong style="color: var(--primary); font-size: 1.2rem;">
                                            Mulai dari Rp <?php echo number_format($layanan['harga_minimal'], 0, ',', '.'); ?>
                                        </strong>
                                    </div>

                                    <ul>
                                        <li>Waktu pengerjaan: <?php echo $layanan['estimasi_hari']; ?> hari kerja</li>
                                        <li>Konsultasi gratis</li>
                                        <li>Kualitas terjamin</li>
                                    </ul>

                                    <?php if (isLoggedIn()): ?>
                                        <a href="pemesanan.php?layanan=<?php echo $layanan['id']; ?>" class="btn primary small mt-auto">
                                            Pesan Sekarang
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" class="btn primary small mt-auto">
                                            Login untuk Pesan
                                        </a>
                                    <?php endif; ?>
                                </article>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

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