CREATE TABLE IF NOT EXISTS resellers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(140) NOT NULL,
  phone VARCHAR(30) NULL,
  email VARCHAR(140) NULL,
  commission_type ENUM('fixed','percent') NOT NULL DEFAULT 'fixed',
  commission_value DECIMAL(10,2) NOT NULL DEFAULT 0,
  token_hash CHAR(64) NOT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_token_hash (token_hash)
);

CREATE TABLE IF NOT EXISTS wifi_tickets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  router_ticket_id VARCHAR(190) NOT NULL,
  voucher_code VARCHAR(190) NOT NULL,
  wifi_profile VARCHAR(120) NOT NULL,
  reseller_id BIGINT UNSIGNED NULL,
  sold_by_reseller_id BIGINT UNSIGNED NULL,
  created_price DECIMAL(10,2) NOT NULL DEFAULT 0,
  sold_price DECIMAL(10,2) NULL,
  status ENUM('available','sold','used','expired') NOT NULL DEFAULT 'available',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  sold_at DATETIME NULL,
  used_at DATETIME NULL,
  expired_at DATETIME NULL,
  CONSTRAINT fk_ticket_reseller FOREIGN KEY (reseller_id) REFERENCES resellers(id) ON DELETE SET NULL,
  CONSTRAINT fk_ticket_sold_by FOREIGN KEY (sold_by_reseller_id) REFERENCES resellers(id) ON DELETE SET NULL,
  UNIQUE KEY uniq_router_ticket_id (router_ticket_id),
  INDEX idx_reseller_status (reseller_id, status),
  INDEX idx_sold_by_date (sold_by_reseller_id, sold_at),
  INDEX idx_status (status)
);

CREATE TABLE IF NOT EXISTS reseller_sales (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reseller_id BIGINT UNSIGNED NOT NULL,
  ticket_id BIGINT UNSIGNED NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  commission_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  profit_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  sold_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sales_reseller FOREIGN KEY (reseller_id) REFERENCES resellers(id) ON DELETE CASCADE,
  CONSTRAINT fk_sales_ticket FOREIGN KEY (ticket_id) REFERENCES wifi_tickets(id) ON DELETE CASCADE,
  INDEX idx_reseller_sold_at (reseller_id, sold_at)
);
