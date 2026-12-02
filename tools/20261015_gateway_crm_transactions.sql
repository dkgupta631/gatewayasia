-- Gateway CRM atomic-write prerequisites. Back up both tables before execution.
-- Run in the selected Gateway database; this changes engines, not assignments.
SET @gateway_db=DATABASE();
SET @gateway_sql=IF((SELECT ENGINE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=@gateway_db AND TABLE_NAME='reservation')='InnoDB',
 'SELECT ''reservation already uses InnoDB'' AS migration_status','ALTER TABLE reservation ENGINE=InnoDB');
PREPARE gateway_engine_upgrade FROM @gateway_sql;
EXECUTE gateway_engine_upgrade;
DEALLOCATE PREPARE gateway_engine_upgrade;
SET @gateway_sql=IF((SELECT ENGINE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=@gateway_db AND TABLE_NAME='tbl_lead_social_media')='InnoDB',
 'SELECT ''tbl_lead_social_media already uses InnoDB'' AS migration_status','ALTER TABLE tbl_lead_social_media ENGINE=InnoDB');
PREPARE gateway_engine_upgrade FROM @gateway_sql;
EXECUTE gateway_engine_upgrade;
DEALLOCATE PREPARE gateway_engine_upgrade;
SELECT TABLE_NAME,ENGINE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE()
 AND TABLE_NAME IN ('reservation','tbl_lead_social_media','tbl_call_checklist','tbl_checklist_history','tbl_add_unit');
