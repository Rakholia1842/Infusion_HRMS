-- Infusion HRMS (legacy app) database schema.
-- Rebuilt on 2026-12-06 from the SQL in the PHP code, because no dump was in the
-- repository and the local backup's InnoDB files could not be read.
-- Column types are inferred; compare with production (SHOW CREATE TABLE) before
-- relying on this file for anything but local testing.
-- Works on MySQL 8 and MariaDB 10.4+.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS departments (
  id          INT UNSIGNED NOT NULL,          -- assigned in code as MAX(id)+1
  name        VARCHAR(100) NOT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_departments_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS designations (
  id          INT UNSIGNED NOT NULL,          -- assigned in code as MAX(id)+1
  title       VARCHAR(100) NOT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_designations_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  uid            VARCHAR(64)  NOT NULL,
  name           VARCHAR(150) NOT NULL,
  email          VARCHAR(190) NOT NULL,
  password       VARCHAR(255) NOT NULL,
  role           VARCHAR(100) NULL,           -- designation title
  department     VARCHAR(100) NULL,           -- department name; also the app role (Admin, HR, Sales)
  status         VARCHAR(20)  NOT NULL DEFAULT 'active',  -- active | inactive
  name_active    VARCHAR(64)  NULL,           -- uid of HR user who activated
  name_inactive  VARCHAR(64)  NULL,           -- uid of HR user who deactivated
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_users_uid (uid),
  UNIQUE KEY uk_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS onboarding_tokens (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  form_name        VARCHAR(150) NOT NULL,
  token            VARCHAR(64)  NOT NULL,
  issued_to_email  VARCHAR(190) NULL,
  issued_at        DATETIME NOT NULL,
  expires_at       DATETIME NOT NULL,
  is_used          INT NOT NULL DEFAULT 0,     -- submission count (link allows up to 11)
  used_at          DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_onboarding_tokens_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS employee_submissions (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  uid               VARCHAR(64)  NULL,
  name              VARCHAR(150) NOT NULL,
  email             VARCHAR(190) NOT NULL,
  mobile            VARCHAR(20)  NULL,
  dob               DATE NULL,
  joining_location  VARCHAR(150) NULL,
  experience        VARCHAR(100) NULL,
  family_contact    VARCHAR(20)  NULL,
  family_relation   VARCHAR(50)  NULL,
  resume            VARCHAR(500) NULL,
  experience_doc    VARCHAR(500) NULL,
  id_proof          VARCHAR(500) NULL,
  address_proof     VARCHAR(500) NULL,
  education_docs    VARCHAR(500) NULL,
  pcc               VARCHAR(500) NULL,
  folder_path       VARCHAR(500) NULL,
  status            VARCHAR(20)  NOT NULL DEFAULT 'pending',  -- pending | done | rejected
  submitted_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_employee_submissions_uid (uid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS offer_inputs (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  uid                VARCHAR(64)  NOT NULL,
  designation        VARCHAR(100) NULL,
  department         VARCHAR(100) NULL,
  salary             VARCHAR(50)  NULL,
  employment_type    VARCHAR(50)  NULL,
  contract_tenure    VARCHAR(50)  NULL,
  joining_date       DATE NULL,
  offer_letter_path  VARCHAR(500) NULL,
  hr_offer_name      VARCHAR(64)  NULL,
  hr_email_name      VARCHAR(64)  NULL,
  email_status       VARCHAR(20)  NOT NULL DEFAULT 'pending',  -- pending | sent
  created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_offer_inputs_uid (uid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS offer_letter_fields (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  field_key    VARCHAR(100) NOT NULL,
  label        VARCHAR(150) NOT NULL,
  input_type   VARCHAR(30)  NOT NULL DEFAULT 'text',
  options      TEXT NULL,
  is_required  TINYINT(1) NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uk_offer_letter_fields_key (field_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS offer_templates (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(150) NOT NULL,
  version     VARCHAR(30)  NULL,
  html        LONGTEXT NOT NULL,
  is_active   TINYINT(1) NOT NULL DEFAULT 0,
  created_by  VARCHAR(64) NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS custom_forms (
  id                     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  form_name              VARCHAR(150) NOT NULL,
  form_slug              VARCHAR(190) NOT NULL,
  description            TEXT NULL,
  submission_limit       VARCHAR(20) NULL,
  can_submit_multiple    TINYINT(1) NOT NULL DEFAULT 0,
  is_active              TINYINT(1) NOT NULL DEFAULT 1,
  is_public              TINYINT(1) NOT NULL DEFAULT 0,
  dashboard_notify       TINYINT(1) NOT NULL DEFAULT 0,
  is_embed_enabled       TINYINT(1) NOT NULL DEFAULT 0,
  form_type              VARCHAR(30) NULL,
  created_by             VARCHAR(64) NULL,
  response_designations  LONGTEXT NULL,      -- JSON array of designation titles
  response_departments   LONGTEXT NULL,      -- JSON array of department names
  view_designations      LONGTEXT NULL,
  view_departments       LONGTEXT NULL,
  created_at             TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_custom_forms_slug (form_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS custom_form_fields (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  form_id           INT UNSIGNED NOT NULL,
  label             VARCHAR(255) NOT NULL,
  field_key         VARCHAR(150) NULL,
  field_type        VARCHAR(30)  NOT NULL,
  is_required       TINYINT(1) NOT NULL DEFAULT 0,
  options           TEXT NULL,
  correct_answer    TEXT NULL,
  validation_rules  TEXT NULL,
  sort_order        INT NOT NULL DEFAULT 0,
  created_at        DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_custom_form_fields_form (form_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS custom_form_responses (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  form_id       INT UNSIGNED NOT NULL,
  field_id      INT UNSIGNED NOT NULL,
  uid           VARCHAR(64) NOT NULL,
  response      TEXT NULL,
  submitted_at  DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_cfr_form_uid (form_id, uid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS custom_form_responses_public (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  form_id       INT UNSIGNED NOT NULL,
  field_id      INT UNSIGNED NOT NULL,
  pid           VARCHAR(64) NOT NULL,
  response      TEXT NULL,
  submitted_at  DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_cfrp_form (form_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS external_forms (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title        VARCHAR(150) NOT NULL,
  embed_url    VARCHAR(1000) NOT NULL,
  description  TEXT NULL,
  created_by   VARCHAR(64) NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS external_form_targets (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  form_id         INT UNSIGNED NOT NULL,
  user_id         LONGTEXT NULL,             -- JSON array of user uids
  designation_id  LONGTEXT NULL,             -- JSON array of designation titles
  department_id   LONGTEXT NULL,             -- JSON array of department names
  role_type       VARCHAR(20) NOT NULL DEFAULT 'responder',
  PRIMARY KEY (id),
  KEY idx_eft_form (form_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
