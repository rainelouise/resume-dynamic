<?php
require_once __DIR__ . '/Database.php';

class Education {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($degree, $institution) {
        try {
            $stmt = $this->db->prepare("INSERT INTO education (degree, institution) VALUES (?, ?)");
            return $stmt->execute([$degree, $institution]);
        } catch (PDOException $e) {
            error_log("Education create error: " . $e->getMessage());
            return false;
        }
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM education ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Education getAll error: " . $e->getMessage());
            return [];
        }
    }

    public function read($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM education WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Education read error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $degree, $institution) {
        try {
            $stmt = $this->db->prepare("UPDATE education SET degree = ?, institution = ? WHERE id = ?");
            return $stmt->execute([$degree, $institution, $id]);
        } catch (PDOException $e) {
            error_log("Education update error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM education WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Education delete error: " . $e->getMessage());
            return false;
        }
    }
}