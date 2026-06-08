-- =============================================================================
-- DONNÉES DE TEST – MODULE A (Approvisionnement)
-- À exécuter APRÈS schema_complet.sql
-- Base : gestion_commerciale
-- =============================================================================

-- Familles de produits
INSERT INTO structure.familles_produits (code, libelle, description) VALUES
  ('MED',   'Médicaments',       'Produits pharmaceutiques'),
  ('CONS',  'Consommables',      'Matériels à usage unique'),
  ('EQUIP', 'Équipements',       'Matériels durables'),
  ('ALIM',  'Alimentation',      'Produits alimentaires')
ON CONFLICT (code) DO NOTHING;

-- Unités de mesure (déjà dans le seed, mais au cas où)
INSERT INTO structure.unites_mesure (code, libelle) VALUES
  ('COMP', 'Comprimé'),
  ('FLAC', 'Flacon'),
  ('SERC', 'Seringue'),
  ('BOXA', 'Boîte de 100'),
  ('PERF', 'Poche de perfusion')
ON CONFLICT (code) DO NOTHING;

-- Produits
INSERT INTO structure.produits (famille_id, code, designation, unite_id, prix_achat, prix_vente, tva_taux, stock_min, stock_actuel, est_perissable) VALUES
  (1, 'PARA500',   'Paracétamol 500mg',           (SELECT id FROM structure.unites_mesure WHERE code='COMP'), 250,  400,  0, 500,  0, TRUE),
  (1, 'AMOX500',   'Amoxicilline 500mg caps',      (SELECT id FROM structure.unites_mesure WHERE code='COMP'), 120,  180,  0, 200,  0, TRUE),
  (1, 'IBUP400',   'Ibuprofène 400mg',             (SELECT id FROM structure.unites_mesure WHERE code='COMP'), 180,  280,  0, 300,  0, TRUE),
  (1, 'METF500',   'Metformine 500mg',             (SELECT id FROM structure.unites_mesure WHERE code='COMP'), 90,   140,  0, 400,  0, TRUE),
  (1, 'SERC5',     'Sérum physiologique 5mL',      (SELECT id FROM structure.unites_mesure WHERE code='FLAC'), 500,  750, 19, 100,  0, TRUE),
  (2, 'GANG10',    'Gants latex taille M (boîte)', (SELECT id FROM structure.unites_mesure WHERE code='BOXA'), 3500, 5000, 19, 20,   0, FALSE),
  (2, 'SERC1',     'Seringue 1mL stérile',         (SELECT id FROM structure.unites_mesure WHERE code='SERC'), 150,  220, 19, 500,  0, FALSE),
  (2, 'COTON100',  'Coton hydrophile 100g',        (SELECT id FROM structure.unites_mesure WHERE code='U'),    800,  1200, 0, 50,   0, FALSE),
  (3, 'TENS01',    'Tensiomètre digital',           (SELECT id FROM structure.unites_mesure WHERE code='U'),   45000,60000, 19, 2,   0, FALSE),
  (4, 'GLUCSE50',  'Glucose 50g sachet',            (SELECT id FROM structure.unites_mesure WHERE code='U'),   300,  450,  0, 100,  0, TRUE)
ON CONFLICT (code) DO NOTHING;

-- Fournisseurs
INSERT INTO structure.fournisseurs (code, raison_sociale, nom_contact, adresse, ville, telephone, email, nif, rc, delai_livraison) VALUES
  ('F001', 'PHARMA CENTRALE SARL',     'M. Nguema Jean',    'Rue de l''Hôpital, BP 1234', 'Yaoundé',   '+237 222 22 22 22', 'contact@pharmacentrale.cm',  'P-001-2020', 'RC-YDE-2020-001', 7),
  ('F002', 'MEDICAL SUPPLIES CM',      'Mme Biya Rose',     'Av. Kennedy, BP 567',        'Douala',    '+237 233 33 33 33', 'info@medicalsupplies.cm',    'P-002-2019', 'RC-DLA-2019-045', 14),
  ('F003', 'LABORATOIRE BIOTECHNIC',   'Dr. Abomo Pierre',  'Quartier Bastos, BP 890',    'Yaoundé',   '+237 244 44 44 44', 'labo@biotechnic.cm',          'P-003-2021', 'RC-YDE-2021-012', 5),
  ('F004', 'MEDIMAT EQUIPEMENTS',      'M. Fotso Claude',   'Zone Industrielle, BP 321',  'Bafoussam', '+237 233 11 11 11', 'medimat@equip.cm',            'P-004-2018', 'RC-BFS-2018-007', 21)
ON CONFLICT (code) DO NOTHING;

-- Banques
INSERT INTO structure.banques (code, nom, adresse, telephone) VALUES
  ('SCB',  'Société Commerciale de Banque', 'Av. du Général de Gaulle, Yaoundé', '+237 222 11 11 11'),
  ('BICEC','BICEC',                         'Rue Joffre, Yaoundé',               '+237 222 22 33 33'),
  ('UBA',  'United Bank for Africa',        'Av. Kennedy, Douala',               '+237 233 44 44 44')
ON CONFLICT (code) DO NOTHING;

-- Catégories clients (pour Module B)
INSERT INTO structure.categories_clients (code, libelle, remise_taux) VALUES
  ('HOSP',  'Hôpital / Clinique',  5.00),
  ('PHARM', 'Pharmacie',           3.00),
  ('PART',  'Particulier',         0.00),
  ('ONG',   'ONG / Association',   8.00)
ON CONFLICT (code) DO NOTHING;

-- Un client test (pour Module B)
INSERT INTO structure.clients (categorie_id, code, raison_sociale, nom_contact, ville, telephone)
VALUES (
  (SELECT id FROM structure.categories_clients WHERE code='HOSP'),
  'C001', 'Hôpital Central de Yaoundé', 'Administration', 'Yaoundé', '+237 222 23 40 00'
) ON CONFLICT (code) DO NOTHING;

-- =============================================================================
-- Vérification rapide
-- =============================================================================
SELECT 'Familles:' AS info, COUNT(*) AS n FROM structure.familles_produits WHERE supprime_le IS NULL
UNION ALL
SELECT 'Produits:', COUNT(*) FROM structure.produits WHERE supprime_le IS NULL
UNION ALL
SELECT 'Fournisseurs:', COUNT(*) FROM structure.fournisseurs WHERE supprime_le IS NULL
UNION ALL
SELECT 'Banques:', COUNT(*) FROM structure.banques WHERE supprime_le IS NULL
UNION ALL
SELECT 'Utilisateurs:', COUNT(*) FROM utilisateurs.utilisateurs WHERE supprime_le IS NULL;
