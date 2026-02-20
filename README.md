# ChocoDelight - E-commerce de Chocolat

Bienvenue sur **ChocoDelight**, une boutique en ligne complète de vente de chocolat artisanal, développée en PHP (architecture MVC simple).

## 🚀 Fonctionnalités
- **Boutique** : Consultation du catalogue, catégories, tris et filtres.
- **Panier** : Gestion complète des produits, calcul auto de la TVA et du total.
- **Compte Client** : Inscription, connexion, historique des commandes.
- **Commande** : Processus de validation complet avec gestion des stocks.
- **Administration** : Dashboard avec statistiques, CRUD complet des produits, gestion des commandes.

## 🛠️ Installation

1. **Base de données** :
   - Importez le fichier `database.sql` dans votre serveur MySQL (via phpMyAdmin ou ligne de commande).
   - Base de données : `chocolate_db`.

2. **Configuration** :
   - Ouvrez `config/config.php`.
   - Modifiez les constantes `DB_USER`, `DB_PASS` et `BASE_URL` selon votre environnement local.

3. **Serveur** :
   - Placez les fichiers dans le dossier `htdocs` (XAMPP) ou `www` (WAMP).
   - Assurez-vous que l'extension `PDO` de PHP est activée.

4. **Identifiants Admin par défaut** :
   - **Utilisateur** : `admin`
   - **Mot de passe** : `admin123`

## 📂 Structure du projet
- `/assets` : CSS, JS et images.
- `/config` : Paramètres globaux.
- `/controllers` : Logique de l'application.
- `/models` : Interaction avec la base de données.
- `/views` : Templates HTML/PHP.
- `/uploads` : Dossier des images produits téléchargées.
- `index.php` : Point d'entrée unique (Front Controller).

## 🛡️ Sécurité
- Utilisation de **PDO** avec requêtes préparées contre les injections SQL.
- Hashage des mots de passe avec **bcrypt** (`password_hash`).
- Sanitisation des entrées utilisateur.
- Sessions sécurisées.
