<?php
// API untuk menghapus menu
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
    
    if (empty($nama)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Nama menu harus diisi'
        ]);
        exit;
    }
    
    // Baca XML
    $xml = simplexml_load_file('restoran.xml');
    $found = false;
    
    // Cari dan hapus menu
    for ($i = 0; $i < count($xml->menu); $i++) {
        if ((string)$xml->menu[$i]->nama === $nama) {
            unset($xml->menu[$i]);
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Menu tidak ditemukan'
        ]);
        exit;
    }
    
    // Simpan ke file
    if ($xml->asXML('restoran.xml')) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Menu berhasil dihapus'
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
