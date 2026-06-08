# MODULE B – GESTION DES VENTES
## Système de Gestion Commerciale – Architecture MVC PHP OO

---

## FONCTIONNALITÉS

| Fonctionnalité | Route |
|---|---|
| Tableau de bord | `?controller=dashboard&action=index` |
| Commandes client (CRUD) | `?controller=commandeclient` |
| Bons de livraison client | `?controller=bonlivraisonclient` |
| Factures client + règlements | `?controller=factureclient` |
| Vente comptant (caisse) | `?controller=ventecomptant` |
| Bons de sortie (périmés, pertes) | `?controller=bonsortie` |
| État ventes par jour | `?controller=etatvente&action=parjour` |
| État ventes annuel | `?controller=etatvente&action=annuel` |

---

## DÉPLOIEMENT XAMPP WINDOWS

### 1. Prérequis
- XAMPP PHP 8.1+ avec `pdo_pgsql` activé dans `php.ini`
- PostgreSQL avec `schema_complet.sql` déjà exécuté
- `AllowOverride All` dans `httpd.conf` (voir Module A README)

### 2. Copier dans htdocs
```
C:\xampp\htdocs\module_b\
```

### 3. Configurer la BD
Éditer `config/database.php` — changer le mot de passe.

### 4. Charger les données de test
```bash
psql -U postgres -d gestion_commerciale -f database/seed_test.sql
```
> Note : exécuter d'abord le seed du Module A (`module_a/database/seed_test.sql`)
> pour avoir les produits et fournisseurs.

### 5. Vérifier
```
http://localhost/module_b/public/diagnostic.php
```

### 6. Accéder à l'application
```
http://localhost/module_b/public/index.php
```

---

## SCÉNARIO DE TEST COMPLET

| Étape | Action | Résultat attendu |
|---|---|---|
| 1 | Tableau de bord | KPIs visibles, alertes stock |
| 2 | Commandes → Nouvelle | Créer commande pour C001, 50 Paracétamol |
| 3 | Détail commande → Confirmer | Statut → CONFIRME |
| 4 | Créer bon de livraison depuis la commande | Saisir 50 unités livrées |
| 5 | Détail BL → Valider | Stock décrémenté, statut commande → LIVRE_TOTAL |
| 6 | Créer facture depuis le BL | Type CREDIT, échéance dans 30 jours |
| 7 | Détail facture → Régler | Mode ESPECES, montant total |
| 8 | Imprimer reçu | Ticket de règlement |
| 9 | Vente comptant → Nouvelle vente | Sélectionner produits, saisir montant perçu, voir monnaie rendue |
| 10 | Bon de sortie → Nouveau | Motif PERIME, 5 unités Paracétamol |
| 11 | État ventes par jour | Sélectionner aujourd'hui → voir les ventes |
| 12 | Imprimer états | Vérifier les PDF/pages impression |

---

## POINTS DE FUSION AVEC LES AUTRES MODULES

| Dépendance | Module source | Ce qui est utilisé |
|---|---|---|
| `structure.clients` | Module C | Liste des clients dans formulaires |
| `structure.produits` | Module C | Catalogue + stock_actuel |
| `structure.fn_maj_stock()` | Module C | Décrémentation stock à chaque livraison/sortie |
| `structure.generer_numero()` | Module C | Numérotation automatique |
| `utilisateurs.utilisateurs` | Module D | `$_SESSION['user_id']` → agent |
| `utilisateurs.droits` | Module D | Contrôle d'accès `requireDroit()` |
| `audit.fn_soft_delete()` | Transversal | Suppression logique |

### Bloc à SUPPRIMER lors de la fusion (dans `public/index.php`) :
```php
// À SUPPRIMER – remplacer par l'auth du Module D
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    ...
}
```

---

## SÉCURITÉ
- ✅ Requêtes PDO préparées (protection injection SQL)
- ✅ `e()` = `htmlspecialchars()` sur tous les affichages (protection XSS)
- ✅ Vérification stock avant toute livraison ou vente
- ✅ Transactions PDO sur toutes les opérations multi-tables
- ✅ `requireDroit()` sur chaque action sensible
- ⚠️ Supprimer `diagnostic.php` en production
