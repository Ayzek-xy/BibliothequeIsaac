<?php
require_once 'php/connexion.php';
require_once 'php/crud_livres.php';

$livreCRUD = new LivreCRUD($pdo);
$message = '';
$erreur = '';

// Récupérer le livre à modifier
if (!isset($_GET['id'])) {
    header('Location: admin.php');
    exit();
}

$livre_id = $_GET['id'];

try {
    $livre = $livreCRUD->readById($livre_id);
    if (!$livre) {
        die("Livre non trouvé");
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

// Traitement de la modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titre' => trim($_POST['titre']),
        'auteur' => trim($_POST['auteur']),
        'description' => trim($_POST['description']),
        'maison_edition' => trim($_POST['maison_edition']),
        'nombre_exemplaire' => intval($_POST['nombre_exemplaire'])
    ];
    
    if (empty($data['titre']) || empty($data['auteur'])) {
        $erreur = "Le titre et l'auteur sont obligatoires.";
    } else {
        try {
            if ($livreCRUD->update($livre_id, $data)) {
                $message = "Livre modifié avec succès !";
                // Recharger les données
                $livre = $livreCRUD->readById($livre_id);
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la modification : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Livre - Bibliothèque</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .edit-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="logo"> Modifier le Livre</h1>
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="admin.php">Administration</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="edit-container">
        <div class="form-container">
            <h2>Modifier le Livre</h2>
            
            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($erreur): ?>
                <div class="alert error"><?php echo $erreur; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="titre">Titre *</label>
                    <input type="text" id="titre" name="titre" 
                           value="<?php echo htmlspecialchars($livre['titre']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="auteur">Auteur *</label>
                    <input type="text" id="auteur" name="auteur" 
                           value="<?php echo htmlspecialchars($livre['auteur']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($livre['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="maison_edition">Maison d'édition</label>
                    <input type="text" id="maison_edition" name="maison_edition" 
                           value="<?php echo htmlspecialchars($livre['maison_edition']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="nombre_exemplaire">Nombre d'exemplaires</label>
                    <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" 
                           value="<?php echo $livre['nombre_exemplaire']; ?>" min="1">
                </div>
                
                <div class="form-actions">
                    <a href="admin.php" class="btn">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Bibliothèque en Ligne. Tous droits réservés.</p>
    </footer>
</body>
</html>