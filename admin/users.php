<?php
/**
 * Lister tous les utilisateurs (ADMIN uniquement)
 * 
 * Page protégée - seul un administrateur peut y accéder
 * Affiche la liste de tous les utilisateurs avec options de modification/suppression
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est administrateur
check_admin();

$page_title = 'Gestion des utilisateurs';

// Récupérer tous les utilisateurs
$sql = 'SELECT id, username, email, role, created_at, is_active FROM users ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll();

?>
<?php require_once '../includes/header.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-title"><i class="fas fa-users-cog"></i> Gestion des utilisateurs</div>
        
        <a href="add_user.php" class="btn btn-primary" style="margin-bottom: var(--spacing-lg);"><i class="fas fa-user-plus"></i> Ajouter un utilisateur</a>
        
        <?php if (empty($users)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Aucun utilisateur trouvé.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom d'utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Date d'ajout</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                    <i class="fas fa-<?php echo $user['role'] === 'admin' ? 'shield-alt' : 'user'; ?>"></i>
                                    <?php echo $user['role'] === 'admin' ? 'Admin' : 'User'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $user['is_active'] ? 'badge-completed' : 'badge-pending'; ?>">
                                    <i class="fas fa-<?php echo $user['is_active'] ? 'check-circle' : 'times-circle'; ?>"></i>
                                    <?php echo $user['is_active'] ? 'Actif' : 'Inactif'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-warning btn-small"><i class="fas fa-edit"></i> Modifier</a>
                                <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');"><i class="fas fa-trash"></i> Supprimer</a>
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
