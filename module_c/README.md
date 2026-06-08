# MODULE C – STRUCTURE (Base Pivot)
## Système de Gestion Commerciale – Architecture MVC PHP OO

---

## RÔLE CRITIQUE DU MODULE C

Le Module C est la **base pivot** partagée par tous les modules.
Il gère les référentiels utilisés par les Modules A et B :
- Produits et familles → utilisés par A (approvisionnement) et B (ventes)
- Fournisseurs → utilisés par A
- Clients → utilisés par B
- Banques → utilisées par A et B pour les règlements
- Stock → mis à jour par A (entrées) et B (sorties)

**Le Module C doit être déployé EN PREMIER.**

---

## FONCTIONNALITÉS

| Fonctionnalité | Route |
|---|---|
| Tableau de bord + alertes stock | `?controller=dashboard` |
| Familles de produits (CRUD) | `?controller=familleproduit` |
| Produits (CRUD + fractionnement) | `?controller=produit` |
| Liste produits par famille | `?controller=produit&action=parfamille&famille_id=X` |
| Tableau de bord stock | `?controller=produit&action=stock` |
| Impression liste produits | `?controller=produit&action=imprimerliste` |
| Fournisseurs (CRUD) | `?controller=fournisseur` |
| Clients (CRUD) | `?controller=client` |
| Catégories clients | `?controller=client&action=categories` |
| Banques (CRUD) | `?controller=banque` |
| Versements en banque | `?controller=versement` |
| État versements par période | `?controller=versement&action=etatperiode` |

---

## DÉPLOIEMENT XAMPP

### 1. Prérequis
- XAMPP PHP 8.1+ avec `pdo_pgsql` activé
- `AllowOverride All` dans `httpd.conf`
- PostgreSQL avec `schema_complet.sql` déjà exécuté

### 2. Copier
```
C:\xampp\htdocs\module_c\
```

### 3. Configurer BD
Modifier `config/database.php` → mot de passe PostgreSQL.

### 4. Charger les données de test
```bash
psql -U postgres -d gestion_commerciale -f database/seed_test.sql
```

### 5. Vérifier
```
http://localhost/module_c/public/diagnostic.php
```

### 6. Accéder
```
http://localhost/module_c/public/index.php
```

---

## SCÉNARIO DE TEST COMPLET

| Étape | Action | Résultat attendu |
|---|---|---|
| 1 | Tableau de bord | Stats visibles, alertes stock si besoin |
| 2 | Créer une famille | Code: TEST, Libellé: Test |
| 3 | Créer un produit STANDARD | Dans la famille TEST |
| 4 | Créer un produit FRACTIONNE | Ex: Boîte de 1000 comprimés |
| 5 | Ajouter règle fractionnement | 1 boîte = 1000 comprimés |
| 6 | Effectuer fractionnement | Stock boîte ↓, stock comprimés ↑ |
| 7 | Liste par famille | Voir tous les produits de TEST |
| 8 | Créer fournisseur | Vérifier unicité du code |
| 9 | Créer client + catégorie | Attribuer une catégorie avec remise |
| 10 | Créer banque | Puis enregistrer un versement |
| 11 | État versements | Sélectionner période, imprimer |
| 12 | Imprimer liste produits | Toutes familles ou une famille |

---

## SÉCURITÉ
- ✅ PDO préparées – protection injection SQL
- ✅ `e()` sur tous les affichages – protection XSS
- ✅ `requireDroit()` sur chaque action sensible
- ✅ Transactions PDO sur fractionnement
- ⚠️ Supprimer `diagnostic.php` en production
