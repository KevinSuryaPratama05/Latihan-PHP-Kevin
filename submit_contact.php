<?php
header("Content-Type: application/json; charset=utf-8");
error_reporting(E_ALL);
ini_set("display_errors", 1);

require "config.php";

$response = ["success" => false, "sales_updated" => false];

// Ambil input
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$car_model = trim($_POST["car_model"] ?? "");
$message = trim($_POST["message"] ?? "");

// Validasi
if ($name === "" || $email === "" || $phone === "" || $car_model === "" || $message === "") {
    $response["message"] = "Semua field wajib diisi.";
    echo json_encode($response);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response["message"] = "Format email tidak valid.";
    echo json_encode($response);
    exit;
}

// Tambahkan di awal submit_contact.php, sebelum transaction:

// Pastikan data brand_sales selalu ada untuk brand yang dipilih
try {
    // Ambil brand dari car_model
    $getBrandStmt = $pdo->prepare("SELECT brand FROM brand_mapping WHERE product_name = :car_model");
    $getBrandStmt->bindParam(":car_model", $car_model);
    $getBrandStmt->execute();
    $brandResult = $getBrandStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($brandResult) {
        $brand = $brandResult['brand'];
        
        // Cek apakah brand sudah ada di brand_sales
        $checkBrandStmt = $pdo->prepare("SELECT COUNT(*) as count FROM brand_sales WHERE brand = :brand");
        $checkBrandStmt->bindParam(":brand", $brand);
        $checkBrandStmt->execute();
        $brandExists = $checkBrandStmt->fetch(PDO::FETCH_ASSOC);
        
        // Jika brand tidak ada, insert dengan nilai 0
        if ($brandExists['count'] == 0) {
            $insertBrandStmt = $pdo->prepare("INSERT INTO brand_sales (brand, sales_count) VALUES (:brand, 0)");
            $insertBrandStmt->bindParam(":brand", $brand);
            $insertBrandStmt->execute();
        }
    }
} catch (Exception $e) {
    // Continue even if there's an error
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // 1. Simpan data kontak
    $query = "INSERT INTO contact (name, email, phone, car_model, message, created_at, status)
              VALUES (:name, :email, :phone, :car_model, :message, NOW(), 'new')";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":phone", $phone);
    $stmt->bindParam(":car_model", $car_model);
    $stmt->bindParam(":message", $message);

    if (!$stmt->execute()) {
        throw new Exception("Gagal menyimpan data kontak.");
    }
    
    // 2. UPDATE DATA PENJUALAN (Hanya jika form berhasil disimpan)
    
    // a. Update penjualan aktual di bulan Desember (data ke-12)
    $updateSalesData = $pdo->prepare("
        UPDATE sales_data 
        SET sales_actual = sales_actual + 1 
        WHERE id = 12
    ");
    $updateSalesData->execute();
    
    // b. Update penjualan per produk
    $updateProductSales = $pdo->prepare("
        UPDATE products 
        SET sales_count = sales_count + 1 
        WHERE name = :car_model
    ");
    $updateProductSales->bindParam(":car_model", $car_model);
    $updateProductSales->execute();
    
    // c. Update market share brand
    // Ambil brand dari mapping
    $getBrand = $pdo->prepare("
        SELECT brand FROM brand_mapping 
        WHERE product_name = :car_model
    ");
    $getBrand->bindParam(":car_model", $car_model);
    $getBrand->execute();
    $brandResult = $getBrand->fetch(PDO::FETCH_ASSOC);
    
    if ($brandResult) {
        $brand = $brandResult['brand'];
        
        // Update atau insert brand sales
        $updateBrandSales = $pdo->prepare("
            INSERT INTO brand_sales (brand, sales_count) 
            VALUES (:brand, 1)
            ON DUPLICATE KEY UPDATE 
            sales_count = sales_count + 1
        ");
        $updateBrandSales->bindParam(":brand", $brand);
        $updateBrandSales->execute();
    }
    
    // Commit transaction
    $pdo->commit();
    
    $response["success"] = true;
    $response["sales_updated"] = true;
    $response["message"] = "Pesan berhasil dikirim dan data penjualan diperbarui!";
    
    // Tambah data untuk debugging
    $response["debug"] = [
        "car_model" => $car_model,
        "brand" => $brandResult['brand'] ?? 'Tidak ditemukan'
    ];

} catch (Exception $e) {
    // Rollback jika ada error
    $pdo->rollBack();
    $response["message"] = "Error: " . $e->getMessage();
    $response["error"] = $e->getMessage();
}

echo json_encode($response);
?>