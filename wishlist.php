<?php
require_once 'php/connexion.php';

// Pour simplifier, on utilise un lecteur par défaut (ID 1)
$lecteur_id = 1;

// Récupérer la liste de lecture
try {
    $sql = "SELECT l.*, ll.id as liste_id, ll.date_emprunt 
            FROM Liste_Lecture ll 
            JOIN Livres l ON ll.id_livre = l.id 
            WHERE ll.id_lecteur = :lecteur_id 
            ORDER BY ll.date_emprunt DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['lecteur_id' => $lecteur_id]);
    $liste_lecture = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $liste_id = $_POST['liste_id'];
    
    try {
        $sql = "DELETE FROM Liste_Lecture WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $liste_id]);
        
        header('Location: wishlist.php');
        exit();
    } catch(PDOException $e) {
        $erreur = "Erreur lors de la suppression : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Liste de Lecture - Bibliothèque</title>
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="logo"> MaBibliothèque</h1>
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="wishlist.php" class="active">Ma Liste</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container">
        <h2> Ma Liste de Lecture</h2>
        
        <?php if (isset($erreur)): ?>
            <div class="alert error"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <?php if (empty($liste_lecture)): ?>
            <div class="alert">
                Votre liste de lecture est vide. 
                <a href="index.html">Découvrez des livres</a> à ajouter !
            </div>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($liste_lecture as $item): ?>
                <div class="book-card">
                    <h3 class="book-title"><?php echo htmlspecialchars($item['titre']); ?></h3>
                    <p class="book-author"><?php echo htmlspecialchars($item['auteur']); ?></p>
                    <p class="book-publisher">Éditeur: <?php echo htmlspecialchars($item['maison_edition']); ?></p>
                    <p class="book-date">Emprunté le: <?php echo date('d/m/Y', strtotime($item['date_emprunt'])); ?></p>
                    
                    <div class="book-actions">
                        <a href="details.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">Voir détails</a>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="liste_id" value="<?php echo $item['liste_id']; ?>">
                            <button type="submit" name="supprimer" class="btn btn-danger" 
                                    onclick="return confirm('Retirer ce livre de votre liste ?')">
                                ❌ Retirer
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2025 Bibliothèque en Ligne. Tous droits réservés.</p>
    </footer>
</body>
</html>