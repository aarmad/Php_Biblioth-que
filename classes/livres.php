<?php
class Livre {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }
    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM livres ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    public function create($titre, $auteur, $userId = null) {
        $stmt = $this->pdo->prepare("INSERT INTO livres (titre, auteur, utilisateur_id) VALUES (?, ?, ?)");
        return $stmt->execute([$titre, $auteur, $userId]);
    }
}
