<?php
require_once '../config/config.php';
$conn = getConnection();

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$pesanan_query = "SELECT p.*, l.nama_layanan, l.harga_minimal 
                  FROM pesanan p 
                  JOIN layanan l ON p.layanan_id = l.id 
                  WHERE p.user_id = ? 
                  ORDER BY p.created_at DESC";
$stmt = $conn->prepare($pesanan_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pesanan_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pesanan Saya | Penjahit Harapan Kita</title>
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

    <main class="py-5">
        <section class="confirmation">
            <div class="container">
                <div class="text-center mb-5">
                    <p class="text-uppercase text-muted small mb-1">Pesanan Saya</p>
                    <h2 class="fw-bold">Daftar Pesanan Anda</h2>
                    <p class="text-muted">Lihat status dan detail semua pesanan Anda</p>
                </div>

                <?php if ($pesanan_result->num_rows > 0): ?>
                    <div class="row g-4">
                        <?php while ($pesanan = $pesanan_result->fetch_assoc()):
                            $status_class = '';
                            $status_text = '';
                            switch ($pesanan['status']) {
                                case 'menunggu_verifikasi':
                                    $status_class = 'secondary';
                                    $status_text = 'Menunggu Verifikasi';
                                    break;
                                case 'diverifikasi':
                                    $status_class = 'info';
                                    $status_text = 'Diverifikasi';
                                    break;
                                case 'dalam_produksi':
                                    $status_class = 'warning';
                                    $status_text = 'Dalam Produksi';
                                    break;
                                case 'fitting':
                                    $status_class = 'primary';
                                    $status_text = 'Fitting';
                                    break;
                                case 'selesai':
                                    $status_class = 'success';
                                    $status_text = 'Selesai';
                                    break;
                                case 'diambil':
                                    $status_class = 'success';
                                    $status_text = 'Sudah Diambil';
                                    break;
                                case 'dibatalkan':
                                    $status_class = 'danger';
                                    $status_text = 'Dibatalkan';
                                    break;
                            }
                        ?>
                            <div class="col-12">
                                <div class="card shadow-sm border-0">
                                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-0 fw-semibold">
                                                Kode: <?php echo htmlspecialchars($pesanan['kode_pesanan']); ?>
                                            </h5>
                                            <small class="text-muted">
                                                <?php echo htmlspecialchars($pesanan['nama_layanan']); ?>
                                            </small>
                                        </div>
                                        <span class="badge bg-<?php echo $status_class; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </div>

                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <p class="mb-1"><strong>Jenis:</strong> <?php echo htmlspecialchars($pesanan['jenis_pakaian']); ?></p>
                                                <p class="mb-1"><strong>Jumlah:</strong> <?php echo $pesanan['jumlah']; ?> item</p>

                                                <?php if ($pesanan['ukuran']): ?>
                                                    <p class="mb-1"><strong>Ukuran:</strong> <?php echo htmlspecialchars($pesanan['ukuran']); ?></p>
                                                <?php endif; ?>

                                                <?php if ($pesanan['warna']): ?>
                                                    <p class="mb-1"><strong>Warna:</strong> <?php echo htmlspecialchars($pesanan['warna']); ?></p>
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-md-6">
                                                <p class="mb-1">
                                                    <strong>Tanggal Pesan:</strong>
                                                    <?php echo date('d M Y', strtotime($pesanan['tanggal_pemesanan'])); ?>
                                                </p>

                                                <?php if ($pesanan['tanggal_selesai']): ?>
                                                    <p class="mb-1">
                                                        <strong>Estimasi Selesai:</strong>
                                                        <?php echo date('d M Y', strtotime($pesanan['tanggal_selesai'])); ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <?php if ($pesanan['keterangan']): ?>
                                            <hr>
                                            <div>
                                                <strong>Keterangan:</strong>
                                                <p class="mb-0 text-muted">
                                                    <?php echo nl2br(htmlspecialchars($pesanan['keterangan'])); ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <h4 class="fw-semibold">Belum Ada Pesanan</h4>
                        <p class="text-muted mb-4">
                            Anda belum membuat pesanan. Mulai pesan sekarang!
                        </p>
                        <a href="pemesanan.php" class="btn btn-primary">
                            Buat Pesanan
                        </a>
                    </div>
                <?php endif; ?>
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
<?php
if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>