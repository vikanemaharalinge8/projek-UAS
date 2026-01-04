<?php
require_once '../config/config.php';
session_start();
session_destroy();
redirect('../index.php');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="refresh" content="2;url=../index.php" />
    <title>Logout | Penjahit Harapan Kita</title>
</head>
<body>
    <div style="display: flex; align-items: center; justify-content: center; min-height: 100vh; font-family: Arial, sans-serif;">
        <div style="text-align: center;">
            <p>Anda telah logout. Redirecting...</p>
            <p><a href="../index.php">Klik di sini jika tidak otomatis redirect</a></p>
        </div>
    </div>
</body>
</html>
