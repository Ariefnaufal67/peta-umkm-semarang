<?php
require_once 'config/database.php';
$query = "SELECT * FROM umkm WHERE latitude IS NOT NULL AND longitude IS NOT NULL";
$result = mysqli_query($conn, $query);

$umkm_locations = [];
while ($row = mysqli_fetch_assoc($result)) {
    $umkm_locations[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta UMKM Semarang</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
    #map {
        height: 600px;
        width: 100%;
        margin-top: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1 class="page-title">Peta UMKM Kota Semarang</h1>
        <p>Visualisasi geografis UMKM di seluruh wilayah Kota Semarang</p>

        <div id="map"></div>

        <div class="map-legend">
            <h3>Keterangan:</h3>
            <p><span class="legend-mikro">●</span> Mikro <span class="legend-kecil">●</span> Kecil <span
                    class="legend-menengah">●</span> Menengah</p>
        </div>
    </div>

    <script>
    // Inisialisasi peta (pusat ke Kota Semarang)
    var map = L.map('map').setView([-6.9667, 110.4167], 12);

    // Tambahkan tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Data UMKM dari PHP
    var umkmData = <?php echo json_encode($umkm_locations); ?>;

    // Warna berdasarkan kategori
    function getColor(kategori) {
        switch (kategori) {
            case 'Mikro':
                return 'green';
            case 'Kecil':
                return 'orange';
            case 'Menengah':
                return 'red';
            default:
                return 'blue';
        }
    }

    // Tambahkan marker untuk setiap UMKM
    umkmData.forEach(function(umkm) {
        if (umkm.latitude && umkm.longitude) {
            var marker = L.circleMarker([umkm.latitude, umkm.longitude], {
                color: getColor(umkm.kategori),
                radius: 8,
                fillOpacity: 0.8
            }).addTo(map);

            // Popup info
            var popupContent = `
                    <div class="map-popup">
                        <h3>${umkm.nama_umkm}</h3>
                        <p><strong>Pemilik:</strong> ${umkm.pemilik}</p>
                        <p><strong>Alamat:</strong> ${umkm.alamat}</p>
                        <p><strong>Jenis:</strong> ${umkm.jenis_usaha}</p>
                        <p><strong>Kategori:</strong> ${umkm.kategori}</p>
                        <p><strong>Telp:</strong> ${umkm.telepon}</p>
                    </div>
                `;
            marker.bindPopup(popupContent);
        }
    });

    // Fitur AI: Rekomendasi rute terdekat (simulasi)
    function rekomendasiRute() {
        alert("Fitur AI: Sistem merekomendasikan kunjungan ke UMKM terdekat berdasarkan lokasi Anda.");
        // Implementasi nyata bisa menggunakan algoritma Dijkstra atau API routing
    }

    // Tombol rekomendasi AI
    var aiButton = L.control({
        position: 'topright'
    });
    aiButton.onAdd = function(map) {
        var div = L.DomUtil.create('div', 'ai-recommend-btn');
        div.innerHTML =
            '<button onclick="rekomendasiRute()" title="Rekomendasi AI"><i class="fas fa-robot"></i> Rekomendasi Rute</button>';
        return div;
    };
    aiButton.addTo(map);
    </script>

    <?php include 'includes/footer.php'; ?>
</body>

</html>