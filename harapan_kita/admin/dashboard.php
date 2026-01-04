<?php
require_once '../config/config.php';
$conn = getConnection();

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Statistik
$stats = [];

// Pesanan aktif
$result = $conn->query("SELECT COUNT(*) as total FROM pesanan WHERE status IN ('diverifikasi', 'dalam_produksi', 'fitting')");
$stats['aktif'] = $result->fetch_assoc()['total'];

// Selesai minggu ini
$result = $conn->query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'selesai' AND WEEK(created_at) = WEEK(NOW())");
$stats['selesai'] = $result->fetch_assoc()['total'];

// Menunggu verifikasi
$result = $conn->query("SELECT COUNT(*) as total FROM pesanan WHERE status = 'menunggu_verifikasi'");
$stats['menunggu'] = $result->fetch_assoc()['total'];

// Pesan masuk
$result = $conn->query("SELECT COUNT(*) as total FROM kontak WHERE status = 'baru'");
$stats['pesan'] = $result->fetch_assoc()['total'];

// Pesanan terbaru
$pesanan_query = "SELECT p.*, l.nama_layanan, u.nama_lengkap as nama_user 
                  FROM pesanan p 
                  JOIN layanan l ON p.layanan_id = l.id 
                  JOIN users u ON p.user_id = u.id 
                  ORDER BY p.created_at DESC LIMIT 10";
$pesanan_result = $conn->query($pesanan_query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin | Penjahit Harapan Kita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="layout">
        <header class="admin-header">
            <div class="container">
                <div class="brand">
                    <span class="logo">HK</span>
                    <div>
                        <p class="name">Admin Harapan Kita</p>
                        <small>Dashboard Produksi</small>
                    </div>
                </div>
                <nav class="admin-nav">
                    <a href="dashboard.php" class="active">Dashboard</a>
                    <a href="pesanan.php">Pesanan</a>
                    <a href="kontak.php">Kontak</a>
                    <a href="logout.php" class="btn">Logout</a>
                </nav>
            </div>
        </header>

        <main class="page">
            <div class="container">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1>Dashboard</h1>
                        <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
                    </div>
                </div>

                <div class="grid">
                    <div class="card">
                        <p class="stat-label">Pesanan Aktif</p>
                        <p class="stat-value"><?php echo $stats['aktif']; ?></p>
                        <p class="stat-label">Dalam proses jahit & fitting</p>
                    </div>

                    <div class="card">
                        <p class="stat-label">Selesai Minggu Ini</p>
                        <p class="stat-value"><?php echo $stats['selesai']; ?></p>
                        <p class="stat-label">Serah terima & pengiriman</p>
                    </div>

                    <div class="card">
                        <p class="stat-label">Menunggu Verifikasi</p>
                        <p class="stat-value"><?php echo $stats['menunggu']; ?></p>
                        <p class="stat-label">Butuh persetujuan admin</p>
                    </div>

                    <div class="card">
                        <p class="stat-label">Pesan Masuk</p>
                        <p class="stat-value"><?php echo $stats['pesan']; ?></p>
                        <p class="stat-label">Pertanyaan dari pelanggan</p>
                    </div>
                </div>

                <div class="card table-card mt-4">
                    <h2 class="mt-0">Pesanan Terbaru</h2>

                    <div class="filter-bar">
                        <a href="pesanan.php" class="btn">Lihat Semua Pesanan</a>
                    </div>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Pelanggan</th>
                                    <th>Layanan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($pesanan = $pesanan_result->fetch_assoc()):
                                    $status_class = '';
                                    $status_text = '';
                                    switch ($pesanan['status']) {
                                        case 'menunggu_verifikasi':
                                            $status_class = 'pending';
                                            $status_text = 'Menunggu';
                                            break;
                                        case 'diverifikasi':
                                            $status_class = 'info';
                                            $status_text = 'Diverifikasi';
                                            break;
                                        case 'dalam_produksi':
                                            $status_class = 'warning';
                                            $status_text = 'Produksi';
                                            break;
                                        case 'fitting':
                                            $status_class = 'info';
                                            $status_text = 'Fitting';
                                            break;
                                        case 'selesai':
                                        case 'diambil':
                                            $status_class = 'success';
                                            $status_text = ucfirst($pesanan['status']);
                                            break;
                                        default:
                                            $status_class = 'pending';
                                            $status_text = ucfirst(str_replace('_', ' ', $pesanan['status']));
                                    }
                                ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($pesanan['nama_user']); ?></td>
                                        <td><?php echo htmlspecialchars($pesanan['nama_layanan']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $status_class; ?>">
                                                <?php echo $status_text; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($pesanan['tanggal_pemesanan'])); ?></td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="pesanan_detail.php?id=<?php echo $pesanan['id']; ?>" class="primary">
                                                    Detail
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>

        <footer>© <span id="year"></span> Penjahit Harapan Kita. Dashboard Admin.</footer>
    </div>

    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</body>

</html>
<?php if ($conn) $conn->close(); ?>