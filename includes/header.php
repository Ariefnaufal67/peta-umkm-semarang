<?php
// Cek apakah sudah include database
if (!isset($conn)) {
    require_once __DIR__ . '/../config/database.php';
}

// Untuk menentukan halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Peta UMKM Semarang</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo isset($base_url) ? $base_url : '/peta-umkm-semarang'; ?>/assets/css/style.css">
    
    <!-- Leaflet CSS untuk Map -->
    <!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin=""/>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>
</head>
<body>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-map-marked-alt"></i>
            <div>UMKM Semarang</div>
        </div>
        
        <nav class="nav flex-column">
            <a href="<?php echo isset($base_url) ? $base_url : '/peta-umkm-semarang'; ?>/index.php" 
               class="nav-link <?php echo ($current_page == 'index.php' && !isset($_GET['page'])) ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            
            <a href="<?php echo isset($base_url) ? $base_url : '/peta-umkm-semarang'; ?>/modules/kategori/index.php" 
               class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'kategori') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i>
                <span>Kategori UMKM</span>
            </a>
            
            <a href="<?php echo isset($base_url) ? $base_url : '/peta-umkm-semarang'; ?>/modules/umkm/index.php" 
               class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'umkm') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-store"></i>
                <span>Data UMKM</span>
            </a>
            
            <a href="<?php echo isset($base_url) ? $base_url : '/peta-umkm-semarang'; ?>/modules/dashboard/index.php" 
               class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-map"></i>
                <span>Peta UMKM</span>
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <h4><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h4>
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <span>Admin Jateng</span>
            </div>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">