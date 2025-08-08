<?php
$page_title = "Riwayat Pesanan";
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$pelanggan_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT
        t.Kode_pesanan,
        t.Harga,
        f.Judul,
        j.Tanggal_tayang,
        j.Jam_tayang,
        k.Baris_kursi,
        k.Nomor_kursi
    FROM tiket t
    LEFT JOIN film f ON t.ID_Film = f.ID_Film
    LEFT JOIN jadwal j ON t.ID_Jadwal = j.ID_Jadwal
    LEFT JOIN kursi k ON t.ID_Kursi = k.ID_Kursi
    WHERE t.ID_Pelanggan = ?
    ORDER BY t.ID_Tiket DESC
");
$stmt->execute([$pelanggan_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

<div class="container my-5">
    <div class="d-flex align-items-center mb-4">
        <a href="akun.php" class="text-dark me-3 fs-4"><i class="fas fa-arrow-left"></i></a>
        <h2 class="mb-0">Riwayat Pesanan</h2>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert alert-success">
            Pembayaran berhasil! Tiket Anda telah diterbitkan.
        </div>
    <?php endif; ?>

    <?php if (count($bookings) > 0): ?>
        <div class="row g-4">
            <?php foreach ($bookings as $booking): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-dark text-white">
                            <strong>Kode Pesanan:</strong> <?php echo htmlspecialchars($booking['Kode_pesanan']); ?>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($booking['Judul'] ?? 'N/A'); ?></h5>
                            <p class="card-text mb-1">
                                <i class="fas fa-calendar-alt me-2"></i><?php echo date('d M Y', strtotime($booking['Tanggal_tayang'] ?? '')); ?>
                            </p>
                            <p class="card-text mb-1">
                                <i class="fas fa-clock me-2"></i><?php echo date('H:i', strtotime($booking['Jam_tayang'] ?? '')); ?>
                            </p>
                             <p class="card-text mb-2">
                                <i class="fas fa-couch me-2"></i>Kursi: <strong><?php echo ($booking['Baris_kursi'] ?? '') . ($booking['Nomor_kursi'] ?? ''); ?></strong>
                            </p>
                        </div>
                        <div class="card-footer text-end">
                            <span class="fs-5 fw-bold text-primary">Rp <?php echo number_format($booking['Harga'], 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-ticket-alt fa-4x text-muted mb-3"></i>
            <h4>Anda belum memiliki riwayat pesanan.</h4>
            <p>Ayo pesan tiket pertama Anda!</p>
            <a href="beranda.php" class="btn btn-primary mt-2">Cari Film</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>