/* Create database */
CREATE DATABASE IF NOT EXISTS zentrobuy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE zentrobuy;

/* Drop old tables if they exist (optional – for a clean reset) */
DROP TABLE IF EXISTS login_activity;
DROP TABLE IF EXISTS search_queries;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS users;

/* 1) Users table */
CREATE TABLE users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    first_name       VARCHAR(100)  NOT NULL,
    last_name        VARCHAR(100),
    email            VARCHAR(255)  NOT NULL UNIQUE,
    password_hash    VARCHAR(255)  NOT NULL,
    usage_preference VARCHAR(100),
    created_at       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP     NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    last_login_at    TIMESTAMP     NULL DEFAULT NULL,
    is_active        TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB;

/* 2) Contact messages */
CREATE TABLE contact_messages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id      BIGINT UNSIGNED NULL,
    full_name    VARCHAR(150) NOT NULL,
    email        VARCHAR(255) NOT NULL,
    phone        VARCHAR(20),
    subject      VARCHAR(255),
    message_body TEXT         NOT NULL,
    status       VARCHAR(20)  NOT NULL DEFAULT 'open',
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    handled_at   TIMESTAMP    NULL DEFAULT NULL,
    CONSTRAINT fk_contact_user
      FOREIGN KEY (user_id) REFERENCES users(id)
      ON DELETE SET NULL
) ENGINE=InnoDB;

/* 3) Search queries */
CREATE TABLE search_queries (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NULL,
    query_text  VARCHAR(255) NOT NULL,
    source_page VARCHAR(50)  NOT NULL DEFAULT 'main',
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_ip     VARCHAR(45),
    user_agent  VARCHAR(255),
    CONSTRAINT fk_search_user
      FOREIGN KEY (user_id) REFERENCES users(id)
      ON DELETE SET NULL
) ENGINE=InnoDB;

/* 4) Login activity */
CREATE TABLE login_activity (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id    BIGINT UNSIGNED NOT NULL,
    login_at   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    success    TINYINT(1)      NOT NULL DEFAULT 1,
    CONSTRAINT fk_login_user
      FOREIGN KEY (user_id) REFERENCES users(id)
      ON DELETE CASCADE
) ENGINE=InnoDB;
