<?php
require_once __DIR__ . '/Database.php';

class Certification {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($title) {
        try {
            $stmt = $this->db->prepare("INSERT INTO certifications (title) VALUES (?)");
            return $stmt->execute([$title]);
        } catch (PDOException $e) {
            error_log("Certification create error: " . $e->getMessage());
            return false;
        }
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM certifications ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Certification getAll error: " . $e->getMessage());
            return [];
        }
    }

    public function read($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM certifications WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Certification read error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $title) {
        try {
            $stmt = $this->db->prepare("UPDATE certifications SET title = ? WHERE id = ?");
            return $stmt->execute([$title, $id]);
        } catch (PDOException $e) {
            error_log("Certification update error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM certifications WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Certification delete error: " . $e->getMessage());
            return false;
        }
    }
}