# Audit de sécurité

| Risque | Mesure dans le code | Fichier(s) | Statut |
|---|---|---|---|
| Injection SQL | Utilisation de requêtes sécurisées pour communiquer avec la base de données | Fichiers PHP | Vérifié |
| XSS | Vérification et sécurisation des données affichées sur les pages | Fichiers PHP | Vérifié |
| CSRF | Vérification des formulaires avant l'envoi des données | Fichiers PHP | À vérifier |
| Mots de passe | Protection des mots de passe des utilisateurs | `login.php` | À vérifier |
| Gestion des sessions | Vérification de la connexion des utilisateurs | Fichiers PHP | Vérifié |
| Contrôle d'accès | Accès aux fonctionnalités selon le type d'utilisateur (administrateur ou étudiant) | Fichiers PHP | Vérifié |
| Validation des données | Vérification des informations saisies dans les formulaires | Fichiers PHP | Vérifié |
| Erreurs système | Gestion des erreurs liées à la connexion à la base de données | Fichiers PHP | Vérifié |
| Accès non autorisé | Protection des pages réservées aux utilisateurs connectés | Fichiers PHP | Vérifié |