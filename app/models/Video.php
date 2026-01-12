<?php

require_once __DIR__ . '/../config/database.php';

class Video {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO videos (user_id, title, file_path)
             VALUES (?, ?, ?)"
        );

        return $stmt->execute([
            $data['user_id'],
            $data['title'],
            $data['file_path']
        ]);
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM videos");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM videos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM videos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE videos SET title = ? WHERE id = ?"
        );

        return $stmt->execute([
            $data['title'],
            $id
        ]);
    }

    public function views($id){
        $stmt = $this->db->prepare("SELECT views FROM videos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}