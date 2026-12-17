-- CMS — MySQL schema (PHP backend). Waxaa shida install.php; dib u shididdiisu xogta ma tirtirto.

CREATE TABLE IF NOT EXISTS users (
  id CHAR(36) PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(190) NOT NULL DEFAULT '',
  is_platform_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auth_tokens (
  token_hash CHAR(64) PRIMARY KEY,
  user_id CHAR(36) NOT NULL,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS companies (
  id CHAR(36) PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  email VARCHAR(190), phone VARCHAR(60), whatsapp VARCHAR(60), website VARCHAR(190),
  address VARCHAR(255), city VARCHAR(120), country VARCHAR(120), tax_id VARCHAR(120),
  base_currency VARCHAR(10) NOT NULL DEFAULT 'USD',
  branches_limit INT NOT NULL DEFAULT 1,
  warehouses_limit INT NOT NULL DEFAULT 1,
  employee_seat_limit INT NOT NULL DEFAULT 5,
  status ENUM('trial','active','suspended','expired') NOT NULL DEFAULT 'trial',
  trial_ends_at DATETIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS company_memberships (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  user_id CHAR(36) NOT NULL,
  role ENUM('primary_owner','owner','manager','accountant','cashier','storekeeper','salesperson','employee') NOT NULL DEFAULT 'employee',
  status ENUM('invited','active','suspended') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY (company_id, user_id),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS branches (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  name VARCHAR(190) NOT NULL,
  address VARCHAR(255),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  name VARCHAR(190) NOT NULL,
  sku VARCHAR(120) NOT NULL,
  category VARCHAR(120) NOT NULL DEFAULT '',
  unit VARCHAR(60) NOT NULL DEFAULT '',
  cost DECIMAL(14,2) NOT NULL DEFAULT 0,
  price DECIMAL(14,2) NOT NULL DEFAULT 0,
  stock DECIMAL(14,3) NOT NULL DEFAULT 0,
  low_stock DECIMAL(14,3) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY (company_id, sku),
  CHECK (cost >= 0 AND price >= 0 AND stock >= 0 AND low_stock >= 0),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contacts (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  name VARCHAR(190) NOT NULL,
  kind VARCHAR(60) NOT NULL DEFAULT 'Customer',
  email VARCHAR(190), phone VARCHAR(60), whatsapp VARCHAR(60), company_name VARCHAR(190),
  address VARCHAR(255), tax_id VARCHAR(120), notes TEXT,
  balance DECIMAL(14,2) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sales (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  product_id CHAR(36),
  reference VARCHAR(40) NOT NULL UNIQUE,
  product VARCHAR(190) NOT NULL,
  qty DECIMAL(14,3) NOT NULL,
  total DECIMAL(14,2) NOT NULL,
  cost_total DECIMAL(14,2) NOT NULL,
  payment VARCHAR(30) NOT NULL,
  status VARCHAR(30) NOT NULL,
  date DATE NOT NULL,
  delivered_qty DECIMAL(14,3) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (qty > 0 AND total >= 0 AND cost_total >= 0),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS purchases (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  reference VARCHAR(40) NOT NULL UNIQUE,
  supplier VARCHAR(190) NOT NULL,
  product VARCHAR(190) NOT NULL,
  qty DECIMAL(14,3) NOT NULL DEFAULT 0,
  total DECIMAL(14,2) NOT NULL DEFAULT 0,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (qty >= 0 AND total >= 0),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS expenses (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  name VARCHAR(190) NOT NULL,
  category VARCHAR(120) NOT NULL,
  amount DECIMAL(14,2) NOT NULL,
  date DATE NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (amount >= 0),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tasks (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  title VARCHAR(255) NOT NULL,
  owner VARCHAR(190) NOT NULL DEFAULT '',
  due DATE NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS employees (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  name VARCHAR(190) NOT NULL,
  role VARCHAR(120) NOT NULL,
  branch VARCHAR(190) NOT NULL DEFAULT '',
  status VARCHAR(30) NOT NULL DEFAULT 'Active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS module_records (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  module_name VARCHAR(60) NOT NULL,
  name VARCHAR(190) NOT NULL,
  description TEXT NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY (company_id, module_name),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS audit_logs (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  user_id CHAR(36),
  action VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS platform_settings (
  id TINYINT PRIMARY KEY DEFAULT 1,
  display_name VARCHAR(190) NOT NULL DEFAULT 'Construction Management System',
  email VARCHAR(190), phone VARCHAR(60), whatsapp VARCHAR(60), website VARCHAR(190),
  address VARCHAR(255), city VARCHAR(120), country VARCHAR(120), tax_id VARCHAR(120),
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CHECK (id = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO platform_settings (id) VALUES (1);

CREATE TABLE IF NOT EXISTS module_catalog (
  module_name VARCHAR(60) PRIMARY KEY,
  monthly_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  annual_price DECIMAL(12,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO module_catalog (module_name, monthly_price, annual_price) VALUES
  ('Discuss',2,20),('Calendar',2,20),('Appointments',2,20),('To-do',2,20),
  ('Knowledge',2,20),('Contacts',2,20),('CRM',5,50),('Sales',6,60),
  ('Dashboards',3,30),('Point of Sale',6,60),('Accounting',8,80),('Documents',3,30),
  ('Project',5,50),('Planning',3,30),('Surveys',2,20),('Purchase',5,50),
  ('Inventory',7,70),('Barcode',3,30),('Sign',3,30),('Employees',3,30),
  ('Expenses',3,30),('WhatsApp',4,40),('Apps',0,0),('Settings',0,0)
ON DUPLICATE KEY UPDATE monthly_price = VALUES(monthly_price), annual_price = VALUES(annual_price);

CREATE TABLE IF NOT EXISTS company_modules (
  id CHAR(36) PRIMARY KEY,
  company_id CHAR(36) NOT NULL,
  module_name VARCHAR(60) NOT NULL,
  status ENUM('trial','active','expired','cancelled') NOT NULL DEFAULT 'trial',
  billing_cycle ENUM('monthly','annual') NOT NULL DEFAULT 'monthly',
  trial_ends_at DATETIME,
  custom_monthly_price DECIMAL(12,2),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY (company_id, module_name),
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (module_name) REFERENCES module_catalog(module_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
