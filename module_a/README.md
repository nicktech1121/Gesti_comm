# MODULE A – APPROVISIONNEMENT
## Système de Gestion Commerciale – Architecture MVC PHP OO

---

## ARCHITECTURE DU PROJET

```
module_a/
├── app/
│   ├── Controllers/
│   │   ├── BonCommandeController.php    ← BC fournisseur (CRUD + impression)
│   │   ├── BonReceptionController.php   ← Réceptions (création, validation stock)
│   │   ├── FactureFournController.php   ← Factures + règlements + reçus
│   │   ├── OtherControllers.php         ← EntreeDon, BonEntree, EtatAchat
│   │   └── DashboardController.php      ← Tableau de bord
│   ├── Core/
│   │   ├── Autoloader.php               ← Chargement automatique des classes (PSR-4)
│   │   ├── Controller.php               ← Contrôleur de base (render, redirect, auth)
│   │   ├── Database.php                 ← Singleton PDO PostgreSQL
│   │   ├── Model.php                    ← Modèle de base (CRUD, soft-delete, paginate)
│   │   ├── Router.php                   ← Routeur query-string
│   │   └── helpers.php                  ← Fonctions utilitaires (money, fmtDate, url…)
│   ├── Models/
│   │   ├── BonCommande.php
│   │   ├── BonReception.php
│   │   ├── EntreeDon.php
│   │   ├── FactureFourn.php             ← Contient aussi ReglementFourn
│   │   └── SharedModels.php             ← Fournisseur, Produit, Banque, BonEntree, EtatAchat
│   └── Views/
│       ├── layouts/
│       │   ├── main.php                 ← Layout principal avec sidebar
│       │   └── print.php                ← Layout impression
│       ├── approvisionnement/
│       │   ├── dashboard.php
│       │   ├── bc/     (index, form, detail, print)
│       │   ├── br/     (index, form, detail, print)
│       │   ├── facture/(index, form, detail, print, recu_print)
│       │   ├── don/    (index, form, detail)
│       │   ├── be/     (index, detail, print)
│       │   └── etat/   (par_jour, annuel, print_jour, print_annuel)
│       └── errors/404.php
├── config/
│   ├── app.php                          ← Config générale
│   └── database.php                     ← Paramètres PostgreSQL
├── public/
│   ├── index.php                        ← POINT D'ENTRÉE UNIQUE (Front Controller)
│   ├── .htaccess
│   ├── css/
│   │   ├── app.css                      ← Styles principaux
│   │   └── print.css                    ← Styles impression
│   └── js/app.js
└── README.md
```

---

## PRÉREQUIS

- **XAMPP** avec PHP 8.1+ et Apache
- **PostgreSQL 14+** (installé séparément, pas celui de XAMPP)
- Extension PHP `pdo_pgsql` activée
- La base de données `gestion_commerciale` créée avec le script `schema_complet.sql`

---

## DÉPLOIEMENT SUR XAMPP – ÉTAPE PAR ÉTAPE

### ÉTAPE 1 – Créer la base de données PostgreSQL

1. Ouvrir pgAdmin ou psql
2. Créer la base :
   ```sql
   CREATE DATABASE gestion_commerciale
     ENCODING 'UTF8'
     LC_COLLATE = 'fr_FR.UTF-8'
     LC_CTYPE   = 'fr_FR.UTF-8'
     TEMPLATE template0;
   ```
3. Exécuter le script SQL complet :
   ```bash
   psql -U postgres -d gestion_commerciale -f schema_complet.sql
   ```

### ÉTAPE 2 – Activer l'extension PDO PostgreSQL dans PHP

1. Ouvrir `C:\xampp\php\php.ini`
2. Trouver et décommenter ces lignes (retirer le `;` en début de ligne) :
   ```ini
   extension=pdo_pgsql
   extension=pgsql
   ```
3. Redémarrer Apache depuis le panneau XAMPP

**Vérification :**
Créer un fichier `test.php` dans `C:\xampp\htdocs\` :
```php
<?php phpinfo(); ?>
```
Ouvrir `http://localhost/test.php` et chercher "pdo_pgsql" → doit apparaître.

### ÉTAPE 3 – Copier le module dans XAMPP

Copier le dossier `module_a/` dans :
```
C:\xampp\htdocs\module_a\
```

Structure finale attendue :
```
C:\xampp\htdocs\
└── module_a\
    ├── app\
    ├── config\
    └── public\
            └── index.php   ← point d'entrée
```

### ÉTAPE 4 – Configurer la base de données

Éditer `config/database.php` :
```php
return [
    'host'     => 'localhost',
    'port'     => '5432',
    'dbname'   => 'gestion_commerciale',
    'user'     => 'postgres',
    'password' => 'VOTRE_MOT_DE_PASSE_POSTGRES',  // ← MODIFIER ICI
];
```

### ÉTAPE 5 – Vérifier la BASE_URL

Dans `public/index.php`, vérifier :
```php
define('BASE_URL', 'http://localhost/module_a/public');
```
Si votre XAMPP tourne sur un autre port (ex: 8080) :
```php
define('BASE_URL', 'http://localhost:8080/module_a/public');
```

### ÉTAPE 6 – Accéder à l'application

Ouvrir dans le navigateur :
```
http://localhost/module_a/public/index.php
```

---

## TESTER LES FONCTIONNALITÉS

### Parcours de test complet (dans l'ordre) :

1. **Tableau de bord** → `index.php` (vérifier les KPIs)

2. **Créer un fournisseur** → Passer par le Module C (Structure)
   *Ou insérer manuellement en SQL :*
   ```sql
   INSERT INTO structure.fournisseurs (code, raison_sociale, telephone)
   VALUES ('F001', 'Société Test SARL', '+237 600 000 000');
   ```

3. **Créer une famille + produit** :
   ```sql
   INSERT INTO structure.familles_produits (code, libelle)
   VALUES ('MED', 'Médicaments');

   INSERT INTO structure.produits (famille_id, code, designation, prix_achat, prix_vente, stock_min)
   VALUES (1, 'PARA500', 'Paracétamol 500mg', 500, 700, 100);
   ```

4. **Bon de commande** :
   - Menu → "Bons de commande" → "Nouveau"
   - Choisir fournisseur, ajouter lignes, sauvegarder
   - Cliquer "Confirmer"

5. **Bon de réception** :
   - Menu → "Réceptions" → "Nouvelle réception" (ou depuis le détail du BC)
   - Saisir les quantités reçues
   - Cliquer "Valider & Mettre à jour le stock"
   - → Stock mis à jour automatiquement

6. **Facture fournisseur** :
   - Depuis le détail du BR validé → "Créer la facture fournisseur"
   - Entrer date, échéance → Créer

7. **Règlement** :
   - Depuis le détail de la facture → formulaire règlement en bas
   - Choisir mode paiement, montant → Enregistrer

8. **Entrée par don** :
   - Menu → "Entrées par don" → "Nouvelle entrée par don"
   - Sélectionner produit, quantité, donateur → Enregistrer
   - → Stock mis à jour automatiquement + Bon d'entrée créé

9. **États** :
   - Menu → "Achats par jour" → saisir période → Afficher → Imprimer
   - Menu → "Achats annuels" → sélectionner année → Afficher

---

## FUSION AVEC LES AUTRES MODULES

### Points de fusion identifiés :

| Ce que le Module A utilise | Module source | Action à la fusion |
|---|---|---|
| `utilisateurs.utilisateurs` | Module D | Remplacer la session de test par le système d'auth du Module D |
| `structure.fournisseurs` | Module C | Déjà partagé via schéma `structure` |
| `structure.produits` | Module C | Déjà partagé via schéma `structure` |
| `structure.banques` | Module C | Déjà partagé via schéma `structure` |
| `audit.fn_soft_delete()` | Transversal | Déjà dans le schéma `audit` |

### Supprimer la session de test (index.php) :
Lors de la fusion avec le Module D, supprimer ce bloc dans `public/index.php` :
```php
// À supprimer lors de la fusion avec le Module D
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    ...
}
```
Et le remplacer par une redirection vers le contrôleur d'authentification du Module D.

---

## SÉCURITÉ (rappel pour un contexte réseau/cybersécurité)

- ✅ Requêtes préparées PDO → protection contre les injections SQL
- ✅ `htmlspecialchars()` sur tout affichage → protection XSS
- ✅ Soft-delete avec sérialisation XML → traçabilité complète
- ✅ Contrôle des droits par permission (`requireDroit()`) avant chaque action
- ✅ `.htaccess` bloque l'accès direct à `app/` et `config/`
- ✅ Aucun mot de passe ou secret dans le code versionnable
- ⚠️ En production : activer HTTPS, désactiver `debug`, hacher les mots de passe (bcrypt déjà dans le schéma)

---

## VERSIONS UTILISÉES

- PHP 8.1+
- PostgreSQL 14+
- Bootstrap 5.3.3
- Bootstrap Icons 1.11.3
- Polices Google : Inter + JetBrains Mono
