CREATE DATABASE IF NOT EXISTS transfamily_bakery
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE transfamily_bakery;

CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  name          VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contents (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id       INT UNSIGNED NOT NULL,
  title         VARCHAR(140) NOT NULL,
  platform      VARCHAR(40)  NOT NULL,
  pillar        VARCHAR(40)  NOT NULL,
  status        VARCHAR(20)  NOT NULL DEFAULT 'Ide',
  scheduled_at  DATETIME     NOT NULL,
  video_url     VARCHAR(500) NULL,
  caption       MEDIUMTEXT   NULL,
  hashtags      VARCHAR(1000) NOT NULL DEFAULT '',
  views         INT UNSIGNED NOT NULL DEFAULT 0,
  likes         INT UNSIGNED NOT NULL DEFAULT 0,
  comments      INT UNSIGNED NOT NULL DEFAULT 0,
  shares        INT UNSIGNED NOT NULL DEFAULT 0,
  saves         INT UNSIGNED NOT NULL DEFAULT 0,
  leads         INT UNSIGNED NOT NULL DEFAULT 0,
  revenue       BIGINT UNSIGNED NOT NULL DEFAULT 0,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_contents_user_sched (user_id, scheduled_at),
  KEY idx_contents_status (status),
  CONSTRAINT fk_contents_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
