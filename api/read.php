<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan GET."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

$database  = new Database();
$db        = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

$stmt = $mahasiswa->read();
$num  = $stmt->rowCount();

if ($num > 0) {
    $mhs_arr = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $mhs_arr[] = [
            "id"      => $row['id'],
            "npm"     => $row['npm'],
            "nama"    => $row['nama'],
            "jurusan" => $row['jurusan']
        ];
    }
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "total"  => $num,
        "data"   => $mhs_arr
    ]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Data tidak ditemukan."]);
}
?>