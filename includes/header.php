<?php
/**
 * En-tête et menu de navigation
 * 
 * Affiche l'en-tête HTML et la barre de navigation en fonction du rôle
 * Design épuré et moderne
 * 
 * @author Application de gestion des tâches
 * @version 2.0
 */

require_once __DIR__ . '/../includes/role_check.php';

// Vérifier l'authentification
check_auth();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?>Gestion des Tâches</title>
    <link rel="stylesheet" href="/cadeau/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="/cadeau/dashboard.php" class="nav-brand">
                <i class="fas fa-tasks"></i> Gestionnaire de Tâches
            </a>
            
            <ul class="nav-menu">
                <li><a href="/cadeau/dashboard.php"><i class="fas fa-home"></i> Accueil</a></li>
                <?php if (is_admin()): ?>
                    <li><a href="/cadeau/admin/users.php"><i class="fas fa-users"></i> Utilisateurs</a></li>
                <?php endif; ?>
            </ul>
            
            <div class="nav-right">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars(get_current_username()); ?></span>
                    <span class="user-badge <?php echo get_current_role(); ?>">
                        <?php if (get_current_role() === 'admin'): ?>
                            <i class="fas fa-shield-alt"></i> Admin
                        <?php else: ?>
                            <i class="fas fa-user"></i> User
                        <?php endif; ?>
                    </span>
                </div>
                <a href="/cadeau/auth/logout.php" class="btn btn-secondary btn-small">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Contenu principal -->
    <main>
</body>
</html>
