-- Run on the database used by the GatewayAsia installation before deploying the PHP files.
-- This migration is safe to run on MySQL and MariaDB, including when some columns already exist.
SET @gateway_biller_profile_columns = CONCAT_WS(', ',
    IF(EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'profile_category'
    ), NULL, 'ADD COLUMN profile_category VARCHAR(30) NOT NULL DEFAULT ''Retail'''),
    IF(EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'invoice_layout'
    ), NULL, 'ADD COLUMN invoice_layout VARCHAR(24) NOT NULL DEFAULT ''standard'''),
    IF(EXISTS (
        SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'biller_profiles' AND COLUMN_NAME = 'invoice_payment_details'
    ), NULL, 'ADD COLUMN invoice_payment_details TEXT NULL')
);
SET @gateway_biller_profile_migration = IF(
    @gateway_biller_profile_columns = '',
    'SELECT ''Biller profile columns already installed'' AS migration_status',
    CONCAT('ALTER TABLE biller_profiles ', @gateway_biller_profile_columns)
);
PREPARE gateway_biller_profile_statement FROM @gateway_biller_profile_migration;
EXECUTE gateway_biller_profile_statement;
DEALLOCATE PREPARE gateway_biller_profile_statement;

SELECT DATABASE() AS gatewayasia_database, COLUMN_NAME
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'biller_profiles'
    AND COLUMN_NAME IN ('profile_category', 'invoice_layout', 'invoice_payment_details')
ORDER BY COLUMN_NAME;
