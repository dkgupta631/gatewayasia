CREATE TABLE IF NOT EXISTS contract_invoice_items (
  item_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  auto_invoice_id INT NOT NULL,
  item_date DATE NOT NULL,
  item_due_date DATE NOT NULL,
  item_type VARCHAR(25) NOT NULL,
  item VARCHAR(225) NOT NULL,
  description TEXT,
  units DECIMAL(10,2) NOT NULL,
  rate DECIMAL(10,2) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  KEY schedule_items (auto_invoice_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE invoice_details ADD COLUMN IF NOT EXISTS invoice_item_due_date DATE NULL AFTER invoice_item_date;
ALTER TABLE cron_invoice_details ADD COLUMN IF NOT EXISTS invoice_item_due_date DATE NULL AFTER invoice_item_date;
ALTER TABLE contract_invoice ENGINE=InnoDB;
ALTER TABLE contract_invoice_total ENGINE=InnoDB;
ALTER TABLE cron_invoice ENGINE=InnoDB;
ALTER TABLE cron_invoice_details ENGINE=InnoDB;
