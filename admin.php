<?php
require_once 'php/connexion.php';
require_once 'php/crud_livres.php';

$livreCRUD = new LivreCRUD($pdo);

// Traitement des actions CRUD
$message = '';
$erreur = '';

// SUPPRIMER un livre
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    try {
        if ($livreCRUD->delete($_GET['id'])) {
            $message = "Livre supprimé avec succès !";
        }
    } catch (PDOException $e) {
        $erreur = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// Récupérer tous les livres
try {
    $livres = $livreCRUD->readAll();
} catch (PDOException $e) {
    $erreur = "Erreur lors du chargement des livres : " . $e->getMessage();
    $livres = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Bibliothèque</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .admin-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .admin-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .books-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .books-table th,
        .books-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .books-table th {
            background-color: #2c3e50;
            color: white;
            font-weight: 600;
        }
        
        .books-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.3rem 0.8rem;
            font-size: 0.9rem;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
        }
        
        .form-group {
            margin-bottom: 1rem;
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
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="logo"> Admin - MaBibliothèque</h1>
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="wishlist.php">Ma Liste</a></li>
                    <li><a href="admin.php" class="active">Administration</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="admin-container">
        <div class="admin-header">
            <h2>Gestion des Livres</h2>
            <button class="btn btn-primary" onclick="openModal('addBookModal')">
                ➕ Ajouter un Livre
            </button>
        </div>

        <?php if ($message): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($erreur): ?>
            <div class="alert error"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <?php if (empty($livres)): ?>
            <div class="alert">
                Aucun livre dans la bibliothèque. 
                <button class="btn btn-primary" onclick="openModal('addBookModal')">
                    Ajouter le premier livre
                </button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="books-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Éditeur</th>
                            <th>Exemplaires</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($livre['titre']); ?></td>
                            <td><?php echo htmlspecialchars($livre['auteur']); ?></td>
                            <td><?php echo htmlspecialchars($livre['maison_edition']); ?></td>
                            <td><?php echo $livre['nombre_exemplaire']; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit_livre.php?id=<?php echo $livre['id']; ?>" class="btn btn-primary btn-sm">
                                        ✏️ Modifier
                                    </a>
                                    <a href="admin.php?action=supprimer&id=<?php echo $livre['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')">
                                        🗑️ Supprimer
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <!-- Modal d'ajout de livre -->
    <div id="addBookModal" class="modal">
        <div class="modal-content">
            <h3>Ajouter un Nouveau Livre</h3>
            <form action="add_livre.php" method="POST">
                <div class="form-group">
                    <label for="titre">Titre *</label>
                    <input type="text" id="titre" name="titre" required>
                </div>
                
                <div class="form-group">
                    <label for="auteur">Auteur *</label>
                    <input type="text" id="auteur" name="auteur" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="maison_edition">Maison d'édition</label>
                    <input type="text" id="maison_edition" name="maison_edition">
                </div>
                
                <div class="form-group">
                    <label for="nombre_exemplaire">Nombre d'exemplaires</label>
                    <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" value="1" min="1">
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn" onclick="closeModal('addBookModal')">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter le Livre</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Bibliothèque en Ligne. Tous droits réservés.</p>
    </footer>

    <script>
        // Gestion des modals
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Fermer la modal en cliquant à l'extérieur
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>