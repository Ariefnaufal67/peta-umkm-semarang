<?php
require_once '../../config/database.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'excel';
$selected_ids = isset($_GET['selected_ids']) ? explode(',', $_GET['selected_ids']) : [];

// Build query based on filters or selected ids
$where = [];
if (!empty($selected_ids)) {
    $ids = implode(',', array_map('intval', $selected_ids));
    $where[] = "u.id_umkm IN ($ids)";
}

// Add other filters from GET parameters
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "(u.nama_umkm LIKE '%$search%' OR u.nama_pemilik LIKE '%$search%')";
}

// ... add other filters similar to main page

$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$query = "SELECT u.*, k.nama_kategori 
          FROM umkm u 
          LEFT JOIN kategori k ON u.id_kategori = k.id_kategori 
          $where_sql
          ORDER BY u.nama_umkm";
$result = mysqli_query($conn, $query);

if ($type == 'excel') {
    // Export to Excel/CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=data_umkm_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['No', 'Nama UMKM', 'Pemilik', 'Kategori', 'Alamat', 'Kecamatan', 'Kelurahan', 'Telepon', 'Status', 'Koordinat']);
    
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $no++,
            $row['nama_umkm'],
            $row['nama_pemilik'],
            $row['nama_kategori'],
            $row['alamat_lengkap'],
            $row['kecamatan'],
            $row['kelurahan'],
            $row['no_telepon'],
            $row['status_umkm'],
            $row['latitude'] && $row['longitude'] ? "{$row['latitude']}, {$row['longitude']}" : ''
        ]);
    }
    fclose($output);
} elseif ($type == 'pdf') {
    // Export to PDF (require TCPDF or similar library)
    // Implement PDF generation here
}