<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'konekdb.php';

$id = $_POST['id'];

try {
    $stmt = $konekdb->prepare("DELETE FROM produk WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    echo json_encode(['success' => 'Data berhasil dihapus']);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>