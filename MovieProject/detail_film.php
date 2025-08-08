<?php
$page_title = "Detail Film";
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: beranda.php");
    exit();
}

$movie_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM film WHERE ID_Film = ?");
$stmt->execute([$movie_id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    echo "Film tidak ditemukan.";
    exit();
}

$stmt_schedules = $pdo->prepare("SELECT ID_Jadwal, Jam_tayang FROM jadwal WHERE ID_Film = ? AND Tanggal_tayang >= CURDATE() ORDER BY Jam_tayang");
$stmt_schedules->execute([$movie_id]);
$schedules = $stmt_schedules->fetchAll(PDO::FETCH_ASSOC);

function getPosterPath($filmId) {
    $dir = 'assets/posters/';
    $exts = ['jpg', 'png', 'webp', 'jpeg'];
    foreach ($exts as $ext) {
        $file_path = $dir . $filmId . '.' . $ext;
        if (file_exists($file_path)) return $file_path;
    }
    return $dir . 'placeholder.png';
}
function getBackdropPath($filmId) {
    $dir = 'assets/backdrops/';
    $exts = ['jpg', 'png', 'webp', 'jpeg'];
    foreach ($exts as $ext) {
        $file_path = $dir . $filmId . '-backdrop.' . $ext;
        if (file_exists($file_path)) return $file_path;
    }
    return getPosterPath($filmId);
}
function formatDuration($minutes) {
    if ($minutes < 1) return "N/A";
    return sprintf('%d Hr %dmin', floor($minutes / 60), $minutes % 60);
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail: <?php echo htmlspecialchars($movie['Judul']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'templates/navbar.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-4 col-lg-3">
            <div class="movie-card">
                <div class="poster-container">
                    <img src="<?php echo getPosterPath($movie['ID_Film']); ?>" class="img-fluid w-100" alt="<?php echo htmlspecialchars($movie['Judul']); ?>">
                    <div class="duration-overlay"><i class="far fa-clock me-1"></i><?php echo formatDuration($movie['Durasi']); ?></div>
                </div>
                <div class="movie-card-body">
                    <p class="movie-title mb-2"><?php echo htmlspecialchars($movie['Judul']); ?></p>
                    <button class="btn btn-watch-now" disabled>Now Viewing</button>
                </div>
            </div>
        </div>

        <div class="col-md-8 col-lg-9">
            <img src="<?php echo getBackdropPath($movie['ID_Film']); ?>" class="img-fluid rounded-3 shadow-sm w-100" style="object-fit: cover; max-height: 500px;" alt="Backdrop <?php echo htmlspecialchars($movie['Judul']); ?>">
        </div>
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-lg-8">
            <h3>Sinopsis</h3>
            <p class="lead"><?php echo nl2br(htmlspecialchars($movie['Sinopsis'])); ?></p>
            
            <h3 class="mt-5">Pilih Jadwal</h3>
            <div class="d-flex flex-wrap gap-2">
                <?php if (count($schedules) > 0): ?>
                    <?php foreach ($schedules as $schedule): ?>
                    <a href="pemilihan_kursi.php?jadwal_id=<?php echo $schedule['ID_Jadwal']; ?>" class="btn btn-outline-dark fs-5 py-2 px-4">
                        <?php echo date('H:i', strtotime($schedule['Jam_tayang'])); ?>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Tidak ada jadwal tersedia untuk film ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>