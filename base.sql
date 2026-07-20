
PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS baremes_frais;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS types_operation;
DROP TABLE IF EXISTS prefixes;

CREATE TABLE prefixes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  prefixe TEXT NOT NULL,
  actif INTEGER NOT NULL DEFAULT 1,
  cree_le TEXT DEFAULT NULL,
  modifie_le TEXT DEFAULT NULL,
  CONSTRAINT unique_prefixe UNIQUE (prefixe)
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

CREATE TABLE transactions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  reference TEXT NOT NULL,
  client_source_id INTEGER NOT NULL,
  client_destination_id INTEGER NULL,
  type_operation_id INTEGER NOT NULL,
  montant_brut REAL NOT NULL,
  montant_frais REAL NOT NULL DEFAULT 0.00,
  montant_net REAL NOT NULL,
  statut TEXT NOT NULL DEFAULT 'SUCCESS',
  cree_le TEXT DEFAULT NULL,
  CONSTRAINT unique_reference UNIQUE (reference),
  CONSTRAINT fk_transactions_client_source
    FOREIGN KEY (client_source_id) REFERENCES clients (id)
    ON DELETE CASCADE,
  CONSTRAINT fk_transactions_client_destination
    FOREIGN KEY (client_destination_id) REFERENCES clients (id)
    ON DELETE CASCADE,
  CONSTRAINT fk_transactions_type_operation
    FOREIGN KEY (type_operation_id) REFERENCES types_operation (id)
    ON DELETE CASCADE
);

-- Création des index (SQLite gère les index séparément des contraintes de table)
CREATE INDEX idx_baremes_type_operation_id ON baremes_frais (type_operation_id);
CREATE INDEX idx_transactions_client_source_id ON transactions (client_source_id);
CREATE INDEX idx_transactions_client_destination_id ON transactions (client_destination_id);
CREATE INDEX idx_transactions_type_operation_id ON transactions (type_operation_id);

-- Données de seed (Remplacement de NOW() par CURRENT_TIMESTAMP)
INSERT INTO prefixes (prefixe, actif, cree_le) VALUES
  ('033', 1, CURRENT_TIMESTAMP),
  ('034', 1, CURRENT_TIMESTAMP),
  ('035', 1, CURRENT_TIMESTAMP),
  ('036', 1, CURRENT_TIMESTAMP),
  ('037', 1, CURRENT_TIMESTAMP);

INSERT INTO types_operation (code, nom, cree_le) VALUES
  ('DEPOT', 'Dépôt', CURRENT_TIMESTAMP),
  ('RETRAIT', 'Retrait', CURRENT_TIMESTAMP),
  ('TRANSFERT', 'Transfert', CURRENT_TIMESTAMP);

INSERT INTO baremes_frais (type_operation_id, montant_min, montant_max, frais_fixe, frais_pourcentage, cree_le) VALUES
  (2, 100.00, 5000.00, 150.00, 0.00, CURRENT_TIMESTAMP),
  (2, 5001.00, 20000.00, 0.00, 2.00, CURRENT_TIMESTAMP),
  (3, 100.00, 10000.00, 100.00, 0.00, CURRENT_TIMESTAMP),
  (3, 10001.00, 50000.00, 0.00, 1.50, CURRENT_TIMESTAMP);