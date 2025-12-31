<?php
$page_title = "Edit Data UMKM";
$base_url = "/peta-umkm-semarang";
require_once '../../config/database.php';
require_once '../../config/geocode.php';
include '../../includes/header.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// Ambil data UMKM berdasarkan ID
$query = "SELECT u.*, k.nama_kategori 
          FROM umkm u 
          LEFT JOIN kategori k ON u.id_kategori = k.id_kategori 
          WHERE u.id_umkm = '$id'";
$result = mysqli_query($conn, $query);
$umkm = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$umkm) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Data tidak ditemukan!',
            showConfirmButton: false,
            timer: 1500
        }).then(function() {
            window.location.href = 'index.php';
        });
    </script>";
    exit();
}

// Ambil data kategori untuk dropdown
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Proses form submit untuk update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_umkm = mysqli_real_escape_string($conn, $_POST['nama_umkm']);
    $nama_pemilik = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
    $alamat_lengkap = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);
    $kelurahan = mysqli_real_escape_string($conn, $_POST['kelurahan']);
    $kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $bahan_baku_utama = mysqli_real_escape_string($conn, $_POST['bahan_baku_utama']);
    $alat_produksi_utama = mysqli_real_escape_string($conn, $_POST['alat_produksi_utama']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Validasi
    if (empty($nama_umkm) || empty($nama_pemilik) || empty($alamat_lengkap) || empty($id_kategori)) {
        $error_message = "Field wajib harus diisi!";
    } else {
        // Update data
        $update_query = "UPDATE umkm SET
                        nama_umkm = '$nama_umkm',
                        nama_pemilik = '$nama_pemilik',
                        alamat_lengkap = '$alamat_lengkap',
                        kelurahan = '$kelurahan',
                        kecamatan = '$kecamatan',
                        id_kategori = '$id_kategori',
                        deskripsi = '$deskripsi',
                        bahan_baku_utama = '$bahan_baku_utama',
                        alat_produksi_utama = '$alat_produksi_utama',
                        latitude = '$latitude',
                        longitude = '$longitude',
                        no_telepon = '$no_telepon',
                        email = '$email',
                        updated_at = NOW()
                        WHERE id_umkm = '$id'";
        
        if (mysqli_query($conn, $update_query)) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data UMKM berhasil diperbarui',
                    showConfirmButton: false,
                    timer: 2000
                }).then(function() {
                    window.location.href = 'index.php';
                });
            </script>";
        } else {
            $error_message = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
}
?>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit me-2"></i>Edit Data UMKM
            </div>
            <div class="card-body">
                <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Informasi Dasar</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama UMKM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_umkm" required 
                                       value="<?php echo htmlspecialchars($umkm['nama_umkm']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_pemilik" required 
                                       value="<?php echo htmlspecialchars($umkm['nama_pemilik']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" name="no_telepon" 
                                       value="<?php echo htmlspecialchars($umkm['no_telepon']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo htmlspecialchars($umkm['email']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_kategori" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php 
                                    mysqli_data_seek($kategori_query, 0);
                                    while($kat = mysqli_fetch_assoc($kategori_query)): ?>
                                        <option value="<?php echo $kat['id_kategori']; ?>" 
                                                <?php echo ($umkm['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                            <?php echo $kat['nama_kategori']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Usaha</label>
                                <textarea class="form-control" name="deskripsi" rows="3"><?php echo htmlspecialchars($umkm['deskripsi']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Bahan Baku Utama</label>
                                <input type="text" class="form-control" name="bahan_baku_utama" 
                                       value="<?php echo htmlspecialchars($umkm['bahan_baku_utama']); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Alat Produksi Utama</label>
                                <input type="text" class="form-control" name="alat_produksi_utama" 
                                       value="<?php echo htmlspecialchars($umkm['alat_produksi_utama']); ?>">
                            </div>
                        </div>
                        
                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <h5 class="mb-3"><i class="fas fa-map-marker-alt me-2"></i>Informasi Lokasi</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat_lengkap" rows="3" required><?php echo htmlspecialchars($umkm['alamat_lengkap']); ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kelurahan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="kelurahan" required 
                                           value="<?php echo htmlspecialchars($umkm['kelurahan']); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <select class="form-select" name="kecamatan" required>
                                        <option value="">-- Pilih Kecamatan --</option>
                                        <?php 
                                        $kecamatan_list = [
                                            'Semarang Tengah', 'Semarang Utara', 'Semarang Timur', 
                                            'Semarang Selatan', 'Semarang Barat', 'Gayamsari', 
                                            'Genuk', 'Pedurungan', 'Candisari', 'Gajahmungkur', 
                                            'Tembalang', 'Banyumanik', 'Gunungpati', 'Mijen', 
                                            'Ngaliyan', 'Tugu'
                                        ];
                                        foreach ($kecamatan_list as $kec): ?>
                                            <option value="<?php echo $kec; ?>" 
                                                    <?php echo ($umkm['kecamatan'] == $kec) ? 'selected' : ''; ?>>
                                                <?php echo $kec; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <h6 class="mt-4 mb-3"><i class="fas fa-map-pin me-2"></i>Koordinat</h6>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Latitude</label>
                                    <input type="text" class="form-control" name="latitude" 
                                           value="<?php echo htmlspecialchars($umkm['latitude']); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Longitude</label>
                                    <input type="text" class="form-control" name="longitude" 
                                           value="<?php echo htmlspecialchars($umkm['longitude']); ?>">
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-history me-2"></i>
                                <strong>Info:</strong> 
                                <?php if ($umkm['created_at']): ?>
                                Dibuat: <?php echo date('d/m/Y H:i', strtotime($umkm['created_at'])); ?>
                                <?php endif; ?>
                                <?php if ($umkm['updated_at']): ?>
                                | Terakhir update: <?php echo date('d/m/Y H:i', strtotime($umkm['updated_at'])); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>