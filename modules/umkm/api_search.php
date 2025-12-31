<?php
require_once '../../config/database.php';

$query = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

if (strlen($query) >= 2) {
    $sql = "SELECT id_umkm, nama_umkm, nama_pemilik, alamat_lengkap 
            FROM umkm 
            WHERE nama_umkm LIKE '%$query%' 
               OR nama_pemilik LIKE '%$query%'
               OR alamat_lengkap LIKE '%$query%'
               OR no_telepon LIKE '%$query%'
            LIMIT 10";
    
    $result = mysqli_query($conn, $sql);
    $data = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    header('Content-Type: application/json');
    echo json_encode($data);
}