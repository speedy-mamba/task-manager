<?php
/**
 * Configuration de la base de données - PDO MySQL
 * 
 * Ce fichier gère la connexion à la base de données MySQL via PDO
 * 
 * @author Application de gestion des tâches
 * @version 1.0
 */

// Paramètres de connexion
$host = 'localhost';
$database = 'task_manager';
$username = 'root';
$password = '';

try {
    // Création de la connexion PDO
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    
    // Connexion réussie
    // On peut optionnellement afficher un message en mode debug
    // echo "Connexion à la base de données établie";
    
} catch (PDOException $e) {
    // En cas d'erreur de connexion
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

?>
