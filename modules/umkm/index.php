<?php
$page_title = "Data UMKM";
$base_url = "/peta-umkm-semarang";
require_once '../../config/database.php';
include '../../includes/header.php';

// Cek apakah kolom status_umkm ada di tabel
$check_columns = mysqli_query($conn, "SHOW COLUMNS FROM umkm LIKE 'status_umkm'");
$has_status_column = mysqli_num_rows($check_columns) > 0;

// Cek apakah kolom created_at ada di tabel
$check_columns2 = mysqli_query($conn, "SHOW COLUMNS FROM umkm LIKE 'created_at'");
$has_created_at_column = mysqli_num_rows($check_columns2) > 0;

// Cek apakah kolom no_telepon ada di tabel
$check_columns3 = mysqli_query($conn, "SHOW COLUMNS FROM umkm LIKE 'no_telepon'");
$has_telepon_column = mysqli_num_rows($check_columns3) > 0;

// Buat query statistik yang aman
$status_select = $has_status_column ? 
    "SUM(CASE WHEN status_umkm = 'aktif' THEN 1 ELSE 0 END) as umkm_aktif," : 
    "COUNT(*) as umkm_aktif,";

$stats_query = "SELECT 
                COUNT(*) as total_umkm,
                COUNT(DISTINCT kecamatan) as total_kecamatan,
                COUNT(DISTINCT id_kategori) as total_kategori,
                $status_select
                COUNT(*) as total_all
                FROM umkm";
                
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $delete = mysqli_query($conn, "DELETE FROM umkm WHERE id_umkm = '$id'");
    
    if ($delete) {
        $success_message = "Data UMKM berhasil dihapus!";
    } else {
        $error_message = "Gagal menghapus data UMKM!";
    }
}

// Handle Status Update
if (isset($_GET['action']) && $_GET['action'] == 'toggle_status' && isset($_GET['id']) && $has_status_column) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Get current status
    $current_status = mysqli_query($conn, "SELECT status_umkm FROM umkm WHERE id_umkm = '$id'");
    $row = mysqli_fetch_assoc($current_status);
    $new_status = ($row['status_umkm'] == 'aktif') ? 'nonaktif' : 'aktif';
    
    $update = mysqli_query($conn, "UPDATE umkm SET status_umkm = '$new_status' WHERE id_umkm = '$id'");
    
    if ($update) {
        $success_message = "Status UMKM berhasil diubah menjadi " . ($new_status == 'aktif' ? 'Aktif' : 'Non-Aktif') . "!";
    } else {
        $error_message = "Gagal mengubah status UMKM!";
    }
}

// Handle Bulk Delete
if (isset($_POST['bulk_delete']) && isset($_POST['selected_ids'])) {
    $selected_ids = $_POST['selected_ids'];
    $ids = implode(',', array_map('intval', $selected_ids));
    
    $delete = mysqli_query($conn, "DELETE FROM umkm WHERE id_umkm IN ($ids)");
    
    if ($delete) {
        $success_message = count($selected_ids) . " data UMKM berhasil dihapus!";
    } else {
        $error_message = "Gagal menghapus data UMKM!";
    }
}

// Handle Bulk Status Update (jika kolom status_umkm ada)
if ($has_status_column && isset($_POST['bulk_status']) && isset($_POST['selected_ids']) && isset($_POST['status'])) {
    $selected_ids = $_POST['selected_ids'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $ids = implode(',', array_map('intval', $selected_ids));
    
    $update = mysqli_query($conn, "UPDATE umkm SET status_umkm = '$status' WHERE id_umkm IN ($ids)");
    
    if ($update) {
        $success_message = count($selected_ids) . " data UMKM berhasil diupdate statusnya!";
    } else {
        $error_message = "Gagal mengupdate status UMKM!";
    }
}

// Get filter parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';
$kecamatan_filter = isset($_GET['kecamatan']) ? mysqli_real_escape_string($conn, $_GET['kecamatan']) : '';
$status_filter = $has_status_column && isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$sort = isset($_GET['sort']) ? mysqli_real_escape_string($conn, $_GET['sort']) : ($has_created_at_column ? 'created_at' : 'nama_umkm');
$order = isset($_GET['order']) ? mysqli_real_escape_string($conn, $_GET['order']) : 'DESC';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Build query with filters
$where_clauses = [];
if ($search) {
    $where_clauses[] = "(u.nama_umkm LIKE '%$search%' OR u.nama_pemilik LIKE '%$search%' OR u.alamat_lengkap LIKE '%$search%' OR u.no_telepon LIKE '%$search%')";
}
if ($kategori_filter) {
    $where_clauses[] = "u.id_kategori = '$kategori_filter'";
}
if ($kecamatan_filter) {
    $where_clauses[] = "u.kecamatan = '$kecamatan_filter'";
}
if ($has_status_column && $status_filter) {
    $where_clauses[] = "u.status_umkm = '$status_filter'";
}

$where_sql = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Hitung total data untuk pagination
$count_query = "SELECT COUNT(*) as total FROM umkm u $where_sql";
$count_result = mysqli_query($conn, $count_query);
$total_data = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data UMKM dengan join kategori
$query = "SELECT u.*, k.nama_kategori 
          FROM umkm u 
          LEFT JOIN kategori k ON u.id_kategori = k.id_kategori 
          $where_sql
          ORDER BY $sort $order
          LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

// Get unique kecamatan for filter
$kecamatan_query = "SELECT DISTINCT kecamatan FROM umkm ORDER BY kecamatan";
$kecamatan_result = mysqli_query($conn, $kecamatan_query);

// Get all categories for filter
$kategori_query = "SELECT * FROM kategori ORDER BY nama_kategori";
$kategori_result = mysqli_query($conn, $kategori_query);
?>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: transform 0.3s;
        cursor: pointer;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-icon.blue { background: #e3f2fd; color: #2196f3; }
    .stat-icon.green { background: #e8f5e9; color: #4caf50; }
    .stat-icon.orange { background: #fff3e0; color: #ff9800; }
    .stat-icon.purple { background: #f3e5f5; color: #9c27b0; }
    .stat-icon.red { background: #ffebee; color: #f44336; }

    .stat-info h3 {
        font-size: 32px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 5px;
    }

    .stat-info p {
        color: #7f8c8d;
        font-size: 14px;
        margin: 0;
    }

    .search-filter-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .search-box-wrapper {
        position: relative;
        flex: 1;
        min-width: 300px;
    }

    .search-box-wrapper input {
        width: 100%;
        padding: 10px 40px 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
    }

    .search-box-wrapper i {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }

    .filter-controls {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 15px;
        align-items: flex-end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-group label {
        font-size: 12px;
        color: #666;
        font-weight: 500;
    }

    .bulk-actions {
        display: none;
        gap: 10px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-top: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .bulk-actions.active {
        display: flex;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
    }

    .btn-icon {
        padding: 5px 10px;
        font-size: 14px;
    }

    .btn-status {
        padding: 4px 10px;
        font-size: 12px;
        border-radius: 15px;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-status:hover {
        transform: scale(1.05);
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .btn-status.active {
        background: #28a745;
        color: white;
    }

    .btn-status.active:hover {
        background: #218838;
    }

    .btn-status.inactive {
        background: #dc3545;
        color: white;
    }

    .btn-status.inactive:hover {
        background: #c82333;
    }

    .badge-category {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .modal-detail .detail-row {
        display: flex;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .modal-detail .detail-label {
        font-weight: 600;
        width: 150px;
        color: #2c3e50;
    }

    .modal-detail .detail-value {
        flex: 1;
        color: #7f8c8d;
    }

    .sortable {
        cursor: pointer;
        user-select: none;
    }

    .sortable:hover {
        background: #f5f5f5;
    }

    .sort-icon {
        margin-left: 5px;
        font-size: 12px;
    }

    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding: 10px 0;
        border-top: 1px solid #eee;
    }

    .pagination-info {
        color: #666;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .filter-controls {
            flex-direction: column;
        }
        
        .search-box-wrapper {
            min-width: 100%;
        }
        
        .action-buttons {
            flex-wrap: wrap;
        }
    }
</style>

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

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card" onclick="filterByStatus('')">
        <div class="stat-icon blue">
            <i class="fas fa-store"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stats['total_umkm']; ?></h3>
            <p>Total UMKM</p>
        </div>
    </div>
    <div class="stat-card" onclick="filterByStatus('aktif')">
        <div class="stat-icon green">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stats['umkm_aktif']; ?></h3>
            <p>UMKM Aktif</p>
        </div>
    </div>
    <?php if ($has_status_column): ?>
    <div class="stat-card" onclick="filterByStatus('nonaktif')">
        <div class="stat-icon red">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stats['total_umkm'] - $stats['umkm_aktif']; ?></h3>
            <p>UMKM Non-Aktif</p>
        </div>
    </div>
    <?php endif; ?>
    <div class="stat-card" onclick="filterByKategori('')">
        <div class="stat-icon orange">
            <i class="fas fa-map-marker-alt"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stats['total_kecamatan']; ?></h3>
            <p>Kecamatan</p>
        </div>
    </div>
    <div class="stat-card" onclick="filterByKategori('')">
        <div class="stat-icon purple">
            <i class="fas fa-tags"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stats['total_kategori']; ?></h3>
            <p>Kategori</p>
        </div>
    </div>
</div>

<!-- Search and Filter Section -->
<div class="search-filter-section">
    <form method="GET" action="" id="filterForm">
        <div class="filter-controls">
            <div class="filter-group">
                <label>Cari UMKM</label>
                <div class="search-box-wrapper">
                    <input type="text" 
                           name="search" 
                           id="searchInput"
                           class="form-control" 
                           placeholder="🔍 Cari nama UMKM, pemilik, alamat, atau telepon..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="filter-group">
                <label>Kategori</label>
                <select name="kategori" class="form-select" style="width: 180px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php 
                    mysqli_data_seek($kategori_result, 0);
                    while($kat = mysqli_fetch_assoc($kategori_result)): 
                    ?>
                        <option value="<?php echo $kat['id_kategori']; ?>" 
                                <?php echo $kategori_filter == $kat['id_kategori'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Kecamatan</label>
                <select name="kecamatan" class="form-select" style="width: 180px;" onchange="this.form.submit()">
                    <option value="">Semua Kecamatan</option>
                    <?php 
                    mysqli_data_seek($kecamatan_result, 0);
                    while($kec = mysqli_fetch_assoc($kecamatan_result)): ?>
                        <option value="<?php echo htmlspecialchars($kec['kecamatan']); ?>"
                                <?php echo $kecamatan_filter == $kec['kecamatan'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($kec['kecamatan']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <?php if ($has_status_column): ?>
            <div class="filter-group">
                <label>Status</label>
                <select name="status" class="form-select" style="width: 150px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="aktif" <?php echo $status_filter == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                    <option value="nonaktif" <?php echo $status_filter == 'nonaktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                </select>
            </div>
            <?php endif; ?>
            
            <button type="button" class="btn btn-success" onclick="exportToExcel()">
                <i class="fas fa-file-excel me-2"></i>Excel
            </button>
            
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-redo me-2"></i>Reset
            </a>
        </div>
        
        <!-- Hidden sort fields -->
        <input type="hidden" name="sort" id="sortField" value="<?php echo $sort; ?>">
        <input type="hidden" name="order" id="sortOrder" value="<?php echo $order; ?>">
    </form>
    
    <!-- Bulk Actions -->
    <form method="POST" action="" id="bulkForm">
        <div class="bulk-actions" id="bulkActions">
            <strong><span id="selectedCount">0</span> item dipilih</strong>
            <?php if ($has_status_column): ?>
            <select name="status" class="form-select form-select-sm" style="width: 150px;" onchange="updateBulkStatus(this.value)">
                <option value="">Ubah Status</option>
                <option value="aktif">Set Aktif</option>
                <option value="nonaktif">Set Non-Aktif</option>
            </select>
            <?php endif; ?>
            <button type="submit" name="bulk_delete" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data yang dipilih?')">
                <i class="fas fa-trash me-2"></i>Hapus Terpilih
            </button>
            <button type="button" class="btn btn-success btn-sm" onclick="exportSelected()">
                <i class="fas fa-file-excel me-2"></i>Export Terpilih
            </button>
        </div>
    </form>
</div>

<!-- Table Section -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-store me-2"></i>Daftar UMKM 
                    <span class="badge bg-primary ms-2"><?php echo $total_data; ?> data</span>
                </span>
                <a href="tambah.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah UMKM
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="umkmTable">
                        <thead>
                            <tr>
                                <th width="3%">
                                    <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleSelectAll()">
                                </th>
                                <th width="3%">No</th>
                                <th width="15%" class="sortable" onclick="sortTable('nama_umkm')">
                                    Nama UMKM
                                    <?php echo getSortIcon('nama_umkm'); ?>
                                </th>
                                <th width="12%" class="sortable" onclick="sortTable('nama_pemilik')">
                                    Pemilik
                                    <?php echo getSortIcon('nama_pemilik'); ?>
                                </th>
                                <th width="10%">Kategori</th>
                                <th width="20%">Alamat</th>
                                <th width="10%">Kecamatan</th>
                                <th width="8%">Koordinat</th>
                                <?php if ($has_status_column): ?>
                                <th width="8%">Status</th>
                                <?php endif; ?>
                                <?php if ($has_created_at_column): ?>
                                <th width="8%">Dibuat</th>
                                <?php endif; ?>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                $no = $offset + 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    // Periksa dan set nilai default untuk no_telepon jika tidak ada
                                    $row['no_telepon'] = isset($row['no_telepon']) ? $row['no_telepon'] : '';
                                    $row['status_umkm'] = isset($row['status_umkm']) ? $row['status_umkm'] : 'aktif';
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" 
                                                   class="form-check-input row-checkbox" 
                                                   name="selected_ids[]" 
                                                   value="<?php echo $row['id_umkm']; ?>"
                                                   form="bulkForm"
                                                   onchange="updateBulkActions()">
                                        </td>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['nama_umkm']); ?></strong>
                                            <?php if(!empty($row['no_telepon'])): ?>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-phone"></i> <?php echo htmlspecialchars($row['no_telepon']); ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['nama_pemilik']); ?></td>
                                        <td>
                                            <span class="badge badge-category bg-primary">
                                                <?php echo htmlspecialchars($row['nama_kategori']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small>
                                                <?php echo htmlspecialchars(substr($row['alamat_lengkap'], 0, 50)); ?>
                                                <?php echo strlen($row['alamat_lengkap']) > 50 ? '...' : ''; ?>
                                            </small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt"></i> 
                                                <?php echo htmlspecialchars($row['kecamatan']); ?>
                                            </small>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['kecamatan']); ?></td>
                                        <td>
                                            <?php if (!empty($row['latitude']) && !empty($row['longitude'])): ?>
                                                <span class="badge bg-success" title="Lat: <?php echo $row['latitude']; ?>, Long: <?php echo $row['longitude']; ?>">
                                                    <i class="fas fa-check"></i> Ada
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-times"></i> Belum
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <?php if ($has_status_column): ?>
                                        <td>
                                            <?php if ($row['status_umkm'] == 'aktif'): ?>
                                                <button class="btn-status active" 
                                                        onclick="toggleStatus(<?php echo $row['id_umkm']; ?>, 'aktif')"
                                                        title="Klik untuk mengubah menjadi Non-Aktif">
                                                    <i class="fas fa-check-circle"></i> Aktif
                                                </button>
                                            <?php else: ?>
                                                <button class="btn-status inactive" 
                                                        onclick="toggleStatus(<?php echo $row['id_umkm']; ?>, 'nonaktif')"
                                                        title="Klik untuk mengubah menjadi Aktif">
                                                    <i class="fas fa-times-circle"></i> Non-Aktif
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>
                                        <?php if ($has_created_at_column): ?>
                                        <td>
                                            <small><?php echo !empty($row['created_at']) ? date('d/m/Y', strtotime($row['created_at'])) : '-'; ?></small>
                                        </td>
                                        <?php endif; ?>
                                        <td>
                                            <div class="action-buttons">
                                                <button onclick='viewDetail(<?php echo json_encode($row); ?>)' 
                                                        class="btn btn-sm btn-info btn-icon" 
                                                        title="Lihat Detail"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#detailModal">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="edit.php?id=<?php echo $row['id_umkm']; ?>" 
                                                   class="btn btn-sm btn-warning btn-icon" 
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="confirmDelete('index.php?action=delete&id=<?php echo $row['id_umkm']; ?>')" 
                                                        class="btn btn-sm btn-danger btn-icon" 
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='10' class='text-center'>
                                        <i class='fas fa-inbox fa-3x text-muted mb-3 d-block'></i>
                                        <p class='text-muted'>Belum ada data UMKM</p>
                                      </td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination-container">
                    <div class="pagination-info">
                        Menampilkan <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $total_data); ?> dari <?php echo $total_data; ?> data
                    </div>
                    <nav>
                        <ul class="pagination justify-content-end mb-0">
                            <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo buildQueryString(['page' => $page - 1]); ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == 1 || $i == $total_pages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?<?php echo buildQueryString(['page' => $i]); ?>"><?php echo $i; ?></a>
                                </li>
                                <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo buildQueryString(['page' => $page + 1]); ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>Detail UMKM
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body modal-detail" id="modalDetailBody">
                <!-- Content will be inserted by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php
// Helper function untuk build query string dengan pagination
function buildQueryString($new_params = []) {
    $params = $_GET;
    foreach ($new_params as $key => $value) {
        $params[$key] = value;
    }
    return http_build_query($params);
}

// Helper function untuk sort icon
function getSortIcon($field) {
    global $sort, $order;
    if ($sort == $field) {
        return $order == 'ASC' ? '<i class="fas fa-sort-up sort-icon"></i>' : '<i class="fas fa-sort-down sort-icon"></i>';
    }
    return '<i class="fas fa-sort sort-icon"></i>';
}
?>

<script>
// Toggle Select All
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    
    checkboxes.forEach(cb => {
        cb.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

// Update Bulk Actions
function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    
    selectedCount.textContent = checkboxes.length;
    
    if (checkboxes.length > 0) {
        bulkActions.classList.add('active');
    } else {
        bulkActions.classList.remove('active');
    }
    
    // Update select all checkbox
    const allCheckboxes = document.querySelectorAll('.row-checkbox');
    const selectAll = document.getElementById('selectAll');
    selectAll.checked = checkboxes.length === allCheckboxes.length && allCheckboxes.length > 0;
}

// Update bulk status
function updateBulkStatus(status) {
    if (status && confirm(`Apakah Anda yakin ingin mengubah status ${document.querySelectorAll('.row-checkbox:checked').length} data menjadi ${status === 'aktif' ? 'Aktif' : 'Non-Aktif'}?`)) {
        document.getElementById('bulkForm').appendChild(createHiddenInput('bulk_status', '1'));
        document.getElementById('bulkForm').appendChild(createHiddenInput('status', status));
        document.getElementById('bulkForm').submit();
    }
}

// Toggle individual status
function toggleStatus(id, currentStatus) {
    if (confirm(`Apakah Anda yakin ingin mengubah status UMKM ini menjadi ${currentStatus === 'aktif' ? 'Non-Aktif' : 'Aktif'}?`)) {
        window.location.href = `index.php?action=toggle_status&id=${id}`;
    }
}

function createHiddenInput(name, value) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = value;
    return input;
}

// View Detail
function viewDetail(data) {
    const modalBody = document.getElementById('modalDetailBody');
    
    // Periksa dan set nilai default untuk field yang mungkin tidak ada
    data.status_umkm = data.status_umkm || '';
    data.no_telepon = data.no_telepon || '';
    data.email = data.email || '';
    data.deskripsi = data.deskripsi || '';
    data.latitude = data.latitude || '';
    data.longitude = data.longitude || '';
    
    let statusHtml = '';
    if (data.status_umkm) {
        statusHtml = `
        <div class="detail-row">
            <div class="detail-label">Status:</div>
            <div class="detail-value">
                ${data.status_umkm === 'aktif' ? 
                    '<span class="badge bg-success"><i class="fas fa-check-circle"></i> Aktif</span>' : 
                    '<span class="badge bg-danger"><i class="fas fa-times-circle"></i> Non-Aktif</span>'}
            </div>
        </div>`;
    }
    
    let createdHtml = '';
    if (data.created_at) {
        createdHtml = `
        <div class="detail-row">
            <div class="detail-label">Tanggal Dibuat:</div>
            <div class="detail-value">${new Date(data.created_at).toLocaleDateString('id-ID')}</div>
        </div>`;
    }
    
    let teleponHtml = '';
    if (data.no_telepon) {
        teleponHtml = `
        <div class="detail-row">
            <div class="detail-label">No. Telepon:</div>
            <div class="detail-value">${data.no_telepon}</div>
        </div>`;
    }
    
    let emailHtml = '';
    if (data.email) {
        emailHtml = `
        <div class="detail-row">
            <div class="detail-label">Email:</div>
            <div class="detail-value">${data.email}</div>
        </div>`;
    }
    
    let deskripsiHtml = '';
    if (data.deskripsi) {
        deskripsiHtml = `
        <div class="detail-row">
            <div class="detail-label">Deskripsi:</div>
            <div class="detail-value">${data.deskripsi}</div>
        </div>`;
    }
    
    let koordinatHtml = '';
    if (data.latitude && data.longitude) {
        koordinatHtml = `
        <div class="detail-row">
            <div class="detail-label">Koordinat:</div>
            <div class="detail-value">
                <span class="badge bg-success">
                    <i class="fas fa-check"></i> Lat: ${data.latitude}, Long: ${data.longitude}
                    <a href="https://maps.google.com/?q=${data.latitude},${data.longitude}" target="_blank" class="ms-2">
                        <i class="fas fa-external-link-alt"></i> Lihat Peta
                    </a>
                </span>
            </div>
        </div>`;
    } else {
        koordinatHtml = `
        <div class="detail-row">
            <div class="detail-label">Koordinat:</div>
            <div class="detail-value">
                <span class="badge bg-warning"><i class="fas fa-times"></i> Belum ada koordinat</span>
            </div>
        </div>`;
    }
    
    modalBody.innerHTML = `
        <div class="detail-row">
            <div class="detail-label">Nama UMKM:</div>
            <div class="detail-value"><strong>${data.nama_umkm}</strong></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Pemilik:</div>
            <div class="detail-value">${data.nama_pemilik}</div>
        </div>
        ${statusHtml}
        <div class="detail-row">
            <div class="detail-label">Kategori:</div>
            <div class="detail-value">
                <span class="badge bg-primary">${data.nama_kategori}</span>
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Alamat Lengkap:</div>
            <div class="detail-value">${data.alamat_lengkap}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Kecamatan:</div>
            <div class="detail-value">${data.kecamatan}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Kelurahan:</div>
            <div class="detail-value">${data.kelurahan}</div>
        </div>
        ${teleponHtml}
        ${emailHtml}
        ${koordinatHtml}
        ${deskripsiHtml}
        ${createdHtml}
    `;
}

// Confirm Delete
function confirmDelete(url) {
    if (confirm('Apakah Anda yakin ingin menghapus data UMKM ini?')) {
        window.location.href = url;
    }
}

// Sort Table
function sortTable(field) {
    const currentSort = document.getElementById('sortField').value;
    const currentOrder = document.getElementById('sortOrder').value;
    
    let newOrder = 'ASC';
    if (currentSort === field) {
        newOrder = currentOrder === 'ASC' ? 'DESC' : 'ASC';
    }
    
    document.getElementById('sortField').value = field;
    document.getElementById('sortOrder').value = newOrder;
    document.getElementById('filterForm').submit();
}

// Filter by status from stat card
function filterByStatus(status) {
    const form = document.getElementById('filterForm');
    if (status) {
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);
    }
    form.submit();
}

// Export to Excel
function exportToExcel() {
    window.location.href = 'export.php?type=excel&<?php echo http_build_query($_GET); ?>';
}

// Export Selected
function exportSelected() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    
    if (checkboxes.length === 0) {
        alert('Pilih data yang ingin di-export terlebih dahulu!');
        return;
    }
    
    const selectedIds = Array.from(checkboxes).map(cb => cb.value);
    const queryString = new URLSearchParams({
        type: 'excel',
        selected_ids: selectedIds.join(',')
    }).toString();
    
    window.location.href = 'export.php?' + queryString;
}
</script>

<?php include '../../includes/footer.php'; ?>