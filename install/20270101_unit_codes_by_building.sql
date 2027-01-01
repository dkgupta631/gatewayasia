-- Unit / sub division codes use the building prefix (RET, OFF, RES, PFM).
--   GATE WAY SHARED SPACES:      RETAIL-01-05 => RET-01-05, OFF-3 FLOOR => RET-03-01
--   Premier Facility Management: OFF-10M-01   => PFM-10M-01 (sub division)
--   GATE WAY OFFICE (OFF-..) and GATE WAY RESIDENT (RES-..) are already correct.
-- Run by hand on EACH database (live, test, dev). Safe to run more than once.
-- Saved invoice split lines get the new unit codes too (names only, no amounts).
-- Not changed: archived records (gateway_record_archive).

START TRANSACTION;

-- Shared Spaces: units
UPDATE tbl_add_unit u
  JOIN tbl_add_building_info b ON b.bldid = u.building_id AND b.name = 'GATE WAY SHARED SPACES'
   SET u.unitcode = REPLACE(u.unitcode, 'RETAIL-', 'RET-'),
       u.unit_no  = REPLACE(u.unit_no, 'RETAIL-', 'RET-')
 WHERE u.unit_no REGEXP '^RETAIL-[0-9]+-[0-9]+$';

UPDATE tbl_add_unit u
  JOIN tbl_add_building_info b ON b.bldid = u.building_id AND b.name = 'GATE WAY SHARED SPACES'
   SET u.unitcode = REPLACE(u.unitcode, u.unit_no, CONCAT('RET-0', SUBSTRING(u.unit_no, 5, 1), '-01')),
       u.unit_no  = CONCAT('RET-0', SUBSTRING(u.unit_no, 5, 1), '-01')
 WHERE u.unit_no REGEXP '^OFF-[3-9] FLOOR$';

-- Shared Spaces: sub divisions
UPDATE tbl_add_floor f
  JOIN tbl_building_floor a ON a.floor_id = f.fid
  JOIN tbl_add_building_info b ON b.bldid = a.building_id AND b.name = 'GATE WAY SHARED SPACES'
   SET f.floor_no = REPLACE(f.floor_no, 'RETAIL-', 'RET-')
 WHERE f.floor_no REGEXP '^RETAIL-[0-9]+-[0-9]+$';

UPDATE tbl_add_floor f
  JOIN tbl_building_floor a ON a.floor_id = f.fid
  JOIN tbl_add_building_info b ON b.bldid = a.building_id AND b.name = 'GATE WAY SHARED SPACES'
   SET f.floor_no = CONCAT('RET-0', SUBSTRING(f.floor_no, 5, 1), '-01')
 WHERE f.floor_no REGEXP '^OFF-[3-9] FLOOR$';

-- Premier: its sub division shared the floor record OFF-10M-01 with GATE WAY OFFICE,
-- so it gets its own record and the Office one stays as it is.
INSERT INTO tbl_add_floor (floor_no)
SELECT 'PFM-10M-01' FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM tbl_add_floor WHERE floor_no = 'PFM-10M-01')
   AND EXISTS (SELECT 1 FROM tbl_building_floor a
                 JOIN tbl_add_floor f ON f.fid = a.floor_id AND f.floor_no = 'OFF-10M-01'
                 JOIN tbl_add_building_info b ON b.bldid = a.building_id AND b.name = 'Premier Facility Management');

UPDATE tbl_building_floor a
  JOIN tbl_add_building_info b ON b.bldid = a.building_id AND b.name = 'Premier Facility Management'
  JOIN tbl_add_floor f ON f.fid = a.floor_id AND f.floor_no = 'OFF-10M-01'
  JOIN tbl_add_floor n ON n.floor_no = 'PFM-10M-01'
   SET a.floor_id = n.fid;

COMMIT;

-- Saved invoice split lines
START TRANSACTION;

UPDATE invoice
   SET invoice_split_items = REPLACE(invoice_split_items, '"unit":"GATEWAY-RETAIL-', '"unit":"GATEWAY-RET-')
 WHERE invoice_split_items LIKE '%"unit":"GATEWAY-RETAIL-%';

UPDATE invoice_split_items
   SET unit_no = REPLACE(unit_no, 'GATEWAY-RETAIL-', 'GATEWAY-RET-')
 WHERE unit_no LIKE 'GATEWAY-RETAIL-%';

COMMIT;

-- UNDO (run these statements without the leading "-- "; also renames back any RET unit added later)
-- START TRANSACTION;
-- UPDATE tbl_add_unit u JOIN tbl_add_building_info b ON b.bldid = u.building_id AND b.name = 'GATE WAY SHARED SPACES' SET u.unitcode = REPLACE(u.unitcode, u.unit_no, CONCAT('OFF-', SUBSTRING(u.unit_no, 6, 1), ' FLOOR')), u.unit_no = CONCAT('OFF-', SUBSTRING(u.unit_no, 6, 1), ' FLOOR') WHERE u.unit_no REGEXP '^RET-0[3-9]-01$';
-- UPDATE tbl_add_unit u JOIN tbl_add_building_info b ON b.bldid = u.building_id AND b.name = 'GATE WAY SHARED SPACES' SET u.unitcode = REPLACE(u.unitcode, 'RET-', 'RETAIL-'), u.unit_no = REPLACE(u.unit_no, 'RET-', 'RETAIL-') WHERE u.unit_no REGEXP '^RET-0[12]-[0-9]+$';
-- UPDATE tbl_add_floor f JOIN tbl_building_floor a ON a.floor_id = f.fid JOIN tbl_add_building_info b ON b.bldid = a.building_id AND b.name = 'GATE WAY SHARED SPACES' SET f.floor_no = CONCAT('OFF-', SUBSTRING(f.floor_no, 6, 1), ' FLOOR') WHERE f.floor_no REGEXP '^RET-0[3-9]-01$';
-- UPDATE tbl_add_floor f JOIN tbl_building_floor a ON a.floor_id = f.fid JOIN tbl_add_building_info b ON b.bldid = a.building_id AND b.name = 'GATE WAY SHARED SPACES' SET f.floor_no = REPLACE(f.floor_no, 'RET-', 'RETAIL-') WHERE f.floor_no REGEXP '^RET-0[12]-[0-9]+$';
-- UPDATE tbl_building_floor a JOIN tbl_add_floor n ON n.fid = a.floor_id AND n.floor_no = 'PFM-10M-01' JOIN tbl_add_floor f ON f.floor_no = 'OFF-10M-01' SET a.floor_id = f.fid;
-- DELETE FROM tbl_add_floor WHERE floor_no = 'PFM-10M-01';
-- UPDATE invoice SET invoice_split_items = REPLACE(invoice_split_items, '"unit":"GATEWAY-RET-', '"unit":"GATEWAY-RETAIL-') WHERE invoice_split_items LIKE '%"unit":"GATEWAY-RET-%';
-- UPDATE invoice_split_items SET unit_no = REPLACE(unit_no, 'GATEWAY-RET-', 'GATEWAY-RETAIL-') WHERE unit_no LIKE 'GATEWAY-RET-%';
-- COMMIT;
