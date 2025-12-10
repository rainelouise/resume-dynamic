<?php
require_once __DIR__ . '/Database.php';

class PersonalInfo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($name, $title, $description) {
        try {
            $stmt = $this->db->prepare("INSERT INTO personal_info (name, title, description) VALUES (?, ?, ?)");
            return $stmt->execute([$name, $title, $description]);
        } catch (PDOException $e) {
            error_log("PersonalInfo create error: " . $e->getMessage());
            return false;
        }
    }

    public function read() {
        try {
            $stmt = $this->db->query("SELECT * FROM personal_info ORDER BY id DESC LIMIT 1");
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("PersonalInfo read error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $name, $title, $description) {
        try {
            $stmt = $this->db->prepare("UPDATE personal_info SET name = ?, title = ?, description = ? WHERE id = ?");
            return $stmt->execute([$name, $title, $description, $id]);
        } catch (PDOException $e) {
            error_log("PersonalInfo update error: " . $e->getMessage());
            return false;
        }
    }
}