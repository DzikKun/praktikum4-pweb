<?php
/**
 * Helper: Validasi dan sanitasi input.
 * Mengembalikan array ['errors' => [...]] jika ada masalah,
 * atau array kosong jika semua valid.
 */
function validateMahasiswaInput($data, $requireId = false) {
    $errors = [];

    // Validasi ID (diperlukan untuk update & delete)
    if ($requireId) {
        if (!isset($data->id) || !is_numeric($data->id) || (int)$data->id <= 0) {
            $errors[] = "Field 'id' wajib diisi dan harus berupa angka positif.";
        }
    }

    // Validasi NPM
    if (!isset($data->npm) || trim($data->npm) === '') {
        $errors[] = "Field 'npm' wajib diisi.";
    } elseif (!preg_match('/^\d{8,12}$/', trim($data->npm))) {
        $errors[] = "Field 'npm' harus berupa angka dengan panjang 8-12 digit.";
    }

    // Validasi Nama
    if (!isset($data->nama) || trim($data->nama) === '') {
        $errors[] = "Field 'nama' wajib diisi.";
    } elseif (strlen(trim($data->nama)) < 3) {
        $errors[] = "Field 'nama' minimal 3 karakter.";
    } elseif (strlen(trim($data->nama)) > 100) {
        $errors[] = "Field 'nama' maksimal 100 karakter.";
    } elseif (!preg_match('/^[a-zA-Z\s\.]+$/', trim($data->nama))) {
        $errors[] = "Field 'nama' hanya boleh mengandung huruf, spasi, dan titik.";
    }

    // Validasi Jurusan
    $validJurusan = ['Teknik Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Teknik Sipil', 'Manajemen'];
    if (!isset($data->jurusan) || trim($data->jurusan) === '') {
        $errors[] = "Field 'jurusan' wajib diisi.";
    } elseif (!in_array(trim($data->jurusan), $validJurusan)) {
        $errors[] = "Field 'jurusan' tidak valid. Pilihan: " . implode(', ', $validJurusan) . ".";
    }

    return $errors;
}

function sanitize($value) {
    return htmlspecialchars(strip_tags(trim($value)));
}
?>