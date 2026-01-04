<?php
require_once '../config/config.php';
$conn = getConnection();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $email = sanitize($_POST['email']);
    $no_telepon = sanitize($_POST['no_telepon']);
    $pesan = sanitize($_POST['pesan']);

    $stmt = $conn->prepare("INSERT INTO kontak (nama, email, no_telepon, pesan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $email, $no_telepon, $pesan);

    if ($stmt->execute()) {
        $success = 'Pesan berhasil dikirim! Kami akan membalas segera.';
    } else {
        $error = 'Gagal mengirim pesan. Silakan coba lagi.';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kontak | Penjahit Harapan Kita</title>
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
        <section class="section contact">
            <div class="container">
                <div class="row g-5 align-items-start">

                    <div class="col-12 col-lg-5">
                        <div class="contact-info">
                            <p class="eyebrow">Kontak</p>
                            <h2>Hubungi Tim Harapan Kita</h2>
                            <p>
                                Studio Jahit Harapan Kita<br>
                                Setabat, Kab. Langkat, Sumatera Utara
                            </p>

                            <ul class="contact-list">
                                <li>
                                    WhatsApp:
                                    <a href="https://wa.me/6285188469248" target="_blank" rel="noopener">
                                        +62 851-8846-9248
                                    </a>
                                </li>
                                <li>
                                    Email:
                                    <a href="mailto:studio@harapankitajahit.com">
                                        studio@harapankitajahit.com
                                    </a>
                                </li>
                                <li>
                                    Instagram:
                                    <a href="https://instagram.com/harapan.kita" target="_blank" rel="noopener">
                                        @harapan.kita
                                    </a>
                                </li>
                            </ul>

                            <p class="contact-hours">
                                Buka Senin–Sabtu • 09.00–19.00 WIB
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-lg-7">
                        <form class="contact-form" method="POST">

                            <?php if ($success): ?>
                                <div class="alert alert-success">
                                    <?php echo $success; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($error): ?>
                                <div class="alert alert-danger">
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap *</label>
                                <input type="text" name="nama" class="form-control" placeholder="Contoh: Maya Putri" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">No. Telepon / WhatsApp *</label>
                                <input type="text" name="no_telepon" class="form-control" placeholder="081234567890" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Pesan *</label>
                                <textarea name="pesan" rows="4" class="form-control" placeholder="Ada pertanyaan? Tulis di sini." required></textarea>
                            </div>

                            <button type="submit" class="btn primary">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>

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
<?php $conn->close(); ?>