<?php
$page_title = "Tambah Data UMKM";
$base_url = "/peta-umkm-semarang";
require_once '../../config/database.php';
require_once '../../config/geocode.php';
include '../../includes/header.php';

// Ambil data kategori untuk dropdown
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_umkm = mysqli_real_escape_string($conn, $_POST['nama_umkm']);
    $nama_pemilik = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
    $alamat_lengkap = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);
    $rt = mysqli_real_escape_string($conn, $_POST['rt']);
    $rw = mysqli_real_escape_string($conn, $_POST['rw']);
    $kelurahan = mysqli_real_escape_string($conn, $_POST['kelurahan']);
    $kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $bahan_baku_utama = mysqli_real_escape_string($conn, $_POST['bahan_baku_utama']);
    $alat_produksi_utama = mysqli_real_escape_string($conn, $_POST['alat_produksi_utama']);
    
    // Validasi
    if (empty($nama_umkm) || empty($nama_pemilik) || empty($alamat_lengkap) || empty($id_kategori)) {
        $error_message = "Semua field wajib harus diisi!";
    } else {
        // Get koordinat dari alamat
        $coords = getCoordinates($alamat_lengkap, $rt, $rw, $kelurahan, $kecamatan);
        $latitude = $coords['latitude'];
        $longitude = $coords['longitude'];
        
        // Insert data
        $query = "INSERT INTO umkm (
                    nama_umkm, nama_pemilik, alamat_lengkap, rt, rw, 
                    kelurahan, kecamatan, id_kategori, deskripsi, 
                    bahan_baku_utama, alat_produksi_utama, latitude, longitude
                  ) VALUES (
                    '$nama_umkm', '$nama_pemilik', '$alamat_lengkap', '$rt', '$rw',
                    '$kelurahan', '$kecamatan', '$id_kategori', '$deskripsi',
                    '$bahan_baku_utama', '$alat_produksi_utama', '$latitude', '$longitude'
                  )";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: 'Data UMKM berhasil ditambahkan<br><small>Koordinat: " . $latitude . ", " . $longitude . "</small>',
                    showConfirmButton: false,
                    timer: 2000
                }).then(function() {
                    window.location.href = 'index.php';
                });
            </script>";
        } else {
            $error_message = "Gagal menambahkan data: " . mysqli_error($conn);
        }
    }
}
?>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle me-2"></i>Tambah Data UMKM Baru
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
                                <input type="text" class="form-control" name="nama_umkm" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_pemilik" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" name="id_kategori" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php while($kat = mysqli_fetch_assoc($kategori_query)): ?>
                                        <option value="<?php echo $kat['id_kategori']; ?>">
                                            <?php echo $kat['nama_kategori']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Usaha</label>
                                <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Bahan Baku Utama</label>
                                <input type="text" class="form-control" name="bahan_baku_utama" 
                                       placeholder="Contoh: Kain, Plastik, Kayu">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Alat Produksi Utama</label>
                                <input type="text" class="form-control" name="alat_produksi_utama" 
                                       placeholder="Contoh: Mesin Jahit, Oven, Kompor">
                            </div>
                        </div>
                        
                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <h5 class="mb-3"><i class="fas fa-map-marker-alt me-2"></i>Informasi Lokasi</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat_lengkap" rows="3" required 
                                          placeholder="Contoh: Jl. Pemuda No. 123"></textarea>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Alamat akan otomatis dikonversi menjadi koordinat
                                </small>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">RT <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="rt" required 
                                           placeholder="001">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">RW <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="rw" required 
                                           placeholder="002">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kelurahan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="kelurahan" required 
                                       placeholder="Contoh: Pleburan">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-select" name="kecamatan" required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                    <option value="Semarang Tengah">Semarang Tengah</option>
                                    <option value="Semarang Utara">Semarang Utara</option>
                                    <option value="Semarang Timur">Semarang Timur</option>
                                    <option value="Semarang Selatan">Semarang Selatan</option>
                                    <option value="Semarang Barat">Semarang Barat</option>
                                    <option value="Gayamsari">Gayamsari</option>
                                    <option value="Genuk">Genuk</option>
                                    <option value="Pedurungan">Pedurungan</option>
                                    <option value="Candisari">Candisari</option>
                                    <option value="Gajahmungkur">Gajahmungkur</option>
                                    <option value="Tembalang">Tembalang</option>
                                    <option value="Banyumanik">Banyumanik</option>
                                    <option value="Gunungpati">Gunungpati</option>
                                    <option value="Mijen">Mijen</option>
                                    <option value="Ngaliyan">Ngaliyan</option>
                                    <option value="Tugu">Tugu</option>
                                </select>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-lightbulb me-2"></i>
                                <strong>Info:</strong> Koordinat lokasi akan otomatis di-generate berdasarkan alamat yang Anda masukkan.
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Data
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