-- 2026-12-28: receipt template chosen on Generate Receipt (invoice/add_receipt.php -> Receipt Template).
-- Run on each GatewayAsia database (live / test / dev). Safe to run more than once.
-- Values: tax, non_tax, voucher. NULL = the template follows the invoice, so existing receipts do not change.
-- Undo (loses the saved choices):
--   ALTER TABLE receipt DROP COLUMN receipt_template;

SET @gw_sql = IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'receipt' AND COLUMN_NAME = 'receipt_template'),
    'SELECT ''receipt.receipt_template already installed'' AS migration_status',
    'ALTER TABLE receipt ADD COLUMN receipt_template VARCHAR(24) NULL DEFAULT NULL');
PREPARE gw_stmt FROM @gw_sql;
EXECUTE gw_stmt;
DEALLOCATE PREPARE gw_stmt;
