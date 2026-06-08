# Module D — Gestion des Utilisateurs
**GestiCom · Système de gestion commerciale**

---

## Description

Module D est le module de **gestion des utilisateurs, groupes et droits d'accès** du projet GestiCom. Il est développé de manière autonome par une équipe de 3 personnes et peut être fusionné avec les modules A, B et C grâce à la base de données PostgreSQL multi-schémas partagée.

---

## Prérequis

| Logiciel | Version minimum |
|---|---|
| PHP | 8.1+ |
| Apache (XAMPP) | 2.4+ |
| PostgreSQL | 14+ (externe) |
| Extension PHP PDO | pdo_pgsql activé |
| mod_rewrite Apache | Activé |

---

## Installation sur XAMPP

### 1. Copier le module

```
C:\xampp\htdocs\module_d\
```

### 2. Activer mod_rewrite et pdo_pgsql

Dans `php.ini` (XAMPP) :
```ini
extension=pdo_pgsql
extension=pgsql
```

Dans `httpd.conf` ou `httpd-vhosts.conf` :
```apache
<Directory "C:/xampp/htdocs/module_d/public">
    AllowOverride All
    Require all granted
</Directory>
```

### 3. Configurer la base de données

Éditer `config/database.php` :
```php
'host'     => 'localhost',    // ou IP du serveur PostgreSQL
'port'     => '5432',
'dbname'   => 'gestion_commerciale',
'user'     => 'postgres',
'password' => 'votre_mot_de_passe',
```

### 4. Créer la base de données

```bash
psql -U postgres -f schema_complet.sql
psql -U postgres -d gestion_commerciale -f config/seed_test.sql
```

### 5. Accéder à l'application

```
http://localhost/module_d/public/
```

---

## Comptes par défaut

| Login | Mot de passe | Groupe |
|---|---|---|
| `admin` | `Admin@1234` | ADMINISTRATEUR |
| `kbenali` | `Test1234` | RESPONSABLE_APPRO |
| `lmansouri` | `Test1234` | RESPONSABLE_VENTES |
| `sboudiaf` | `Test1234` | CAISSIER |

---

## Routes disponibles

| Méthode | Route | Contrôleur | Action | Droit requis |
|---|---|---|---|---|
| GET | `/login` | AuthController | loginForm | — |
| POST | `/login` | AuthController | login | — |
| GET | `/logout` | AuthController | logout | AUTH |
| GET | `/dashboard` | DashboardController | index | AUTH |
| GET | `/utilisateurs` | UtilisateurController | index | UTIL_USER_CRE |
| GET | `/utilisateurs/creer` | UtilisateurController | creerForm | UTIL_USER_CRE |
| POST | `/utilisateurs/creer` | UtilisateurController | creer | UTIL_USER_CRE |
| GET | `/utilisateurs/editer` | UtilisateurController | editerForm | UTIL_USER_CRE |
| POST | `/utilisateurs/editer` | UtilisateurController | editer | UTIL_USER_CRE |
| POST | `/utilisateurs/supprimer` | UtilisateurController | supprimer | UTIL_USER_CRE |
| POST | `/utilisateurs/restaurer` | UtilisateurController | restaurer | UTIL_USER_CRE |
| POST | `/utilisateurs/toggle-actif` | UtilisateurController | toggleActif | UTIL_USER_CRE |
| GET | `/utilisateurs/export-xml` | UtilisateurController | exportXml | UTIL_USER_CRE |
| GET | `/profil` | UtilisateurController | profil | AUTH |
| POST | `/profil/parametres` | UtilisateurController | sauvegarderParametres | UTIL_PARAMS_CHG |
| GET | `/journal` | UtilisateurController | journal | AUTH |
| GET | `/groupes` | GroupeController | index | UTIL_GROUPE_CRE |
| GET | `/groupes/creer` | GroupeController | creerForm | UTIL_GROUPE_CRE |
| POST | `/groupes/creer` | GroupeController | creer | UTIL_GROUPE_CRE |
| GET | `/groupes/editer` | GroupeController | editerForm | UTIL_GROUPE_CRE |
| POST | `/groupes/editer` | GroupeController | editer | UTIL_GROUPE_CRE |
| POST | `/groupes/supprimer` | GroupeController | supprimer | UTIL_GROUPE_CRE |
| POST | `/groupes/restaurer` | GroupeController | restaurer | UTIL_GROUPE_CRE |

---

## Architecture

```
module_d/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── GroupeController.php
│   │   └── UtilisateurController.php
│   ├── Core/
│   │   ├── Autoloader.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Model.php
│   │   └── Router.php
│   ├── Models/
│   │   ├── Groupe.php
│   │   └── Utilisateur.php
│   └── Views/
│       ├── layouts/
│       │   ├── main.php        ← Layout principal partagé
│       │   └── error.php
│       └── utilisateurs/
│           ├── login.php
│           ├── dashboard.php
│           ├── groupes/
│           │   ├── index.php
│           │   └── form.php
│           └── utilisateurs/
│               ├── index.php
│               ├── form.php
│               ├── profil.php
│               └── journal.php
├── config/
│   ├── app.php
│   ├── database.php
│   └── seed_test.sql
├── public/
│   ├── index.php     ← Point d'entrée unique
│   └── .htaccess
├── .htaccess
└── README.md
```

---

## Checklist de livraison ✅

- [x] Aucun DELETE SQL direct → uniquement `softDelete()` du modèle
- [x] Toutes les requêtes SQL préparées avec paramètres nommés PDO
- [x] Toutes les sorties HTML passées dans `e()` / `htmlspecialchars()`
- [x] Tous les accès contrôleurs protégés par `requireDroit('CODE')`
- [x] Tables SQL préfixées avec le schéma (`utilisateurs.*`)
- [x] Un seul namespace par fichier PHP
- [x] Variables de session : `$_SESSION['user_id']`, `['user']`, `['droits']`
- [x] Données de test dans `seed_test.sql` séparé de `schema_complet.sql`
- [x] Pas de modification du schéma SQL (ALTER TABLE, CREATE TABLE)
- [x] README documentant toutes les routes et dépendances

---

## Fusion avec les autres modules

Lors de la fusion des 4 modules :

1. Tous les modules partagent la **même base PostgreSQL** (`gestion_commerciale`)
2. Les `utilisateur_id` référencés dans les modules A, B, C pointent vers `utilisateurs.utilisateurs(id)`
3. La table `audit.corbeille` est commune à tous les modules
4. La session PHP utilise les mêmes clés : `$_SESSION['user_id']`, `$_SESSION['user']`, `$_SESSION['droits']`

---

*Module D · GestiCom v1.0 — Équipe 4*
