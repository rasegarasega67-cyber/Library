-- Run once on an existing database (phpMyAdmin > library_db > SQL tab). Safe to run again.

-- Member login passwords (only the hash is saved)
ALTER TABLE members ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) NOT NULL DEFAULT '';

-- Counts wrong passwords so login can be paused
CREATE TABLE IF NOT EXISTS login_attempts (
  id CHAR(40) NOT NULL PRIMARY KEY,
  tries INT NOT NULL,
  last_try INT NOT NULL
);
