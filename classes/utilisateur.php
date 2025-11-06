<?php
class Utilisateur {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    public function create($nom, $email, $hash) {
        $stmt = $this->pdo->prepare("INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$nom, $email, $hash]);
    }
}
