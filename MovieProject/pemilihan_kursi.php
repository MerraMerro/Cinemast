<?php
$page_title = "Pilih Kursi";
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
if (!isset($_GET['jadwal_id'])) {
    header("Location: beranda.php");
    exit();
}

$jadwal_id = $_GET['jadwal_id'];

$stmt_info = $pdo->prepare("SELECT f.Judul, j.Tanggal_tayang, j.Jam_tayang 
                            FROM jadwal j 
                            JOIN film f ON j.ID_Film = f.ID_Film 
                            WHERE j.ID_Jadwal = ?");
$stmt_info->execute([$jadwal_id]);
$info = $stmt_info->fetch(PDO::FETCH_ASSOC);

if (!$info) {
    die("Jadwal tidak ditemukan.");
}

$stmt_booked = $pdo->prepare("SELECT ID_Kursi FROM tiket WHERE ID_Jadwal = ?");
$stmt_booked->execute([$jadwal_id]);
$booked_seat_ids = $stmt_booked->fetchAll(PDO::FETCH_COLUMN);

$stmt_all_seats = $pdo->query("SELECT ID_Kursi, Baris_kursi, Nomor_kursi FROM kursi ORDER BY Baris_kursi, Nomor_kursi");
$all_seats = $stmt_all_seats->fetchAll(PDO::FETCH_ASSOC);

// ---- INI BARIS YANG HILANG ----
$harga_tiket = 30000; 
// --------------------------------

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
<body class="bg-light">

<div class="d-flex flex-column align-items-center min-vh-100 p-3">
    <div class="w-100" style="max-width: 600px;">
        <div class="text-center mb-4">
            <a href="javascript:history.back()" class="btn btn-outline-dark float-start"><i class="fas fa-arrow-left"></i></a>
            <h2><?php echo htmlspecialchars($info['Judul']); ?></h2>
            <p class="lead text-muted"><?php echo date('d M Y', strtotime($info['Tanggal_tayang'])) . ' - ' . date('H:i', strtotime($info['Jam_tayang'])); ?></p>
        </div>

        <div class="text-center bg-dark text-white p-2 rounded mb-4 shadow-sm">LAYAR</div>

        <div class="d-flex flex-column align-items-center mb-4" id="seat-map">
            <?php
            $layout = [];
            foreach ($all_seats as $seat) {
                $layout[$seat['Baris_kursi']][] = $seat;
            }

            foreach ($layout as $baris => $kursi_di_baris): ?>
                <div class="d-flex justify-content-center mb-2">
                    <div class="me-3 fw-bold align-self-center"><?php echo $baris; ?></div>
                    <?php foreach ($kursi_di_baris as $k):
                        $is_booked = in_array($k['ID_Kursi'], $booked_seat_ids);
                    ?>
                        <div 
                            class="seat <?php echo $is_booked ? 'booked' : ''; ?>" 
                            data-seat-id="<?php echo $k['ID_Kursi']; ?>"
                            data-seat-label="<?php echo $k['Baris_kursi'] . $k['Nomor_kursi']; ?>">
                            <?php echo $k['Nomor_kursi']; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="d-flex justify-content-center gap-4 mb-5">
            <div class="d-flex align-items-center"><span class="seat me-2"></span> Tersedia</div>
            <div class="d-flex align-items-center"><span class="seat selected me-2"></span> Dipilih</div>
            <div class="d-flex align-items-center"><span class="seat booked me-2"></span> Terisi</div>
        </div>

        <form action="pembayaran.php" method="POST" class="w-100">
            <input type="hidden" name="jadwal_id" value="<?php echo $jadwal_id; ?>">
            <input type="hidden" name="selected_seats_ids" id="selected_seats_ids_input">
            
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Ringkasan Pesanan</h5>
                    <p>Kursi Dipilih: <strong id="seats-display">-</strong></p>
                    <p>Total Harga: <strong id="total-price-display">Rp 0</strong></p>
                    <button type="submit" id="btn-lanjut" class="btn btn-primary w-100 mt-2" disabled>Lanjutkan ke Pembayaran</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const seatsDisplay = document.getElementById('seats-display');
    const totalPriceDisplay = document.getElementById('total-price-display');
    const selectedSeatsInput = document.getElementById('selected_seats_ids_input');
    const btnLanjut = document.getElementById('btn-lanjut');

    const seatPrice = <?php echo $harga_tiket; ?>;
    let selectedSeats = [];

    document.querySelectorAll('.seat:not(.booked)').forEach(seat => {
        seat.addEventListener('click', () => {
            const seatId = seat.dataset.seatId;
            const seatLabel = seat.dataset.seatLabel;
            const index = selectedSeats.findIndex(s => s.id === seatId);

            if (index > -1) {
                selectedSeats.splice(index, 1);
                seat.classList.remove('selected');
            } else {
                selectedSeats.push({ id: seatId, label: seatLabel });
                seat.classList.add('selected');
            }
            updateSummary();
        });
    });

    function updateSummary() {
        selectedSeats.sort((a,b) => a.label.localeCompare(b.label));
        const labels = selectedSeats.map(s => s.label);
        const ids = selectedSeats.map(s => s.id);
        
        seatsDisplay.textContent = labels.length > 0 ? labels.join(', ') : '-';
        totalPriceDisplay.textContent = 'Rp ' + (labels.length * seatPrice).toLocaleString('id-ID');
        selectedSeatsInput.value = ids.join(',');
        
        btnLanjut.disabled = labels.length === 0;
    }
});
</script>
</body>
</html>