<?php
/**
 * Supprimer un utilisateur (ADMIN uniquement)
 * 
 * Page protégée - seul un administrateur peut y accéder
 * Permet de supprimer un utilisateur (cascade delete vers les tâches associées)
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est administrateur
check_admin();

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($user_id <= 0) {
    header('Location: users.php');
    exit();
}

// Vérifier que l'utilisateur existe
$sql_check = 'SELECT id, username FROM users WHERE id = ?';
$stmt_check = $pdo->prepare($sql_check);
$stmt_check->execute([$user_id]);
$user = $stmt_check->fetch();

if (!$user) {
    header('Location: users.php');
    exit();
}

// Vérifier que l'administrateur n'essaie pas de se supprimer lui-même
if ($user_id === $_SESSION['user_id']) {
    header('Location: users.php?error=Vous ne pouvez pas supprimer votre propre compte.');
    exit();
}

// Supprimer l'utilisateur (les tâches associées sont supprimées via CASCADE)
$sql_delete = 'DELETE FROM users WHERE id = ?';
$stmt_delete = $pdo->prepare($sql_delete);

try {
    $stmt_delete->execute([$user_id]);
    header('Location: users.php?success=Utilisateur supprimé avec succès.');
} catch (PDOException $e) {
    header('Location: users.php?error=Erreur lors de la suppression : ' . urlencode($e->getMessage()));
}

?>
