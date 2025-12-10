<?php
require_once __DIR__ . '/Database.php';

class TechnicalSkill {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($category, $description) {
        try {
            $stmt = $this->db->prepare("INSERT INTO technical_skills (category, description) VALUES (?, ?)");
            return $stmt->execute([$category, $description]);
        } catch (PDOException $e) {
            error_log("TechnicalSkill create error: " . $e->getMessage());
            return false;
        }
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM technical_skills ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("TechnicalSkill getAll error: " . $e->getMessage());
            return [];
        }
    }

    public function read($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM technical_skills WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("TechnicalSkill read error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $category, $description) {
        try {
            $stmt = $this->db->prepare("UPDATE technical_skills SET category = ?, description = ? WHERE id = ?");
            return $stmt->execute([$category, $description, $id]);
        } catch (PDOException $e) {
            error_log("TechnicalSkill update error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM technical_skills WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("TechnicalSkill delete error: " . $e->getMessage());
            return false;
        }
    }
}