
<?php
$xml = simplexml_load_file('restoran.xml');

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesanan = isset($_POST['menu']) ? $_POST['menu'] : [];
    $total = 0;
    $detail = [];
    foreach ($pesanan as $item) {
        foreach ($xml->menu as $menu) {
            if ((string)$menu->nama === $item) {
                $detail[] = [
                    'nama' => (string)$menu->nama,
                    'harga' => (int)$menu->harga
                ];
                $total += (int)$menu->harga;
            }
        }
    }
    echo "<h2>Detail Transaksi</h2>";
    echo "<ul>";
    foreach ($detail as $d) {
        echo "<li>{$d['nama']} - Rp {$d['harga']}</li>";
    }
    echo "</ul>";
    echo "<strong>Total: Rp $total</strong>";
    echo '<br><a href="menu.php">Kembali</a>';
    exit;
}
?>
<h2>Pesan Menu Restoran</h2>
<form method="post" action="">
    <?php foreach ($xml->menu as $menu): ?>
        <label>
            <input type="checkbox" name="menu[]" value="<?php echo $menu->nama; ?>">
            <?php echo $menu->nama; ?> (Rp <?php echo $menu->harga; ?>)
        </label><br>
    <?php endforeach; ?>
    <br>
    <button type="submit">Pesan</button>
</form>