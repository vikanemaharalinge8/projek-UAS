<?php
require_once '../config/config.php';
$conn = getConnection();

$error = '';
$db_error = '';

if (!$conn) {
    $db_error = 'Database tidak tersedia. Silakan import database.sql terlebih dahulu.';
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim(sanitize($_POST['username']));
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $stmt = $conn->prepare("SELECT id, username, nama_lengkap, password FROM admin WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $admin = $result->fetch_assoc();

                // Debug: cek apakah password di database kosong atau tidak valid
                if (empty($admin['password'])) {
                    $error = 'Akun admin belum memiliki password. Silakan jalankan fix_password.php untuk memperbaiki.';
                } elseif (password_verify($password, $admin['password'])) {
                    // Set session
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['nama_lengkap'];
                    $_SESSION['admin_username'] = $admin['username'];

                    // Redirect
                    redirect('dashboard.php');
                } else {
                    $error = 'Username atau password salah! Pastikan username dan password yang Anda masukkan benar.<br><small>Username: jahit1234 | Password: jahit1234</small><br><small>Jika masih error, jalankan <a href="../fix_password.php" style="color: #fff;">fix_password.php</a></small>';
                }
            } else {
                $error = 'Username tidak ditemukan! Username yang benar adalah: <strong>jahit1234</strong>';
            }
            $stmt->close();
        } else {
            $error = 'Error database. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Admin | Penjahit Harapan Kita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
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
            </div>
        </header>

        <main class="page">
            <div class="container">

                <div class="section-head text-center">
                    <h1>Login Admin</h1>
                    <p>Masuk ke dashboard untuk mengelola pesanan</p>
                </div>

                <?php if ($db_error): ?>
                    <div class="alert alert-error">
                        <strong>⚠️ Database Error:</strong><br>
                        <?php echo $db_error; ?><br><br>
                        <a href="../install.php" style="color:#fff;text-decoration:underline;">
                            → Buka halaman Install
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-5">

                        <div class="card form-card">
                            <?php if ($conn): ?>
                                <form method="POST">
                                    <label class="mb-3 d-block">
                                        Username
                                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                                    </label>

                                    <label class="mb-3 d-block">
                                        Password
                                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                    </label>

                                    <button type="submit">Login</button>
                                </form>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <p class="text-muted mb-3">
                                        Database belum tersedia. Silakan import database terlebih dahulu.
                                    </p>
                                    <a href="../install.php" class="btn primary">
                                        Buka Halaman Install
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="text-center mt-4 pt-3 border-top">
                                <a href="../index.php" style="color:var(--primary);">
                                    ← Kembali ke Halaman User
                                </a>
                            </div>
                        </div>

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
<?php if ($conn) $conn->close(); ?>