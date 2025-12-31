<?php
$page_title = "Dashboard";
require_once 'config/database.php';
include 'includes/header.php';

// Hitung statistik
$total_kategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori"))['total'];
$total_umkm = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm"))['total'];
$total_kecamatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT kecamatan) as total FROM umkm"))['total'];
$total_kelurahan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT kelurahan) as total FROM umkm"))['total'];
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Selamat Datang di Sistem Pemetaan UMKM Kota Semarang</h2>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="card stats-card bg-info-gradient position-relative">
            <h3><?php echo $total_kategori; ?></h3>
            <p>Total Kategori</p>
            <i class="fas fa-tags"></i>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stats-card bg-success-gradient position-relative">
            <h3><?php echo $total_umkm; ?></h3>
            <p>Total UMKM</p>
            <i class="fas fa-store"></i>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stats-card bg-warning-gradient position-relative">
            <h3><?php echo $total_kecamatan; ?></h3>
            <p>Kecamatan</p>
            <i class="fas fa-map-marker-alt"></i>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stats-card bg-danger-gradient position-relative">
            <h3><?php echo $total_kelurahan; ?></h3>
            <p>Kelurahan</p>
            <i class="fas fa-building"></i>
        </div>
    </div>
</div>

<!-- UMKM Terbaru -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-store me-2"></i> UMKM Terbaru
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama UMKM</th>
                                <th>Pemilik</th>
                                <th>Kategori</th>
                                <th>Kecamatan</th>
                                <th>Kelurahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT u.*, k.nama_kategori 
                                     FROM umkm u 
                                     LEFT JOIN kategori k ON u.id_kategori = k.id_kategori 
                                     ORDER BY u.created_at DESC 
                                     LIMIT 5";
                            $result = mysqli_query($conn, $query);
                            
                            if (mysqli_num_rows($result) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $no++ . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nama_umkm']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nama_pemilik']) . "</td>";
                                    echo "<td><span class='badge bg-primary'>" . htmlspecialchars($row['nama_kategori']) . "</span></td>";
                                    echo "<td>" . htmlspecialchars($row['kecamatan']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['kelurahan']) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center'>Belum ada data UMKM</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Stats -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-user-plus fa-3x text-success mb-3"></i>
                <h5>UMKM Baru Bulan Ini</h5>
                <h2 class="text-success">
                    <?php
                    $bulan_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
                    $hasil = mysqli_fetch_assoc($bulan_ini);
                    echo $hasil['total'];
                    ?>
                </h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-fire fa-3x text-danger mb-3"></i>
                <h5>Kategori Terpopuler</h5>
                <h5 class="text-danger">
                    <?php
                    $populer = mysqli_query($conn, "SELECT k.nama_kategori, COUNT(u.id_umkm) as total FROM kategori k LEFT JOIN umkm u ON k.id_kategori = u.id_kategori GROUP BY k.id_kategori ORDER BY total DESC LIMIT 1");
                    $pop = mysqli_fetch_assoc($populer);
                    echo $pop['nama_kategori'];
                    ?>
                </h5>
                <small><?php echo $pop['total']; ?> UMKM</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-map-marked-alt fa-3x text-info mb-3"></i>
                <h5>UMKM Terverifikasi</h5>
                <h2 class="text-info">
                    <?php
                    $verified = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
                    $ver = mysqli_fetch_assoc($verified);
                    echo $ver['total'];
                    ?>
                </h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-percentage fa-3x text-warning mb-3"></i>
                <h5>Tingkat Kelengkapan</h5>
                <h2 class="text-warning">
                    <?php
                    $total_umkm = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm");
                    $total = mysqli_fetch_assoc($total_umkm)['total'];
                    $percentage = $total > 0 ? round(($ver['total'] / $total) * 100) : 0;
                    echo $percentage . '%';
                    ?>
                </h2>
            </div>
        </div>
    </div>
</div>

<!-- Mini Map Preview -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-map me-2"></i>Preview Peta UMKM</span>
                 <a href="<?php echo isset($base_url) ? $base_url : '/peta-umkm-semarang'; ?>/modules/dashboard/index.php" 
                 class="btn btn-sm btn-primary">
                    <i class="fas fa-expand me-1"></i>Lihat Peta Lengkap
                </a>
            </div>
            <div class="card-body p-0">
                <div id="miniMap" style="height: 300px;"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Mini Map
const miniMap = L.map('miniMap').setView([-6.9667, 110.4167], 11);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(miniMap);

// Tambahkan beberapa marker
<?php
$mini_query = mysqli_query($conn, "SELECT * FROM umkm WHERE latitude IS NOT NULL LIMIT 10");
while($umkm = mysqli_fetch_assoc($mini_query)):
?>
L.marker([<?php echo $umkm['latitude']; ?>, <?php echo $umkm['longitude']; ?>])
    .addTo(miniMap)
    .bindPopup('<?php echo htmlspecialchars($umkm['nama_umkm']); ?>');
<?php endwhile; ?>
</script>

<?php include 'includes/footer.php'; ?>