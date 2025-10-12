# Dossier `public/`

C’est le cœur du **site e-commerce côté utilisateur**.  
Toutes les pages accessibles au public se trouvent ici.

### Fichiers principaux

- **index.php** → Page d’accueil du site.  
- **kids.php / men.php / women.php** → Pages listant les produits selon la catégorie.  
- **login.php / register.php** → Authentification et création de compte utilisateur.  
- **reclamation.php** → Formulaire de contact / réclamation client.  
- **recherche_produits*.php** → Scripts de recherche dynamique par catégorie.  
- **logout.php** → Déconnexion de la session utilisateur.

### Sous-dossiers

- **/kids**, **/Men**, **/women** → Contiennent les images produits spécifiques à chaque catégorie.

### Notes techniques

- Toutes les pages utilisent des inclusions PHP (`include` ou `require`) pour réutiliser les fonctions globales.  
- Le routage des URLs est simplifié par le `.htaccess`.  
- Les données produits peuvent être chargées dynamiquement depuis MySQL.
