<?php
require_once 'connexion.php';

class LivreCRUD {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Créer un livre
    public function create($data) {
        $sql = "INSERT INTO Livres (titre, auteur, description, maison_edition, nombre_exemplaire) 
                VALUES (:titre, :auteur, :description, :maison_edition, :nombre_exemplaire)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }
    
    // Lire tous les livres
    public function readAll() {
        $sql = "SELECT * FROM Livres ORDER BY titre";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Lire un livre par ID
    public function readById($id) {
        $sql = "SELECT * FROM Livres WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Mettre à jour un livre
    public function update($id, $data) {
        $data['id'] = $id;
        $sql = "UPDATE Livres SET 
                titre = :titre, auteur = :auteur, description = :description, 
                maison_edition = :maison_edition, nombre_exemplaire = :nombre_exemplaire 
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }
    
    // Supprimer un livre
    public function delete($id) {
        $sql = "DELETE FROM Livres WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    // Rechercher des livres
    public function search($query) {
        $sql = "SELECT * FROM Livres 
                WHERE titre LIKE :query OR auteur LIKE :query 
                ORDER BY titre";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['query' => "%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>