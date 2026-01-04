<?php
require_once '../config/config.php';
$conn = getConnection();

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$success = '';

// Update status pesan
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = sanitize($_GET['update_status']);
    $stmt = $conn->prepare("UPDATE kontak SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    $success = 'Status pesan berhasil diperbarui!';
}

$kontak_query = "SELECT * FROM kontak ORDER BY created_at DESC";
$kontak_result = $conn->query($kontak_query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kontak | Admin Harapan Kita</title>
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
                    <a href="pesanan.php">Pesanan</a>
                    <a href="kontak.php" class="active">Kontak</a>
                    <a href="logout.php" class="btn">Logout</a>
                </nav>
            </div>
        </header>

        <main class="page">
            <div class="container">

                <div class="mb-4">
                    <h1>Pesan dari Pelanggan</h1>
                    <p>Kelola semua pesan dan pertanyaan dari pelanggan.</p>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="message-list">
                    <?php while ($kontak = $kontak_result->fetch_assoc()):
                        $status_class = $kontak['status'] == 'baru'
                            ? 'pending'
                            : ($kontak['status'] == 'dibaca' ? 'info' : 'success');
                        $status_text = ucfirst($kontak['status']);
                    ?>
                        <div class="message-item">
                            <header>
                                <div>
                                    <strong><?php echo htmlspecialchars($kontak['nama']); ?></strong>
                                    <span class="badge <?php echo $status_class; ?> ms-2">
                                        <?php echo $status_text; ?>
                                    </span>
                                </div>
                                <time><?php echo date('d M Y H:i', strtotime($kontak['created_at'])); ?></time>
                            </header>

                            <div class="my-2">
                                <?php if ($kontak['email']): ?>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($kontak['email']); ?></p>
                                <?php endif; ?>
                                <?php if ($kontak['no_telepon']): ?>
                                    <p><strong>Telepon:</strong> <?php echo htmlspecialchars($kontak['no_telepon']); ?></p>
                                <?php endif; ?>
                            </div>

                            <p class="mt-3"><?php echo nl2br(htmlspecialchars($kontak['pesan'])); ?></p>

                            <div class="action-btns mt-3">
                                <?php if ($kontak['status'] == 'baru'): ?>
                                    <a href="?update_status=dibaca&id=<?php echo $kontak['id']; ?>" class="info">
                                        Tandai Dibaca
                                    </a>
                                <?php endif; ?>
                                <a href="?update_status=selesai&id=<?php echo $kontak['id']; ?>" class="success">
                                    Tandai Selesai
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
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
<?php $conn->close(); ?>