<?php
// get_detail.php
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM kategori WHERE id_kategori = '$id'";
    $result = mysqli_query($conn, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE id_kategori = '$id'");
        $count = mysqli_fetch_assoc($count_query)['total'];
        ?>
        
        <div class="row">
            <div class="col-md-12">
                <table class="table">
                    <tr>
                        <th width="30%">Nama Kategori</th>
                        <td><strong><?php echo htmlspecialchars($row['nama_kategori']); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td><?php echo nl2br(htmlspecialchars($row['deskripsi'] ?? '-')); ?></td>
                    </tr>
                    <tr>
                        <th>Jumlah UMKM</th>
                        <td><span class="badge bg-primary"><?php echo $count; ?> UMKM</span></td>
                    </tr>
                    <?php if (isset($row['created_at'])): ?>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (isset($row['updated_at'])): ?>
                    <tr>
                        <th>Terakhir Diupdate</th>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['updated_at'])); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        
        
        <?php
    } else {
        echo '<div class="alert alert-warning">Data kategori tidak ditemukan.</div>';
    }
} else {
    echo '<div class="alert alert-danger">ID kategori tidak valid.</div>';
}
?>