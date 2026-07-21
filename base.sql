PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS baremes_frais;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS types_operation;
DROP TABLE IF EXISTS prefixes;
DROP TABLE IF EXISTS operateurs; -- Nouvelle table V2

-- 1. NOUVELLE TABLE : Gestion des opérateurs (le nôtre et les concurrents)
CREATE TABLE operateurs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL,                   -- Ex: 'MY_OP', 'ORANGE', 'TELMA', 'AIRTEL'
  nom TEXT NOT NULL,                    -- Ex: 'Notre Réseau', 'Orange', 'Telma', 'Airtel'
  est_interne INTEGER NOT NULL DEFAULT 0, -- 1 pour votre propre réseau, 0 pour les autres
  commission_supp_pourcentage REAL NOT NULL DEFAULT 0.00, -- Commission additionnelle V2
  cree_le TEXT DEFAULT NULL,
  modifie_le TEXT DEFAULT NULL,
  CONSTRAINT unique_oper_code UNIQUE (code)
);

-- 2. TABLE MODIFIÉE : Les préfixes pointent désormais vers un opérateur
CREATE TABLE prefixes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  prefixe TEXT NOT NULL,
  operateur_id INTEGER NOT NULL,        -- Liaison vers l'opérateur V2
  actif INTEGER NOT NULL DEFAULT 1,
  cree_le TEXT DEFAULT NULL,
  modifie_le TEXT DEFAULT NULL,
  CONSTRAINT unique_prefixe UNIQUE (prefixe),
  CONSTRAINT fk_prefixes_operateur 
    FOREIGN KEY (operateur_id) REFERENCES operateurs (id) ON DELETE CASCADE
);

CREATE TABLE types_operation (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL,
  nom TEXT NOT NULL,
  cree_le TEXT DEFAULT NULL,
  modifie_le TEXT DEFAULT NULL,
  CONSTRAINT unique_code UNIQUE (code)
);

CREATE TABLE baremes_frais (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  type_operation_id INTEGER NOT NULL,
  montant_min REAL NOT NULL,
  montant_max REAL NOT NULL,
  frais_fixe REAL NOT NULL DEFAULT 0.00,
  frais_pourcentage REAL NOT NULL DEFAULT 0.00,
  cree_le TEXT DEFAULT NULL,
  modifie_le TEXT DEFAULT NULL,
  CONSTRAINT fk_baremes_type_operation
    FOREIGN KEY (type_operation_id) REFERENCES types_operation (id)
    ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE clients (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  numero_telephone TEXT NOT NULL,
  solde_actuel REAL NOT NULL DEFAULT 0.00,
  cree_le TEXT DEFAULT NULL,
  modifie_le TEXT DEFAULT NULL,
  CONSTRAINT unique_numero_telephone UNIQUE (numero_telephone)
);

-- 3. TABLE MODIFIÉE : Suivi avancé des frais inter-opérateurs et du retrait inclus
CREATE TABLE transactions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  reference TEXT NOT NULL,
  client_source_id INTEGER NOT NULL,
  client_destination_id INTEGER NULL,
  type_operation_id INTEGER NOT NULL,
  
  -- Données financières de base
  montant_brut REAL NOT NULL,
  montant_frais REAL NOT NULL DEFAULT 0.00, -- Total des frais payés par le client
  montant_net REAL NOT NULL,
  
  -- V2
  frais_retrait_inclus INTEGER NOT NULL DEFAULT 0, -- 1 si l'émetteur prend en charge les frais de retrait, sinon 0
  part_notre_commission REAL NOT NULL DEFAULT 0.00, -- Gain réel 
  part_operateur_tiers REAL NOT NULL DEFAULT 0.00,  -- Montant à reverser à l'autre opérateur 
  operateur_dest_id INTEGER NULL,                 -- Quel est l'opérateur final (Utile pour les stats de gain)
  
  statut TEXT NOT NULL DEFAULT 'SUCCESS',
  cree_le TEXT DEFAULT NULL,
  
  CONSTRAINT unique_reference UNIQUE (reference),
  CONSTRAINT fk_transactions_client_source FOREIGN KEY (client_source_id) REFERENCES clients (id) ON DELETE CASCADE,
  CONSTRAINT fk_transactions_client_destination FOREIGN KEY (client_destination_id) REFERENCES clients (id) ON DELETE CASCADE,
  CONSTRAINT fk_transactions_type_operation FOREIGN KEY (type_operation_id) REFERENCES types_operation (id) ON DELETE CASCADE,
  CONSTRAINT fk_transactions_operateur_dest FOREIGN KEY (operateur_dest_id) REFERENCES operateurs (id) ON DELETE SET NULL
);

-- Indexation mise à jour pour la V2
CREATE INDEX idx_baremes_type_operation_id ON baremes_frais (type_operation_id);
CREATE INDEX idx_transactions_client_source_id ON transactions (client_source_id);
CREATE INDEX idx_transactions_client_destination_id ON transactions (client_destination_id);
CREATE INDEX idx_transactions_type_operation_id ON transactions (type_operation_id);
CREATE INDEX idx_transactions_operateur_dest_id ON transactions (operateur_dest_id);
CREATE INDEX idx_prefixes_operateur_id ON prefixes (operateur_id);

-- =========================================================================
-- DONNÉES DE SEEDING & SIMULATION DE LA CONFIGURATION V2
-- =========================================================================


INSERT INTO operateurs (code, nom, est_interne, commission_supp_pourcentage, cree_le) VALUES
  ('MY_OP', 'Notre Réseau Local', 1, 0.00, CURRENT_TIMESTAMP),
  ('ORANGE', 'Orange Madagascar', 0, 0.50, CURRENT_TIMESTAMP), -- +0.5% de surtaxe commission V2
  ('TELMA', 'Telma Madagascar', 0, 0.40, CURRENT_TIMESTAMP);   -- +0.4% de surtaxe commission V2


INSERT INTO prefixes (prefixe, operateur_id, actif, cree_le) VALUES
  ('033', 1, 1, CURRENT_TIMESTAMP), -- Notre réseau
  ('037', 1, 1, CURRENT_TIMESTAMP), -- Notre réseau
  ('032', 2, 1, CURRENT_TIMESTAMP), -- Orange
  ('034', 3, 1, CURRENT_TIMESTAMP); -- Telma

INSERT INTO types_operation (code, nom, cree_le) VALUES
  ('DEPOT', 'Dépôt', CURRENT_TIMESTAMP),
  ('RETRAIT', 'Retrait', CURRENT_TIMESTAMP),
  ('TRANSFERT', 'Transfert', CURRENT_TIMESTAMP);

INSERT INTO baremes_frais (type_operation_id, montant_min, montant_max, frais_fixe, frais_pourcentage, cree_le) VALUES
  (2, 100.00, 5000.00, 150.00, 0.00, CURRENT_TIMESTAMP),
  (2, 5001.00, 20000.00, 0.00, 2.00, CURRENT_TIMESTAMP),
  (3, 100.00, 10000.00, 100.00, 0.00, CURRENT_TIMESTAMP),
  (3, 10001.00, 50000.00, 0.00, 1.50, CURRENT_TIMESTAMP);



ALTER TABLE transactions ADD COLUMN code_groupe TEXT NULL;
ALTER TABLE operateurs ADD COLUMN pourcentage INTEGER; 
UPDATE operateurs SET pourcentage = 10 WHERE id = 1;


CREATE TABLE epargne (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  montant INTEGER NOT NULL DEFAULT 1,
  id_transaction TEXT DEFAULT NULL,
  cree_le TEXT DEFAULT NULL,
  FOREIGN KEY (id_transaction) REFERENCES transactions (id) ON DELETE CASCADE
);

ALTER TABLE clients ADD COLUMN solde_epargne REAL NOT NULL DEFAULT 0.00; 
ALTER TABLE clients ADD COLUMN epargne REAL NOT NULL DEFAULT 0.00; 