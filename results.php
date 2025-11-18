<?php
require_once 'php/connexion.php';

$query = isset($_GET['query']) ? trim($_GET['query']) : '';

try {
    if (!empty($query)) {
        $sql = "SELECT * FROM Livres 
                WHERE titre LIKE :query OR auteur LIKE :query 
                ORDER BY titre";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['query' => "%$query%"]);
        $livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $livres = [];
    }
} catch(PDOException $e) {
    die("Erreur de recherche : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche - Bibliothèque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="logo">MaBibliothèque</h1>
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="wishlist.php">Ma Liste</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container">
        <h2>Résultats de recherche pour "<?php echo htmlspecialchars($query); ?>"</h2>
        
        <?php if (empty($query)): ?>
            <div class="alert">Veuillez entrer un terme de recherche</div>
        <?php elseif (empty($livres)): ?>
            <div class="alert">Aucun livre trouvé pour votre recherche</div>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($livres as $livre): ?>
                <div class="book-card">
                    <h3 class="book-title"><?php echo htmlspecialchars($livre['titre']); ?></h3>
                    <p class="book-author"><?php echo htmlspecialchars($livre['auteur']); ?></p>
                    <p class="book-publisher">Éditeur: <?php echo htmlspecialchars($livre['maison_edition']); ?></p>
                    <p class="book-copies">Exemplaires: <?php echo $livre['nombre_exemplaire']; ?></p>
                    <div class="book-actions">
                        <a href="details.php?id=<?php echo $livre['id']; ?>" class="btn btn-primary">Voir détails</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <a href="index.php" class="btn" style="margin-top: 2rem;">← Retour à l'accueil</a>
    </main>

    <footer>
        <p>&copy; 2025 Bibliothèque en Ligne. Tous droits réservés.</p>
    </footer>
</body>
</html>