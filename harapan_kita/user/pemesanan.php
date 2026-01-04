<?php
require_once '../config/config.php';
$conn = getConnection();

if (!isLoggedIn()) {
    redirect('login.php');
}

$error = '';
$success = '';

// Validasi user_id di session - pastikan user masih ada di database
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($user_id > 0 && $conn) {
    $check_user = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $check_user->bind_param("i", $user_id);
    $check_user->execute();
    $user_result = $check_user->get_result();
    if ($user_result->num_rows == 0) {
        // User tidak ditemukan, hapus session dan redirect ke login
        session_destroy();
        redirect('login.php');
    }
    $check_user->close();
} else {
    // User ID tidak valid, redirect ke login
    redirect('login.php');
}

// Ambil data layanan
$layanan_result = null;
if ($conn) {
    $layanan_query = "SELECT * FROM layanan WHERE status = 'aktif' ORDER BY id";
    $layanan_result = $conn->query($layanan_query);
}

$selected_layanan = isset($_GET['layanan']) ? (int)$_GET['layanan'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $layanan_id = (int)$_POST['layanan_id'];
    $nama_pemesan = sanitize($_POST['nama_pemesan']);
    $no_telepon = sanitize($_POST['no_telepon']);
    $alamat = sanitize($_POST['alamat']);
    $jenis_pakaian = sanitize($_POST['jenis_pakaian']);
    $ukuran = sanitize($_POST['ukuran']);
    $warna = sanitize($_POST['warna']);
    $bahan = sanitize($_POST['bahan']);
    $keterangan = sanitize($_POST['keterangan']);
    $jumlah = (int)$_POST['jumlah'];
    $prioritas = sanitize($_POST['prioritas']);

    $kode_pesanan = generateKodePesanan();
    $tanggal_pemesanan = date('Y-m-d');

    // Upload file desain jika ada
    $file_desain = '';
    if (isset($_FILES['file_desain']) && $_FILES['file_desain']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($_FILES['file_desain']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $filename = $kode_pesanan . '_' . time() . '.' . $ext;
            $upload_path = UPLOAD_DIR . $filename;
            if (move_uploaded_file($_FILES['file_desain']['tmp_name'], $upload_path)) {
                $file_desain = $filename;
            }
        }
    }

    // Pastikan file_desain selalu string (kosong jika tidak ada)
    if (empty($file_desain)) {
        $file_desain = '';
    }

    // Validasi user_id sekali lagi sebelum insert
    if ($user_id <= 0) {
        $error = 'Session tidak valid. Silakan login ulang.';
    } elseif (!$conn) {
        $error = 'Database tidak tersedia!';
    } else {
        // Validasi layanan_id juga
        $check_layanan = $conn->prepare("SELECT id FROM layanan WHERE id = ? AND status = 'aktif'");
        $check_layanan->bind_param("i", $layanan_id);
        $check_layanan->execute();
        $layanan_check = $check_layanan->get_result();

        if ($layanan_check->num_rows == 0) {
            $error = 'Layanan yang dipilih tidak valid atau tidak aktif!';
            $check_layanan->close();
        } else {
            $check_layanan->close();

            $stmt = $conn->prepare("INSERT INTO pesanan (kode_pesanan, user_id, layanan_id, nama_pemesan, no_telepon, alamat, jenis_pakaian, ukuran, warna, bahan, keterangan, file_desain, jumlah, prioritas, tanggal_pemesanan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            if ($stmt) {
                // Bind parameters: 15 parameters total
                $stmt->bind_param("siisssssssssiss", 
                    $kode_pesanan, 
                    $user_id, 
                    $layanan_id, 
                    $nama_pemesan, 
                    $no_telepon, 
                    $alamat, 
                    $jenis_pakaian, 
                    $ukuran, 
                    $warna, 
                    $bahan, 
                    $keterangan, 
                    $file_desain, 
                    $jumlah, 
                    $prioritas, 
                    $tanggal_pemesanan
                );

                if ($stmt->execute()) {
                    $success = 'Pesanan berhasil dibuat! Kode pesanan Anda: ' . $kode_pesanan;
                    $stmt->close();
                    // Redirect setelah 3 detik
                    header("refresh:3;url=konfirmasi.php");
                } else {
                    $error = 'Gagal membuat pesanan: ' . $stmt->error;
                    $stmt->close();
                }
            } else {
                $error = 'Error menyiapkan query: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Pemesanan | Penjahit Harapan Kita</title>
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
        <section class="section order">
            <div class="container">
                <div class="section-head text-center">
                    <p class="eyebrow">Form Pemesanan</p>
                    <h2>Isi Form Pemesanan dengan Mudah</h2>
                    <p>Lengkapi data di bawah ini untuk membuat pesanan baru</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger text-center">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success text-center">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <div class="row g-5">

                    <div class="col-12 col-lg-8">
                        <form method="POST" enctype="multipart/form-data" class="order-form">

                            <div class="mb-3">
                                <label class="form-label">Pilih Layanan *</label>
                                <select name="layanan_id" class="form-select" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    <?php
                                    $layanan_result->data_seek(0);
                                    while ($layanan = $layanan_result->fetch_assoc()):
                                    ?>
                                        <option value="<?php echo $layanan['id']; ?>"
                                            <?php echo ($selected_layanan == $layanan['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($layanan['nama_layanan']); ?>
                                            - Mulai Rp <?php echo number_format($layanan['harga_minimal'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap *</label>
                                <input type="text" name="nama_pemesan" class="form-control" value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">No. Telepon / WhatsApp *</label>
                                <input type="text" name="no_telepon" class="form-control" placeholder="081234567890" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat lengkap untuk pengiriman (jika diperlukan)"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jenis Pakaian *</label>
                                <input type="text" name="jenis_pakaian" class="form-control" placeholder="Contoh: Baju, Celana, Rok, Dress, dll" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ukuran</label>
                                    <input type="text" name="ukuran" class="form-control" placeholder="Contoh: M, L, atau ukuran custom">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Warna</label>
                                    <input type="text" name="warna" class="form-control" placeholder="Contoh: Merah, Biru, Hitam">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bahan / Kain</label>
                                <input type="text" name="bahan" class="form-control" placeholder="Contoh: Katun, Linen, Sutra">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jumlah *</label>
                                    <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prioritas</label>
                                    <select name="prioritas" class="form-select">
                                        <option value="reguler">Reguler</option>
                                        <option value="express">Express (Ekstra cepat)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Keterangan Tambahan</label>
                                <textarea name="keterangan" rows="4" class="form-control" placeholder="Detail tambahan tentang pesanan Anda, model yang diinginkan, dll"></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Upload Desain (Opsional)</label>
                                <input type="file" name="file_desain" class="form-control" accept="image/*,.pdf">
                                <small class="text-muted">
                                    Format: JPG, PNG, atau PDF (Maks 5MB)
                                </small>
                            </div>

                            <button type="submit" class="btn primary">
                                Kirim Pesanan
                            </button>
                        </form>
                    </div>

                    <div class="col-12 col-lg-4">
                        <div class="order-info">
                            <h3>Tips untuk Pesanan Terbaik</h3>
                            <ul class="checklist">
                                <li>Isi semua informasi dengan jelas dan lengkap</li>
                                <li>Upload foto atau desain referensi jika ada</li>
                                <li>Hubungi kami jika ada pertanyaan</li>
                                <li>Kami akan konfirmasi pesanan melalui WhatsApp</li>
                            </ul>

                            <div class="mt-4 p-4 rounded bg-light">
                                <strong>Perlu Bantuan?</strong>
                                <p class="mt-2 mb-0 small">
                                    WhatsApp:
                                    <a href="https://wa.me/6285188469248" style="color: var(--primary);">
                                        +62 851-8846-9248
                                    </a>
                                </p>
                            </div>
                        </div>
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