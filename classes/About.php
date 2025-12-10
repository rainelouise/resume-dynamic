<?php
require_once __DIR__ . '/Database.php';

class About {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($content, $image_path = 'assets/images/about-hero.png') {
        try {
            $stmt = $this->db->prepare("INSERT INTO about (content, image_path) VALUES (?, ?)");
            return $stmt->execute([$content, $image_path]);
        } catch (PDOException $e) {
            error_log("About create error: " . $e->getMessage());
            return false;
        }
    }

    public function read() {
        try {
            $stmt = $this->db->query("SELECT * FROM about ORDER BY id DESC LIMIT 1");
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("About read error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $content, $image_path = null) {
        try {
            if ($image_path !== null) {
                $stmt = $this->db->prepare("UPDATE about SET content = ?, image_path = ? WHERE id = ?");
                return $stmt->execute([$content, $image_path, $id]);
            } else {
                $stmt = $this->db->prepare("UPDATE about SET content = ? WHERE id = ?");
                return $stmt->execute([$content, $id]);
            }
        } catch (PDOException $e) {
            error_log("About update error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM about WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("About delete error: " . $e->getMessage());
            return false;
        }
    }
}