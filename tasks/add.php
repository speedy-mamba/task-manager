<?php
/**
 * Ajouter une tâche
 * 
 * L'utilisateur peut créer une nouvelle tâche
 * La tâche est automatiquement associée à l'utilisateur connecté
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est authentifié
check_auth();

$page_title = 'Ajouter une tâche';
$error = '';
$success = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    // Validation
    if (empty($title)) {
        $error = 'Le titre de la tâche est obligatoire.';
    } elseif (strlen($title) < 3) {
        $error = 'Le titre doit contenir au moins 3 caractères.';
    } elseif (strlen($title) > 255) {
        $error = 'Le titre ne peut pas dépasser 255 caractères.';
    } else {
        // Insérer la nouvelle tâche
        $sql = 'INSERT INTO tasks (user_id, title, description, status) VALUES (?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        
        try {
            $stmt->execute([get_current_user_id(), $title, $description, 'pending']);
            $success = 'Tâche créée avec succès !';
            
            // Redirection après 2 secondes
            header('Refresh: 2; url=list.php');
        } catch (PDOException $e) {
            $error = 'Erreur lors de la création de la tâche : ' . $e->getMessage();
        }
    }
}

?>
<?php require_once '../includes/header.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-title"><i class="fas fa-plus-circle"></i> Ajouter une tâche</div>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="title"><i class="fas fa-pencil-alt"></i> Titre de la tâche :</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    required
                    placeholder="Ex: Faire les courses"
                    value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="description"><i class="fas fa-align-left"></i> Description :</label>
                <textarea 
                    id="description" 
                    name="description" 
                    placeholder="Décrivez votre tâche en détail..."
                ><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Créer la tâche</button>
                <a href="list.php" class="btn btn-secondary"><i class="fas fa-times"></i> Annuler</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
