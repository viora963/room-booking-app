<hr>

<div align="center">

<h1 align="center">📅 RoomBook</h1>

</div>

<pre align="center">Application web PHP/MySQL de gestion des réservations de salles pour un établissement scolaire ou universitaire.</pre>

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4) ![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479a1) ![License](https://img.shields.io/badge/licence-p%C3%A9dagogique-blue)

RoomBook permet à des étudiants et professeurs de réserver des salles (cours, TP, réunion, amphithéâtre), avec validation par un administrateur, détection automatique des conflits horaires, et un tableau de bord différencié par rôle (administrateur / professeur / étudiant). Le projet est écrit en PHP procédural simple (sans framework), avec PDO et requêtes préparées, pensé pour être lisible et facile à maintenir dans un cadre pédagogique.

## Fonctionnalités

* 🔐 Authentification par session (inscription, connexion, déconnexion) avec mots de passe hashés (`password_hash` / `password_verify`)
* 📋 CRUD complet des réservations, avec détection automatique des chevauchements horaires sur une même salle
* 4 statuts de réservation : `en_attente`, `confirmee`, `refusee`, `annulee`
* 🏛️ CRUD des salles (capacité, localisation, type, équipements) réservé à l'administrateur
* 👥 Gestion des utilisateurs (admin) avec comptage des réservations par utilisateur
* ⚙️ Profil personnel avec bannière adaptée au rôle, modification des informations et changement de mot de passe
* 📊 Statistiques : total de réservations, salle et créneau les plus demandés, répartition par statut, top 10 utilisateurs
* 🔎 Recherche en direct dans les tableaux (JavaScript vanilla)

## Sommaire

* [Démarrage rapide](#démarrage-rapide)
* [Comptes de démonstration](#comptes-de-démonstration)
* [Règles métier](#règles-métier)
* [Structure du projet](#structure-du-projet)
* [Sécurité](#sécurité)
* [Limites connues](#limites-connues)
* [Licence](#licence)
* [Support](#support)

## Démarrage rapide

### Prérequis

* Apache + PHP 7.4+ (testé avec PHP 8.3)
* MySQL ou MariaDB
* Un environnement tout-en-un comme XAMPP, WAMP ou MAMP (recommandé pour un usage local)

### Installation

1. Copiez le dossier du projet dans le répertoire web de votre serveur :
   * `xampp/htdocs/` (XAMPP)
   * `wamp/www/` (WAMP)
   * `MAMP/htdocs/` (MAMP)
2. Démarrez Apache et MySQL depuis le panneau de contrôle de votre stack.
3. Ouvrez **phpMyAdmin** (`http://localhost/phpmyadmin`), onglet **Importer**, et chargez `database/roombook.sql`. Cela crée la base `roombook` et insère les salles, utilisateurs et réservations de démonstration.
4. Ouvrez `config/database.php` et adaptez les identifiants à votre environnement :

   ```php
   $host   = "localhost";
   $port   = "3307";   // souvent 3306 selon votre installation
   $dbname = "roombook";
   $user   = "root";
   $pass   = "";
   ```

### Lancer l'application

Ouvrez votre navigateur à l'adresse correspondant à votre dossier, par exemple :

```
http://localhost/roomBook/
```

Vous serez automatiquement redirigé vers la page de connexion (ou vers vos réservations si déjà connecté).

## Comptes de démonstration

Tous les comptes utilisent le mot de passe : **`password`**

| Rôle           | Email                     |
|----------------|---------------------------|
| Administrateur | `admin@roombook.com`      |
| Professeur     | `prof@roombook.com`       |
| Étudiant       | `etudiant@roombook.com`   |

## Règles métier

| Règle | Implémentation |
|-------|----------------|
| Un client ne peut pas forcer le statut d'une réservation | Toujours `en_attente` à la création (`actions/store.php`) |
| Un client ne peut modifier/supprimer que ses propres réservations | Vérifié dans `actions/update.php` et `actions/delete.php` |
| Les heures de fin doivent être postérieures aux heures de début | Vérifié dans `actions/store.php` et `actions/update.php` |
| Pas de chevauchement horaire sur une même salle | Requête anti-conflit (`heure_debut < ? AND heure_fin > ?`) |
| Les réservations ne peuvent pas être faites dans le passé | Vérifié côté serveur + attribut `min` HTML5 |
| L'admin ne peut pas se supprimer lui-même | Vérifié dans `actions/user_delete.php` |
| Suppression d'une salle → suppression en cascade de ses réservations | `ON DELETE CASCADE` |
| Suppression d'un utilisateur → ses réservations passées gardent `utilisateur_id = NULL` | `ON DELETE SET NULL` |

## Structure du projet

```
roomBook/
├── index.php              → Point d'entrée (redirection selon session)
├── config/                → Connexion PDO (database.php) et config
├── auth/                  → Connexion, inscription, déconnexion, guards de rôle
├── pages/                 → Pages connectées (réservations, salles, utilisateurs, profil, stats)
├── actions/               → Traitement des formulaires (create/update/delete)
├── includes/              → Header et footer communs
├── assets/                → CSS et JS (recherche en direct)
└── database/roombook.sql  → Schéma + données de démonstration
```

## Sécurité

* ✅ Requêtes préparées (PDO) sur l'ensemble des requêtes SQL
* ✅ `password_hash` / `password_verify` pour les mots de passe
* ✅ `session_regenerate_id` à la connexion
* ✅ `htmlspecialchars` sur toutes les sorties utilisateur
* ✅ Vérification de rôle sur chaque page protégée (`auth/guard.php`, `auth/guard_admin.php`)
* ✅ Vérification de propriété avant modification/suppression d'une réservation

## Limites connues

* Le dépôt contient un second squelette de code inachevé (`app/`, `api/`, `public/`) qui n'est référencé par aucune page active — il peut être supprimé sans impact.
* Aucune protection CSRF n'est en place sur les formulaires ; à ajouter avant un déploiement en production.
* `hash_generator.php` (racine) est un outil de développement à retirer avant mise en production.

## Licence

Projet pédagogique — libre d'utilisation et de modification.

## Support

Projet réalisé dans le cadre d'un mini-projet PHP/MySQL (CRUD complet, authentification, profils différenciés). Pour toute question, contactez l'auteur du dépôt.