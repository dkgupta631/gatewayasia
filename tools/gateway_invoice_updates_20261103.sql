CREATE TABLE IF NOT EXISTS currency_exchange_rate_history (
 rate_history_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
 from_currency VARCHAR(3) NOT NULL,
 to_currency VARCHAR(3) NOT NULL,
 effective_date DATE NOT NULL,
 exchange_rate DECIMAL(18,4) NOT NULL,
 updated_by INT NOT NULL DEFAULT 0,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY rate_by_date (from_currency,to_currency,effective_date,rate_history_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO currency_exchange_rate_history (from_currency,to_currency,effective_date,exchange_rate,updated_by)
SELECT r.from_currency,r.to_currency,'1900-01-01',r.exchange_rate,COALESCE(r.updated_by,0)
FROM currency_exchange_rates r
WHERE r.from_currency='USD' AND r.to_currency='KHR' AND r.exchange_rate>0
AND NOT EXISTS(SELECT 1 FROM currency_exchange_rate_history h WHERE BINARY h.from_currency=BINARY r.from_currency AND BINARY h.to_currency=BINARY r.to_currency);
ALTER TABLE invoice ADD COLUMN IF NOT EXISTS invoice_exchange_rate DECIMAL(18,4) NULL;
ALTER TABLE invoice ADD COLUMN IF NOT EXISTS invoice_exchange_rate_date DATE NULL;
ALTER TABLE contract_invoice ADD COLUMN IF NOT EXISTS invoice_notes LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;
CREATE TABLE IF NOT EXISTS auto_invoice_log (
 log_id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
 invoice_id INT NOT NULL,
 invoice_no VARCHAR(255) NOT NULL,
 invoice_complex INT NOT NULL DEFAULT 0,
 event VARCHAR(50) NOT NULL,
 actor_id INT NOT NULL DEFAULT 0,
 actor_type INT NOT NULL DEFAULT 0,
 origin VARCHAR(50) NOT NULL,
 notes TEXT,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY invoice_log (invoice_id,log_id),
 KEY complex_log (invoice_complex,log_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
UPDATE invoice i JOIN currency_exchange_rate_history h ON h.from_currency='USD' AND h.to_currency='KHR' AND h.effective_date='1900-01-01'
SET i.invoice_exchange_rate=h.exchange_rate,i.invoice_exchange_rate_date=h.effective_date
WHERE i.invoice_exchange_rate IS NULL;
INSERT INTO auto_invoice_log (invoice_id,invoice_no,invoice_complex,event,actor_id,actor_type,origin,notes,created_at)
SELECT i.invoice_id,i.invoice_no,COALESCE(i.invoice_complex,0),CASE WHEN s.module='Add' THEN 'Generated' ELSE s.module END,
COALESCE(s.created_user,0),COALESCE(s.created_user_type,0),'Existing audit','Imported from the existing invoice audit stamps.',s.created_at
FROM invoice i JOIN invoice_user_stamp s ON s.invoice_id=i.invoice_id
WHERE i.invoice_type IN ('auto_invoice','auto_bill_invoice') AND s.created_at IS NOT NULL
AND NOT EXISTS(SELECT 1 FROM auto_invoice_log l WHERE l.invoice_id=i.invoice_id)
GROUP BY i.invoice_id,i.invoice_no,i.invoice_complex,s.module,s.created_user,s.created_user_type,s.created_at;
INSERT INTO auto_invoice_log (invoice_id,invoice_no,invoice_complex,event,actor_id,actor_type,origin,notes)
SELECT i.invoice_id,i.invoice_no,COALESCE(i.invoice_complex,0),'Existing invoice',COALESCE(i.created_user,0),COALESCE(i.created_user_type,0),'Migration',
CONCAT('Existing auto invoice added to the log. Original creation timestamp: ',COALESCE(CAST(i.created_at AS CHAR),'unavailable'),'. Earlier generation or update events cannot be reconstructed.')
FROM invoice i WHERE i.invoice_type IN ('auto_invoice','auto_bill_invoice')
AND NOT EXISTS(SELECT 1 FROM auto_invoice_log l WHERE l.invoice_id=i.invoice_id);
