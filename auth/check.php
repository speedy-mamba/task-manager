<?php
/**
 * Vérification des identifiants de connexion
 * 
 * Traite la soumission du formulaire de connexion
 * Vérifie le login et le mot de passe dans la base de données
 * Crée une session utilisateur si les identifiants sont corrects
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['user_id'])) {
    // Redirection vers le tableau de bord
    header('Location: /cadeau/dashboard.php');
    exit();
}

// Inclure la configuration
require_once dirname(__DIR__) . '/config/database.php';

$error = '';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Vérification que les champs ne sont pas vides
    if (empty($username) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        // Requête pour récupérer l'utilisateur
        $sql = 'SELECT id, username, email, password, role FROM users WHERE username = ? AND is_active = 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        // Vérification du mot de passe avec sha1
        if ($user && sha1($password) === $user['password']) {
            // Authentification réussie - création de la session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Redirection vers le tableau de bord
            header('Location: /cadeau/dashboard.php');
            exit();
        } else {
            // Identifiants incorrects
            $error = 'Identifiants invalides. Veuillez réessayer.';
        }
    }
}

?>
