<?php
require "config.php";

$image_updates = [
    'Land Cruiser 300' => 'img/LC 300.jpg',
    'Mercedes-Benz S 500' => 'img/s500 png.jpg',
    'Range Rover Evogue' => 'img/evogue.jpg',
    'LEXUS RX350' => 'img/lexus RX 350 sport.jpg',
    'TOYOTA GR86' => 'img/gr 86.jpg',
    'Lamborgini Urus' => 'img/urus.jpg'
];

try {
    foreach ($image_updates as $product_name => $image_path) {
        $stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
        $stmt->execute([$image_path, $product_name]);
        echo "Updated: $product_name -> $image_path<br>";
    }
    echo "<br>✅ Semua gambar produk berhasil diupdate!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>