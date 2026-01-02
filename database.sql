-- ================================================================
-- APPLICATION DE GESTION DES TÂCHES AVEC RÔLES UTILISATEURS
-- Script SQL complet - MySQL
-- ================================================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS task_manager;
USE task_manager;

-- ================================================================
-- Table users
-- ================================================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(40) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Table tasks
-- ================================================================
CREATE TABLE IF NOT EXISTS tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- Données initiales (optionnel - à utiliser pour les tests)
-- ================================================================

-- Insertion d'un administrateur
-- login: admin | password: admin123
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@example.com', sha1('admin123'), 'admin'),
('john', 'john@example.com', sha1('password123'), 'user'),
('marie', 'marie@example.com', sha1('password123'), 'user');

-- Insertion de tâches exemples
INSERT INTO tasks (user_id, title, description, status) VALUES 
(2, 'Première tâche', 'Description de la première tâche', 'pending'),
(2, 'Deuxième tâche', 'Description de la deuxième tâche', 'in_progress'),
(3, 'Tâche Marie 1', 'Une tâche pour Marie', 'pending'),
(3, 'Tâche Marie 2', 'Une autre tâche pour Marie', 'completed');

-- ================================================================
-- Index pour les performances
-- ================================================================
CREATE INDEX idx_user_id ON tasks(user_id);
CREATE INDEX idx_status ON tasks(status);
CREATE INDEX idx_created_at ON tasks(created_at);

-- ================================================================
-- Fin du script
-- ================================================================
