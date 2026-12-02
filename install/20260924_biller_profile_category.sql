-- Run once before deploying the Profile Type dropdown for biller profiles.
ALTER TABLE `biller_profiles`
    ADD COLUMN `profile_category` VARCHAR(30) NOT NULL DEFAULT 'Retail' AFTER `party_type`;
