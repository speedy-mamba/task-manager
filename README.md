# 📋 Application de Gestion des Tâches

**Version:** 2.1  
**Date:** Janvier 2026  
**Type:** Application Web Académique PHP/MySQL  
**Framework:** Aucun (code procédural pur)

---

## 🎯 Vue d'ensemble

Application web complète de gestion des tâches avec système d'authentification, contrôle d'accès basé sur les rôles (RBAC), et interface utilisateur moderne et épurée.

**Caractéristiques principales:**
- ✅ Authentification sécurisée avec sessions PHP
- ✅ Gestion des rôles (Admin / User)
- ✅ CRUD complet des tâches (Create, Read, Update, Delete)
- ✅ CRUD complet des utilisateurs (admin uniquement)
- ✅ Recherche et filtrage des tâches
- ✅ Statistiques et tableaux de bord
- ✅ Design responsive et moderne avec Font Awesome
- ✅ Base de données MySQL avec relations

---

## 📁 Architecture du Projet

```
cadeau/
├── index.php                    # Point d'entrée (redirection)
├── login.php                    # Page de connexion
├── dashboard.php                # Tableau de bord principal
├── database.sql                 # Script d'initialisation BD
├── README.md                    # Ce fichier
├── GUIDE_UX_UI.md               # Guide UX/UI complet
│
├── config/
│   └── database.php             # Configuration et connexion PDO
│
├── auth/
│   ├── check.php                # Vérification des identifiants
│   └── logout.php               # Déconnexion
│
├── includes/
│   ├── header.php               # En-tête HTML et navigation
│   └── role_check.php           # Fonctions de sécurité et rôles
│
├── admin/
│   ├── users.php                # Lister tous les utilisateurs
│   ├── add_user.php             # Ajouter un utilisateur
│   ├── edit_user.php            # Modifier un utilisateur
│   └── delete_user.php          # Supprimer un utilisateur
│
├── tasks/
│   ├── list.php                 # Lister les tâches (supprimé du menu)
│   ├── add.php                  # Ajouter une tâche
│   ├── edit.php                 # Modifier une tâche
│   ├── delete.php               # Supprimer une tâche
│   └── toggle.php               # Changer le statut d'une tâche
│
└── assets/
    └── style.css                # Feuille de styles CSS unifiée
```

---

## 📄 Description des Fichiers

### 🏠 Fichiers Racine

#### **index.php**
**Rôle:** Point d'entrée principal de l'application
- Vérifie si l'utilisateur est authentifié
- Redirige vers `/dashboard.php` si authentifié
- Redirige vers `/login.php` sinon
- Code simple et direct (3 fonctions)

#### **login.php**
**Rôle:** Page d'authentification
- Affiche le formulaire de connexion
- Inclut `/auth/check.php` pour traiter la soumission
- Affiche les erreurs d'authentification
- Affiche les identifiants de test
- Aucun header ni requêtes SQL (traité dans check.php)

**Identifiants de test inclus:**
```
Admin:   admin / admin123
User 1:  john / password123
User 2:  marie / password123
```

#### **dashboard.php**
**Rôle:** Tableau de bord principal après connexion
- Affiche des statistiques différentes selon le rôle (admin/user)
- Statistiques admin: utilisateurs actifs, total tâches, complétées, en cours
- Statistiques user: total tâches, complétées, en cours, en attente
- Affiche la liste de toutes les tâches (ou seulement les siennes pour users)
- Inclut recherche et filtrage par statut
- Bouton "Ajouter une tâche" en en-tête
- Tableau compact avec actions (modifier, changer statut, supprimer)

---

### ⚙️ Dossier /config

#### **database.php**
**Rôle:** Configuration et gestion de la connexion à la base de données
- Établit la connexion PDO avec MySQL
- Configure les paramètres d'erreur
- Gère les exceptions PDOException
- Exporte l'objet `$pdo` pour tous les fichiers qui l'incluent

**Détails techniques:**
```php
new PDO('mysql:host=localhost;dbname=gestion_taches;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

---

### 🔐 Dossier /auth

#### **check.php**
**Rôle:** Vérification et traitement des identifiants de connexion
- Reçoit les données POST du formulaire de login
- Valide nom d'utilisateur et mot de passe
- Requête SQL: `SELECT * FROM users WHERE username = ?`
- Compare le mot de passe avec `sha1()` (académique)
- Crée la session avec `user_id` et `username`
- Redirige vers `/cadeau/dashboard.php` en cas de succès
- Retourne un message d'erreur sinon

**Session stockée:**
```php
$_SESSION['user_id']   // ID utilisateur
$_SESSION['username']  // Nom d'utilisateur
```

#### **logout.php**
**Rôle:** Déconnexion de l'utilisateur
- Appelle `session_destroy()` pour supprimer la session
- Redirige vers `/cadeau/login.php`
- Aucune vérification - accessible à tous

---

### 📦 Dossier /includes

#### **header.php**
**Rôle:** En-tête HTML, balises meta et navigation
- Vérifie l'authentification avec `check_auth()`
- Génère la structure HTML5 complète
- Inclut Font Awesome 6.4.0 via CDN
- Inclut `/cadeau/assets/style.css`
- Affiche la barre de navigation avec:
  - Logo "Tâches"
  - Liens: Accueil, Utilisateurs (admin only)
  - Infos utilisateur: nom + badge rôle
  - Bouton Déconnexion

**Icônes utilisées:**
- fa-tasks (logo)
- fa-home (accueil)
- fa-users (utilisateurs)
- fa-user-circle (utilisateur connecté)
- fa-shield-alt (badge admin)
- fa-sign-out-alt (déconnexion)

#### **role_check.php**
**Rôle:** Fonctions de sécurité et gestion des rôles

**Fonctions principales:**

1. **check_auth()** - Vérifie si l'utilisateur est authentifié
   - Redirige vers login.php si pas de session
   - Vérifie `$_SESSION['user_id']`

2. **check_admin()** - Vérifie si l'utilisateur est administrateur
   - Appelle `check_auth()` d'abord
   - Requête SQL pour vérifier le rôle
   - Redirige vers dashboard.php sinon

3. **is_admin()** - Retourne true/false si admin
   - Requête SQL: `SELECT role FROM users WHERE id = ?`
   - Retourne booléen

4. **is_user()** - Retourne true/false si user simple
   - Inverse de `is_admin()`

5. **get_current_user_id()** - Retourne l'ID de l'utilisateur connecté
   - Lit `$_SESSION['user_id']`

6. **get_current_username()** - Retourne le nom d'utilisateur connecté
   - Lit `$_SESSION['username']`

7. **get_current_role()** - Retourne le rôle (admin ou user)
   - Requête SQL pour récupérer le rôle exact

---

### 👥 Dossier /admin (ADMIN ONLY)

#### **users.php**
**Rôle:** Liste tous les utilisateurs
- Protégé par `check_admin()`
- Affiche un tableau avec:
  - Nom d'utilisateur
  - Email
  - Rôle (badge coloré: admin/user)
  - Statut (actif/inactif)
  - Date d'ajout
  - Actions: Modifier, Supprimer
- Pas de pagination (tous les utilisateurs)

#### **add_user.php**
**Rôle:** Ajouter un nouvel utilisateur
- Protégé par `check_admin()`
- Formulaire avec:
  - Nom d'utilisateur (validation: 3+ caractères)
  - Email (validation: email valide)
  - Mot de passe (validation: 6+ caractères)
  - Confirmation mot de passe
  - Rôle (dropdown: admin ou user)
- Vérification des doublons (username/email)
- Hachage du mot de passe avec `sha1()`
- Insertion dans la table `users`
- Redirection vers `users.php` après succès

#### **edit_user.php**
**Rôle:** Modifier les informations d'un utilisateur
- Protégé par `check_admin()`
- Récupère l'ID de l'utilisateur via GET
- Affiche le formulaire pré-rempli avec:
  - Nom d'utilisateur (désactivé, non modifiable)
  - Email
  - Rôle
  - Statut (checkbox actif/inactif)
- Met à jour uniquement email, rôle, statut
- Validation de l'email
- Redirection vers `users.php` après succès

#### **delete_user.php**
**Rôle:** Supprimer un utilisateur
- Protégé par `check_admin()`
- Récupère l'ID via GET
- Supprime l'utilisateur et toutes ses tâches (CASCADE)
- Redirection vers `users.php`

---

### 📝 Dossier /tasks (USER + ADMIN)

#### **list.php**
**Rôle:** Lister les tâches (supprimé du menu navigation)
- Protégé par `check_auth()`
- Affiche seulement les tâches de l'utilisateur (sauf admin)
- Admin voit toutes les tâches
- Inclut recherche et filtrage
- Tableau avec:
  - Titre
  - Description (50 caractères max)
  - Statut (badge: En attente, En cours, Terminée)
  - Utilisateur (admin only)
  - Date de création
  - Actions
- Bouton "Ajouter une tâche"

#### **add.php**
**Rôle:** Ajouter une nouvelle tâche
- Protégé par `check_auth()`
- Formulaire avec:
  - Titre (validation: 3-255 caractères)
  - Description (optional)
- Tâche assignée automatiquement à l'utilisateur connecté
- Statut initial: "pending"
- Insertion dans la table `tasks`
- Redirection vers `list.php` après succès

#### **edit.php**
**Rôle:** Modifier une tâche
- Protégé par `check_auth()`
- Récupère l'ID via GET
- Vérifie que l'utilisateur en est le propriétaire (sauf admin)
- Formulaire pré-rempli avec:
  - Titre
  - Description
  - Statut (dropdown: pending, in_progress, completed)
- Met à jour les 3 champs
- Redirection vers `list.php` après succès

#### **delete.php**
**Rôle:** Supprimer une tâche
- Protégé par `check_auth()`
- Récupère l'ID via GET
- Vérifie l'accès (propriétaire ou admin)
- Supprime la tâche
- Redirection vers `list.php`

#### **toggle.php**
**Rôle:** Changer le statut d'une tâche
- Protégé par `check_auth()`
- Récupère l'ID via GET
- Vérifie l'accès (propriétaire ou admin)
- Fait progresser le statut:
  - pending → in_progress
  - in_progress → completed
  - completed → pending (boucle)
- Redirection vers la page précédente

---

### 🎨 Dossier /assets

#### **style.css**
**Rôle:** Feuille de styles CSS unifiée (800+ lignes)

**Sections principales:**

1. **Variables CSS (Colors, Spacing, Typography)**
   ```css
   --color-primary: #2c3e50;
   --color-accent: #3498db;
   --color-success: #27ae60;
   --color-danger: #c0392b;
   --color-warning: #e67e22;
   ```

2. **Réinitialisation et Typographie**
   - Reset CSS complet
   - Styles de base pour h1, h2, h3, a
   - Couleurs et espacements

3. **Navigation**
   - Barre de navigation sticky
   - Menu responsive
   - Badges de rôles
   - États hover

4. **Conteneurs**
   - Cartes (cards) avec ombres
   - Container avec max-width
   - Grilles responsive

5. **Formulaires**
   - Inputs, selects, textarea
   - Focus states bleus
   - Labels bien espacés
   - Validation visuelle

6. **Alertes**
   - alert-success (vert)
   - alert-error (rouge)
   - alert-warning (orange)
   - alert-info (bleu)

7. **Tableaux**
   - En-têtes gris
   - Lignes alternées
   - Borders subtils
   - Hover effect

8. **Badges de Statut**
   - badge-pending (orange)
   - badge-in-progress (bleu)
   - badge-completed (vert)
   - badge-admin (rouge)
   - badge-user (gris)

9. **Boutons**
   - btn-primary (bleu)
   - btn-success (vert)
   - btn-danger (rouge)
   - btn-warning (orange)
   - btn-secondary (gris)
   - Versions small avec icônes

10. **Responsive Design**
    - Media queries 768px et 480px
    - Flexbox pour adaptabilité
    - Images et textes scalables

**Font Awesome 6.4.0**
- Chargé via CDN (6.4.0/css/all.min.css)
- Plus de 2000 icônes disponibles
- Utilisées dans la navigation et les boutons

---

### 📊 database.sql

**Script d'initialisation de la base de données**

**Tables créées:**

1. **users**
   - `id` (PK, AUTO_INCREMENT)
   - `username` (UNIQUE, VARCHAR 100)
   - `email` (UNIQUE, VARCHAR 100)
   - `password` (VARCHAR 100, sha1)
   - `role` (ENUM: admin, user)
   - `is_active` (BOOLEAN)
   - `created_at` (TIMESTAMP)

2. **tasks**
   - `id` (PK, AUTO_INCREMENT)
   - `user_id` (FK → users.id, CASCADE DELETE)
   - `title` (VARCHAR 255)
   - `description` (TEXT)
   - `status` (ENUM: pending, in_progress, completed)
   - `created_at` (TIMESTAMP)
   - `updated_at` (TIMESTAMP)

**Données de test incluses:**
- 1 admin (admin/admin123)
- 2 utilisateurs (john/password123, marie/password123)
- Tâches d'exemple pour chaque utilisateur

---

## 🔐 Sécurité

### Authentification
- Sessions PHP avec `session_start()`
- Mots de passe hashés avec `sha1()` (académique)
- Vérification obligatoire via `check_auth()`

### Autorisation
- Rôles RBAC (Admin/User)
- Vérification par `check_admin()` et `is_admin()`
- Isolation des données (users ne voient que leurs tâches)

### Injections SQL
- Requêtes préparées avec PDO
- Paramètres liés (?)
- Aucune concaténation directe

### XSS Prevention
- `htmlspecialchars()` sur tous les affichages utilisateur
- Réduction des emojis remplacés par Font Awesome
- Contenu échappé en sorties HTML

---

## 🎨 Design et UX

### Palette de Couleurs
```
Primaire:   #2c3e50 (Bleu-gris foncé)
Accent:     #3498db (Bleu ciel)
Succès:     #27ae60 (Vert)
Danger:     #c0392b (Rouge)
Attention:  #e67e22 (Orange)
```

### Iconographie
- Font Awesome 6.4.0 (CDN)
- Cohérent dans toute l'application
- Accessible avec texte alternatif

### Responsive
- Mobile-first approach
- Breakpoints: 768px et 480px
- Flexbox pour adaptabilité

### Accessibilité
- Contraste WCAG AA
- Labels associés aux inputs
- Focus states visibles
- Sémantique HTML5

---

## 🚀 Déploiement

### Prérequis
- PHP 7.0+
- MySQL 5.7+
- Serveur web (Apache, Nginx)

### Installation
1. Créer une base de données `gestion_taches`
2. Exécuter `database.sql`
3. Placer les fichiers dans `/var/www/html/cadeau/` (ou équivalent)
4. Configurer l'URL de base pour les redirects

### Configuration
- Tous les chemins sont en absolu avec `__DIR__`
- URLs internes utilisent `/cadeau/` comme préfixe
- Base de données: localhost, user: root, password: (vide)

---

## 📚 Flux d'Utilisation

### Pour un Utilisateur Simple
1. Accès à `index.php` → Redirige vers `login.php`
2. Connexion avec identifiants
3. Redirige vers `dashboard.php`
4. Peut voir ses statistiques et tâches
5. Peut créer, modifier, supprimer ses tâches
6. Peut chercher et filtrer ses tâches
7. Clique "Déconnexion" → `logout.php`

### Pour un Administrateur
1. Même flux qu'utilisateur simple
2. Voir aussi le lien "Utilisateurs" dans le menu
3. Accès à `/admin/users.php` pour gérer les utilisateurs
4. Voir TOUTES les tâches sur le dashboard
5. Peut modifier ou supprimer n'importe quelle tâche
6. Droits complets sur la gestion des utilisateurs

---

## 📊 Statistiques du Code

- **Fichiers PHP:** 17
- **Lignes de code:** ~2000
- **Fichiers CSS:** 1
- **Lignes CSS:** 800+
- **Base de données:** 2 tables, 14 colonnes
- **Icônes Font Awesome:** 15+

---

## ✅ Fonctionnalités Complètes

- [x] Authentification et autorisation
- [x] CRUD utilisateurs (admin)
- [x] CRUD tâches (user/admin)
- [x] Recherche et filtrage
- [x] Tableaux de bord statistiques
- [x] Design responsive
- [x] Icônes professionnelles
- [x] Validation des données
- [x] Gestion des erreurs
- [x] Sécurité XSS/SQL Injection

---

## 🎯 Prochaines Améliorations Possibles

1. Utiliser bcrypt au lieu de sha1
2. Ajouter un système de permissions plus granulaire
3. Implémenter une pagination
4. Ajouter des notifications
5. Créer une API REST
6. Ajouter des tests automatisés
7. Implémenter le cache
8. Ajouter un logging complet

---

**Date de création:** Janvier 2026  
**Version:** 2.1 (UI/UX Professionnelle)  
**Statut:** Production Ready (Académique)
#   t a s k - m a n a g e r  
 