# CreaTicket 🎫

> Application web de gestion de ticketing développée avec Laravel 11, permettant à une agence ou une ESN de gérer les demandes clients, le suivi du temps et la facturation associée.

---

## Sommaire

- [Présentation](#présentation)
- [Fonctionnalités](#fonctionnalités)
- [Technologies](#technologies)
- [Architecture](#architecture)
- [Base de données](#base-de-données)
- [Installation](#installation)
- [Utilisation](#utilisation)
- [API REST](#api-rest)
- [Rôles & Permissions](#rôles--permissions)
- [Comptes de test](#comptes-de-test)

---

## Présentation

CreaTicket est un outil de gestion de ticketing centralisé, conçu pour les sociétés de services (ESN, agences web, sociétés de conseil). Il permet de suivre l'ensemble du cycle de vie d'une demande client, depuis la création du ticket jusqu'à sa validation et facturation.

L'application repose sur une architecture **MVC** avec Laravel, une base de données **SQLite**, et expose une **API REST** consommée en JavaScript côté client pour une expérience sans rechargement de page.

---

## Fonctionnalités

### 👥 Gestion des utilisateurs
- Inscription et connexion avec validation des formulaires
- 3 rôles distincts : **Administrateur**, **Collaborateur**, **Client**
- Un utilisateur client est obligatoirement rattaché à une entreprise cliente
- Protection des routes par middleware selon le rôle

### 🏢 Gestion des clients
- Chaque client représente une entreprise externe
- Un client peut avoir plusieurs projets associés
- Les utilisateurs de type "client" ne voient que les données de leur entreprise

### 📁 Gestion des projets
- Création, affichage et suppression de projets
- Association à un client et à des collaborateurs (relation many-to-many)
- Définition du contrat : heures incluses, taux horaire, dates de début et fin
- Calcul automatique des **heures consommées** (tickets inclus)
- Calcul automatique des **heures hors forfait** (tickets facturables)
- Barre de progression du contrat en temps réel

### 🎫 Gestion des tickets
- Création de tickets **sans rechargement de page** via l'API REST et `fetch()`
- Chaque ticket possède :
  - Un titre et une description
  - Un statut : `Nouveau`, `En cours`, `En attente`, `Terminé`, `À valider`, `Validé`, `Refusé`
  - Une priorité : `Basse`, `Moyenne`, `Haute`, `Urgent`
  - Un type : `Inclus au contrat` ou `Facturable en supplément`
  - Un temps estimé
- Suppression avec cascade sur les entrées de temps associées

### ⏱️ Suivi du temps
- Ajout d'entrées de temps sur chaque ticket (durée, date, commentaire)
- Agrégation automatique du temps passé par ticket
- Répercussion sur le contrat du projet
- Barre de progression temps estimé vs temps consommé

### ✅ Validation client
- Les tickets facturables passent par une validation obligatoire du client
- Le client peut accepter ou refuser la facturation

---

## Technologies

| Technologie | Usage | Version |
|---|---|---|
| Laravel | Framework PHP back-end (MVC) | 11.x |
| PHP | Langage back-end | 8.3+ |
| SQLite | Base de données | 3.x |
| Eloquent ORM | Gestion des modèles et relations | inclus Laravel |
| Blade | Moteur de templates Laravel | inclus Laravel |
| JavaScript Vanilla | Validation formulaires, fetch API | ES6+ |
| CSS / Flexbox | Mise en page et styles | CSS3 |

---

## Architecture

```
creaticket/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php        # Connexion, inscription, déconnexion
│   │   │   ├── DashboardController.php   # Page d'accueil avec projets filtrés par rôle
│   │   │   ├── ProjectController.php     # CRUD projets + gestion collaborateurs
│   │   │   ├── TicketController.php      # CRUD tickets + endpoints API REST
│   │   │   └── SettingsController.php    # Paramètres de l'application
│   │   └── Middleware/
│   │       └── CheckRole.php             # Restriction d'accès par rôle utilisateur
│   └── Models/
│       ├── User.php                      # Utilisateur avec rôle et relation client
│       ├── Client.php                    # Entreprise cliente
│       ├── Project.php                   # Projet avec calculs d'heures
│       ├── Ticket.php                    # Ticket avec calcul du temps consommé
│       └── TimeEntry.php                 # Entrée de temps sur un ticket
├── database/
│   ├── migrations/                       # Structure des tables
│   └── seeders/
│       └── DatabaseSeeder.php            # Données de test (clients, projets, tickets)
├── routes/
│   ├── web.php                           # Routes web protégées par auth et rôle
│   └── api.php                           # Endpoints API REST
├── resources/
│   └── views/
│       ├── auth/                         # login.blade.php, register.blade.php, lostpswd.blade.php
│       ├── layouts/
│       │   └── app.blade.php             # Layout principal partagé
│       ├── projects/
│       │   ├── create.blade.php          # Formulaire création projet
│       │   └── show.blade.php            # Détail projet + tableau tickets
│       ├── tickets/
│       │   ├── create.blade.php          # Formulaire création ticket (page dédiée)
│       │   └── show.blade.php            # Détail ticket + suivi du temps
│       ├── dashboard.blade.php           # Tableau de bord avec cartes projets
│       ├── profile.blade.php             # Profil utilisateur
│       └── settings.blade.php            # Paramètres de l'organisation
└── public/
    ├── css/
    │   └── styles.css                    # Styles globaux
    └── js/
        ├── LogIn.js                      # Validation formulaire connexion
        ├── SignIn.js                     # Validation formulaire inscription
        ├── ticket-api.js                 # Création tickets via fetch() sans rechargement
        ├── dashboard.js                  # Recherche en temps réel sur le dashboard
        ├── details-filter.js             # Filtres sur la page projet
        └── ticket-form.js                # Validation formulaire ticket
```

---

## Base de données

### Schéma des relations

```
users ──────────────────────────────────────────┐
├── role = admin                                 │
├── role = collaborateur                         │
└── role = client ──────────────────────────────┤
                                                 ▼
                                            clients
                                                 │
                                                 ▼
                                           projects
                                                 │
                              ┌──────────────────┘
                              │
                    project_user (pivot)
                    ├── project_id
                    └── user_id (collaborateurs)
                              │
                              ▼
                           tickets
                              │
                              ▼
                         time_entries
```

### Tables

| Table | Colonnes principales | Description |
|---|---|---|
| `users` | `name, email, password, role, client_id` | Utilisateurs de l'application |
| `clients` | `nom, contact, email` | Entreprises clientes |
| `projects` | `client_id, titre, heures_contrat, taux_horaire, date_debut, date_fin` | Projets associés aux clients |
| `project_user` | `project_id, user_id` | Table pivot collaborateurs ↔ projets |
| `tickets` | `project_id, user_id, titre, statut, priorite, type, temps_estime` | Demandes sur les projets |
| `time_entries` | `ticket_id, user_id, duree, date, commentaire` | Temps passé sur les tickets |

---

## Installation

### Prérequis

- **PHP 8.3+** avec les extensions `pdo_sqlite` et `sqlite3` activées
- **Composer** installé
- **MAMP**, **XAMPP** ou PHP accessible en ligne de commande

> ⚠️ Si tu utilises MAMP sur Windows, vérifie que `extension=pdo_sqlite` et `extension=sqlite3` sont bien décommentées dans ton `php.ini` (`C:\MAMP\bin\php\php8.3.x\php.ini`).

### Étapes

**1. Cloner le dépôt**
```bash
git clone https://github.com/votre-repo/creaticket.git
cd creaticket
```

**2. Installer les dépendances PHP**
```bash
composer install
```

**3. Configurer l'environnement**
```bash
cp .env.example .env
```

Ouvre `.env` et configure la connexion SQLite :
```env
DB_CONNECTION=sqlite
# Commenter ou supprimer les lignes suivantes :
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

**4. Créer le fichier de base de données**
```bash
# Mac / Linux
touch database/database.sqlite

# Windows (PowerShell)
New-Item database/database.sqlite
```

**5. Générer la clé applicative**
```bash
php artisan key:generate
```

**6. Lancer les migrations et les données de test**
```bash
php artisan migrate:fresh --seed
```

**7. Démarrer le serveur**
```bash
php artisan serve
```

L'application est accessible sur **http://127.0.0.1:8000**

---

## Utilisation

### Se connecter
Rends-toi sur **http://127.0.0.1:8000** et connecte-toi avec un des comptes de test ci-dessous.

### Créer un projet (Admin uniquement)
Depuis le dashboard, clique sur **"Créer un projet"**, remplis le formulaire avec le client, les heures du contrat, le taux horaire et les dates.

### Créer un ticket
Depuis la page d'un projet, clique sur **"+ Nouveau Ticket"**. Le formulaire apparaît directement sur la page et le ticket est ajouté au tableau **sans rechargement** grâce à l'API REST.

### Suivre le temps
Depuis la page d'un ticket, utilise le formulaire **"Ajouter du temps"** dans la sidebar pour enregistrer des entrées de temps avec durée et date.

### Réinitialiser la base de données
```bash
php artisan migrate:fresh --seed
```

---

## API REST

L'API est accessible sous le préfixe `/api/`.

| Méthode | Endpoint | Description |
|---|---|---|
| `GET` | `/api/tickets` | Liste tous les tickets (filtres : `statut`, `priorite`, `type`) |
| `POST` | `/api/tickets` | Crée un nouveau ticket |
| `GET` | `/api/projects/{id}/tickets` | Liste les tickets d'un projet |

### Exemple de requête POST

```javascript
fetch('/api/tickets', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
    },
    body: JSON.stringify({
        project_id: 1,
        user_id: 1,
        titre: 'Correction bug affichage',
        statut: 'nouveau',
        priorite: 'haute',
        type: 'inclus',
        temps_estime: 2.5
    })
})
.then(res => res.json())
.then(ticket => console.log(ticket));
```

---

## Rôles & Permissions

| Fonctionnalité | Client | Collaborateur | Admin |
|---|:---:|:---:|:---:|
| Voir ses projets uniquement | ✅ | ❌ | ❌ |
| Voir tous les projets | ❌ | ✅ | ✅ |
| Créer un projet | ❌ | ❌ | ✅ |
| Supprimer un projet | ❌ | ❌ | ✅ |
| Créer un ticket | ❌ | ✅ | ✅ |
| Supprimer un ticket | ❌ | ❌ | ✅ |
| Enregistrer du temps | ❌ | ✅ | ✅ |
| Valider un ticket facturable | ✅ | ❌ | ✅ |
| Accéder aux paramètres | ❌ | ❌ | ✅ |

---

## Comptes de test

Les comptes suivants sont créés automatiquement par le seeder (`php artisan migrate:fresh --seed`) :

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | jean@creaticket.com | password |
| Collaborateur | marie@creaticket.com | password |
| Client (Entreprise Alpha) | alice@alpha.com | password |

---

## Étapes du TP

Ce projet a été développé progressivement en suivant les étapes du module :

| Étape | Sujet | Statut |
|---|---|---|
| 1 | HTML / CSS — Pages statiques | ✅ |
| 2 | JavaScript — Validation formulaires et interactivité | ✅ |
| 3 | PHP — Traitement serveur | ✅ |
| 4 | SQL — Base de données relationnelle | ✅ |
| 5 | Laravel — Architecture MVC, routes, vues Blade | ✅ |
| 6 | Laravel + BDD — CRUD complet avec Eloquent | ✅ |
| 7 | API REST — Endpoints JSON + consommation fetch() | ✅ |
| 8 | Authentification, rôles et sécurité | ✅ |

---

*CreaTicket — TP Fil Rouge*