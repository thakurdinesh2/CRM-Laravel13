CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('owner', 'recruiter') NOT NULL DEFAULT 'recruiter',
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
  skey VARCHAR(64) NOT NULL,
  svalue TEXT NOT NULL,
  PRIMARY KEY (skey)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS candidates (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(160) NOT NULL,
  father_name VARCHAR(160) NOT NULL,
  dob DATE NULL,
  gender ENUM('male', 'female', 'other') NOT NULL,
  phone VARCHAR(32) NOT NULL,
  whatsapp VARCHAR(32) NOT NULL DEFAULT '',
  address VARCHAR(255) NOT NULL DEFAULT '',
  district VARCHAR(80) NOT NULL DEFAULT '',
  state VARCHAR(80) NOT NULL DEFAULT 'Punjab',
  trade VARCHAR(80) NOT NULL,
  experience_years DECIMAL(4,1) NOT NULL DEFAULT 0.0,
  licence_type VARCHAR(80) NOT NULL DEFAULT '',
  languages VARCHAR(160) NOT NULL DEFAULT '',
  passport_no VARCHAR(32) NOT NULL DEFAULT '',
  passport_expiry DATE NULL,
  passport_type VARCHAR(8) NOT NULL DEFAULT '',
  notes TEXT NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_candidates_name (full_name),
  KEY idx_candidates_phone (phone),
  KEY idx_candidates_passport (passport_no),
  KEY idx_candidates_trade (trade),
  KEY idx_candidates_passport_expiry (passport_expiry)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employers (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  company_name VARCHAR(180) NOT NULL,
  country VARCHAR(80) NOT NULL,
  city VARCHAR(80) NOT NULL DEFAULT '',
  contact_name VARCHAR(120) NOT NULL DEFAULT '',
  phone VARCHAR(40) NOT NULL DEFAULT '',
  email VARCHAR(190) NOT NULL DEFAULT '',
  sponsor_ref VARCHAR(80) NOT NULL DEFAULT '',
  notes TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_employers_country (country),
  KEY idx_employers_name (company_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS demands (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  employer_id INT UNSIGNED NOT NULL,
  trade VARCHAR(80) NOT NULL,
  country VARCHAR(80) NOT NULL,
  salary_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  salary_currency CHAR(3) NOT NULL DEFAULT 'AED',
  contract_months INT UNSIGNED NOT NULL DEFAULT 24,
  food_provided TINYINT(1) NOT NULL DEFAULT 0,
  accommodation_provided TINYINT(1) NOT NULL DEFAULT 0,
  age_min TINYINT UNSIGNED NULL,
  age_max TINYINT UNSIGNED NULL,
  experience_min DECIMAL(4,1) NOT NULL DEFAULT 0.0,
  seats INT UNSIGNED NOT NULL DEFAULT 1,
  status ENUM('open', 'on_hold', 'filled', 'closed') NOT NULL DEFAULT 'open',
  requirements TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_demands_employer (employer_id),
  KEY idx_demands_status (status),
  CONSTRAINT fk_demands_employer FOREIGN KEY (employer_id) REFERENCES employers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS placements (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  candidate_id INT UNSIGNED NOT NULL,
  demand_id INT UNSIGNED NOT NULL,
  stage VARCHAR(32) NOT NULL DEFAULT 'registered',
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_placement_pair (candidate_id, demand_id),
  KEY idx_placements_stage (stage),
  KEY idx_placements_active (candidate_id, active),
  KEY idx_placements_demand (demand_id, active),
  CONSTRAINT fk_placements_candidate FOREIGN KEY (candidate_id) REFERENCES candidates (id),
  CONSTRAINT fk_placements_demand FOREIGN KEY (demand_id) REFERENCES demands (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS placement_events (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  placement_id INT UNSIGNED NOT NULL,
  stage VARCHAR(32) NOT NULL,
  note VARCHAR(500) NOT NULL DEFAULT '',
  user_id INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_events_placement (placement_id, id),
  KEY idx_events_stage_time (stage, created_at),
  CONSTRAINT fk_events_placement FOREIGN KEY (placement_id) REFERENCES placements (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS documents (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  candidate_id INT UNSIGNED NOT NULL,
  doc_type VARCHAR(40) NOT NULL,
  status ENUM('missing', 'received', 'verified') NOT NULL DEFAULT 'missing',
  expiry_date DATE NULL,
  file_path VARCHAR(255) NULL,
  original_name VARCHAR(255) NULL,
  notes VARCHAR(255) NOT NULL DEFAULT '',
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_documents_candidate_type (candidate_id, doc_type),
  KEY idx_documents_expiry (expiry_date),
  CONSTRAINT fk_documents_candidate FOREIGN KEY (candidate_id) REFERENCES candidates (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS followups (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  candidate_id INT UNSIGNED NULL,
  demand_id INT UNSIGNED NULL,
  title VARCHAR(180) NOT NULL,
  due_at DATE NOT NULL,
  done_at DATETIME NULL,
  user_id INT UNSIGNED NULL,
  notes VARCHAR(500) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_followups_open (done_at, due_at),
  KEY idx_followups_candidate (candidate_id),
  KEY idx_followups_demand (demand_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS receipts (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  demand_id INT UNSIGNED NOT NULL,
  candidate_id INT UNSIGNED NULL,
  party ENUM('employer', 'candidate') NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  currency CHAR(3) NOT NULL,
  received_on DATE NOT NULL,
  note VARCHAR(255) NOT NULL DEFAULT '',
  user_id INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_receipts_demand (demand_id),
  KEY idx_receipts_date (received_on),
  CONSTRAINT fk_receipts_demand FOREIGN KEY (demand_id) REFERENCES demands (id),
  CONSTRAINT fk_receipts_candidate FOREIGN KEY (candidate_id) REFERENCES candidates (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
