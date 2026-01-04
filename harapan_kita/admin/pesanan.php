<?php
require_once '../config/config.php';
$conn = getConnection();

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$where = "1=1";
$params = [];
$types = "";

if ($status_filter && $status_filter != 'all') {
    $where .= " AND p.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if ($search) {
    $where .= " AND (p.kode_pesanan LIKE ? OR u.nama_lengkap LIKE ? OR p.nama_pemesan LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

$pesanan_query = "SELECT p.*, l.nama_layanan, u.nama_lengkap as nama_user 
                  FROM pesanan p 
                  JOIN layanan l ON p.layanan_id = l.id 
                  JOIN users u ON p.user_id = u.id 
                  WHERE $where
                  ORDER BY p.created_at DESC";

$stmt = $conn->prepare($pesanan_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$pesanan_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pesanan | Admin Harapan Kita</title>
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
                    <a href="dashboard.php">Dashboard</a>
                    <a href="pesanan.php" class="active">Pesanan</a>
                    <a href="kontak.php">Kontak</a>
                    <a href="logout.php" class="btn">Logout</a>
                </nav>
            </div>
        </header>

        <main class="page">
            <div class="container">
                <h1>Daftar Pesanan</h1>
                <p>Kelola seluruh pesanan pelanggan beserta timeline produksinya.</p>

                <div class="card table-card">
                    <form method="GET" class="filter-bar row g-2 align-items-end mb-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Cari kode, nama pelanggan..." value="<?php echo htmlspecialchars($search); ?>" />
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="all" <?php echo $status_filter == 'all' || !$status_filter ? 'selected' : ''; ?>>
                                    Status semua
                                </option>
                                <option value="menunggu_verifikasi" <?php echo $status_filter == 'menunggu_verifikasi' ? 'selected' : ''; ?>>
                                    Menunggu verifikasi
                                </option>
                                <option value="diverifikasi" <?php echo $status_filter == 'diverifikasi' ? 'selected' : ''; ?>>
                                    Diverifikasi
                                </option>
                                <option value="dalam_produksi" <?php echo $status_filter == 'dalam_produksi' ? 'selected' : ''; ?>>
                                    Dalam produksi
                                </option>
                                <option value="fitting" <?php echo $status_filter == 'fitting' ? 'selected' : ''; ?>>
                                    Fitting
                                </option>
                                <option value="selesai" <?php echo $status_filter == 'selesai' ? 'selected' : ''; ?>>
                                    Selesai
                                </option>
                            </select>
                        </div>

                        <div class="col-md-auto">
                            <button type="submit" class="btn primary w-100">Cari</button>
                        </div>

                        <div class="col-md-auto">
                            <a href="pesanan.php" class="btn ghost w-100">Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Pelanggan</th>
                                    <th>Layanan</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($pesanan_result->num_rows > 0): ?>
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
                                            <td><?php echo htmlspecialchars($pesanan['jenis_pakaian']); ?></td>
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
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:2rem;">
                                            <p>Tidak ada pesanan yang ditemukan.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        <footer>© <span id="year"></span> Penjahit Harapan Kita. Dashboard Admin.</footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</body>

</html>
<?php $stmt->close();
$conn->close(); ?>