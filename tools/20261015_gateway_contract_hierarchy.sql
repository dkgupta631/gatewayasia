-- Add relationship fields without assigning or rewriting existing relationships.
ALTER TABLE tbl_contract
    ADD COLUMN IF NOT EXISTS is_master_contract TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS master_contract_id INT NULL DEFAULT NULL,
    ADD INDEX IF NOT EXISTS master_contract_id (master_contract_id);