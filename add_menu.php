<?php
// API untuk menambah menu baru
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    // Validasi input
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
    
    if (empty($nama) || empty($kategori) || $harga <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak lengkap atau tidak valid'
        ]);
        exit;
    }
    
    // Baca XML yang sudah ada
    $xml = simplexml_load_file('restoran.xml');
    
    // Tambah menu baru
    $newMenu = $xml->addChild('menu');
    $newMenu->addChild('nama', htmlspecialchars($nama));
    $newMenu->addChild('kategori', htmlspecialchars($kategori));
    $newMenu->addChild('harga', $harga);
    $newMenu->addChild('deskripsi', htmlspecialchars($deskripsi));
    
    // Simpan ke file
    if ($xml->asXML('restoran.xml')) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Menu berhasil ditambahkan'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyimpan data'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
}
?>
