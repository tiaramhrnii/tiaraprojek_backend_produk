<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$target_dir = "uploads/";

$file_name = time() . "_" . basename($_FILES["foto"]["name"]);
$target_file = $target_dir . $file_name;

if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
    echo json_encode(["status" => "success", "file" => $file_name]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal upload"]);
}
?>