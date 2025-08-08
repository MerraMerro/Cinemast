<?php
$page_title = "Login";
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: beranda.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT ID_Pelanggan, Password FROM pelanggan WHERE Nama_pelanggan = ?");
    $stmt->execute([$nama_pelanggan]);
    $user = $stmt->fetch();

    if ($user && $password === $user['Password']) {
        $_SESSION['user_id'] = $user['ID_Pelanggan'];
        $_SESSION['user_name'] = $nama_pelanggan;
        header("Location: beranda.php");
        exit();
    } else {
        $error = "Nama Pelanggan atau password salah!";
    }
}

include 'templates/header-auth.php';
?>

<div class="w-100">
    <h3 class="text-center mb-4">Login ke Cinemast</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="mb-3">
            <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary">Masuk</button>
        </div>
        <div class="text-center mt-3">
            <small>Belum punya akun? <a href="register.php">Daftar di sini</a></small>
        </div>
    </form>
</div>

<?php
include 'templates/footer-auth.php'; 
?>