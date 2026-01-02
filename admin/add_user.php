<?php
/**
 * Ajouter un nouvel utilisateur (ADMIN uniquement)
 * 
 * Page protégée - seul un administrateur peut y accéder
 * Permet de créer un nouvel utilisateur avec un nom, email, mot de passe et rôle
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est administrateur
check_admin();

$page_title = 'Ajouter un utilisateur';
$error = '';
$success = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $role = isset($_POST['role']) ? $_POST['role'] : 'user';
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Tous les champs sont obligatoires.';
    } elseif (strlen($username) < 3) {
        $error = 'Le nom d\'utilisateur doit contenir au moins 3 caractères.';
    } elseif ($password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez entrer une adresse email valide.';
    } elseif ($role !== 'admin' && $role !== 'user') {
        $error = 'Rôle invalide.';
    } else {
        // Vérifier que le nom d'utilisateur et l'email ne sont pas déjà utilisés
        $sql_check = 'SELECT id FROM users WHERE username = ? OR email = ?';
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$username, $email]);
        
        if ($stmt_check->fetch()) {
            $error = 'Ce nom d\'utilisateur ou cette adresse email est déjà utilisé.';
        } else {
            // Créer le nouvel utilisateur avec sha1 pour le mot de passe
            $password_hash = sha1($password);
            $sql_insert = 'INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)';
            $stmt_insert = $pdo->prepare($sql_insert);
            
            try {
                $stmt_insert->execute([$username, $email, $password_hash, $role]);
                $success = 'Utilisateur créé avec succès !';
                
                // Redirection après 2 secondes
                header('Refresh: 2; url=users.php');
            } catch (PDOException $e) {
                $error = 'Erreur lors de la création de l\'utilisateur : ' . $e->getMessage();
            }
        }
    }
}

?>
<?php require_once '../includes/header.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-title"><i class="fas fa-user-plus"></i> Ajouter un nouvel utilisateur</div>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Nom d'utilisateur :</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    required
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Adresse email :</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Mot de passe :</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                >
            </div>
            
            <div class="form-group">
                <label for="confirm_password"><i class="fas fa-lock"></i> Confirmer le mot de passe :</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    required
                >
            </div>
            
            <div class="form-group">
                <label for="role"><i class="fas fa-shield-alt"></i> Rôle :</label>
                <select id="role" name="role" required>
                    <option value="user">Utilisateur simple</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Créer l'utilisateur</button>
                <a href="users.php" class="btn btn-secondary"><i class="fas fa-times"></i> Annuler</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
