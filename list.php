<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include 'konekdb.php';

try {
    
    $stmt = $konekdb->prepare("SELECT * FROM produk ORDER BY id DESC");
    $stmt->execute();
    
    $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data_final = [];
    foreach ($produk as $row) {
        $data_final[] = [
            "id"    => $row['id'],
            "kode"  => $row['kode'] ?? $row['kode_elektro'] ?? '-',
            "nama"  => $row['nama'] ?? $row['nama_elektro'] ?? 'Tanpa Nama',
            "harga" => $row['harga'] ?? 0,
            "foto"  => $row['foto']
        ];
    }

    echo json_encode($data_final);

} catch (PDOException $e) {
    
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Gagal mengambil data: ' . $e->getMessage()
    ]);
}
?>