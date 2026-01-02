<?php
/**
 * Modifier une tâche
 * 
 * Un utilisateur simple peut modifier uniquement ses propres tâches
 * Un administrateur peut modifier toutes les tâches
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est authentifié
check_auth();

$page_title = 'Modifier une tâche';
$error = '';
$success = '';

// Vérifier que l'ID est fourni
$task_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($task_id <= 0) {
    header('Location: list.php');
    exit();
}

// Récupérer la tâche
$sql_task = 'SELECT id, user_id, title, description, status FROM tasks WHERE id = ?';
$stmt_task = $pdo->prepare($sql_task);
$stmt_task->execute([$task_id]);
$task = $stmt_task->fetch();

if (!$task) {
    header('Location: list.php');
    exit();
}

// Vérifier les droits d'accès
if (!is_admin() && $task['user_id'] !== get_current_user_id()) {
    header('Location: list.php');
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'pending';
    
    // Validation
    if (empty($title)) {
        $error = 'Le titre de la tâche est obligatoire.';
    } elseif (strlen($title) < 3) {
        $error = 'Le titre doit contenir au moins 3 caractères.';
    } elseif (strlen($title) > 255) {
        $error = 'Le titre ne peut pas dépasser 255 caractères.';
    } elseif (!in_array($status, ['pending', 'in_progress', 'completed'])) {
        $error = 'Statut invalide.';
    } else {
        // Mettre à jour la tâche
        $sql_update = 'UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?';
        $stmt_update = $pdo->prepare($sql_update);
        
        try {
            $stmt_update->execute([$title, $description, $status, $task_id]);
            $success = 'Tâche modifiée avec succès !';
            
            // Rafraîchir les données
            $stmt_task->execute([$task_id]);
            $task = $stmt_task->fetch();
        } catch (PDOException $e) {
            $error = 'Erreur lors de la modification de la tâche : ' . $e->getMessage();
        }
    }
}

?>
<?php require_once '../includes/header.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-title"><i class="fas fa-edit"></i> Modifier la tâche</div>
        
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
                    value="<?php echo htmlspecialchars($task['title']); ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="description"><i class="fas fa-align-left"></i> Description :</label>
                <textarea 
                    id="description" 
                    name="description"
                ><?php echo htmlspecialchars($task['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="status"><i class="fas fa-flag"></i> Statut :</label>
                <select id="status" name="status" required>
                    <option value="pending" <?php echo $task['status'] === 'pending' ? 'selected' : ''; ?>>En attente</option>
                    <option value="in_progress" <?php echo $task['status'] === 'in_progress' ? 'selected' : ''; ?>>En cours</option>
                    <option value="completed" <?php echo $task['status'] === 'completed' ? 'selected' : ''; ?>>Terminée</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="list.php" class="btn btn-secondary"><i class="fas fa-times"></i> Annuler</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
