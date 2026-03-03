<?php
class Mahasiswa {
    private $conn;
    private $table_name = "mahasiswa";

    public $id;
    public $nama;
    public $npm;
    public $jurusan;

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ semua data
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ by ID (eksplorasi tambahan)
    public function readById() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute([$this->id]);
        return $stmt;
    }

    // CREATE
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (npm, nama, jurusan) VALUES (?, ?, ?)";
        $stmt  = $this->conn->prepare($query);
        if ($stmt->execute([$this->npm, $this->nama, $this->jurusan])) {
            return true;
        }
        return false;
    }

    // UPDATE
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET npm = ?, nama = ?, jurusan = ? WHERE id = ?";
        $stmt  = $this->conn->prepare($query);
        if ($stmt->execute([$this->npm, $this->nama, $this->jurusan, $this->id])) {
            return true;
        }
        return false;
    }

    // DELETE
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt  = $this->conn->prepare($query);
        if ($stmt->execute([$this->id])) {
            return true;
        }
        return false;
    }

    // Cek apakah NPM sudah digunakan (untuk validasi duplikat)
    public function isNpmExist($excludeId = null) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE npm = ?";
        $params = [$this->npm];
        if ($excludeId !== null) {
            $query  .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }
}
?>