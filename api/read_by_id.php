<?php
/**
 * EKSPLORASI TAMBAHAN: Read Single Mahasiswa by ID
 * Endpoint: GET /api/read_by_id.php?id=1
 */
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan GET."]);
    exit;
}

// Validasi query parameter ?id=
if (!isset($_GET['id']) || trim($_GET['id']) === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Parameter 'id' wajib disertakan. Contoh: ?id=1"]);
    exit;
}

if (!is_numeric($_GET['id']) || (int)$_GET['id'] <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Parameter 'id' harus berupa angka positif."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

$database  = new Database();
$db        = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

$mahasiswa->id = (int)$_GET['id'];
$stmt = $mahasiswa->readById();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "data"   => [
            "id"      => $row['id'],
            "npm"     => $row['npm'],
            "nama"    => $row['nama'],
            "jurusan" => $row['jurusan']
        ]
    ]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Mahasiswa dengan id=" . (int)$_GET['id'] . " tidak ditemukan."]);
}
?>