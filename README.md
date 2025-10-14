# 🛒 Mini-SiteWeb eCOM

## Setup Instructions

1. Create your MySQL database using the provided SQL file:
   - use phpMyAdmin to import `ViMind_db.sql` 
   - This will create the `ViMind_db` database, tables, and some fake data to test the entire project

2. Update your database credentials in PHP files if needed (e.g., `localhost`, `root`, password, etc.)

## 📌 Description

**Mini-SiteWeb eCOM** est une plateforme e-commerce développée en **PHP**, **HTML**, **CSS** et **JavaScript**, permettant aux utilisateurs de parcourir, rechercher et acheter des produits selon plusieurs catégories (Hommes, Femmes, Enfants).  
Elle comprend également une interface **d’administration sécurisée** pour la gestion des utilisateurs, des produits et des réclamations clients.



## Objectifs techniques

- Gérer un **catalogue de produits** 
- Offrir un **système d’authentification** (connexion, inscription, déconnexion).
- Permettre la **gestion administrative** (CRUD sur les produits, utilisateurs et réclamations).
- Structurer les ressources (images, CSS, JS) pour une **séparation claire des responsabilités**.
- Faciliter la **maintenance du code** à travers des includes et fichiers modulaires.

---

## Technologies utilisées
_____________________________________________
| Composant          | Technologie          |
|--------------------|----------------------|
| Langage principal  | PHP                  |
| Frontend           | HTML, CSS, JavaScript|
| Base de données    | MySQL                |
| Serveur web        | Apache (via XAMPP)   |
| Contrôle d’accès   | Sessions PHP         |
| Gestion du routage | Fichier `.htaccess`  |
_____________________________________________

## Architecture du projet

Mini-SiteWeb-eCOM-main/

│

├── admin/                 → Tableau de bord d'administration

│   ├── dashboard.php       → Page d’accueil de l’admin (statistiques, résumé)

│   ├── login.php           → Authentification administrateur

│   ├── logout.php          → Déconnexion

│   ├── products.php        → Gestion des produits

│   ├── reclamations.php    → Gestion des réclamations clients

│   ├── users.php           → Gestion des utilisateurs

│   └── admin-styles.css    → Feuille de style dédiée à l’espace admin

│

├── assets/                 → Ressources statiques partagées

│   ├── css/styles.css      → Style principal du site

│   ├── js/cart.js          → Gestion du panier

│   ├── js/profile.js       → Gestion du profil utilisateur

│   └── images/             → Images produits, icônes et bannières

│

├── includes/               → Fonctions PHP réutilisables

│   └── profile_functions.php → Fonctions de gestion de profil utilisateur

│

├── public/                 → Espace client et visiteurs

│   ├── index.php           → Page d’accueil du site

│   ├── kids.php            → Page produits Enfants

│   ├── men.php             → Page produits Hommes

│   ├── women.php           → Page produits Femmes

│   ├── login.php           → Page de connexion utilisateur

│   ├── register.php        → Page d’inscription

│   ├── reclamation.php     → Formulaire de réclamation

│   ├── recherche_produits*.php → Scripts de recherche dynamique

│   ├── logout.php          → Déconnexion utilisateur

│   └── (dossiers produits/) → Contiennent les images produits (men, women, kids)

│

├── .htaccess               → Gestion des routes et redirections

├── LICENSE                 → Licence du projet


# Fonctionnement général

Utilisateur (Frontend)

Accède au site via public/index.php.

Peut naviguer dans les catégories et consulter les produits.

Peut créer un compte, se connecter, et soumettre une réclamation.

Administrateur (Backend)

Se connecte via admin/login.php.

Accède au dashboard.php pour gérer produits, utilisateurs et réclamations.

Les modifications sont stockées dans la base de données MySQL.

Ressources partagées

Tous les fichiers CSS, JS et images sont centralisés dans le dossier assets/ pour un chargement rapide et une maintenance simplifiée.

# Sécurité & bonnes pratiques

Gestion de session sécurisée pour les connexions (admin et user).

Validation des formulaires côté serveur (PHP) et côté client (JS).

Séparation claire du code de présentation (HTML/CSS) et logique (PHP).

Utilisation du .htaccess pour éviter l’accès direct à certains fichiers sensibles.

## 🚀 Installation et exécution locale

1. **Cloner ou télécharger le projet :**
    
    ```bash
    git clone https://github.com/SaadGHALOUA/Mini-SiteWeb-eCOM.git
    ```

2. **Placer le projet dans le dossier `htdocs` de XAMPP :**
    
    Exemple sous Windows : `C:/xampp/htdocs/Mini-SiteWeb-eCOM`

3. **Lancer Apache et MySQL depuis le panneau XAMPP.**

4. **Accéder au site dans le navigateur :**
    
    http://localhost/Mini-SiteWeb-eCOM/public/index.php

5. **Les fonctionnalités PHP (connexion, inscription, produits, réclamations, etc.) fonctionnent via le serveur local.**


## 👨‍💻 Auteur
Projet développé à titre académique par Saad GHALOUA
Encadré par Fondation ABDA 

