<?php
$page_title = "Pembayaran";
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['jadwal_id']) || empty($_POST['selected_seats_ids'])) {
    header("Location: beranda.php");
    exit();
}

$jadwal_id = $_POST['jadwal_id'];
$kursi_ids = explode(',', $_POST['selected_seats_ids']);
$pelanggan_id = $_SESSION['user_id'];
$harga_tiket = 30000;

$total_harga = count($kursi_ids) * $harga_tiket;

$stmt_info = $pdo->prepare("SELECT f.ID_Film, f.Judul, j.Tanggal_tayang, j.Jam_tayang FROM jadwal j JOIN film f ON j.ID_Film = f.ID_Film WHERE j.ID_Jadwal = ?");
$stmt_info->execute([$jadwal_id]);
$order_info = $stmt_info->fetch(PDO::FETCH_ASSOC);

$placeholders = implode(',', array_fill(0, count($kursi_ids), '?'));
$stmt_kursi = $pdo->prepare("SELECT Baris_kursi, Nomor_kursi FROM kursi WHERE ID_Kursi IN ($placeholders)");
$stmt_kursi->execute($kursi_ids);
$kursi_details = $stmt_kursi->fetchAll(PDO::FETCH_ASSOC);
$label_kursi_array = array_map(function($k) { return $k['Baris_kursi'] . $k['Nomor_kursi']; }, $kursi_details);
$label_kursi = implode(', ', $label_kursi_array);

if (isset($_POST['confirm_payment'])) {
    try {
        $pdo->beginTransaction();

        $kode_pesanan = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));
        $petugas_id = 'PTG002'; 
        $id_film = $order_info['ID_Film'];
        
        $stmt_insert_tiket = $pdo->prepare(
            "INSERT INTO tiket (ID_Tiket, ID_Pelanggan, ID_Film, ID_Jadwal, ID_Kursi, ID_Petugas, Kode_pesanan, Harga) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        foreach ($kursi_ids as $kursi_id) {
            $id_tiket = 'TIX' . strtoupper(uniqid());
            $stmt_insert_tiket->execute([
                $id_tiket, $pelanggan_id, $id_film, $jadwal_id, $kursi_id, $petugas_id, $kode_pesanan, $harga_tiket
            ]);
        }

        $pdo->commit();
        header("Location: riwayat_pesanan.php?status=success");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = "Gagal memproses pesanan: " . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg" style="width: 100%; max-width: 450px;">
        <div class="card-header bg-dark text-white text-center">
            <h4>Ringkasan Pembayaran</h4>
        </div>
        <div class="card-body p-4">
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <h5 class="card-title"><?php echo htmlspecialchars($order_info['Judul']); ?></h5>
            <p class="mb-2">
                <strong>Jadwal:</strong> <?php echo date('d M Y', strtotime($order_info['Tanggal_tayang'])) . ', ' . date('H:i', strtotime($order_info['Jam_tayang'])); ?>
            </p>
            <p class="mb-3">
                <strong>Kursi (<?php echo count($kursi_ids); ?>):</strong> <span class="badge bg-primary fs-6"><?php echo $label_kursi; ?></span>
            </p>
            
            <hr>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="fs-5">Total Pembayaran</span>
                <span class="fs-4 fw-bold text-primary">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
            </div>

            <form action="pembayaran.php" method="POST">
                <input type="hidden" name="jadwal_id" value="<?php echo $jadwal_id; ?>">
                <input type="hidden" name="selected_seats_ids" value="<?php echo implode(',', $kursi_ids); ?>">

                <div class="d-grid">
                    <button type="submit" name="confirm_payment" class="btn btn-primary btn-lg">Bayar Sekarang</button>
                    <a href="pemilihan_kursi.php?jadwal_id=<?php echo $jadwal_id; ?>" class="btn btn-outline-secondary mt-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>