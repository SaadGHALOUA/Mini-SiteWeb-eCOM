Ce dossier contient **l’espace d’administration** du site e-commerce.  
Il permet aux administrateurs d’effectuer des opérations de gestion sur les utilisateurs, produits et réclamations.

### Fichiers principaux

- **dashboard.php** → Page d’accueil de l’espace admin, affichant un résumé des statistiques.  
- **login.php** → Formulaire d’authentification de l’administrateur.  
- **logout.php** → Script de déconnexion (destruction de session).  
- **products.php** → Interface CRUD pour la gestion des produits (ajouter, modifier, supprimer).  
- **reclamations.php** → Consultation et traitement des réclamations clients.  
- **users.php** → Liste et gestion des utilisateurs (suppression, blocage, etc.).  
- **admin-styles.css** → Feuille de style dédiée à la mise en page du tableau de bord.

### Notes techniques

- Chaque page est protégée par un contrôle de session.  
- Les opérations d’écriture sont reliées à la base MySQL.  
- Le design reste minimaliste mais fonctionnel pour la démonstration.
