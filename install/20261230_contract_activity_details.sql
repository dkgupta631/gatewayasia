-- 2026-12-30: what changed in each contract save (contract/contract_user_log.php -> Activity Details).
-- Run on each GatewayAsia database (live / test / dev). Safe to run more than once.
-- NULL = saved before this was installed, so the changed fields are not known.
-- Undo (loses the saved change details):
--   ALTER TABLE contract_user_stamp DROP COLUMN details;

SET @gw_sql = IF(EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contract_user_stamp' AND COLUMN_NAME = 'details'),
    'SELECT ''contract_user_stamp.details already installed'' AS migration_status',
    'ALTER TABLE contract_user_stamp ADD COLUMN details MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL');
PREPARE gw_stmt FROM @gw_sql;
EXECUTE gw_stmt;
DEALLOCATE PREPARE gw_stmt;
