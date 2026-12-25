# UniBus – Gestion du transport universitaire

Application web de gestion du transport universitaire : lignes de bus vers le campus, abonnements des étudiants, bus et chauffeurs. Destinée à l'administration du transport de l'université et aux étudiants abonnés.

## Équipe
- Aya Anane — Développement PHP et gestion des fonctionnalités.
- Jennat El Wehabi — Gestion de la base de données MySQL.
- Asmaa Bil — Conception des interfaces et design du site web.
- Hanane Dakir — Tests, vérification et correction des erreurs.
## Fonctionnalités
- Visiteur : consulter les lignes, horaires, tarifs et places restantes (`public.php`).
- Étudiant connecté : consulter son profil et ses propres abonnements (statut, période, paiement).
- Administrateur : tableau de bord (statistiques, remplissage des lignes), gestion des étudiants, bus, chauffeurs, lignes et abonnements (ajout, modification, suppression, recherche, filtre par statut).
- Règles métier : une ligne ne peut pas dépasser la capacité de son bus ; un étudiant ne peut pas avoir deux abonnements actifs sur la même ligne ; un bus ou un chauffeur ne peut pas être affecté à deux lignes à la même heure.

## Installation (XAMPP)
1. Copier le dossier dans `htdocs/`.
2. Dans phpMyAdmin, créer la base `transport_univ` (interclassement utf8mb4_unicode_ci),
   puis importer `sql/base.sql`.
3. Vérifier les paramètres de connexion dans `includes/config.php`
   (ou créer `includes/config.local.php` à partir de `config.local.example.php`).
4. Ouvrir http://localhost/transport_univ/

## Comptes de test
| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@exemple.ma | admin123 |
| Membre (étudiant) | membre@exemple.ma | membre123 |

## Structure de la base de données
- `etudiants` : étudiants (CNE, nom, filière…).
- `users` : comptes de connexion, rôle `admin` ou `etudiant` (relation avec `etudiants` : un compte étudiant est lié à un étudiant).
- `chauffeurs` : conducteurs.
- `bus` : véhicules (capacité, état).
- `lignes` : lignes de transport (relation avec `bus` et `chauffeurs` : un bus et un chauffeur par ligne).
- `abonnements` : inscription d'un étudiant à une ligne (relation avec `etudiants` et `lignes` : 1-N de chaque côté).

## Sécurité
Mesures mises en place : requêtes préparées (PDO), échappement des sorties (`htmlspecialchars`), jetons CSRF sur tous les formulaires (suppressions en POST), mots de passe hachés (`password_hash`), régénération de l'identifiant de session à la connexion, contrôle d'accès par rôle, liste blanche pour les noms de tables, secrets de configuration hors dépôt (voir AUDIT.md).
## Usage de l'IA
Technologies utilisées : PHP et MySQL.

Objectif : Développer une application web de gestion du transport universitaire.

Travail effectué : Création des fonctionnalités de gestion, connexion à la base de données, organisation et affichage des informations.

Ce que nous avons appris : Nous avons appris à développer une application web dynamique avec PHP, à gérer une base de données MySQL et à corriger les erreurs rencontrées pendant le développement.

## Limites et améliorations possibles
- Pas de limitation des tentatives de connexion (force brute) ni de changement de mot de passe.
- Pas d'inscription en ligne pour les étudiants : seul l'administrateur crée les abonnements.
- Pas de HTTPS en local (à activer en production).
- Pas de gestion des arrêts intermédiaires ni de paiement en ligne.
