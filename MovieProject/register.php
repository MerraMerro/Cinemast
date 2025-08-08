<?php
$page_title = "Pendaftaran";
require_once 'config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: beranda.php");
    exit();
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($nama_lengkap) || empty($email) || empty($password)) {
        $error = "Semua field harus diisi.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email sudah terdaftar.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$nama_lengkap, $email, $hashed_password])) {
                $success = "Pendaftaran berhasil! Silakan <a href='index.php'>login</a>.";
            } else {
                $error = "Terjadi kesalahan. Coba lagi.";
            }
        }
    }
}

include 'templates/header.php';
?>

<div class="d-flex flex-column h-100">
    <a href="index.php" class="text-dark"><i class="fas fa-arrow-left"></i> Kembali</a>
    <h3 class="my-4 text-center">Form Pendaftaran</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php else: ?>
        <form action="register.php" method="POST" class="w-100">
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-3">Daftar</button>
        </form>
    <?php endif; ?>
</div>

<?php include 'templates/footer.php'; ?>