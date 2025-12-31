<?php
// export.php
require_once '../../config/database.php';

// Cek apakah ini request untuk export
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    // Set header untuk download file Excel
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="kategori_umkm_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    $query = "SELECT k.*, 
                     (SELECT COUNT(*) FROM umkm WHERE id_kategori = k.id_kategori) as jumlah_umkm
              FROM kategori k 
              ORDER BY k.nama_kategori ASC";
    $result = mysqli_query($conn, $query);
    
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
    
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '    <td>' . $no++ . '</td>';
        echo '    <td>' . htmlspecialchars($row['nama_kategori']) . '</td>';
        echo '    <td>' . htmlspecialchars($row['deskripsi'] ?? '-') . '</td>';
        echo '    <td>' . $row['jumlah_umkm'] . '</td>';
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
} else {
    // Redirect jika tidak ada parameter export
    header('Location: index.php');
    exit;
}
?>