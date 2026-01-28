<?php
class Perpus {
    private $conn;
    private $table_name = "buku";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        return $this->conn->query($query);
    }

    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " (judul, penulis, kategori, stok) VALUES (?, ?, ?, ?)";
        return $this->conn->prepare($query)->execute([$data['judul'], $data['penulis'], $data['kategori'], $data['stok']]);
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET judul=?, penulis=?, kategori=?, stok=? WHERE id=?";
        return $this->conn->prepare($query)->execute([$data['judul'], $data['penulis'], $data['kategori'], $data['stok'], $id]);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        return $this->conn->prepare($query)->execute([$id]);
    }
}