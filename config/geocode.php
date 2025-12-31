<?php
/**
 * Fungsi untuk mendapatkan koordinat dari alamat di Semarang
 * Menggunakan Nominatim OpenStreetMap API (Free)
 */

function getCoordinates($alamat, $rt, $rw, $kelurahan, $kecamatan) {
    // Format alamat lengkap untuk geocoding
    $full_address = $alamat . ", RT " . $rt . " RW " . $rw . ", " . $kelurahan . ", " . $kecamatan . ", Semarang, Jawa Tengah, Indonesia";
    
    // URL encode alamat
    $address_encoded = urlencode($full_address);
    
    // Nominatim API endpoint
    $url = "https://nominatim.openstreetmap.org/search?q={$address_encoded}&format=json&limit=1";
    
    // Set user agent (required by Nominatim)
    $options = [
        'http' => [
            'header' => "User-Agent: UMKM-Semarang-App/1.0\r\n"
        ]
    ];
    
    $context = stream_context_create($options);
    
    // Get data dari API
    $response = @file_get_contents($url, false, $context);
    
    if ($response === FALSE) {
        // Jika API gagal, gunakan koordinat default Semarang
        return getDefaultCoordinates($kecamatan);
    }
    
    $data = json_decode($response, true);
    
    if (!empty($data) && isset($data[0]['lat']) && isset($data[0]['lon'])) {
        return [
            'latitude' => floatval($data[0]['lat']),
            'longitude' => floatval($data[0]['lon']),
            'status' => 'success'
        ];
    } else {
        // Jika tidak ditemukan, gunakan koordinat default
        return getDefaultCoordinates($kecamatan);
    }
}

/**
 * Koordinat default per kecamatan di Semarang
 */
/**
 * Koordinat default per kecamatan di Semarang
 * Dengan random offset untuk menghindari marker overlap
 */
function getDefaultCoordinates($kecamatan) {
    $default_coords = [
        'Semarang Tengah' => ['latitude' => -6.9667, 'longitude' => 110.4167],
        'Semarang Utara' => ['latitude' => -6.9492, 'longitude' => 110.4203],
        'Semarang Timur' => ['latitude' => -6.9925, 'longitude' => 110.4308],
        'Semarang Selatan' => ['latitude' => -7.0250, 'longitude' => 110.4208],
        'Semarang Barat' => ['latitude' => -6.9853, 'longitude' => 110.3847],
        'Gayamsari' => ['latitude' => -6.9778, 'longitude' => 110.4483],
        'Genuk' => ['latitude' => -6.9342, 'longitude' => 110.4794],
        'Pedurungan' => ['latitude' => -7.0253, 'longitude' => 110.4667],
        'Candisari' => ['latitude' => -7.0144, 'longitude' => 110.4289],
        'Gajahmungkur' => ['latitude' => -7.0497, 'longitude' => 110.4067],
        'Tembalang' => ['latitude' => -7.0544, 'longitude' => 110.4397],
        'Banyumanik' => ['latitude' => -7.0653, 'longitude' => 110.4272],
        'Gunungpati' => ['latitude' => -7.0972, 'longitude' => 110.3847],
        'Mijen' => ['latitude' => -7.0547, 'longitude' => 110.3156],
        'Ngaliyan' => ['latitude' => -7.0267, 'longitude' => 110.3539],
        'Tugu' => ['latitude' => -6.9503, 'longitude' => 110.3539]
    ];
    
    if (isset($default_coords[$kecamatan])) {
        // Tambahkan random offset kecil (sekitar 50-200 meter)
        // 0.001 derajat ≈ 111 meter
        $lat_offset = (mt_rand(-20, 20) / 10000); // ±0.002 = ±222m
        $lng_offset = (mt_rand(-20, 20) / 10000);
        
        return [
            'latitude' => $default_coords[$kecamatan]['latitude'] + $lat_offset,
            'longitude' => $default_coords[$kecamatan]['longitude'] + $lng_offset,
            'status' => 'default'
        ];
    }
    
    // Jika kecamatan tidak ditemukan, return koordinat pusat Semarang
    return [
        'latitude' => -6.9667,
        'longitude' => 110.4167,
        'status' => 'default'
    ];
}
?>