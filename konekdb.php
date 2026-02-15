<?php

$host = 'localhost';
$db   = 'db_produk'; 
$user = 'root';      
$pass = '';          
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
     
     $konekdb = new PDO($dsn, $user, $pass);
     
     $konekdb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     
} catch (PDOException $e) {
     
     header('Content-Type: application/json');
     echo json_encode([
         "success" => false,
         "message" => "Koneksi database gagal: " . $e->getMessage()
     ]);
     exit;
}
?>