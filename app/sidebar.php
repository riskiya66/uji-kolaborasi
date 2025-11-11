<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$username = $_SESSION['user']['username'] ?? 'User';
?>


<div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user.jpeg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= htmlspecialchars($username) ?></a>
        </div>
      </div>


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Hari Ini
              </p>
            </a>
          </li>

          
          <li class="nav-item ">
            <a href="jadwal_piket.php" class="nav-link ">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
                Jadwal Piket
              </p>
            </a>
            
          <li class="nav-item">
            <a href="laporan_piket.php" class="nav-link">
              <i class="nav-icon fas fa-clipboard-check"></i>
              <p>
                Laporan Piket
              </p>
            </a>
          </li>
         <li class="nav-item">
            <a href="catatan_guru.php" class="nav-link">
              <i class="nav-icon far fa-comment-alt"></i>
              <p>
                Catatan Guru
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fas fa-chart-line" style="margin-left: 7px"></i>
              <p style="margin-left: 7px">
                Grafik aktivitas
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link">
              <i class="fas fa-sign-out-alt" style="margin-left: 8px"></i>
              <p style="margin-left: 8px">
                Logout
              </p>
            </a>
</nav>