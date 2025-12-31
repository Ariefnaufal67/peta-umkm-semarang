<?php
$page_title = "Edit Kategori";
$base_url = "/peta-umkm-semarang";
require_once '../../config/database.php';
include '../../includes/header.php';

// Cek ID
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data kategori
$query = "SELECT * FROM kategori WHERE id_kategori = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit;
}

$data = mysqli_fetch_assoc($result);

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Validasi
    if (empty($nama_kategori)) {
        $error_message = "Nama kategori harus diisi!";
    } else {
        // Cek duplikat (kecuali data sendiri)
        $check = mysqli_query($conn, "SELECT * FROM kategori WHERE nama_kategori = '$nama_kategori' AND id_kategori != '$id'");
        if (mysqli_num_rows($check) > 0) {
            $error_message = "Kategori dengan nama tersebut sudah ada!";
        } else {
            // Update data
            $query = "UPDATE kategori SET 
                      nama_kategori = '$nama_kategori',
                      deskripsi = '$deskripsi'
                      WHERE id_kategori = '$id'";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Kategori berhasil diupdate',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        window.location.href = 'index.php';
                    });
                </script>";
            } else {
                $error_message = "Gagal mengupdate kategori: " . mysqli_error($conn);
            }
        }
    }
}
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit me-2"></i>Edit Kategori
            </div>
            <div class="card-body">
                <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="nama_kategori" 
                               name="nama_kategori" 
                               value="<?php echo isset($_POST['nama_kategori']) ? htmlspecialchars($_POST['nama_kategori']) : htmlspecialchars($data['nama_kategori']); ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4"><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : htmlspecialchars($data['deskripsi']); ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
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