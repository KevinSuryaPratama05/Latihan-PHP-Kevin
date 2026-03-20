<?php
$host = "localhost";
$port = "3306";         // ← PORT KAMU
$dbname = "urbantorque";  
$db_user = "root";
$db_pass = "";          // isi jika kamu punya password MySQL

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
