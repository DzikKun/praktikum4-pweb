<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan PUT."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';
include_once '../config/helpers.php';

$data = json_decode(file_get_contents("php://input"));

if ($data === null) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Request body harus berformat JSON yang valid."]);
    exit;
}

// Validasi input (termasuk ID)
$errors = validateMahasiswaInput($data, true);
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Validasi gagal.", "errors" => $errors]);
    exit;
}

$database  = new Database();
$db        = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

$mahasiswa->id      = (int)$data->id;
$mahasiswa->npm     = sanitize($data->npm);
$mahasiswa->nama    = sanitize($data->nama);
$mahasiswa->jurusan = sanitize($data->jurusan);

// Cek apakah mahasiswa dengan ID tersebut ada
$mahasiswa->id = (int)$data->id;
$checkStmt = $mahasiswa->readById();
if ($checkStmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Mahasiswa dengan id=" . $mahasiswa->id . " tidak ditemukan."]);
    exit;
}

// Cek duplikat NPM (kecuali data milik sendiri)
if ($mahasiswa->isNpmExist($mahasiswa->id)) {
    http_response_code(409);
    echo json_encode(["status" => "error", "message" => "NPM '" . $mahasiswa->npm . "' sudah digunakan oleh mahasiswa lain."]);
    exit;
}

if ($mahasiswa->update()) {
    http_response_code(200);
    echo json_encode([
        "status"  => "success",
        "message" => "Data mahasiswa berhasil diperbarui.",
        "data"    => [
            "id"      => $mahasiswa->id,
            "npm"     => $mahasiswa->npm,
            "nama"    => $mahasiswa->nama,
            "jurusan" => $mahasiswa->jurusan
        ]
    ]);
} else {
    http_response_code(503);
    echo json_encode(["status" => "error", "message" => "Gagal memperbarui data. Silakan coba lagi."]);
}
?>