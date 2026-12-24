-- Local MariaDB. Keep the columns the same as in schema.pgsql.sql.
CREATE TABLE IF NOT EXISTS inquiries (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  created_at DATETIME NOT NULL,               -- UTC, set by PHP
  lang CHAR(2) NOT NULL,
  topic VARCHAR(20) NOT NULL,                 -- obisk, stojalo, kartice
  business VARCHAR(120) NOT NULL,
  town VARCHAR(80) NOT NULL,
  contact VARCHAR(160) NOT NULL,
  contact_type VARCHAR(5) NOT NULL,           -- phone, email
  best_time VARCHAR(80) NOT NULL,             -- e.g. "tor-dop,cet-pop"; empty = any time
  message TEXT NOT NULL,
  marketing_consent SMALLINT NOT NULL,        -- 1 only when the box was ticked
  ip_hash CHAR(64) NULL                       -- rate limit only; cleared by the first submission after one hour
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE inquiries ADD COLUMN IF NOT EXISTS contact_verified_at DATETIME NULL; -- sender proved the email address
ALTER TABLE inquiries ADD COLUMN IF NOT EXISTS notified_at DATETIME NULL;         -- owner was emailed

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL UNIQUE,         -- lower case; proven once verified_at is set
  google_sub VARCHAR(64) NULL UNIQUE,         -- Google's fixed number of the person
  name VARCHAR(120) NOT NULL,
  created_at DATETIME NOT NULL,
  last_login_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE users ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) NULL; -- empty = signs in with a link or Google
ALTER TABLE users ADD COLUMN IF NOT EXISTS verified_at DATETIME NULL;           -- address confirmed; until then the account is locked
UPDATE users SET verified_at = created_at WHERE verified_at IS NULL AND password_hash IS NULL; -- accounts from before passwords

CREATE TABLE IF NOT EXISTS email_links (
  token_hash CHAR(64) NOT NULL PRIMARY KEY,   -- the link itself is never stored
  email VARCHAR(160) NOT NULL,
  ip_hash CHAR(64) NOT NULL,                  -- limit on sent emails
  created_at DATETIME NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE email_links ADD COLUMN IF NOT EXISTS inquiry_id INT UNSIGNED NULL; -- the request this link confirms; empty = sign-in link

-- Which version of the website is live: name 'site', value = key from app/site.php
CREATE TABLE IF NOT EXISTS settings (
    name VARCHAR(40) NOT NULL PRIMARY KEY,
    value VARCHAR(200) NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attempts to sign in with a password, for the limit. Older than a day are deleted.
CREATE TABLE IF NOT EXISTS login_tries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    ip_hash CHAR(64) NOT NULL,
    email_hash CHAR(64) NOT NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
