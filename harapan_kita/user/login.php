<?php
// Login dengan Email - Magic Link System (Tanpa Password)
require_once '../config/config.php';
$conn = getConnection();

$error = '';
$success = '';
$show_code = false;
$email_sent = '';

if (!$conn) {
    $error = 'Database tidak tersedia!';
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'send_code') {
            $email = trim(strtolower(sanitize($_POST['email'])));

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email tidak valid!';
            } else {
                // Generate 6 digit code
                $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));

                // Cek apakah user sudah ada
                $stmt = $conn->prepare("SELECT id, nama_lengkap, email FROM users WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // User sudah ada, update code
                    $user = $result->fetch_assoc();
                    $stmt->close();

                    $stmt = $conn->prepare("UPDATE users SET verification_code = ?, verification_code_expires = ? WHERE email = ?");
                    $stmt->bind_param("sss", $code, $expires, $email);
                    $stmt->execute();
                    $stmt->close();
                } else {
                    // User belum ada, buat akun baru
                    $stmt->close();
                    $nama = explode('@', $email)[0]; // Ambil nama dari email
                    $password = password_hash(uniqid(), PASSWORD_DEFAULT);

                    $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, email, password, verification_code, verification_code_expires) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssss", $nama, $email, $password, $code, $expires);
                    $stmt->execute();
                    $stmt->close();
                }

                // Simpan di session untuk ditampilkan (untuk testing di localhost)
                $_SESSION['email_login_code'] = $code;
                $_SESSION['email_login_email'] = $email;
                $_SESSION['email_login_expires'] = $expires;

                $success = 'Kode verifikasi telah dibuat! (Untuk testing, kode ditampilkan di bawah)';
                $show_code = true;
                $email_sent = $email;
            }
        } elseif ($_POST['action'] == 'verify_code') {
            $email = trim(strtolower(sanitize($_POST['email'])));
            $code = sanitize($_POST['code']);

            $stmt = $conn->prepare("SELECT id, nama_lengkap, email, verification_code, verification_code_expires FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();

                // Cek kode dan expiry
                if ($user['verification_code'] == $code && strtotime($user['verification_code_expires']) > time()) {
                    // Login berhasil
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['nama_lengkap'];
                    $_SESSION['user_email'] = $user['email'];

                    // Hapus kode setelah digunakan
                    $stmt->close();
                    $stmt = $conn->prepare("UPDATE users SET verification_code = NULL, verification_code_expires = NULL, email_verified = 1 WHERE email = ?");
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $stmt->close();

                    redirect('../index.php');
                } else {
                    $error = 'Kode verifikasi salah atau sudah kadaluarsa!';
                }
            } else {
                $error = 'Email tidak terdaftar!';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | Penjahit Harapan Kita</title>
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
        <section class="section login-section">
            <div class="container">
                <div class="section-head text-center">
                    <h2>Login dengan Email</h2>
                    <p>Masukkan email Anda, kami akan memberikan kode verifikasi untuk login</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger text-center">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <p class="mb-3"><?php echo $success; ?></p>

                        <?php if ($show_code && isset($_SESSION['email_login_code'])): ?>
                            <div class="text-center p-4 rounded" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff;">
                                <p class="mb-2 fw-semibold small opacity-75">Kode Verifikasi Anda:</p>
                                <p class="display-5 fw-bold" style="letter-spacing: .5rem;">
                                    <?php echo $_SESSION['email_login_code']; ?>
                                </p>
                                <p class="small opacity-75 mb-0">⏱️ Kode berlaku selama 10 menit</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 col-lg-6">

                        <?php if (!$show_code): ?>
                            <div class="login-card">
                                <h3>Masukkan Email Anda</h3>
                                <p class="text-muted mb-4">
                                    Kami akan mengirimkan kode verifikasi 6 digit ke email Anda.
                                    Tidak perlu password!
                                </p>

                                <form method="POST">
                                    <input type="hidden" name="action" value="send_code">

                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autofocus>
                                    </div>

                                    <button type="submit" class="btn primary w-100">
                                        Kirim Kode Verifikasi
                                    </button>
                                </form>

                                <div class="mt-4 pt-4 border-top text-center">
                                    <p class="small text-muted mb-0">
                                        💡 <strong>Tips:</strong>
                                        Jika email belum terdaftar, akun akan dibuat otomatis setelah verifikasi
                                    </p>
                                </div>
                            </div>

                        <?php else: ?>
                            <div class="login-card">
                                <h3>Masukkan Kode Verifikasi</h3>
                                <p class="text-muted mb-4">
                                    Kode telah dikirim ke:
                                    <strong><?php echo htmlspecialchars($email_sent); ?></strong>
                                </p>

                                <form method="POST">
                                    <input type="hidden" name="action" value="verify_code">
                                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email_sent); ?>">

                                    <div class="mb-3">
                                        <label class="form-label">Kode Verifikasi (6 digit)</label>
                                        <input type="text" name="code" class="form-control text-center fw-bold" placeholder="123456" maxlength="6" pattern="[0-9]{6}" required autofocus style="font-size: 1.5rem; letter-spacing: .5rem;">
                                    </div>

                                    <button type="submit" class="btn primary w-100">
                                        Verifikasi & Login
                                    </button>
                                </form>

                                <div class="mt-4 pt-4 border-top text-center">
                                    <a href="login.php" class="btn ghost">
                                        Kirim Kode Baru
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="../index.php" class="btn ghost">
                        ← Kembali ke Beranda
                    </a>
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

        // Auto focus dan format kode
        const codeInput = document.querySelector('input[name="code"]');
        if (codeInput) {
            codeInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    </script>
</body>

</html>
<?php if ($conn) $conn->close(); ?>