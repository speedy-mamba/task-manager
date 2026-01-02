<?php
/**
 * Changer le statut d'une tâche
 * 
 * Permet de basculer rapidement entre les statuts
 * pending → in_progress → completed → pending (cycle)
 * 
 * Un utilisateur simple peut changer uniquement ses propres tâches
 * Un administrateur peut changer toutes les tâches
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
$sql_task = 'SELECT id, user_id, status FROM tasks WHERE id = ?';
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

// Déterminer le prochain statut (cycle)
$status_cycle = ['pending' => 'in_progress', 'in_progress' => 'completed', 'completed' => 'pending'];
$new_status = $status_cycle[$task['status']] ?? 'pending';

// Mettre à jour le statut
$sql_update = 'UPDATE tasks SET status = ? WHERE id = ?';
$stmt_update = $pdo->prepare($sql_update);

try {
    $stmt_update->execute([$new_status, $task_id]);
    header('Location: list.php?success=Statut modifié avec succès.');
} catch (PDOException $e) {
    header('Location: list.php?error=Erreur lors de la modification du statut.');
}

?>
