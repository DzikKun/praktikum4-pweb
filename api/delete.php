<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan DELETE."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

$data = json_decode(file_get_contents("php://input"));

if ($data === null) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Request body harus berformat JSON yang valid."]);
    exit;
}

// Validasi ID
if (!isset($data->id) || !is_numeric($data->id) || (int)$data->id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Field 'id' wajib diisi dan harus berupa angka positif."]);
    exit;
}

$database  = new Database();
$db        = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

$mahasiswa->id = (int)$data->id;

// Cek apakah data ada sebelum dihapus
$checkStmt = $mahasiswa->readById();
if ($checkStmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Mahasiswa dengan id=" . $mahasiswa->id . " tidak ditemukan."]);
    exit;
}

// Simpan nama sebelum dihapus untuk feedback
$existingData = $checkStmt->fetch(PDO::FETCH_ASSOC);

if ($mahasiswa->delete()) {
    http_response_code(200);
    echo json_encode([
        "status"  => "success",
        "message" => "Mahasiswa '" . $existingData['nama'] . "' berhasil dihapus.",
        "deleted" => ["id" => $mahasiswa->id, "nama" => $existingData['nama']]
    ]);
} else {
    http_response_code(503);
    echo json_encode(["status" => "error", "message" => "Gagal menghapus mahasiswa. Silakan coba lagi."]);
}
?>