<?php
/**
 * Lister les tâches
 * 
 * - Un utilisateur simple voit uniquement SES tâches
 * - Un administrateur voit TOUTES les tâches
 * Bonus : filtrage par statut et recherche
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est authentifié
check_auth();

$page_title = 'Mes tâches';

// Paramètres de filtrage
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Construire la requête SQL
if (is_admin()) {
    // L'administrateur voit toutes les tâches
    $sql = 'SELECT t.id, t.title, t.description, t.status, t.created_at, u.username 
            FROM tasks t
            JOIN users u ON t.user_id = u.id
            WHERE 1=1';
} else {
    // L'utilisateur simple voit uniquement ses tâches
    $sql = 'SELECT t.id, t.title, t.description, t.status, t.created_at, u.username 
            FROM tasks t
            JOIN users u ON t.user_id = u.id
            WHERE t.user_id = ?';
}

// Ajouter les filtres
$params = [];
if (!is_admin()) {
    $params[] = get_current_user_id();
}

if (!empty($status_filter) && in_array($status_filter, ['pending', 'in_progress', 'completed'])) {
    $sql .= ' AND t.status = ?';
    $params[] = $status_filter;
}

if (!empty($search_query)) {
    $sql .= ' AND (t.title LIKE ? OR t.description LIKE ?)';
    $params[] = '%' . $search_query . '%';
    $params[] = '%' . $search_query . '%';
}

$sql .= ' ORDER BY t.created_at DESC';

// Exécuter la requête
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

?>
<?php require_once '../includes/header.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-title"><i class="fas fa-check-square"></i> Gestion des tâches</div>
        
        <a href="add.php" class="btn btn-primary" style="margin-bottom: var(--spacing-lg);"><i class="fas fa-plus"></i> Ajouter une tâche</a>
        
        <!-- Filtres et recherche (BONUS) -->
        <div style="margin: 20px 0; padding: 15px; background-color: #f9f9f9; border-radius: 5px;">
            <form method="GET" action="" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 1; min-width: 200px;">
                    <label for="search" style="margin-bottom: 5px;"><i class="fas fa-search"></i> Rechercher :</label>
                    <input 
                        type="text" 
                        id="search" 
                        name="search"
                        placeholder="Titre ou description..."
                        value="<?php echo htmlspecialchars($search_query); ?>"
                        style="margin: 0;"
                    >
                </div>
                
                <div style="flex: 1; min-width: 200px;">
                    <label for="status" style="margin-bottom: 5px;"><i class="fas fa-filter"></i> Filtrer par statut :</label>
                    <select id="status" name="status" style="margin: 0;">
                        <option value="">Tous les statuts</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>En attente</option>
                        <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>En cours</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Terminée</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary"><i class="fas fa-sliders-h"></i> Filtrer</button>
                <a href="list.php" class="btn btn-secondary"><i class="fas fa-redo"></i> Réinitialiser</a>
            </form>
        </div>
        
        <!-- Liste des tâches -->
        <?php if (empty($tasks)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Aucune tâche trouvée.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <?php if (is_admin()): ?>
                            <th>Utilisateur</th>
                        <?php endif; ?>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($task['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($task['description'], 0, 50)); ?><?php echo strlen($task['description']) > 50 ? '...' : ''; ?></td>
                            <td>
                                <?php
                                $status_labels = [
                                    'pending' => 'En attente',
                                    'in_progress' => 'En cours',
                                    'completed' => 'Terminée'
                                ];
                                $status_icons = [
                                    'pending' => 'hourglass-half',
                                    'in_progress' => 'spinner',
                                    'completed' => 'check-circle'
                                ];
                                $status_classes = [
                                    'pending' => 'badge-pending',
                                    'in_progress' => 'badge-in-progress',
                                    'completed' => 'badge-completed'
                                ];
                                ?>
                                <span class="badge <?php echo $status_classes[$task['status']]; ?>">
                                    <i class="fas fa-<?php echo $status_icons[$task['status']]; ?>"></i>
                                    <?php echo $status_labels[$task['status']]; ?>
                                </span>
                            </td>
                            <?php if (is_admin()): ?>
                                <td><?php echo htmlspecialchars($task['username']); ?></td>
                            <?php endif; ?>
                            <td><?php echo date('d/m/Y H:i', strtotime($task['created_at'])); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $task['id']; ?>" class="btn btn-warning btn-small"><i class="fas fa-edit"></i> Modifier</a>
                                <a href="toggle.php?id=<?php echo $task['id']; ?>" class="btn btn-success btn-small"><i class="fas fa-sync-alt"></i> Changer</a>
                                <a href="delete.php?id=<?php echo $task['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?');"><i class="fas fa-trash"></i> Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
