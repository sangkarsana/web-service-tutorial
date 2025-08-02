<?php
// API untuk update menu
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
    $namaLama = isset($_POST['nama_lama']) ? trim($_POST['nama_lama']) : '';
    $namaBaru = isset($_POST['nama_baru']) ? trim($_POST['nama_baru']) : '';
    $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
    
    if (empty($namaLama) || empty($namaBaru) || empty($kategori) || $harga <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak lengkap atau tidak valid'
        ]);
        exit;
    }
    
    // Baca XML
    $xml = simplexml_load_file('restoran.xml');
    $found = false;
    
    // Cari dan update menu
    foreach ($xml->menu as $menu) {
        if ((string)$menu->nama === $namaLama) {
            $menu->nama = htmlspecialchars($namaBaru);
            $menu->kategori = htmlspecialchars($kategori);
            $menu->harga = $harga;
            $menu->deskripsi = htmlspecialchars($deskripsi);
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
            'message' => 'Menu berhasil diupdate'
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
