<?php
/**
 * Supprimer une tâche
 * 
 * Un utilisateur simple peut supprimer uniquement ses propres tâches
 * Un administrateur peut supprimer toutes les tâches
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/role_check.php';

// Vérifier que l'utilisateur est authentifié
check_auth();

// Vérifier que l'ID est fourni
$task_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($task_id <= 0) {
    header('Location: list.php');
    exit();
}

// Récupérer la tâche
$sql_task = 'SELECT id, user_id FROM tasks WHERE id = ?';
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

// Supprimer la tâche
$sql_delete = 'DELETE FROM tasks WHERE id = ?';
$stmt_delete = $pdo->prepare($sql_delete);

try {
    $stmt_delete->execute([$task_id]);
    header('Location: list.php?success=Tâche supprimée avec succès.');
} catch (PDOException $e) {
    header('Location: list.php?error=Erreur lors de la suppression de la tâche.');
}

?>
