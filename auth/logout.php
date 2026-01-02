<?php
/**
 * Déconnexion sécurisée
 * 
 * Détruit la session et redirige vers la page de connexion
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

session_start();

// Détruire toutes les données de session
session_destroy();

// Redirection vers la page de connexion
header('Location: /cadeau/login.php');
exit();

?>
