<?php
require_once 'php/connexion.php';
require_once 'php/crud_livres.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $livreCRUD = new LivreCRUD($pdo);
    
    // Validation des données
    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $description = trim($_POST['description']);
    $maison_edition = trim($_POST['maison_edition']);
    $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
    
    if (empty($titre) || empty($auteur)) {
        die("Erreur : Le titre et l'auteur sont obligatoires.");
    }
    
    try {
        $data = [
            'titre' => $titre,
            'auteur' => $auteur,
            'description' => $description,
            'maison_edition' => $maison_edition,
            'nombre_exemplaire' => $nombre_exemplaire
        ];
        
        if ($livreCRUD->create($data)) {
            header('Location: admin.php?message=Livre ajouté avec succès !');
            exit();
        } else {
            header('Location: admin.php?erreur=Erreur lors de l\'ajout du livre');
            exit();
        }
    } catch (PDOException $e) {
        header('Location: admin.php?erreur=Erreur : ' . urlencode($e->getMessage()));
        exit();
    }
} else {
    header('Location: admin.php');
    exit();
}
?>