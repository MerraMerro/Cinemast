<?php
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? 'Tamu';
?>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand" href="beranda.php"><i class="fas fa-play-circle"></i> Cinemast</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarContent">
      
      <ul class="navbar-nav me-auto"></ul>

      <form class="d-flex" role="search" id="search-form">
        <input class="form-control me-2" type="search" placeholder="Cari judul film..." aria-label="Search" id="search-input" style="width: 300px;">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
      </form>

      <ul class="navbar-nav ms-auto">
        <?php if ($is_logged_in): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-user me-1"></i> Halo, <?php echo htmlspecialchars($user_name); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="akun.php"><i class="fas fa-user-cog"></i> Akun Saya</a></li>
              <li><a class="dropdown-item" href="riwayat_pesanan.php"><i class="fas fa-history"></i> Riwayat Pesanan</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="index.php">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>