<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include 'konekdb.php';


$kode  = $_POST['kode'] ?? $_POST['kode_elektro'] ?? null;
$nama  = $_POST['nama'] ?? $_POST['nama_elektro'] ?? null;
$harga = $_POST['harga'] ?? null;

if (!$kode || !$nama || !$harga) {
    echo json_encode([
        'success' => false, 
        'message' => 'Data tidak lengkap!',
        'debug'   => ['kode' => $kode, 'nama' => $nama, 'harga' => $harga]
    ]);
    exit;
}

$foto_name = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $target_dir = "uploads/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $foto_name = time() . '_' . basename($_FILES["foto"]["name"]);
    $target_file = $target_dir . $foto_name;

    if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
        $foto_name = null; 
    }
}

try {
    
    $sql = "INSERT INTO produk (kode, nama, harga, foto) VALUES (:kode, :nama, :harga, :foto)";
    $stmt = $konekdb->prepare($sql);
    
    $stmt->execute([
        ':kode'  => $kode,
        ':nama'  => $nama,
        ':harga' => $harga,
        ':foto'  => $foto_name
    ]);

    echo json_encode([
        'success' => true, 
        'message' => 'Berhasil! Data dan Foto tersimpan.',
        'file'    => $foto_name 
    ]);

} catch (PDOException $e) {
    
    try {
        $sql_alt = "INSERT INTO produk (kode_elektro, nama_elektro, harga, foto) VALUES (?, ?, ?, ?)";
        $stmt_alt = $konekdb->prepare($sql_alt);
        $stmt_alt->execute([$kode, $nama, $harga, $foto_name]);

        echo json_encode([
            'success' => true, 
            'message' => 'Berhasil simpan via jalur cadangan.'
        ]);
    } catch (PDOException $e2) {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal total: ' . $e2->getMessage()
        ]);
    }
}
?>