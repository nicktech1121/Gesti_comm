-- ===========================================================================
-- DONNÉES DE TEST — Module D (Gestion des Utilisateurs)
-- Fichier séparé du schema_complet.sql (règle #10 checklist)
-- À exécuter APRÈS schema_complet.sql
-- ===========================================================================

-- Groupes supplémentaires de test
INSERT INTO utilisateurs.groupes (nom, description) VALUES
  ('RESPONSABLE_APPRO', 'Responsable des approvisionnements'),
  ('RESPONSABLE_VENTES','Responsable des ventes'),
  ('AUDITEUR',          'Lecture seule + audit')
ON CONFLICT (nom) DO NOTHING;

-- Droits pour RESPONSABLE_APPRO (id=6 si seed de base ok)
INSERT INTO utilisateurs.groupe_droits (groupe_id, droit_id)
SELECT g.id, d.id
FROM utilisateurs.groupes g, utilisateurs.droits d
WHERE g.nom = 'RESPONSABLE_APPRO'
  AND d.module = 'APPROVISIONNEMENT'
ON CONFLICT DO NOTHING;

-- Droits pour RESPONSABLE_VENTES
INSERT INTO utilisateurs.groupe_droits (groupe_id, droit_id)
SELECT g.id, d.id
FROM utilisateurs.groupes g, utilisateurs.droits d
WHERE g.nom = 'RESPONSABLE_VENTES'
  AND d.module = 'VENTES'
ON CONFLICT DO NOTHING;

-- Droits de lecture pour AUDITEUR
INSERT INTO utilisateurs.groupe_droits (groupe_id, droit_id)
SELECT g.id, d.id
FROM utilisateurs.groupes g, utilisateurs.droits d
WHERE g.nom = 'AUDITEUR'
  AND d.action = 'READ'
ON CONFLICT DO NOTHING;

-- Utilisateurs de test
INSERT INTO utilisateurs.utilisateurs (groupe_id, nom, prenom, login, mot_de_passe, email, telephone, est_actif)
SELECT g.id, 'Benali', 'Karim', 'kbenali',
       crypt('Test1234', gen_salt('bf',12)),
       'k.benali@gesticom.dz', '0550000001', true
FROM utilisateurs.groupes g WHERE g.nom = 'RESPONSABLE_APPRO'
ON CONFLICT (login) DO NOTHING;

INSERT INTO utilisateurs.utilisateurs (groupe_id, nom, prenom, login, mot_de_passe, email, telephone, est_actif)
SELECT g.id, 'Mansouri', 'Leila', 'lmansouri',
       crypt('Test1234', gen_salt('bf',12)),
       'l.mansouri@gesticom.dz', '0550000002', true
FROM utilisateurs.groupes g WHERE g.nom = 'RESPONSABLE_VENTES'
ON CONFLICT (login) DO NOTHING;

INSERT INTO utilisateurs.utilisateurs (groupe_id, nom, prenom, login, mot_de_passe, email, telephone, est_actif)
SELECT g.id, 'Zerrouki', 'Ahmed', 'azerrouki',
       crypt('Test1234', gen_salt('bf',12)),
       'a.zerrouki@gesticom.dz', '0550000003', false
FROM utilisateurs.groupes g WHERE g.nom = 'AUDITEUR'
ON CONFLICT (login) DO NOTHING;

INSERT INTO utilisateurs.utilisateurs (groupe_id, nom, prenom, login, mot_de_passe, email, est_actif)
SELECT g.id, 'Boudiaf', 'Sara', 'sboudiaf',
       crypt('Test1234', gen_salt('bf',12)),
       's.boudiaf@gesticom.dz', true
FROM utilisateurs.groupes g WHERE g.nom = 'CAISSIER'
ON CONFLICT (login) DO NOTHING;

-- Paramètres de connexion par défaut pour tous
INSERT INTO utilisateurs.parametres_connexion (utilisateur_id)
SELECT id FROM utilisateurs.utilisateurs
WHERE login IN ('kbenali','lmansouri','azerrouki','sboudiaf')
ON CONFLICT (utilisateur_id) DO NOTHING;

-- Quelques entrées de journal de test
INSERT INTO utilisateurs.journal_connexions (utilisateur_id, login_tente, ip_adresse, succes, motif_echec)
VALUES
  (1, 'admin',     '127.0.0.1',   true,  NULL),
  (1, 'admin',     '192.168.1.10',true,  NULL),
  (NULL, 'hacker', '10.0.0.5',    false, 'Identifiants invalides'),
  (NULL, 'root',   '10.0.0.5',    false, 'Identifiants invalides'),
  (1, 'admin',     '127.0.0.1',   true,  NULL);

-- ===========================================================================
-- Comptes disponibles après seed_test.sql :
-- admin     / Admin@1234  (ADMINISTRATEUR)
-- kbenali   / Test1234    (RESPONSABLE_APPRO)
-- lmansouri / Test1234    (RESPONSABLE_VENTES)
-- azerrouki / Test1234    (AUDITEUR - inactif)
-- sboudiaf  / Test1234    (CAISSIER)
-- ===========================================================================
