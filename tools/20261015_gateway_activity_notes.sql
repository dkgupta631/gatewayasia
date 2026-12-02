-- Preserve existing history notes; run after backing up tbl_checklist_history.
SET @gateway_notes_schema = DATABASE();
SELECT DATA_TYPE INTO @gateway_notes_type FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA=@gateway_notes_schema AND TABLE_NAME='tbl_checklist_history' AND COLUMN_NAME='history_remark';
SET @gateway_notes_sql = IF(@gateway_notes_type IN ('varchar','char'),
 'ALTER TABLE tbl_checklist_history MODIFY COLUMN history_remark TEXT NULL',
 'SELECT 1');
PREPARE gateway_notes_stmt FROM @gateway_notes_sql;
EXECUTE gateway_notes_stmt;
DEALLOCATE PREPARE gateway_notes_stmt;
