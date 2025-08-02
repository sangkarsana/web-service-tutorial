<?php
// API untuk mengambil semua menu
header('Content-Type: application/json');

try {
    $xml = simplexml_load_file('restoran.xml');
    $menus = [];
    
    foreach ($xml->menu as $menu) {
        $menus[] = [
            'nama' => (string)$menu->nama,
            'kategori' => (string)$menu->kategori,
            'harga' => (int)$menu->harga,
            'deskripsi' => (string)$menu->deskripsi
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'data' => $menus
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal membaca data menu'
    ]);
}
?>
