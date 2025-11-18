<?php
require_once 'php/connexion.php';

// Récupérer quelques livres pour la page d'accueil (optionnel)
try {
    $sql = "SELECT * FROM Livres ORDER BY id DESC LIMIT 3";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $livres_recents = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $livres_recents = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque en Ligne - Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="logo"> MaBibliothèque</h1>
                <ul class="nav-menu">
                    <li><a href="index.php" class="active">Accueil</a></li>
                    <li><a href="wishlist.php">Ma Liste</a></li>
                    <li><a href="admin.php">Administration</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container">
        <section class="hero">
            <h2>Bienvenue dans votre bibliothèque en ligne</h2>
            <p>Découvrez, recherchez et gérez votre collection de livres</p>
        </section>

        <section class="search-section">
            <form action="results.php" method="GET" class="search-form">
                <div class="search-box">
                    <input type="text" name="query" placeholder="Rechercher un livre par titre ou auteur..." required>
                    <button type="submit">🔍 Rechercher</button>
                </div>
            </form>
        </section>

        <?php if (!empty($livres_recents)): ?>
        <section class="recent-books">
            <h3>Livres récemment ajoutés</h3>
            <div class="books-grid">
                <?php foreach ($livres_recents as $livre): ?>
                <div class="book-card">
                    <h4 class="book-title"><?php echo htmlspecialchars($livre['titre']); ?></h4>
                    <p class="book-author"><?php echo htmlspecialchars($livre['auteur']); ?></p>
                    <p class="book-publisher">Éditeur: <?php echo htmlspecialchars($livre['maison_edition']); ?></p>
                    <div class="book-actions">
                        <a href="details.php?id=<?php echo $livre['id']; ?>" class="btn btn-primary">Voir détails</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <section class="features">
            <div class="feature-card">
                <h3>Recherche Avancée</h3>
                <p>Trouvez rapidement le livre que vous cherchez</p>
            </div>
            <div class="feature-card">
                <h3> Liste de Lecture</h3>
                <p>Gardez une trace des livres qui vous intéressent</p>
            </div>
            <div class="feature-card">
                <h3> Administration</h3>
                <p>Gérez facilement votre collection de livres</p>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Bibliothèque en Ligne. Tous droits réservés.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>