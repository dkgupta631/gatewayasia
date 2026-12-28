-- 2026-12-28: invoice template per auto invoice (Edit Contract -> Auto Invoice -> Invoice Template).
-- Run on each GatewayAsia database (live / test / dev). Safe to run more than once: only missing columns are added.
-- NULL = the biller profile's default template, so existing plans and invoices do not change.
-- Undo (loses the saved choices):
--   ALTER TABLE contract_invoice DROP COLUMN invoice_template;
--   ALTER TABLE cron_invoice DROP COLUMN invoice_template;
--   ALTER TABLE invoice DROP COLUMN invoice_template;

SET @gw_sql = IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contract_invoice' AND COLUMN_NAME = 'invoice_template'),
    'SELECT ''contract_invoice.invoice_template already installed'' AS migration_status',
    'ALTER TABLE contract_invoice ADD COLUMN invoice_template VARCHAR(24) NULL DEFAULT NULL');
PREPARE gw_stmt FROM @gw_sql;
EXECUTE gw_stmt;
DEALLOCATE PREPARE gw_stmt;

SET @gw_sql = IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cron_invoice' AND COLUMN_NAME = 'invoice_template'),
    'SELECT ''cron_invoice.invoice_template already installed'' AS migration_status',
    'ALTER TABLE cron_invoice ADD COLUMN invoice_template VARCHAR(24) NULL DEFAULT NULL');
PREPARE gw_stmt FROM @gw_sql;
EXECUTE gw_stmt;
DEALLOCATE PREPARE gw_stmt;

SET @gw_sql = IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'invoice' AND COLUMN_NAME = 'invoice_template'),
    'SELECT ''invoice.invoice_template already installed'' AS migration_status',
    'ALTER TABLE invoice ADD COLUMN invoice_template VARCHAR(24) NULL DEFAULT NULL');
PREPARE gw_stmt FROM @gw_sql;
EXECUTE gw_stmt;
DEALLOCATE PREPARE gw_stmt;
