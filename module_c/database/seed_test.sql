-- =============================================================================
-- DONNÉES DE TEST – MODULE C (Structure)
-- À exécuter APRÈS schema_complet.sql
-- =============================================================================

-- Familles de produits
INSERT INTO structure.familles_produits (code, libelle, description) VALUES
  ('MED',    'Médicaments',         'Produits pharmaceutiques et médicaments'),
  ('CONS',   'Consommables',        'Matériels médicaux à usage unique'),
  ('EQUIP',  'Équipements',         'Matériels et équipements médicaux durables'),
  ('ALIM',   'Alimentation',        'Produits alimentaires et compléments'),
  ('HYGIENE','Hygiène',             'Produits d''hygiène et entretien')
ON CONFLICT (code) DO NOTHING;

-- Unités de mesure
INSERT INTO structure.unites_mesure (code, libelle) VALUES
  ('COMP',  'Comprimé'),('FLAC',  'Flacon'),('SERC',  'Seringue'),
  ('BOXA',  'Boîte de 100'),('PERF',  'Poche de perfusion'),
  ('SACHET','Sachet'),('AMPOULE','Ampoule'),('TUBE',  'Tube')
ON CONFLICT (code) DO NOTHING;

-- Produits père (FRACTIONNE)
INSERT INTO structure.produits
    (famille_id, code, designation, unite_id, type_produit,
     prix_achat, prix_vente, tva_taux, stock_min, stock_actuel, est_perissable)
VALUES
  ((SELECT id FROM structure.familles_produits WHERE code='MED'),
   'PARA_BOITE','Paracétamol 500mg – Boîte de 1000',
   (SELECT id FROM structure.unites_mesure WHERE code='BOXA'),
   'FRACTIONNE', 25000, 35000, 0, 2, 10, TRUE),
  ((SELECT id FROM structure.familles_produits WHERE code='CONS'),
   'GANG_BOITE','Gants latex taille M – Boîte de 100',
   (SELECT id FROM structure.unites_mesure WHERE code='BOXA'),
   'FRACTIONNE', 3500, 5000, 19, 10, 30, FALSE)
ON CONFLICT (code) DO NOTHING;

-- Produits fils (STANDARD)
INSERT INTO structure.produits
    (famille_id, produit_pere_id, code, designation, unite_id, type_produit,
     prix_achat, prix_vente, tva_taux, stock_min, stock_actuel, est_perissable)
VALUES
  ((SELECT id FROM structure.familles_produits WHERE code='MED'),
   (SELECT id FROM structure.produits WHERE code='PARA_BOITE'),
   'PARA500','Paracétamol 500mg – Comprimé',
   (SELECT id FROM structure.unites_mesure WHERE code='COMP'),
   'STANDARD', 30, 50, 0, 200, 0, TRUE),
  ((SELECT id FROM structure.familles_produits WHERE code='CONS'),
   (SELECT id FROM structure.produits WHERE code='GANG_BOITE'),
   'GANG_M','Gant latex taille M – Unité',
   (SELECT id FROM structure.unites_mesure WHERE code='U'),
   'STANDARD', 40, 70, 19, 500, 0, FALSE)
ON CONFLICT (code) DO NOTHING;

-- Règles de fractionnement
INSERT INTO structure.regles_fractionnement
    (produit_pere_id, produit_fils_id, quantite_fils)
VALUES
  ((SELECT id FROM structure.produits WHERE code='PARA_BOITE'),
   (SELECT id FROM structure.produits WHERE code='PARA500'), 1000),
  ((SELECT id FROM structure.produits WHERE code='GANG_BOITE'),
   (SELECT id FROM structure.produits WHERE code='GANG_M'),  100)
ON CONFLICT (produit_pere_id, produit_fils_id) DO NOTHING;

-- Autres produits STANDARD
INSERT INTO structure.produits
    (famille_id, code, designation, unite_id, type_produit,
     prix_achat, prix_vente, tva_taux, stock_min, stock_actuel, est_perissable)
VALUES
  ((SELECT id FROM structure.familles_produits WHERE code='MED'),
   'AMOX500','Amoxicilline 500mg',
   (SELECT id FROM structure.unites_mesure WHERE code='COMP'),
   'STANDARD', 120, 180, 0, 200, 300, TRUE),
  ((SELECT id FROM structure.familles_produits WHERE code='MED'),
   'IBUP400','Ibuprofène 400mg',
   (SELECT id FROM structure.unites_mesure WHERE code='COMP'),
   'STANDARD', 180, 280, 0, 300, 200, TRUE),
  ((SELECT id FROM structure.familles_produits WHERE code='MED'),
   'SERC5','Sérum physiologique 5mL',
   (SELECT id FROM structure.unites_mesure WHERE code='FLAC'),
   'STANDARD', 500, 750, 19, 100, 150, TRUE),
  ((SELECT id FROM structure.familles_produits WHERE code='CONS'),
   'SERC1','Seringue 1mL stérile',
   (SELECT id FROM structure.unites_mesure WHERE code='SERC'),
   'STANDARD', 150, 220, 19, 500, 300, FALSE),
  ((SELECT id FROM structure.familles_produits WHERE code='CONS'),
   'COTON100','Coton hydrophile 100g',
   (SELECT id FROM structure.unites_mesure WHERE code='U'),
   'STANDARD', 800, 1200, 0, 50, 80, FALSE),
  ((SELECT id FROM structure.familles_produits WHERE code='EQUIP'),
   'TENS01','Tensiomètre digital',
   (SELECT id FROM structure.unites_mesure WHERE code='U'),
   'STANDARD', 45000, 60000, 19, 2, 5, FALSE),
  ((SELECT id FROM structure.familles_produits WHERE code='MED'),
   'GLUCSE50','Glucose 50g sachet',
   (SELECT id FROM structure.unites_mesure WHERE code='SACHET'),
   'STANDARD', 300, 450, 0, 100, 200, TRUE)
ON CONFLICT (code) DO NOTHING;

-- Fournisseurs
INSERT INTO structure.fournisseurs
    (code, raison_sociale, nom_contact, adresse, ville, telephone, email, nif, rc, delai_livraison)
VALUES
  ('F001','PHARMA CENTRALE SARL','M. Nguema Jean','Rue de l''Hôpital, BP 1234','Yaoundé',
   '+237 222 22 22 22','contact@pharmacentrale.cm','P-001-2020','RC-YDE-2020-001',7),
  ('F002','MEDICAL SUPPLIES CM','Mme Biya Rose','Av. Kennedy, BP 567','Douala',
   '+237 233 33 33 33','info@medicalsupplies.cm','P-002-2019','RC-DLA-2019-045',14),
  ('F003','LABORATOIRE BIOTECHNIC','Dr. Abomo Pierre','Quartier Bastos, BP 890','Yaoundé',
   '+237 244 44 44 44','labo@biotechnic.cm','P-003-2021','RC-YDE-2021-012',5),
  ('F004','MEDIMAT EQUIPEMENTS','M. Fotso Claude','Zone Industrielle, BP 321','Bafoussam',
   '+237 233 11 11 11','medimat@equip.cm','P-004-2018','RC-BFS-2018-007',21)
ON CONFLICT (code) DO NOTHING;

-- Catégories clients
INSERT INTO structure.categories_clients (code, libelle, remise_taux, description) VALUES
  ('HOSP', 'Hôpital / Clinique',   5.00, 'Établissements hospitaliers'),
  ('PHARM','Pharmacie',            3.00, 'Officines pharmaceutiques'),
  ('PART', 'Particulier',          0.00, 'Clients particuliers'),
  ('ONG',  'ONG / Association',    8.00, 'Organisations non gouvernementales'),
  ('GROS', 'Grossiste',           10.00, 'Clients grossistes')
ON CONFLICT (code) DO NOTHING;

-- Clients
INSERT INTO structure.clients
    (categorie_id, code, raison_sociale, nom_contact, adresse, ville, telephone, email, nif, rc, plafond_credit)
VALUES
  ((SELECT id FROM structure.categories_clients WHERE code='HOSP'),
   'C001','Hôpital Central de Yaoundé','Service Pharmacie','Rue de Nlongkak, BP 1',
   'Yaoundé','+237 222 23 40 00','pharma@hopcentral.cm','P-C001-2020','RC-YDE-C001',5000000),
  ((SELECT id FROM structure.categories_clients WHERE code='PHARM'),
   'C002','Pharmacie de la Paix','M. Nkomo Jean','Av. Ahidjo, BP 234',
   'Yaoundé','+237 222 11 55 66','contact@pharmpaix.cm','P-C002-2019','RC-YDE-C002',2000000),
  ((SELECT id FROM structure.categories_clients WHERE code='ONG'),
   'C003','Croix-Rouge Cameroun','Direction Nationale','Rue Nachtigal, BP 631',
   'Yaoundé','+237 222 22 41 41','info@croixrouge.cm','P-C003-2018','RC-YDE-C003',10000000),
  ((SELECT id FROM structure.categories_clients WHERE code='PART'),
   'C004','Mbarga Pierre',NULL,'Quartier Melen',
   'Yaoundé','+237 677 88 99 00',NULL,NULL,NULL,0)
ON CONFLICT (code) DO NOTHING;

-- Banques
INSERT INTO structure.banques (code, nom, adresse, telephone) VALUES
  ('SCB',  'Société Commerciale de Banque','Av. du Général de Gaulle, Yaoundé','+237 222 11 11 11'),
  ('BICEC','BICEC',                        'Rue Joffre, Yaoundé',              '+237 222 22 33 33'),
  ('UBA',  'United Bank for Africa',       'Av. Kennedy, Douala',              '+237 233 44 44 44')
ON CONFLICT (code) DO NOTHING;

-- Vérification
SELECT 'Familles:'     AS table_name, COUNT(*) AS nb FROM structure.familles_produits WHERE supprime_le IS NULL
UNION ALL SELECT 'Produits:',     COUNT(*) FROM structure.produits      WHERE supprime_le IS NULL
UNION ALL SELECT 'Fournisseurs:', COUNT(*) FROM structure.fournisseurs  WHERE supprime_le IS NULL
UNION ALL SELECT 'Clients:',      COUNT(*) FROM structure.clients       WHERE supprime_le IS NULL
UNION ALL SELECT 'Banques:',      COUNT(*) FROM structure.banques       WHERE supprime_le IS NULL
UNION ALL SELECT 'Règles fract:', COUNT(*) FROM structure.regles_fractionnement WHERE est_actif=TRUE;
