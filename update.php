<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'konekdb.php';

$id = $_POST['id'];
$kode = $_POST['kode_elektro'];
$nama = $_POST['nama_elektro'];
$harga = $_POST['harga'];

try {
    
    $stmt = $konekdb->prepare("UPDATE produk SET kode = :kode, nama = :nama, harga = :harga WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':kode', $kode);
    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':harga', $harga);
    $stmt->execute();

    echo json_encode(['success' => 'Data berhasil diupdate']);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>