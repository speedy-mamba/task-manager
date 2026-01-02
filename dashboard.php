<?php
/**
 * Tableau de bord principal
 * 
 * Page d'accueil après connexion
 * Affiche les statistiques et un aperçu des tâches
 * Contenu différent pour admin et utilisateur simple
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/role_check.php';

// Vérifier que l'utilisateur est authentifié
check_auth();

$page_title = 'Tableau de bord';

// Paramètres de filtrage et recherche
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Récupérer les statistiques en fonction du rôle
if (is_admin()) {
    // Statistiques ADMIN
    
    // Nombre total d'utilisateurs
    $sql_users = 'SELECT COUNT(*) as count FROM users WHERE is_active = 1';
    $stmt_users = $pdo->prepare($sql_users);
    $stmt_users->execute();
    $stats_users = $stmt_users->fetch();
    
    // Nombre total de tâches
    $sql_tasks = 'SELECT COUNT(*) as count FROM tasks';
    $stmt_tasks = $pdo->prepare($sql_tasks);
    $stmt_tasks->execute();
    $stats_tasks = $stmt_tasks->fetch();
    
    // Nombre de tâches par statut
    $sql_status = 'SELECT status, COUNT(*) as count FROM tasks GROUP BY status';
    $stmt_status = $pdo->prepare($sql_status);
    $stmt_status->execute();
    $status_counts = $stmt_status->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // 5 dernières tâches
    $sql_recent = 'SELECT t.id, t.title, u.username, t.status, t.created_at 
                   FROM tasks t 
                   JOIN users u ON t.user_id = u.id 
                   ORDER BY t.created_at DESC 
                   LIMIT 5';
    $stmt_recent = $pdo->prepare($sql_recent);
    $stmt_recent->execute();
    $recent_tasks = $stmt_recent->fetchAll();
} else {
    // Statistiques UTILISATEUR SIMPLE
    
    // Nombre de tâches de l'utilisateur
    $sql_user_tasks = 'SELECT COUNT(*) as count FROM tasks WHERE user_id = ?';
    $stmt_user_tasks = $pdo->prepare($sql_user_tasks);
    $stmt_user_tasks->execute([get_current_user_id()]);
    $stats_user_tasks = $stmt_user_tasks->fetch();
    
    // Nombre de tâches complétées
    $sql_completed = 'SELECT COUNT(*) as count FROM tasks WHERE user_id = ? AND status = ?';
    $stmt_completed = $pdo->prepare($sql_completed);
    $stmt_completed->execute([get_current_user_id(), 'completed']);
    $stats_completed = $stmt_completed->fetch();
    
    // Nombre de tâches en cours
    $sql_progress = 'SELECT COUNT(*) as count FROM tasks WHERE user_id = ? AND status = ?';
    $stmt_progress = $pdo->prepare($sql_progress);
    $stmt_progress->execute([get_current_user_id(), 'in_progress']);
    $stats_progress = $stmt_progress->fetch();
    
    // Nombre de tâches en attente
    $sql_pending = 'SELECT COUNT(*) as count FROM tasks WHERE user_id = ? AND status = ?';
    $stmt_pending = $pdo->prepare($sql_pending);
    $stmt_pending->execute([get_current_user_id(), 'pending']);
    $stats_pending = $stmt_pending->fetch();
    
    // 5 dernières tâches de l'utilisateur
    $sql_recent = 'SELECT id, title, status, created_at 
                   FROM tasks 
                   WHERE user_id = ? 
                   ORDER BY created_at DESC 
                   LIMIT 5';
    $stmt_recent = $pdo->prepare($sql_recent);
    $stmt_recent->execute([get_current_user_id()]);
    $recent_tasks = $stmt_recent->fetchAll();
}

?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="container">
    <!-- En-tête avec bienvenue et bouton ajouter tâche -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-2xl); flex-wrap: wrap; gap: var(--spacing-lg);">
        <div>
            <h1 style="margin-bottom: var(--spacing-sm);"><i class="fas fa-wave-hand"></i> Bienvenue, <?php echo htmlspecialchars(get_current_username()); ?> !</h1>
            <p style="color: var(--color-gray-600); font-size: var(--font-size-sm);">
                <?php if (is_admin()): ?>
                    Vous êtes connecté en tant qu'<strong>Administrateur</strong>
                <?php else: ?>
                    Vous êtes connecté en tant qu'<strong>Utilisateur</strong>
                <?php endif; ?>
            </p>
        </div>
        <a href="/cadeau/tasks/add.php" class="btn btn-primary" style="height: fit-content;">
            <i class="fas fa-plus"></i> Ajouter une tâche
        </a>
    </div>
    
    <!-- Statistiques -->
    <h2 style="margin-top: var(--spacing-xl); margin-bottom: var(--spacing-lg);"><i class="fas fa-chart-bar"></i> Statistiques</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--spacing-lg); margin-bottom: var(--spacing-2xl);">
        <?php if (is_admin()): ?>
            <!-- Statistiques ADMIN -->
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-users" style="color: var(--color-accent);"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">Utilisateurs actifs</div>
                <div style="font-size: 32px; font-weight: 700; color: var(--color-accent);">
                    <?php echo $stats_users['count']; ?>
                </div>
            </div>
            
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-tasks" style="color: var(--color-accent);"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">Total des tâches</div>
                <div style="font-size: 32px; font-weight: 700; color: var(--color-accent);">
                    <?php echo $stats_tasks['count']; ?>
                </div>
            </div>
            
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-check-circle" style="color: var(--color-success);"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">Complétées</div>
                <div style="font-size: 32px; font-weight: 700; color: var(--color-success);">
                    <?php echo $status_counts['completed'] ?? 0; ?>
                </div>
            </div>
            
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-spinner" style="color: var(--color-warning);"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">En cours</div>
                <div style="font-size: 32px; font-weight: 700; color: var(--color-warning);">
                    <?php echo $status_counts['in_progress'] ?? 0; ?>
                </div>
            </div>
        <?php else: ?>
            <!-- Statistiques UTILISATEUR -->
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-tasks" style="color: var(--color-accent);"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">Total</div>
                <div style="font-size: 32px; font-weight: 700; color: var(--color-accent);">
                    <?php echo $stats_user_tasks['count']; ?>
                </div>
            </div>
            
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-check-circle" style="color: var(--color-success);"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">Complétées</div>
                <div style="font-size: 32px; font-weight: 700; color: var(--color-success);">
                    <?php echo $stats_completed['count']; ?>
                </div>
            </div>
            
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-spinner" style="color: var(--color-warning);"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">En cours</div>
                <div style="font-size: 32px; font-weight: 700; color: var(--color-warning);">
                    <?php echo $stats_progress['count']; ?>
                </div>
            </div>
            
            <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                <div style="font-size: 42px; margin-bottom: var(--spacing-md);"><i class="fas fa-hourglass-half" style="color: #8b5cf6;"></i></div>
                <div style="font-size: var(--font-size-sm); color: var(--color-gray-600); margin-bottom: var(--spacing-md);">En attente</div>
                <div style="font-size: 32px; font-weight: 700; color: #8b5cf6;">
                    <?php echo $stats_pending['count']; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Tâches récentes -->
    <h2 style="margin-bottom: var(--spacing-lg);"><i class="fas fa-list-check"></i> Mes tâches</h2>
    <div class="card">
        
        <!-- Filtres et recherche -->
        <div style="background-color: var(--color-gray-100); border-radius: var(--radius-md); padding: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
            <form method="GET" action="" style="display: flex; gap: var(--spacing-md); flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 1; min-width: 220px;">
                    <label for="search" style="margin-bottom: var(--spacing-sm); font-size: var(--font-size-sm);"><i class="fas fa-search"></i> Rechercher :</label>
                    <input 
                        type="text" 
                        id="search" 
                        name="search"
                        placeholder="Titre ou description..."
                        value="<?php echo htmlspecialchars($search_query); ?>"
                        style="margin: 0;"
                    >
                </div>
                
                <div style="flex: 1; min-width: 180px;">
                    <label for="status" style="margin-bottom: var(--spacing-sm); font-size: var(--font-size-sm);"><i class="fas fa-filter"></i> Statut :</label>
                    <select id="status" name="status" style="margin: 0;">
                        <option value="">Tous les statuts</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>En attente</option>
                        <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>En cours</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Terminée</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: var(--spacing-sm);">
                    <button type="submit" class="btn btn-primary" style="margin-top: var(--spacing-md);"><i class="fas fa-sliders-h"></i> Filtrer</button>
                    <a href="<?php echo is_admin() ? '#' : '#'; ?>" class="btn btn-secondary" style="margin-top: var(--spacing-md);" onclick="document.getElementById('search').value=''; document.getElementById('status').value=''; return false;"><i class="fas fa-redo"></i> Réinitialiser</a>
                </div>
            </form>
        </div>
        
        <?php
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
$all_tasks = $stmt->fetchAll();
        ?>
        
        <?php if (empty($all_tasks)): ?>
            <div class="alert alert-info" style="text-align: center;">
                <i class="fas fa-inbox"></i> Aucune tâche trouvée
            </div>
        <?php else: ?>
            <table style="margin-bottom: 0;">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Statut</th>
                        <?php if (is_admin()): ?>
                            <th style="width: 120px;">Utilisateur</th>
                        <?php endif; ?>
                        <th style="width: 150px;">Date</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_tasks as $task): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars(substr($task['title'], 0, 40)); ?></strong></td>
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
                                <td><small><?php echo htmlspecialchars($task['username']); ?></small></td>
                            <?php endif; ?>
                            <td><small><?php echo date('d/m/Y', strtotime($task['created_at'])); ?></small></td>
                            <td style="display: flex; gap: 6px; flex-wrap: wrap;">
                                <a href="/cadeau/tasks/edit.php?id=<?php echo $task['id']; ?>" class="btn btn-warning btn-small" title="Modifier"><i class="fas fa-edit"></i></a>
                                <a href="/cadeau/tasks/toggle.php?id=<?php echo $task['id']; ?>" class="btn btn-success btn-small" title="Changer statut"><i class="fas fa-sync-alt"></i></a>
                                <a href="/cadeau/tasks/delete.php?id=<?php echo $task['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Supprimer cette tâche ?');" title="Supprimer"><i class="fas fa-trash"></i></a>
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
