<?php
/**
 * Page d'accueil / Index
 * 
 * Redirige l'utilisateur vers la page de connexion ou le tableau de bord
 * selon qu'il est connecté ou non
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();

// Si l'utilisateur est déjà connecté, le rediriger vers le tableau de bord
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Sinon, le rediriger vers la page de connexion
header('Location: login.php');
exit();

?>
