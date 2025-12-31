<?php
$page_title = "Peta UMKM Semarang";
$base_url = "/peta-umkm-semarang";
require_once '../../config/database.php';
include '../../includes/header.php';

// Ambil semua data UMKM dengan koordinat
$query = "SELECT u.*, k.nama_kategori, k.id_kategori
          FROM umkm u 
          LEFT JOIN kategori k ON u.id_kategori = k.id_kategori 
          WHERE u.latitude IS NOT NULL AND u.longitude IS NOT NULL
          ORDER BY u.nama_umkm ASC";
$result = mysqli_query($conn, $query);

// Ambil data kategori untuk filter
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Konversi data ke JSON untuk JavaScript
$umkm_data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $umkm_data[] = $row;
}
$umkm_json = json_encode($umkm_data);

// Hitung statistik per kategori
$stats_query = "SELECT k.nama_kategori, k.id_kategori, COUNT(u.id_umkm) as jumlah
                FROM kategori k
                LEFT JOIN umkm u ON k.id_kategori = u.id_kategori
                GROUP BY k.id_kategori
                ORDER BY jumlah DESC";
$stats_result = mysqli_query($conn, $stats_query);

$colors = ['#e74c3c', '#9b59b6', '#3498db', '#1abc9c', '#f39c12', '#34495e'];
?>

<style>
#map {
    height: 600px;
    width: 100%;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
</style>

<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Petunjuk:</strong> Klik marker pada peta untuk melihat detail UMKM. Gunakan filter kategori di samping untuk menampilkan UMKM berdasarkan kategori tertentu.
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-map-marked-alt me-2"></i>Peta Sebaran UMKM Kota Semarang
            </div>
            <div class="card-body p-3">
                <div id="map"></div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-2"></i>Statistik UMKM per Kategori
            </div>
            <div class="card-body">
                <div class="row">
                    <?php while($stat = mysqli_fetch_assoc($stats_result)): ?>
                    <div class="col-md-4 mb-3">
                        <div style="background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center;">
                            <h4 style="color: #3498db; margin-bottom: 5px;"><?php echo $stat['jumlah']; ?></h4>
                            <p class="mb-0"><?php echo htmlspecialchars($stat['nama_kategori']); ?></p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3">
        <div class="card mb-3">
            <div class="card-header">
                <i class="fas fa-filter me-2"></i>Filter Kategori
            </div>
            <div class="card-body">
                <div class="legend-item" onclick="filterMarkers('all')" style="display: flex; align-items: center; margin-bottom: 10px; padding: 8px; border-radius: 5px; cursor: pointer;">
                    <div style="width: 30px; height: 30px; border-radius: 50%; margin-right: 10px; display: flex; align-items: center; justify-content: center; color: white; background: #3498db;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <strong>Semua Kategori</strong>
                        <br><small><?php echo count($umkm_data); ?> UMKM</small>
                    </div>
                </div>
                
                <?php
                mysqli_data_seek($kategori_query, 0);
                $i = 0;
                while($kat = mysqli_fetch_assoc($kategori_query)):
                    $count = 0;
                    foreach($umkm_data as $umkm) {
                        if($umkm['id_kategori'] == $kat['id_kategori']) $count++;
                    }
                ?>
                <div class="legend-item" onclick="filterMarkers(<?php echo $kat['id_kategori']; ?>)" style="display: flex; align-items: center; margin-bottom: 10px; padding: 8px; border-radius: 5px; cursor: pointer;">
                    <div style="width: 30px; height: 30px; border-radius: 50%; margin-right: 10px; display: flex; align-items: center; justify-content: center; color: white; background: <?php echo $colors[$i % count($colors)]; ?>;">
                        <i class="fas fa-store"></i>
                    </div>
                    <div>
                        <strong><?php echo htmlspecialchars($kat['nama_kategori']); ?></strong>
                        <br><small><?php echo $count; ?> UMKM</small>
                    </div>
                </div>
                <?php 
                    $i++;
                endwhile; 
                ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>Informasi
            </div>
            <div class="card-body">
                <p><strong>Total UMKM Terdaftar:</strong><br>
                   <span class="text-primary h3"><?php echo count($umkm_data); ?></span> UMKM</p>
                <hr>
                <p><small class="text-muted">
                    <i class="fas fa-map-pin me-2"></i>Koordinat otomatis di-generate dari alamat UMKM
                </small></p>
            </div>
        </div>
    </div>
</div>

<script>
const umkmData = <?php echo $umkm_json; ?>;

const categoryColors = {
    <?php
    mysqli_data_seek($kategori_query, 0);
    $i = 0;
    while($kat = mysqli_fetch_assoc($kategori_query)):
        echo $kat['id_kategori'] . ": '" . $colors[$i % count($colors)] . "',\n";
        $i++;
    endwhile;
    ?>
};

console.log('Total UMKM Data:', umkmData.length);

const map = L.map('map').setView([-6.9667, 110.4167], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 19
}).addTo(map);

let markers = [];

function createCustomIcon(color) {
    return L.divIcon({
        className: 'custom-marker',
        html: '<div style="background-color: ' + color + '; width: 30px; height: 30px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>',
        iconSize: [30, 30],
        iconAnchor: [15, 30],
        popupAnchor: [0, -30]
    });
}

// TAMBAHKAN OFFSET KECIL AGAR MARKER TIDAK TUMPUK
umkmData.forEach(function(umkm) {
    const color = categoryColors[umkm.id_kategori] || '#3498db';
    const icon = createCustomIcon(color);
    
    // Offset kecil untuk menghindari marker tumpuk 100%
    const latOffset = (Math.random() - 0.5) * 0.0005;
    const lngOffset = (Math.random() - 0.5) * 0.0005;
    
    const marker = L.marker([
        parseFloat(umkm.latitude) + latOffset, 
        parseFloat(umkm.longitude) + lngOffset
    ], { icon: icon })
        .bindPopup(
            '<div style="min-width: 250px;">' +
                '<h6 style="margin-bottom: 10px;"><strong>' + umkm.nama_umkm + '</strong></h6>' +
                '<p style="margin-bottom: 8px;"><span class="badge" style="background: ' + color + '; padding: 5px 10px; border-radius: 3px; color: white;">' + umkm.nama_kategori + '</span></p>' +
                '<p style="margin-bottom: 8px;"><i class="fas fa-user"></i> <strong>Pemilik:</strong> ' + umkm.nama_pemilik + '</p>' +
                '<p style="margin-bottom: 8px;"><i class="fas fa-map-marker-alt"></i> <strong>Alamat:</strong><br>' + umkm.alamat_lengkap + '<br>RT ' + umkm.rt + ' / RW ' + umkm.rw + ', ' + umkm.kelurahan + ', ' + umkm.kecamatan + '</p>' +
                (umkm.deskripsi ? '<p style="margin-bottom: 8px;"><i class="fas fa-info-circle"></i> ' + umkm.deskripsi + '</p>' : '') +
                '<hr style="margin: 10px 0;">' +
                '<small style="color: #999;"><i class="fas fa-map-pin"></i> ' + umkm.latitude + ', ' + umkm.longitude + '</small>' +
            '</div>'
        )
        .addTo(map);
    
    marker.kategoriId = umkm.id_kategori;
    markers.push(marker);
});

console.log('Total markers created:', markers.length);

function filterMarkers(kategoriId) {
    markers.forEach(function(marker) {
        if (kategoriId === 'all') {
            marker.addTo(map);
        } else {
            if (marker.kategoriId == kategoriId) {
                marker.addTo(map);
            } else {
                map.removeLayer(marker);
            }
        }
    });
    
    document.querySelectorAll('.legend-item').forEach(function(item) {
        item.style.background = '';
    });
    if(event && event.currentTarget) {
        event.currentTarget.style.background = '#e8f4f8';
    }
}

L.control.scale().addTo(map);

setTimeout(function() {
    map.invalidateSize();
}, 100);
</script>

<?php include '../../includes/footer.php'; ?>