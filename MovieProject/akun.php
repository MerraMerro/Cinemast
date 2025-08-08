<?php
$page_title = "Akun Saya";
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$nama_pelanggan = $_SESSION['user_name'] ?? 'Pengguna';

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'templates/navbar.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body text-center p-5">
                    <i class="fas fa-user-circle fa-6x text-secondary mb-3"></i>
                    <h2 class="card-title"><?php echo htmlspecialchars($nama_pelanggan); ?></h2>
                    <p class="text-muted">Selamat datang di halaman akun Anda.</p>

                    <div class="list-group text-start mt-5">
                        <a href="riwayat_pesanan.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-history me-2"></i> Riwayat Pesanan
                        </a>
                        <a href="ubah_password.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-key me-2"></i> Ubah Password
                        </a>
                        <a href="logout.php" class="list-group-item list-group-item-action list-group-item-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>