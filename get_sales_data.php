<?php
header("Content-Type: application/json; charset=utf-8");
require "config.php";

$response = ["success" => false];

try {
    // 1. Ambil data sales trend
    $salesStmt = $pdo->query("SELECT month, sales_actual, sales_target FROM sales_data ORDER BY id");
    $salesData = $salesStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 2. Ambil data penjualan per produk
    $productStmt = $pdo->query("
        SELECT p.name, COALESCE(p.sales_count, 0) as sales_count 
        FROM products p 
        ORDER BY p.sales_count DESC
    ");
    $productSales = $productStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 3. Ambil data penjualan per brand
    $brandStmt = $pdo->query("
        SELECT brand, sales_count 
        FROM brand_sales 
        ORDER BY sales_count DESC
    ");
    $brandSales = $brandStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 4. Hitung total penjualan
    $totalStmt = $pdo->query("SELECT SUM(sales_count) as total FROM products");
    $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);
    
    $response["success"] = true;
    $response["sales_data"] = $salesData;
    $response["product_sales"] = $productSales;
    $response["brand_sales"] = $brandSales;
    $response["total_sales"] = $totalResult['total'] ?? 0;
    
    // Data untuk chart (format array)
    $response["sales_actual"] = array_column($salesData, 'sales_actual');
    $response["sales_target"] = array_column($salesData, 'sales_target');
    $response["months"] = array_column($salesData, 'month');

} catch (PDOException $e) {
    $response["error"] = $e->getMessage();
}

echo json_encode($response);

// Modifikasi query untuk product_sales:

$productStmt = $pdo->query("
    SELECT 
        p.name, 
        COALESCE(p.sales_count, 0) as sales_count 
    FROM products p 
    WHERE p.is_active = 1
    ORDER BY p.sales_count DESC
");

// Modifikasi query untuk brand_sales:

$brandStmt = $pdo->query("
    SELECT 
        b.brand, 
        COALESCE(bs.sales_count, 0) as sales_count 
    FROM brand_mapping b
    LEFT JOIN brand_sales bs ON b.brand = bs.brand
    GROUP BY b.brand
    ORDER BY COALESCE(bs.sales_count, 0) DESC
");

?>