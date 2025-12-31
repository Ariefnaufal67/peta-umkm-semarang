<?php
$page_title = "Data Kategori UMKM";
$base_url = "/peta-umkm-semarang";
require_once '../../config/database.php';
include '../../includes/header.php';

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Cek apakah kategori masih digunakan
    $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE id_kategori = '$id'");
    $check_result = mysqli_fetch_assoc($check);
    
    if ($check_result['total'] > 0) {
        $error_message = "Kategori tidak dapat dihapus karena masih digunakan oleh " . $check_result['total'] . " UMKM!";
    } else {
        $delete = mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = '$id'");
        if ($delete) {
            $success_message = "Kategori berhasil dihapus!";
        } else {
            $error_message = "Gagal menghapus kategori!";
        }
    }
}

// Handle AJAX request untuk detail kategori
if (isset($_GET['ajax']) && $_GET['ajax'] == 'detail' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Ambil data kategori
    $query = "SELECT * FROM kategori WHERE id_kategori = '$id'";
    $result = mysqli_query($conn, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        // Hitung jumlah UMKM
        $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE id_kategori = '$id'");
        $count = mysqli_fetch_assoc($count_query)['total'];
        
        // Ambil data UMKM dalam kategori ini (sesuai dengan struktur database Anda)
        $umkm_query = mysqli_query($conn, 
            "SELECT 
                u.id_umkm,
                u.nama_umkm,
                u.nama_pemilik,
                u.alamat_lengkap,
                u.kelurahan,
                u.kecamatan,
                k.nama_kategori
             FROM umkm u 
             LEFT JOIN kategori k ON u.id_kategori = k.id_kategori 
             WHERE u.id_kategori = '$id' 
             ORDER BY u.nama_umkm 
             LIMIT 5"
        );
        ?>
        
        <!-- Informasi Kategori -->
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Kategori</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th width="30%">Nama Kategori</th>
                        <td><strong class="text-primary"><?php echo htmlspecialchars($row['nama_kategori']); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td><?php echo nl2br(htmlspecialchars($row['deskripsi'] ?? '-')); ?></td>
                    </tr>
                    <tr>
                        <th>Jumlah UMKM</th>
                        <td>
                            <span class="badge bg-primary"><?php echo $count; ?> UMKM</span>
                            <?php if ($count > 0): ?>
                            <a href="../umkm/index.php?kategori=<?php echo $id; ?>" class="btn btn-sm btn-outline-primary ms-2" target="_blank">
                                <i class="fas fa-external-link-alt me-1"></i>Lihat Semua
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Daftar UMKM dalam Kategori -->
        <?php if (mysqli_num_rows($umkm_query) > 0): ?>
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-store me-2"></i>Daftar UMKM dalam Kategori
                    <span class="badge bg-secondary ms-2"><?php echo $count; ?></span>
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="35%">Nama UMKM</th>
                                <th width="25%">Pemilik</th>
                                <th width="25%">Lokasi</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no_umkm = 1;
                            while ($umkm = mysqli_fetch_assoc($umkm_query)):
                            ?>
                            <tr>
                                <td><?php echo $no_umkm++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($umkm['nama_umkm']); ?></strong>
                                    <?php if (!empty($umkm['nama_kategori'])): ?>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-tag text-info fa-xs"></i>
                                        <?php echo htmlspecialchars($umkm['nama_kategori']); ?>
                                    </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($umkm['nama_pemilik']); ?></strong>
                                </td>
                                <td>
                                    <?php if (!empty($umkm['kelurahan']) || !empty($umkm['kecamatan'])): ?>
                                    <small>
                                        <?php if (!empty($umkm['kelurahan'])): ?>
                                        <div><i class="fas fa-map-marker-alt text-danger fa-xs"></i> Kel. <?php echo htmlspecialchars($umkm['kelurahan']); ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($umkm['kecamatan'])): ?>
                                        <div><i class="fas fa-map text-success fa-xs"></i> Kec. <?php echo htmlspecialchars($umkm['kecamatan']); ?></div>
                                        <?php endif; ?>
                                    </small>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="../umkm/detail.php?id=<?php echo $umkm['id_umkm']; ?>" 
                                       class="btn btn-sm btn-info" 
                                       title="Lihat Detail"
                                       target="_blank">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if ($count > 5): ?>
                            <tr>
                                <td colspan="5" class="text-center bg-light py-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Menampilkan 5 dari <?php echo $count; ?> UMKM. 
                                        <a href="../umkm/index.php?kategori=<?php echo $id; ?>" class="text-primary" target="_blank">
                                            Lihat semua UMKM
                                        </a>
                                    </small>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-warning">
            <i class="fas fa-info-circle me-2"></i>
            Belum ada UMKM yang terdaftar dalam kategori ini.
            <a href="../umkm/tambah.php?kategori=<?php echo $id; ?>" class="alert-link" target="_blank">
                Tambah UMKM pertama
            </a>
        </div>
        <?php endif; ?>
        
        <?php
    } else {
        echo '<div class="alert alert-warning">Data kategori tidak ditemukan.</div>';
    }
    exit;
}

// Handle Export Excel dalam satu file
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    // Set header untuk download file Excel
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="kategori_umkm_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo '<html>';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<style>';
    echo 'table { border-collapse: collapse; width: 100%; }';
    echo 'th { background-color: #4CAF50; color: white; padding: 8px; text-align: left; border: 1px solid #ddd; }';
    echo 'td { padding: 8px; border: 1px solid #ddd; }';
    echo 'tr:nth-child(even) { background-color: #f2f2f2; }';
    echo '</style>';
    echo '</head>';
    echo '<body>';
    
    echo '<h2>Data Kategori UMKM</h2>';
    echo '<p>Tanggal Export: ' . date('d/m/Y H:i') . '</p>';
    
    echo '<table>';
    echo '<tr>';
    echo '    <th>No</th>';
    echo '    <th>Nama Kategori</th>';
    echo '    <th>Deskripsi</th>';
    echo '    <th>Jumlah UMKM</th>';
    echo '    <th>Tanggal Dibuat</th>';
    echo '</tr>';
    
    $query = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
    $result = mysqli_query($conn, $query);
    
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        // Hitung jumlah UMKM per kategori
        $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE id_kategori = '" . $row['id_kategori'] . "'");
        $count = mysqli_fetch_assoc($count_query)['total'];
        
        echo '<tr>';
        echo '    <td>' . $no++ . '</td>';
        echo '    <td>' . htmlspecialchars($row['nama_kategori']) . '</td>';
        echo '    <td>' . htmlspecialchars($row['deskripsi'] ?? '-') . '</td>';
        echo '    <td>' . $count . '</td>';
        echo '    <td>' . date('d/m/Y H:i', strtotime($row['created_at'])) . '</td>';
        echo '</tr>';
    }
    
    echo '</table>';
    
    // Tambahkan statistik
    $total_kategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori"))['total'];
    $total_umkm = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm"))['total'];
    
    echo '<br><br>';
    echo '<table>';
    echo '<tr><th colspan="2">Statistik</th></tr>';
    echo '<tr><td>Total Kategori</td><td>' . $total_kategori . '</td></tr>';
    echo '<tr><td>Total UMKM</td><td>' . $total_umkm . '</td></tr>';
    echo '<tr><td>Rata-rata UMKM per Kategori</td><td>' . ($total_kategori > 0 ? round($total_umkm / $total_kategori, 1) : 0) . '</td></tr>';
    echo '</table>';
    
    echo '</body>';
    echo '</html>';
    exit;
}

// Ambil statistik untuk halaman utama
$total_kategori = 0;
$total_umkm = 0;
$avg_umkm = 0;

try {
    $total_kategori_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori");
    if ($total_kategori_result) {
        $total_kategori = mysqli_fetch_assoc($total_kategori_result)['total'];
    }
    
    $total_umkm_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm");
    if ($total_umkm_result) {
        $total_umkm = mysqli_fetch_assoc($total_umkm_result)['total'];
        $avg_umkm = $total_kategori > 0 ? round($total_umkm / $total_kategori, 1) : 0;
    }
} catch (Exception $e) {
    // Error ditangani, tetap jalankan
}

// Ambil semua data kategori untuk halaman utama
$query = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$result = mysqli_query($conn, $query);
?>

<!-- Alert Messages -->
<?php if (isset($success_message)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Statistics Cards dengan warna menarik -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1"><i class="fas fa-tags me-2"></i>Total Kategori</h6>
                        <h2 class="mb-0" style="font-weight: 700;"><?php echo $total_kategori; ?></h2>
                        <small class="text-white-75">Kategori terdaftar</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tags fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">
                        <i class="fas fa-calendar-alt me-1"></i>
                        <?php echo date('d M Y'); ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1"><i class="fas fa-store me-2"></i>Total UMKM</h6>
                        <h2 class="mb-0" style="font-weight: 700;"><?php echo $total_umkm; ?></h2>
                        <small class="text-white-75">UMKM terdaftar</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-store fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">
                        <i class="fas fa-map-marker-alt me-1"></i>
                        Kota Semarang
                    </small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1"><i class="fas fa-chart-bar me-2"></i>Rata-rata per Kategori</h6>
                        <h2 class="mb-0" style="font-weight: 700;"><?php echo $avg_umkm; ?></h2>
                        <small class="text-white-75">UMKM per kategori</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-bar fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">
                        <i class="fas fa-calculator me-1"></i>
                        <?php echo $total_kategori > 0 ? round($total_umkm / $total_kategori, 2) : '0'; ?> per kategori
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row Kedua (Opsional) -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-white" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border: none;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1"><i class="fas fa-list-ol me-2"></i>Total Data</h6>
                        <h2 class="mb-0" style="font-weight: 700;"><?php echo $total_kategori + $total_umkm; ?></h2>
                        <small class="text-white-75">Total data dalam sistem</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-database fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">
                        <i class="fas fa-hdd me-1"></i>
                        <?php echo $total_kategori; ?> kategori + <?php echo $total_umkm; ?> UMKM
                    </small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border: none;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1"><i class="fas fa-chart-line me-2"></i>Pertumbuhan</h6>
                        <h2 class="mb-0" style="font-weight: 700;"><?php echo $total_umkm > 0 ? round($total_umkm / $total_kategori, 1) : '0'; ?>x</h2>
                        <small class="text-white-75">Rasio UMKM:Kategori</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-white-75">
                        <i class="fas fa-rocket me-1"></i>
                        <?php echo $total_umkm; ?> / <?php echo $total_kategori; ?> = <?php echo $total_umkm > 0 ? round($total_umkm / $total_kategori, 1) : '0'; ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color: white;">
                <span style="font-weight: 600; font-size: 1.2rem;">
                    <i class="fas fa-tags me-2"></i>Daftar Kategori UMKM
                    <small class="ms-2 opacity-75">Pengelolaan Data Kategori</small>
                </span>
                <div>
                    <!-- Link untuk export dalam satu file -->
                    <a href="index.php?export=excel" class="btn btn-light me-2 export-excel-btn" style="color: #6a11cb; font-weight: 600;">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                    <a href="tambah.php" class="btn btn-light" style="background: rgba(255,255,255,0.9); color: #6a11cb; font-weight: 600;">
                        <i class="fas fa-plus me-2"></i>Tambah Kategori
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Search Section dengan style -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="input-group shadow-sm">
                            <span class="input-group-text" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color: white; border: none;">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="searchInput" placeholder="Cari kategori berdasarkan nama atau deskripsi..." style="border: 1px solid #6a11cb;">
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-outline-primary shadow-sm" onclick="resetSearch()" style="border-color: #6a11cb; color: #6a11cb;">
                            <i class="fas fa-redo me-2"></i>Reset Pencarian
                        </button>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover" id="tableKategori">
                        <thead style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                            <tr>
                                <th width="5%" style="border: none;">No</th>
                                <th width="25%" style="border: none;">Nama Kategori</th>
                                <th width="35%" style="border: none;">Deskripsi</th>
                                <th width="15%" style="border: none;">Jumlah UMKM</th>
                                <th width="20%" style="border: none;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    // Hitung jumlah UMKM per kategori
                                    $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE id_kategori = '" . $row['id_kategori'] . "'");
                                    $count = mysqli_fetch_assoc($count_query)['total'];
                                    
                                    // Tentukan warna badge berdasarkan jumlah UMKM
                                    $badge_color = 'secondary';
                                    if ($count > 10) {
                                        $badge_color = 'success';
                                    } elseif ($count > 5) {
                                        $badge_color = 'primary';
                                    } elseif ($count > 0) {
                                        $badge_color = 'info';
                                    }
                                    ?>
                                    <tr style="border-bottom: 1px solid #dee2e6;">
                                        <td class="fw-bold" style="color: #6a11cb;"><?php echo $no++; ?></td>
                                        <td>
                                            <strong style="color: #333;"><?php echo htmlspecialchars($row['nama_kategori']); ?></strong>
                                        </td>
                                        <td style="color: #666;"><?php echo htmlspecialchars($row['deskripsi'] ?? '-'); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $badge_color; ?>" style="font-size: 0.9em; padding: 0.5em 1em;">
                                                <?php echo $count; ?> UMKM
                                            </span>
                                            <?php if ($count > 0): ?>
                                            <button onclick="showDetail(<?php echo $row['id_kategori']; ?>)" 
                                                    class="btn btn-sm btn-outline-info ms-1" 
                                                    title="Lihat UMKM"
                                                    style="border-color: #6a11cb; color: #6a11cb;">
                                                <i class="fas fa-store"></i>
                                            </button>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button onclick="showDetail(<?php echo $row['id_kategori']; ?>)" 
                                                        class="btn btn-sm btn-info me-1" 
                                                        title="Detail"
                                                        style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none;">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="edit.php?id=<?php echo $row['id_kategori']; ?>" 
                                                   class="btn btn-sm btn-warning me-1" 
                                                   title="Edit"
                                                   style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border: none;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="confirmDelete('index.php?action=delete&id=<?php echo $row['id_kategori']; ?>')" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Hapus"
                                                        style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center py-4" style="color: #666;">';
                                echo '<i class="fas fa-info-circle me-2" style="color: #6a11cb;"></i>';
                                echo 'Belum ada data kategori. <a href="tambah.php" style="color: #6a11cb;">Tambah kategori pertama</a>';
                                echo '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color: white;">
                <h5 class="modal-title">
                    <i class="fas fa-tags me-2"></i>
                    <span id="modalTitle">Detail Kategori</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<!-- JavaScript -->
<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tableKategori tbody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
            visibleCount++;
            // Highlight search term
            row.style.backgroundColor = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Jika tidak ada hasil, tampilkan pesan
    const tbody = document.querySelector('#tableKategori tbody');
    const existingMessage = tbody.querySelector('.no-results');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    if (visibleCount === 0 && searchTerm !== '') {
        const tr = document.createElement('tr');
        tr.className = 'no-results';
        tr.innerHTML = '<td colspan="5" class="text-center py-4" style="color: #666;">' +
                      '<i class="fas fa-search me-2" style="color: #6a11cb;"></i>' +
                      'Tidak ada data yang cocok dengan pencarian "' + searchTerm + '"' +
                      '</td>';
        tbody.appendChild(tr);
    }
});

function resetSearch() {
    document.getElementById('searchInput').value = '';
    const rows = document.querySelectorAll('#tableKategori tbody tr');
    rows.forEach(row => {
        row.style.display = '';
        row.style.backgroundColor = '';
    });
    
    // Hapus pesan no results jika ada
    const existingMessage = document.querySelector('#tableKategori .no-results');
    if (existingMessage) {
        existingMessage.remove();
    }
}

// Show detail modal
function showDetail(id) {
    // Update modal title sementara
    document.getElementById('modalTitle').textContent = 'Memuat data...';
    
    // Tampilkan loading spinner
    document.getElementById('modalBody').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status" style="color: #6a11cb;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Memuat data kategori...</p>
        </div>
    `;
    
    // Tampilkan modal
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
    
    // Fetch data via AJAX
    fetch(`index.php?ajax=detail&id=${id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(data => {
            document.getElementById('modalBody').innerHTML = data;
            
            // Update modal title dengan nama kategori
            const kategoriElement = document.querySelector('#modalBody strong.text-primary');
            if (kategoriElement) {
                document.getElementById('modalTitle').innerHTML = 
                    `<i class="fas fa-tags me-2"></i>Detail: ${kategoriElement.textContent}`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('modalBody').innerHTML = 
                '<div class="alert alert-danger" style="border: none; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">' +
                '<i class="fas fa-exclamation-triangle me-2"></i>' +
                'Gagal memuat data. Silakan coba lagi.' +
                '</div>';
        });
}

// Confirm delete dengan SweetAlert2
function confirmDelete(url) {
    Swal.fire({
        title: '<span style="color: #6a11cb;">Hapus Kategori?</span>',
        html: '<div style="color: #666;">Data yang dihapus tidak dapat dikembalikan!</div>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f5576c',
        cancelButtonColor: '#6a11cb',
        confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus!',
        cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
        reverseButtons: true,
        background: '#fff',
        customClass: {
            popup: 'shadow-lg rounded-3',
            confirmButton: 'btn-lg',
            cancelButton: 'btn-lg'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

// Handle Export Excel dalam satu file
document.addEventListener('DOMContentLoaded', function() {
    const exportBtn = document.querySelector('.export-excel-btn');
    if (exportBtn) {
        exportBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: '<span style="color: #6a11cb;">Export Data ke Excel?</span>',
                html: '<div style="color: #666;">Data akan diexport dalam format Excel.</div>',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#43e97b',
                cancelButtonColor: '#6a11cb',
                confirmButtonText: '<i class="fas fa-file-excel me-2"></i>Ya, Export!',
                cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
                background: '#fff',
                customClass: {
                    popup: 'shadow-lg rounded-3',
                    confirmButton: 'btn-lg',
                    cancelButton: 'btn-lg'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buat form untuk submit dengan target blank
                    const form = document.createElement('form');
                    form.method = 'GET';
                    form.action = 'index.php';
                    form.target = '_blank';
                    
                    // Tambahkan parameter export
                    const exportInput = document.createElement('input');
                    exportInput.type = 'hidden';
                    exportInput.name = 'export';
                    exportInput.value = 'excel';
                    form.appendChild(exportInput);
                    
                    // Tambahkan token CSRF jika ada
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    if (csrfToken) {
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = 'csrf_token';
                        csrfInput.value = csrfToken.getAttribute('content');
                        form.appendChild(csrfInput);
                    }
                    
                    document.body.appendChild(form);
                    form.submit();
                    document.body.removeChild(form);
                    
                    // Tampilkan notifikasi sukses setelah 1 detik
                    setTimeout(() => {
                        Swal.fire({
                            title: '<span style="color: #43e97b;">Sukses!</span>',
                            html: '<div style="color: #666;">Data berhasil diexport ke Excel.</div>',
                            icon: 'success',
                            confirmButtonColor: '#6a11cb',
                            confirmButtonText: 'OK',
                            background: '#fff',
                            customClass: {
                                popup: 'shadow-lg rounded-3'
                            }
                        });
                    }, 1000);
                }
            });
        });
    }
});

// Initialize DataTables dengan konfigurasi yang benar
$(document).ready(function() {
    // Inisialisasi DataTables TANPA tombol export bawaan
    $('#tableKategori').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "order": [[1, 'asc']],
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "responsive": true,
        "dom": '<"top"l>rt<"bottom"ip><"clear">', // Hapus 'f' dari dom untuk menghilangkan search bawaan
        "initComplete": function() {
            // Integrasi dengan search input manual
            const manualSearch = $('#searchInput');
            
            manualSearch.on('keyup', function() {
                $('#tableKategori').DataTable().search(this.value).draw();
            });
            
            // Sembunyikan search bawaan DataTables
            $('.dataTables_filter').hide();
        }
    });
});
</script>

<style>
/* Custom global styles */
body {
    background-color: #f8f9fa;
}

.card {
    border-radius: 12px !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: none;
}

.card-header {
    border-radius: 12px 12px 0 0 !important;
    padding: 1.2rem 1.5rem;
}

.btn-sm {
    padding: 0.35rem 0.7rem;
    font-size: 0.85rem;
    border-radius: 8px;
    font-weight: 500;
}

.badge {
    font-size: 0.85em;
    padding: 0.5em 1em;
    border-radius: 20px;
    font-weight: 600;
}

/* Styling untuk modal detail */
#detailModal .modal-dialog {
    max-width: 900px;
}
#detailModal .modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
#detailModal .table-sm td,
#detailModal .table-sm th {
    padding: 0.5rem;
    vertical-align: middle;
}
#detailModal .table-sm th {
    background-color: #f8f9fa;
    font-weight: 600;
}
#detailModal .card {
    border: 1px solid #dee2e6;
    margin-bottom: 1rem;
}
#detailModal .card-header {
    padding: 0.75rem 1rem;
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

/* Hover effect untuk tabel */
.table-hover tbody tr:hover {
    background-color: rgba(106, 17, 203, 0.05) !important;
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

/* Custom badge colors dengan gradient */
.bg-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
}
.bg-success {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important;
}
.bg-warning {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
    color: #212529 !important;
}
.bg-secondary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}
.bg-primary {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%) !important;
}
.bg-danger {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }
    .card-header > div {
        width: 100%;
        display: flex;
        justify-content: flex-end;
    }
    #detailModal .modal-dialog {
        margin: 10px;
        max-width: calc(100% - 20px);
    }
    .table-responsive {
        font-size: 0.85rem;
    }
    .btn-group {
        flex-wrap: wrap;
        gap: 4px;
    }
}

/* Styling untuk DataTables */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_processing,
.dataTables_wrapper .dataTables_paginate {
    padding: 12px 0;
    font-size: 0.9rem;
    color: #666;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 6px 12px;
    margin: 0 3px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    color: #6a11cb !important;
    background: white !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%) !important;
    color: white !important;
    border: 1px solid #6a11cb !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%) !important;
    color: white !important;
    border: 1px solid #6a11cb !important;
}

/* Animasi untuk kartu statistik */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.row.mb-4 .col-md-4 .card,
.row.mb-4 .col-md-6 .card {
    animation: fadeInUp 0.5s ease-out;
}

.row.mb-4 .col-md-4:nth-child(1) .card {
    animation-delay: 0.1s;
}
.row.mb-4 .col-md-4:nth-child(2) .card {
    animation-delay: 0.2s;
}
.row.mb-4 .col-md-4:nth-child(3) .card {
    animation-delay: 0.3s;
}
.row.mb-4 .col-md-6:nth-child(1) .card {
    animation-delay: 0.4s;
}
.row.mb-4 .col-md-6:nth-child(2) .card {
    animation-delay: 0.5s;
}

/* Hover effect untuk kartu statistik */
.row.mb-4 .col-md-4 .card:hover,
.row.mb-4 .col-md-6 .card:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #5a0db3 0%, #1d65e8 100%);
}

/* Input styling */
#searchInput:focus {
    border-color: #6a11cb !important;
    box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25) !important;
}

.input-group-text {
    border-color: #6a11cb;
}
</style>