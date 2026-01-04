<?php
require_once '../config/config.php';
$conn = getConnection();

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$success = '';

// Update status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = sanitize($_POST['status']);
    $tanggal_selesai = !empty($_POST['tanggal_selesai']) ? $_POST['tanggal_selesai'] : null;

    $stmt = $conn->prepare("UPDATE pesanan SET status = ?, tanggal_selesai = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_status, $tanggal_selesai, $id);

    if ($stmt->execute()) {
        $success = 'Status pesanan berhasil diperbarui!';
    } else {
        $error = 'Gagal memperbarui status.';
    }
    $stmt->close();
}

// Ambil detail pesanan
$stmt = $conn->prepare("SELECT p.*, l.nama_layanan, u.nama_lengkap as nama_user, u.email, u.no_telepon as user_telepon 
                        FROM pesanan p 
                        JOIN layanan l ON p.layanan_id = l.id 
                        JOIN users u ON p.user_id = u.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    redirect('pesanan.php');
}

$pesanan = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Pesanan | Admin Harapan Kita</title>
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
                <div class="mb-4">
                    <a href="pesanan.php" style="color: var(--primary);">
                        ← Kembali ke Daftar Pesanan
                    </a>
                </div>

                <h1>Detail Pesanan: <?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></h1>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="row g-4 mt-3">

                    <div class="col-lg-4">
                        <div class="card h-100">
                            <h2>Informasi Pesanan</h2>
                            <table class="table table-borderless">
                                <tr><td><strong>Kode Pesanan:</strong></td><td><?php echo htmlspecialchars($pesanan['kode_pesanan']); ?></td></tr>
                                <tr><td><strong>Layanan:</strong></td><td><?php echo htmlspecialchars($pesanan['nama_layanan']); ?></td></tr>
                                <tr><td><strong>Jenis Pakaian:</strong></td><td><?php echo htmlspecialchars($pesanan['jenis_pakaian']); ?></td></tr>
                                <tr><td><strong>Jumlah:</strong></td><td><?php echo $pesanan['jumlah']; ?> item</td></tr>
                                <tr><td><strong>Prioritas:</strong></td><td><?php echo ucfirst($pesanan['prioritas']); ?></td></tr>
                                <tr><td><strong>Tanggal Pesan:</strong></td><td><?php echo date('d M Y', strtotime($pesanan['tanggal_pemesanan'])); ?></td></tr>
                                <?php if ($pesanan['tanggal_selesai']): ?>
                                    <tr><td><strong>Tanggal Selesai:</strong></td><td><?php echo date('d M Y', strtotime($pesanan['tanggal_selesai'])); ?></td></tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card h-100">
                            <h2>Data Pelanggan</h2>
                            <table class="table table-borderless">
                                <tr><td><strong>Nama:</strong></td><td><?php echo htmlspecialchars($pesanan['nama_pemesan']); ?></td></tr>
                                <tr><td><strong>Email:</strong></td><td><?php echo htmlspecialchars($pesanan['email']); ?></td></tr>
                                <tr><td><strong>Telepon:</strong></td><td><?php echo htmlspecialchars($pesanan['no_telepon']); ?></td></tr>
                                <?php if ($pesanan['alamat']): ?>
                                    <tr>
                                        <td><strong>Alamat:</strong></td>
                                        <td><?php echo nl2br(htmlspecialchars($pesanan['alamat'])); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card h-100">
                            <h2>Detail Pakaian</h2>
                            <table class="table table-borderless">
                                <?php if ($pesanan['ukuran']): ?>
                                    <tr><td><strong>Ukuran:</strong></td><td><?php echo htmlspecialchars($pesanan['ukuran']); ?></td></tr>
                                <?php endif; ?>
                                <?php if ($pesanan['warna']): ?>
                                    <tr><td><strong>Warna:</strong></td><td><?php echo htmlspecialchars($pesanan['warna']); ?></td></tr>
                                <?php endif; ?>
                                <?php if ($pesanan['bahan']): ?>
                                    <tr><td><strong>Bahan:</strong></td><td><?php echo htmlspecialchars($pesanan['bahan']); ?></td></tr>
                                <?php endif; ?>
                                <?php if ($pesanan['file_desain']): ?>
                                    <tr>
                                        <td><strong>File Desain:</strong></td>
                                        <td>
                                            <a href="../uploads/<?php echo htmlspecialchars($pesanan['file_desain']); ?>" target="_blank">
                                                Lihat File
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($pesanan['keterangan']): ?>
                                    <tr>
                                        <td colspan="2">
                                            <strong>Keterangan:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($pesanan['keterangan'])); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="card mt-4">
                    <h2>Update Status Pesanan</h2>

                    <form method="POST" class="row g-3" style="max-width: 500px;">
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="menunggu_verifikasi" <?php echo $pesanan['status'] == 'menunggu_verifikasi' ? 'selected' : ''; ?>>Menunggu Verifikasi</option>
                                <option value="diverifikasi" <?php echo $pesanan['status'] == 'diverifikasi' ? 'selected' : ''; ?>>Diverifikasi</option>
                                <option value="dalam_produksi" <?php echo $pesanan['status'] == 'dalam_produksi' ? 'selected' : ''; ?>>Dalam Produksi</option>
                                <option value="fitting" <?php echo $pesanan['status'] == 'fitting' ? 'selected' : ''; ?>>Fitting</option>
                                <option value="selesai" <?php echo $pesanan['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                <option value="diambil" <?php echo $pesanan['status'] == 'diambil' ? 'selected' : ''; ?>>Sudah Diambil</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Tanggal Selesai (Opsional)</label>
                            <input 
                                type="date" 
                                name="tanggal_selesai" 
                                class="form-control"
                                value="<?php echo $pesanan['tanggal_selesai'] ? date('Y-m-d', strtotime($pesanan['tanggal_selesai'])) : ''; ?>"
                            />
                        </div>

                        <div class="col-12">
                            <button type="submit" name="update_status" class="btn primary">
                                Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <footer class="mt-5">
            <div class="container text-center">
                <p>© <span id="year"></span> Penjahit Harapan Kita. Dashboard Admin.</p>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
</body>

</html>
<?php $conn->close(); ?>