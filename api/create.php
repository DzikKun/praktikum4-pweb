<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan POST."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';
include_once '../config/helpers.php';

// Ambil & decode JSON body
$data = json_decode(file_get_contents("php://input"));

if ($data === null) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Request body harus berformat JSON yang valid."]);
    exit;
}

// Validasi input
$errors = validateMahasiswaInput($data);
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Validasi gagal.", "errors" => $errors]);
    exit;
}

$database  = new Database();
$db        = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

// Sanitasi & assign nilai
$mahasiswa->npm     = sanitize($data->npm);
$mahasiswa->nama    = sanitize($data->nama);
$mahasiswa->jurusan = sanitize($data->jurusan);

// Cek duplikat NPM
if ($mahasiswa->isNpmExist()) {
    http_response_code(409); // Conflict
    echo json_encode(["status" => "error", "message" => "NPM '" . $mahasiswa->npm . "' sudah terdaftar."]);
    exit;
}

if ($mahasiswa->create()) {
    http_response_code(201);
    echo json_encode([
        "status"  => "success",
        "message" => "Mahasiswa berhasil ditambahkan.",
        "data"    => [
            "npm"     => $mahasiswa->npm,
            "nama"    => $mahasiswa->nama,
            "jurusan" => $mahasiswa->jurusan
        ]
    ]);
} else {
    http_response_code(503);
    echo json_encode(["status" => "error", "message" => "Gagal menambahkan mahasiswa. Silakan coba lagi."]);
}
?>