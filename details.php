<?php
require_once 'php/connexion.php';

if (!isset($_GET['id'])) {
    header('Location: index.html');
    exit();
}

$livre_id = $_GET['id'];

try {
    $sql = "SELECT * FROM Livres WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $livre_id]);
    $livre = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$livre) {
        die("Livre non trouvé");
    }
} catch(PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

// Traitement de l'ajout à la liste de lecture
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_liste'])) {
    // Pour simplifier, on utilise un lecteur par défaut (ID 1)
    // Dans un vrai projet, on aurait un système de connexion
    $lecteur_id = 1;
    
    try {
        $sql = "INSERT INTO Liste_Lecture (id_livre, id_lecteur, date_emprunt) 
                VALUES (:id_livre, :id_lecteur, CURDATE())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_livre' => $livre_id,
            'id_lecteur' => $lecteur_id
        ]);
        
        $message = "Livre ajouté à votre liste de lecture !";
    } catch(PDOException $e) {
        $erreur = "Erreur lors de l'ajout : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($livre['titre']); ?> - Détails</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="logo"> MaBibliothèque</h1>
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="wishlist.php">Ma Liste</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container">
        <?php if (isset($message)): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php elseif (isset($erreur)): ?>
            <div class="alert error"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <div class="book-details">
            <h2><?php echo htmlspecialchars($livre['titre']); ?></h2>
            
            <div class="detail-item">
                <span class="detail-label">Auteur :</span>
                <?php echo htmlspecialchars($livre['auteur']); ?>
            </div>
            
            <div class="detail-item">
                <span class="detail-label">Maison d'édition :</span>
                <?php echo htmlspecialchars($livre['maison_edition']); ?>
            </div>
            
            <div class="detail-item">
                <span class="detail-label">Exemplaires disponibles :</span>
                <?php echo $livre['nombre_exemplaire']; ?>
            </div>
            
            <div class="detail-item">
                <span class="detail-label">Description :</span>
                <p><?php echo nl2br(htmlspecialchars($livre['description'])); ?></p>
            </div>
            
            <form method="POST" class="action-form">
                <button type="submit" name="ajouter_liste" class="btn btn-primary">
                     Ajouter à ma liste de lecture
                </button>
            </form>
        </div>
        
        <a href="results.php?query=<?php echo urlencode($_GET['query'] ?? ''); ?>" class="btn" style="margin-top: 2rem;">
            ← Retour aux résultats
        </a>
    </main>

    <footer>
        <p>&copy; 2025 Bibliothèque en Ligne. Tous droits réservés.</p>
    </footer>
</body>
</html>