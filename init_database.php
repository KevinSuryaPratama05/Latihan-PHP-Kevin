<?php
// File untuk menginisialisasi data default di database
require "config.php";

function initializeDefaultData($pdo) {
    // 1. Inisialisasi brand_sales dari brand_mapping
    $brands = $pdo->query("SELECT DISTINCT brand FROM brand_mapping")->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($brands as $brand) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM brand_sales WHERE brand = ?");
        $check->execute([$brand['brand']]);
        
        if ($check->fetchColumn() == 0) {
            $insert = $pdo->prepare("INSERT INTO brand_sales (brand, sales_count) VALUES (?, 0)");
            $insert->execute([$brand['brand']]);
        }
    }
    
    // 2. Pastikan semua produk memiliki sales_count default
    $pdo->query("UPDATE products SET sales_count = COALESCE(sales_count, 0) WHERE sales_count IS NULL");
    
     // Update gambar produk ke path lokal
    $image_updates = [
        'Land Cruiser 300' => 'img/LC 300.jpg',
        'Mercedes-Benz S 500' => 'img/s500 png.jpg',
        'Range Rover Evogue' => 'img/evogue.jpg',
        'LEXUS RX350' => 'img/lexus RX 350 sport.jpg',
        'TOYOTA GR86' => 'img/gr 86.jpg',
        'Lamborgini Urus' => 'img/urus.jpg'
    ];
    
    foreach ($image_updates as $name => $image_url) {
        $update = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");
        $update->execute([$image_url, $name]);
    }

    return true;

    
}

// Jalankan inisialisasi
if (initializeDefaultData($pdo)) {
    echo "Database initialized successfully!";
} else {
    echo "Failed to initialize database.";
}
?>