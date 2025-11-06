<?php
class Favoris {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }
    public function add($userId, $livreId) {
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO favoris (utilisateur_id, livre_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $livreId]);
    }
    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT l.* FROM favoris f JOIN livres l ON f.livre_id = l.id WHERE f.utilisateur_id = ? ORDER BY f.created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
