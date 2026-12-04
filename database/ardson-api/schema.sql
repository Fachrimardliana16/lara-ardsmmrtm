-- ============================================================
-- Ardson Maritime — canonical MySQL/MariaDB schema.
--
-- This schema matches the PHP API in public/api (string IDs,
-- sort_order, extra JSON, settings id=1). Import once into an empty
-- database, then seed through the application or a private JSON seed.
-- SQLite uses database/ardson-api/schema.sqlite.sql.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS `counters` (
    `name`  VARCHAR(64) NOT NULL PRIMARY KEY,
    `value` BIGINT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `settings` (
    `id`   INT NOT NULL PRIMARY KEY,
    `data` LONGTEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
    `id`                VARCHAR(64)  NOT NULL PRIMARY KEY,
    `sort_order`        INT          NOT NULL DEFAULT 0,
    `title`             VARCHAR(120) NOT NULL,
    `category`          VARCHAR(16)  NOT NULL,
    `vessel_type`       VARCHAR(120) NOT NULL,
    `vessel_name`       VARCHAR(120) DEFAULT NULL,
    `principal`         VARCHAR(160) NOT NULL,
    `flag_state`        VARCHAR(80)  DEFAULT NULL,
    `salary_min`        INT          DEFAULT NULL,
    `salary_max`        INT          DEFAULT NULL,
    `salary_currency`   VARCHAR(8)   DEFAULT 'USD',
    `contract_duration` VARCHAR(60)  DEFAULT NULL,
    `joining_date`      VARCHAR(32)  DEFAULT NULL,
    `image`             VARCHAR(255) DEFAULT NULL,
    `status`            VARCHAR(16)  NOT NULL DEFAULT 'open',
    `posted_at`         VARCHAR(40)  DEFAULT NULL,
    `extra`             LONGTEXT     DEFAULT NULL,
    KEY `jobs_sort` (`sort_order`),
    KEY `jobs_status` (`status`),
    KEY `jobs_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `seafarers` (
    `id`                VARCHAR(64)  NOT NULL PRIMARY KEY,
    `sort_order`        INT          NOT NULL DEFAULT 0,
    `reference`         VARCHAR(32)  NOT NULL,
    `name`              VARCHAR(120) NOT NULL,
    `email`             VARCHAR(160) NOT NULL,
    `phone`             VARCHAR(32)  NOT NULL,
    `applied_rank`      VARCHAR(120) NOT NULL,
    `vessel_experience` VARCHAR(80)  NOT NULL DEFAULT 'Other',
    `certifications`    LONGTEXT     DEFAULT NULL,
    `cv_file`           VARCHAR(255) DEFAULT NULL,
    `applied_job_id`    VARCHAR(64)  DEFAULT NULL,
    `consent_at`        VARCHAR(40)  DEFAULT NULL,
    `consent_version`   VARCHAR(40)  DEFAULT NULL,
    `status`            VARCHAR(16)  NOT NULL DEFAULT 'new',
    `notes`             TEXT         DEFAULT NULL,
    `screened_by`       VARCHAR(160) DEFAULT NULL,
    `screened_at`       VARCHAR(40)  DEFAULT NULL,
    `created_at`        VARCHAR(40)  NOT NULL,
    `updated_at`        VARCHAR(40)  DEFAULT NULL,
    KEY `seafarers_sort` (`sort_order`),
    KEY `seafarers_email` (`email`),
    KEY `seafarers_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `crew_requests` (
    `id`                VARCHAR(64)  NOT NULL PRIMARY KEY,
    `sort_order`        INT          NOT NULL DEFAULT 0,
    `reference`         VARCHAR(32)  NOT NULL,
    `company_name`      VARCHAR(160) NOT NULL,
    `email`             VARCHAR(160) NOT NULL,
    `vessel_type`       VARCHAR(120) NOT NULL,
    `joining_date`      VARCHAR(32)  DEFAULT NULL,
    `required_ranks`    TEXT         NOT NULL,
    `contract_duration` VARCHAR(60)  DEFAULT NULL,
    `flag_state`        VARCHAR(80)  DEFAULT NULL,
    `status`            VARCHAR(16)  NOT NULL DEFAULT 'new',
    `emergency`         TINYINT(1)   NOT NULL DEFAULT 0,
    `port`              VARCHAR(120) DEFAULT NULL,
    `reason`            TEXT         DEFAULT NULL,
    `notes`             TEXT         DEFAULT NULL,
    `assigned_to`       VARCHAR(160) DEFAULT NULL,
    `created_at`        VARCHAR(40)  NOT NULL,
    `updated_at`        VARCHAR(40)  DEFAULT NULL,
    KEY `requests_sort` (`sort_order`),
    KEY `requests_status` (`status`),
    KEY `requests_emergency` (`emergency`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contacts` (
    `id`         VARCHAR(64)  NOT NULL PRIMARY KEY,
    `sort_order` INT          NOT NULL DEFAULT 0,
    `name`       VARCHAR(120) NOT NULL,
    `email`      VARCHAR(160) NOT NULL,
    `message`    TEXT         NOT NULL,
    `status`     VARCHAR(16)  NOT NULL DEFAULT 'unread',
    `notes`      TEXT         DEFAULT NULL,
    `created_at` VARCHAR(40)  NOT NULL,
    `updated_at` VARCHAR(40)  DEFAULT NULL,
    KEY `contacts_sort` (`sort_order`),
    KEY `contacts_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subscribers` (
    `email`         VARCHAR(160) NOT NULL PRIMARY KEY,
    `subscribed_at` VARCHAR(40)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `insights` (
    `id`         VARCHAR(64)  NOT NULL PRIMARY KEY,
    `sort_order` INT          NOT NULL DEFAULT 0,
    `slug`       VARCHAR(180) NOT NULL,
    `title`      VARCHAR(200) NOT NULL,
    `tag`        VARCHAR(60)  DEFAULT NULL,
    `date`       VARCHAR(32)  DEFAULT NULL,
    `read`       VARCHAR(40)  DEFAULT NULL,
    `image`      VARCHAR(500) DEFAULT NULL,
    `lede`       TEXT         DEFAULT NULL,
    `body`       LONGTEXT     DEFAULT NULL,
    `status`     VARCHAR(16)  NOT NULL DEFAULT 'draft',
    `created_at` VARCHAR(40)  NOT NULL,
    `extra`      LONGTEXT     DEFAULT NULL,
    UNIQUE KEY `insights_slug_unique` (`slug`),
    KEY `insights_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `roles` (
    `id`          VARCHAR(64) NOT NULL PRIMARY KEY,
    `sort_order`  INT         NOT NULL DEFAULT 0,
    `slug`        VARCHAR(80) NOT NULL,
    `name`        VARCHAR(120) NOT NULL,
    `description` TEXT        DEFAULT NULL,
    `permissions` LONGTEXT    DEFAULT NULL,
    `locked`      TINYINT(1)  NOT NULL DEFAULT 0,
    UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_users` (
    `id`            VARCHAR(64)  NOT NULL PRIMARY KEY,
    `sort_order`    INT          NOT NULL DEFAULT 0,
    `name`          VARCHAR(120) NOT NULL,
    `email`         VARCHAR(160) NOT NULL,
    `role`          VARCHAR(80)  NOT NULL DEFAULT 'viewer',
    `status`        VARCHAR(16)  NOT NULL DEFAULT 'invited',
    `password_hash` VARCHAR(255) DEFAULT NULL,
    `created_at`    VARCHAR(40)  NOT NULL,
    `last_login`    VARCHAR(40)  DEFAULT NULL,
    UNIQUE KEY `admin_users_email_unique` (`email`),
    KEY `admin_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_password_resets` (
    `id`         BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `user_id`    VARCHAR(64)  NOT NULL,
    `email`      VARCHAR(160) NOT NULL,
    `token_hash` CHAR(64)     NOT NULL,
    `expires_at` BIGINT       NOT NULL,
    `used_at`    BIGINT       DEFAULT NULL,
    `created_at` VARCHAR(40)  NOT NULL,
    UNIQUE KEY `password_resets_token_unique` (`token_hash`),
    KEY `password_resets_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_sessions` (
    `token_hash` CHAR(64)     NOT NULL PRIMARY KEY,
    `user`       VARCHAR(160) NOT NULL,
    `user_id`    VARCHAR(64)  DEFAULT NULL,
    `issued_at`  BIGINT       NOT NULL,
    `expires_at` BIGINT       NOT NULL,
    KEY `sessions_expiry` (`expires_at`),
    KEY `sessions_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notification_seen` (
    `user_id`   VARCHAR(64) NOT NULL,
    `item_type` VARCHAR(20) NOT NULL,
    `item_id`   VARCHAR(64) NOT NULL,
    `seen_at`   VARCHAR(40) NOT NULL,
    PRIMARY KEY (`user_id`, `item_type`, `item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `logs` (
    `seq`        BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id`         VARCHAR(64) NOT NULL,
    `level`      VARCHAR(16) NOT NULL DEFAULT 'info',
    `actor`      VARCHAR(160) NOT NULL DEFAULT 'system',
    `action`     VARCHAR(200) NOT NULL DEFAULT '',
    `target`     VARCHAR(255) NOT NULL DEFAULT '',
    `detail`     LONGTEXT DEFAULT NULL,
    `created_at` VARCHAR(40) NOT NULL,
    UNIQUE KEY `logs_id_unique` (`id`),
    KEY `logs_level` (`level`),
    KEY `logs_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `backups` (
    `id`         VARCHAR(64)  NOT NULL PRIMARY KEY,
    `sort_order` INT          NOT NULL DEFAULT 0,
    `filename`   VARCHAR(255) NOT NULL,
    `payload`    LONGTEXT     NOT NULL,
    `created_at` VARCHAR(40)  NOT NULL,
    `created_by` VARCHAR(160) NOT NULL DEFAULT '',
    `size_kb`    INT          NOT NULL DEFAULT 1,
    `status`     VARCHAR(16)  NOT NULL DEFAULT 'ready',
    `counts`     LONGTEXT     DEFAULT NULL,
    KEY `backups_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`id`, `data`) VALUES (1, '{}')
    ON DUPLICATE KEY UPDATE `id` = `id`;
