📋 Gestion Stagiaires CRUD
Un système simple et moderne en PHP/MySQL pour gérer une liste d'étudiants avec photos, stylisé avec Bootstrap 5 et un fichier CSS personnalisé.

🛠️ Installation
Copier les dossiers dans votre serveur local (XAMPP/WAMP/Laragon).

Créer une base de données nommée formation_db.

Configurer vos accès (hôte, utilisateur, mot de passe) dans config.php.

Créer un dossier nommé uploads/ à la racine pour stocker les images.

📂 Structure des Fichiers
index.php : Interface principale (Formulaire d'ajout + Tableau de bord).

modifier.php : Formulaire d'édition des informations existantes.

supprimer.php : Logique de suppression (base de données et fichier image).

config.php : Connexion PDO sécurisée.

index.css : Styles personnalisés pour améliorer l'interface Bootstrap.

🎨 Design & UI (index.css)
Le fichier index.css apporte les améliorations suivantes :

Images circulaires : Les photos sont centrées et rognées proprement avec object-fit: cover.

Effets de survol : Animation sur les cartes et lignes du tableau.

Badges personnalisés : Style épuré pour l'affichage des langages de programmation.

Typographie : Utilisation de polices système modernes pour une meilleure lisibilité.

🚀 Fonctionnalités
✅ CRUD complet : Ajouter, Lire, Modifier et Supprimer.

✅ Gestion média : Upload et suppression automatique des anciennes photos.


✅ Responsive : Compatible mobiles et tablettes grâce à Bootstrap.