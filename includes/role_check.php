<?php
/**
 * Vérification des rôles et droits d'accès
 * 
 * Inclure ce fichier pour protéger une page selon le rôle de l'utilisateur
 * 
 * Utilisation:
 * require_once '../includes/role_check.php';
 * check_auth();                          // Vérifier que l'utilisateur est connecté
 * check_admin();                         // Vérifier que l'utilisateur est administrateur
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

// Démarrer la session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Vérifier que l'utilisateur est authentifié
 * Redirige vers la page de connexion si nécessaire
 * 
 * @return void
 */
function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit();
    }
}

/**
 * Vérifier que l'utilisateur est administrateur
 * Redirige vers le tableau de bord si l'utilisateur n'est pas admin
 * 
 * @return void
 */
function check_admin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit();
    }
    
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ../dashboard.php');
        exit();
    }
}

/**
 * Vérifier que l'utilisateur est un utilisateur simple (non-admin)
 * 
 * @return boolean true si l'utilisateur est un utilisateur simple
 */
function is_user() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

/**
 * Vérifier que l'utilisateur est administrateur
 * 
 * @return boolean true si l'utilisateur est administrateur
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Vérifier que l'utilisateur est authentifié
 * 
 * @return boolean true si l'utilisateur est authentifié
 */
function is_authenticated() {
    return isset($_SESSION['user_id']);
}

/**
 * Obtenir l'ID de l'utilisateur actuel
 * 
 * @return int|null ID de l'utilisateur ou null si non authentifié
 */
function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Obtenir le nom d'utilisateur actuel
 * 
 * @return string|null nom d'utilisateur ou null si non authentifié
 */
function get_current_username() {
    return $_SESSION['username'] ?? null;
}

/**
 * Obtenir le rôle de l'utilisateur actuel
 * 
 * @return string|null rôle de l'utilisateur ou null si non authentifié
 */
function get_current_role() {
    return $_SESSION['role'] ?? null;
}

?>
