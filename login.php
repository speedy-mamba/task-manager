<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion des Tâches</title>
    <link rel="stylesheet" href="/cadeau/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-tasks" style="font-size: 2rem; color: #3498db; margin-bottom: var(--spacing-md);"></i>
            <h1>Connexion</h1>
            <p>Gestion des tâches académique</p>
        </div>
        
        <?php
        /**
         * Page de connexion
         * 
         * Affiche le formulaire de connexion avec gestion des erreurs
         * Les identifiants sont vérifiés par auth/check.php
         * 
         * @author Application de gestion des tâches
         * @version 2.0
         */
        
        // Inclure le fichier de vérification
        require_once __DIR__ . '/auth/check.php';
        
        // Afficher le message d'erreur s'il existe
        if (!empty($error)) {
            echo '<div class="alert alert-error"><i class="fas fa-times-circle"></i> ' . htmlspecialchars($error) . '</div>';
        }
        ?>
        
        <form method="POST" action="" style="margin-bottom: var(--spacing-lg);">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Nom d'utilisateur</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    required 
                    autofocus
                    placeholder="Entrez votre nom d'utilisateur"
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Mot de passe</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    placeholder="Entrez votre mot de passe"
                >
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: var(--spacing-md); font-size: var(--font-size-base); margin-top: var(--spacing-lg);">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>
        
        <div class="alert alert-info">
            <strong><i class="fas fa-info-circle"></i> Identifiants de test :</strong><br><br>
            <strong>Admin :</strong> admin / admin123<br>
            <strong>User 1 :</strong> john / password123<br>
            <strong>User 2 :</strong> marie / password123
        </div>
    </div>
</body>
</html>
