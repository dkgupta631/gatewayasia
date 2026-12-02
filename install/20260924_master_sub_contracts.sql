-- Run once before deploying the master/sub-contract pages.
ALTER TABLE `tbl_contract`
    ADD COLUMN `is_master_contract` TINYINT(1) NOT NULL DEFAULT 0 AFTER `tax_applicable`,
    ADD COLUMN `master_contract_id` INT(11) NULL DEFAULT NULL AFTER `is_master_contract`,
    ADD KEY `tbl_contract_master_contract_id_index` (`master_contract_id`);
