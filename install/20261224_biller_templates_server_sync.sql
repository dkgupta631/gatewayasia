-- 2026-12-24: bring a server's database up to date for biller templates and contract template choice.
-- Run on the GatewayAsia database (test / live) before or after uploading the PHP files.
-- Safe to run more than once: only missing columns and tables are added; existing data is not changed.
--
-- Why: without biller_profiles.invoice_layout / invoice_payment_details the Biller Profiles page saves the
-- profile but cannot keep the invoice layout or the selected templates, so the list always shows the defaults.

-- 1) biller_profiles columns (same definitions as install/20261127_biller_invoice_layout.sql,
--    install/20261202_biller_document_utf8.sql and install/20261202_biller_receipt_signature.sql)
SET @gw_cols = CONCAT_WS(', ',
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'profile_category'),
       NULL, 'ADD COLUMN profile_category VARCHAR(30) NOT NULL DEFAULT ''Retail'''),
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'invoice_layout'),
       NULL, 'ADD COLUMN invoice_layout VARCHAR(24) NOT NULL DEFAULT ''standard'''),
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'invoice_payment_details'),
       NULL, 'ADD COLUMN invoice_payment_details TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL'),
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'receipt_issuer_signature'),
       NULL, 'ADD COLUMN receipt_issuer_signature MEDIUMBLOB NULL'),
    -- Readable copy of each biller's selected templates (names, comma separated). Filled by the PHP code:
    -- open Biller → Owner Biller once after running this file and every profile is filled in.
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'contract_templates'),
       NULL, 'ADD COLUMN contract_templates VARCHAR(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL'),
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'invoice_templates'),
       NULL, 'ADD COLUMN invoice_templates VARCHAR(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL'),
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'receipt_templates'),
       NULL, 'ADD COLUMN receipt_templates VARCHAR(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL'),
    IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'deposit_templates'),
       NULL, 'ADD COLUMN deposit_templates VARCHAR(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL')
);
SET @gw_sql = IF(@gw_cols = '', 'SELECT ''biller_profiles columns already installed'' AS migration_status',
    CONCAT('ALTER TABLE biller_profiles ', @gw_cols));
PREPARE gw_stmt FROM @gw_sql;
EXECUTE gw_stmt;
DEALLOCATE PREPARE gw_stmt;

-- 2) Contract template choice (Edit Contract → Unit Details → Contract Template).
--    The page also creates these itself on the first save; creating them here avoids needing CREATE rights later.
CREATE TABLE IF NOT EXISTS tbl_contract_template_choice (
    contract_id INT NOT NULL,
    biller_profile_id INT NOT NULL DEFAULT 0,
    template_key VARCHAR(64) NOT NULL,
    chosen_by INT NOT NULL DEFAULT 0,
    chosen_by_type INT NOT NULL DEFAULT 0,
    chosen_by_name VARCHAR(191) NOT NULL DEFAULT '',
    chosen_at DATETIME NOT NULL,
    PRIMARY KEY (contract_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS tbl_contract_template_choice_log (
    log_id INT NOT NULL AUTO_INCREMENT,
    contract_id INT NOT NULL,
    biller_profile_id INT NOT NULL DEFAULT 0,
    old_template_key VARCHAR(64) NOT NULL DEFAULT '',
    template_key VARCHAR(64) NOT NULL,
    changed_by INT NOT NULL DEFAULT 0,
    changed_by_type INT NOT NULL DEFAULT 0,
    changed_by_name VARCHAR(191) NOT NULL DEFAULT '',
    changed_at DATETIME NOT NULL,
    PRIMARY KEY (log_id),
    KEY contract_id (contract_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 2b) Saved values of Tenancy Office / House Rental Agreement / House Rental (Khmer & English)
--     (booking/contract_doc_lib.php; same as C:\wamp\gatewayasia-backups\contract-document-table-20261208.sql).
--     Without it Edit Template can fill these in, preview and make the PDF, but cannot save the values.
CREATE TABLE IF NOT EXISTS tbl_contract_document (
    contract_document_id INT NOT NULL AUTO_INCREMENT,
    checklist_id INT NOT NULL,
    doc_type VARCHAR(40) NOT NULL,
    unit_id INT NOT NULL DEFAULT 0,
    doc_number VARCHAR(100) NOT NULL DEFAULT '',
    form_data LONGTEXT NOT NULL,
    created_by INT NOT NULL DEFAULT 0,
    created_date DATETIME NOT NULL,
    updated_by INT NOT NULL DEFAULT 0,
    updated_date DATETIME NOT NULL,
    PRIMARY KEY (contract_document_id),
    UNIQUE KEY uniq_contract_document (checklist_id, doc_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Check: should list all 8 columns and the three tables.
SELECT DATABASE() AS gatewayasia_database, COLUMN_NAME AS biller_profiles_column
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles'
  AND COLUMN_NAME IN ('profile_category', 'invoice_layout', 'invoice_payment_details', 'receipt_issuer_signature',
                      'contract_templates', 'invoice_templates', 'receipt_templates', 'deposit_templates')
ORDER BY COLUMN_NAME;
SELECT TABLE_NAME AS contract_template_table FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('tbl_contract_template_choice', 'tbl_contract_template_choice_log', 'tbl_contract_document');

-- After opening Biller → Owner Biller once, see each biller's templates with:
--   SELECT biller_profile_id, company_name, party_type, contract_templates, invoice_templates, receipt_templates, deposit_templates
--   FROM biller_profiles ORDER BY party_type, company_name;
