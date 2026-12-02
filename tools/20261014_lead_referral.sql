-- Gateway CRM referral migration. Back up tbl_call_checklist first.
-- Run with the Gateway database selected. Existing lead assignments remain intact.
SET @gateway_db = DATABASE();
SET @gateway_sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@gateway_db AND TABLE_NAME='tbl_call_checklist' AND COLUMN_NAME='referred_by_type')=0,
  'ALTER TABLE tbl_call_checklist ADD COLUMN referred_by_type VARCHAR(20) NOT NULL DEFAULT ''''',
  'SELECT ''referred_by_type already exists'' AS migration_status');
PREPARE gateway_migration FROM @gateway_sql;
EXECUTE gateway_migration;
DEALLOCATE PREPARE gateway_migration;
SET @gateway_sql = IF((SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@gateway_db AND TABLE_NAME='tbl_call_checklist' AND COLUMN_NAME='referred_by_id')=0,
  'ALTER TABLE tbl_call_checklist ADD COLUMN referred_by_id INT UNSIGNED NOT NULL DEFAULT 0',
  'SELECT ''referred_by_id already exists'' AS migration_status');
PREPARE gateway_migration FROM @gateway_sql;
EXECUTE gateway_migration;
DEALLOCATE PREPARE gateway_migration;
SELECT COLUMN_NAME,COLUMN_TYPE,IS_NULLABLE,COLUMN_DEFAULT FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='tbl_call_checklist' AND COLUMN_NAME IN ('referred_by_type','referred_by_id');
