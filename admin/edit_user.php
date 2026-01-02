<?php
/**
 * Modifier un utilisateur (ADMIN uniquement)
 * 
 * Page protégée - seul un administrateur peut y accéder
 * Permet de modifier les informations d'un utilisateur (email, rôle, statut)
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est administrateur
check_admin();

$page_title = 'Modifier un utilisateur';
$error = '';
$success = '';

// Vérifier que l'ID est fourni
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($user_id <= 0) {
    header('Location: users.php');
    exit();
}

// Récupérer les informations de l'utilisateur
$sql_user = 'SELECT id, username, email, role, is_active FROM users WHERE id = ?';
$stmt_user = $pdo->prepare($sql_user);
$stmt_user->execute([$user_id]);
$user = $stmt_user->fetch();

if (!$user) {
    header('Location: users.php');
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $role = isset($_POST['role']) ? $_POST['role'] : 'user';
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Validation
    if (empty($email)) {
        $error = 'L\'email est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez entrer une adresse email valide.';
    } elseif ($role !== 'admin' && $role !== 'user') {
        $error = 'Rôle invalide.';
    } else {
        // Vérifier que l'email n'est pas déjà utilisé par un autre utilisateur
        $sql_check = 'SELECT id FROM users WHERE email = ? AND id != ?';
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$email, $user_id]);
        
        if ($stmt_check->fetch()) {
            $error = 'Cette adresse email est déjà utilisée par un autre utilisateur.';
        } else {
            // Mettre à jour l'utilisateur
            $sql_update = 'UPDATE users SET email = ?, role = ?, is_active = ? WHERE id = ?';
            $stmt_update = $pdo->prepare($sql_update);
            
            try {
                $stmt_update->execute([$email, $role, $is_active, $user_id]);
                $success = 'Utilisateur modifié avec succès !';
                
                // Rafraîchir les données
                $stmt_user->execute([$user_id]);
                $user = $stmt_user->fetch();
            } catch (PDOException $e) {
                $error = 'Erreur lors de la modification de l\'utilisateur : ' . $e->getMessage();
            }
        }
    }
}

?>
<?php require_once '../includes/header.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-title"><i class="fas fa-edit"></i> Modifier l'utilisateur : <?php echo htmlspecialchars($user['username']); ?></div>
        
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
                    disabled
                    value="<?php echo htmlspecialchars($user['username']); ?>"
                >
                <small style="color: #666; margin-top: 5px; display: block;">Le nom d'utilisateur ne peut pas être modifié.</small>
            </div>
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Adresse email :</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required
                    value="<?php echo htmlspecialchars($user['email']); ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="role"><i class="fas fa-shield-alt"></i> Rôle :</label>
                <select id="role" name="role" required>
                    <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>Utilisateur simple</option>
                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrateur</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="is_active">
                    <input 
                        type="checkbox" 
                        id="is_active" 
                        name="is_active"
                        <?php echo $user['is_active'] ? 'checked' : ''; ?>
                    >
                    <i class="fas fa-check"></i> Utilisateur actif
                </label>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                <a href="users.php" class="btn btn-secondary"><i class="fas fa-times"></i> Annuler</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
