-- =============================================================================
-- DONNÉES DE TEST – MODULE B (Gestion des Ventes)
-- À exécuter APRÈS schema_complet.sql ET seed_test.sql du Module A
-- Base : gestion_commerciale
-- =============================================================================

-- Catégories clients (si pas déjà insérées par Module A seed)
INSERT INTO structure.categories_clients (code, libelle, remise_taux) VALUES
  ('HOSP',  'Hôpital / Clinique',    5.00),
  ('PHARM', 'Pharmacie',             3.00),
  ('PART',  'Particulier',           0.00),
  ('ONG',   'ONG / Association',     8.00),
  ('GROS',  'Grossiste',            10.00)
ON CONFLICT (code) DO NOTHING;

-- Clients
INSERT INTO structure.clients
    (categorie_id, code, raison_sociale, nom_contact, adresse, ville, telephone, email, nif, rc, plafond_credit)
VALUES
  ((SELECT id FROM structure.categories_clients WHERE code='HOSP'),
   'C001', 'Hôpital Central de Yaoundé', 'Service Pharmacie',
   'Rue de Nlongkak, BP 1', 'Yaoundé', '+237 222 23 40 00', 'pharma@hopcentral.cm',
   'P-C001-2020', 'RC-YDE-C001', 5000000),

  ((SELECT id FROM structure.categories_clients WHERE code='PHARM'),
   'C002', 'Pharmacie de la Paix', 'M. Nkomo Jean',
   'Av. Ahidjo, BP 234', 'Yaoundé', '+237 222 11 55 66', 'contact@pharmpaix.cm',
   'P-C002-2019', 'RC-YDE-C002', 2000000),

  ((SELECT id FROM structure.categories_clients WHERE code='PHARM'),
   'C003', 'Pharmacie Moderne Douala', 'Mme Ekani Sophie',
   'Bd de la Liberté, BP 567', 'Douala', '+237 233 44 22 11', 'pharmaciemo@cm.cm',
   'P-C003-2021', 'RC-DLA-C003', 3000000),

  ((SELECT id FROM structure.categories_clients WHERE code='ONG'),
   'C004', 'Croix-Rouge Cameroun', 'Direction Nationale',
   'Rue Nachtigal, BP 631', 'Yaoundé', '+237 222 22 41 41', 'info@croixrouge.cm',
   'P-C004-2018', 'RC-YDE-C004', 10000000),

  ((SELECT id FROM structure.categories_clients WHERE code='PART'),
   'C005', 'Mbarga Pierre', NULL,
   'Quartier Melen', 'Yaoundé', '+237 677 88 99 00', NULL,
   NULL, NULL, 0)
ON CONFLICT (code) DO NOTHING;

-- S'assurer que les produits ont du stock (mis à jour par Module A)
-- Si le Module A seed n'a pas été joué, insérer directement
UPDATE structure.produits SET stock_actuel = 500 WHERE code = 'PARA500' AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 300 WHERE code = 'AMOX500' AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 200 WHERE code = 'IBUP400' AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 400 WHERE code = 'METF500' AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 100 WHERE code = 'SERC5'   AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 50  WHERE code = 'GANG10'  AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 300 WHERE code = 'SERC1'   AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 80  WHERE code = 'COTON100'AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 5   WHERE code = 'TENS01'  AND stock_actuel = 0;
UPDATE structure.produits SET stock_actuel = 200 WHERE code = 'GLUCSE50'AND stock_actuel = 0;

-- =============================================================================
-- Vérification
-- =============================================================================
SELECT 'Clients:' AS info, COUNT(*) AS n
FROM structure.clients WHERE supprime_le IS NULL
UNION ALL
SELECT 'Produits avec stock > 0:', COUNT(*)
FROM structure.produits WHERE stock_actuel > 0 AND supprime_le IS NULL
UNION ALL
SELECT 'Compteurs ventes:', COUNT(*)
FROM structure.compteurs
WHERE code IN ('BC_CLIENT','BL_CLIENT','FACT_CLIENT','BON_SORTIE','RECU_CLIENT');
