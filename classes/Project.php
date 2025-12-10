<?php
require_once __DIR__ . '/Database.php';

class Project {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($title, $description, $tech_used, $image_path) {
        try {
            $stmt = $this->db->prepare("INSERT INTO projects (title, description, tech_used, image_path) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$title, $description, $tech_used, $image_path]);
        } catch (PDOException $e) {
            error_log("Project create error: " . $e->getMessage());
            return false;
        }
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM projects ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Project getAll error: " . $e->getMessage());
            return [];
        }
    }

    public function read($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Project read error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $title, $description, $tech_used, $image_path) {
        try {
            $stmt = $this->db->prepare("UPDATE projects SET title = ?, description = ?, tech_used = ?, image_path = ? WHERE id = ?");
            return $stmt->execute([$title, $description, $tech_used, $image_path, $id]);
        } catch (PDOException $e) {
            error_log("Project update error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM projects WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Project delete error: " . $e->getMessage());
            return false;
        }
    }
}