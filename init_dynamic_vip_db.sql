-- === <id=DB_SCHEMA> ===
-- //#explaining_the_function#
-- Initialize DB for session-based progress tracking
CREATE DATABASE IF NOT EXISTS dynamic_vip_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE dynamic_vip_db;

-- //#explaining_the_function#
-- Stores one row per session_token and tracks path completion + locks + VIP status
CREATE TABLE IF NOT EXISTS vip_sessions (
  session_token            VARCHAR(128) NOT NULL,

  has_visited_batoul       BOOLEAN NOT NULL DEFAULT FALSE,
  has_visited_flawla       BOOLEAN NOT NULL DEFAULT FALSE,
  has_visited_maizina      BOOLEAN NOT NULL DEFAULT FALSE,
  has_visited_sunshine     BOOLEAN NOT NULL DEFAULT FALSE,

  is_trapped               BOOLEAN NOT NULL DEFAULT FALSE,
  batoul_attempts          INT NOT NULL DEFAULT 0,

  vip_status               ENUM('locked','pending','approved') NOT NULL DEFAULT 'locked',

  created_at               TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at               TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (session_token)
);
-- === </id=DB_SCHEMA> ===
