<?php
require_once __DIR__ . '/Database.php';

class Doctor {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        return $this->db->query("SELECT * FROM doctors ORDER BY full_name")->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM doctors WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function search(string $keyword): array {
        $keyword = '%' . $keyword . '%';
        $stmt = $this->db->prepare(
            "SELECT * FROM doctors WHERE full_name LIKE ? OR specialization LIKE ? ORDER BY full_name"
        );
        $stmt->execute([$keyword, $keyword]);
        return $stmt->fetchAll();
    }
}