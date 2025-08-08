<?php
$page_title = "Beranda";
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT ID_Film, Judul, Durasi FROM film");
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getPosterPath($filmId) {
    $dir = 'assets/posters/';
    $exts = ['jpg', 'png', 'webp', 'jpeg'];
    foreach ($exts as $ext) {
        $file_path = $dir . $filmId . '.' . $ext;
        if (file_exists($file_path)) {
            return $file_path;
        }
    }
    return $dir . 'placeholder.png';
}

function formatDuration($minutes) {
    if ($minutes < 1) return "N/A";
    $h = floor($minutes / 60);
    $m = $minutes % 60;
    return sprintf('%d Hr %dmin', $h, $m);
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cinemast</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'templates/navbar.php'; ?>

<div class="container-fluid movie-carousel-container">
    <h4 class="mb-4 fw-bold container">SEDANG TAYANG</h4>
    <div class="swiper">
        <div class="swiper-wrapper">
            <?php foreach ($movies as $movie): ?>
                <div class="swiper-slide">
                    <div class="movie-card">
                        <div class="poster-container">
                            <a href="detail_film.php?id=<?php echo $movie['ID_Film']; ?>">
                                <img src="<?php echo getPosterPath($movie['ID_Film']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($movie['Judul']); ?>">
                            </a>
                            <div class="duration-overlay"><i class="far fa-clock me-1"></i><?php echo formatDuration($movie['Durasi']); ?></div>
                        </div>
                        <div class="movie-card-body">
                            <p class="movie-title mb-2"><?php echo htmlspecialchars($movie['Judul']); ?></p>
                            <a href="detail_film.php?id=<?php echo $movie['ID_Film']; ?>" class="btn btn-watch-now">Watch now</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const swiper = new Swiper('.swiper', {
        slidesPerView: 'auto',
        spaceBetween: 30,
        loop: true,
        centeredSlides: true,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            768: { slidesPerView: 3, spaceBetween: 30 },
            992: { slidesPerView: 4, spaceBetween: 30 },
            1200: { slidesPerView: 5, spaceBetween: 30 }
        }
    });

    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');
    const movieSlides = document.querySelectorAll('.swiper-slide');

    function filterMovies() {
        const searchTerm = searchInput.value.toLowerCase();
        
        movieSlides.forEach(function(slide) {
            const titleElement = slide.querySelector('.movie-title');
            if (titleElement) {
                const title = titleElement.textContent.toLowerCase();
                if (title.includes(searchTerm)) {
                    slide.style.display = ''; 
                } else {
                    slide.style.display = 'none';
                }
            }
        });
        
        swiper.update(); 
        if(swiper.slides.filter(s => s.style.display !== 'none').length > 0) {
            swiper.slideToLoop(0);
        }
    }

    if(searchForm && searchInput) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            filterMovies();
        });

        searchInput.addEventListener('keyup', filterMovies);
    }
});
</script>

</body>
</html>