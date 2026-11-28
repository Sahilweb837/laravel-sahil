-- ============================================================================
-- NETCODER TECHNOLOGY - HIGH-CONCURRENCY SCHOLARSHIP ENGINE OPTIMIZATION
-- Designed for 1,000+ Concurrent Students Taking Online CBT Assessment
-- Target Engine: MySQL 8.0+ / MariaDB 10.5+ (InnoDB)
-- ============================================================================

-- ----------------------------------------------------------------------------
-- 1. MYSQL INNODB SERVER-LEVEL TUNING FOR 1,000 CONCURRENT USERS
-- (Run as MySQL root / paste into my.cnf / Cloudways Advanced Settings)
-- ----------------------------------------------------------------------------
-- Allows 1,500 simultaneous connection handles (1000 students + web workers)
SET GLOBAL max_connections = 1500;

-- Prevents slow disk sync on every single INSERT during mass exam submission.
-- Flushes log buffer to OS cache every second, giving 10x-20x write throughput.
SET GLOBAL innodb_flush_log_at_trx_commit = 2;

-- Timeout for waiting on row locks (prevents cascading HTTP 504 worker blocks)
SET GLOBAL innodb_lock_wait_timeout = 20;

-- Thread caching to prevent thread creation overhead during traffic spikes
SET GLOBAL thread_cache_size = 128;

-- Table cache for high-concurrency descriptors
SET GLOBAL table_open_cache = 4000;
SET GLOBAL table_definition_cache = 2000;

-- In-memory temporary tables for rapid grouping and joins
SET GLOBAL tmp_table_size = 67108864;      -- 64MB
SET GLOBAL max_heap_table_size = 67108864; -- 64MB

-- ----------------------------------------------------------------------------
-- 2. HIGH-THROUGHPUT TABLE: SCHOLARSHIP QUESTIONS
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `scholarship_questions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(100) NOT NULL DEFAULT 'aptitude',
  `tech_track` VARCHAR(150) NULL DEFAULT NULL,
  `question` TEXT NOT NULL,
  `option_a` TEXT NOT NULL,
  `option_b` TEXT NOT NULL,
  `option_c` TEXT NOT NULL,
  `option_d` TEXT NOT NULL,
  `correct_option` VARCHAR(5) NOT NULL DEFAULT 'A',
  `difficulty` VARCHAR(20) NOT NULL DEFAULT 'medium',
  `explanation` TEXT NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  -- Composite B-Tree Indexes for Instant In-Memory Lookup
  KEY `idx_sq_active_cat_id` (`is_active`, `category`, `id`),
  KEY `idx_sq_active_track` (`is_active`, `tech_track`),
  KEY `idx_sq_difficulty` (`difficulty`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. HIGH-THROUGHPUT TABLE: SCHOLARSHIP TEST ATTEMPTS
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `scholarship_test_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `student_name` VARCHAR(255) NULL DEFAULT NULL,
  `student_phone` VARCHAR(30) NULL DEFAULT NULL,
  `student_email` VARCHAR(255) NULL DEFAULT NULL,
  `college` VARCHAR(255) NULL DEFAULT NULL,
  `city` VARCHAR(100) NULL DEFAULT NULL,
  `education_level` VARCHAR(150) NULL DEFAULT NULL,
  `payment_status` VARCHAR(50) NOT NULL DEFAULT 'unpaid',
  `attempt_status` VARCHAR(50) NOT NULL DEFAULT 'active',
  `tech_track` VARCHAR(150) NOT NULL DEFAULT 'Full Stack Web Development',
  `course_slug` VARCHAR(150) NULL DEFAULT NULL,
  `duration` VARCHAR(50) NOT NULL DEFAULT '6_weeks',
  `mode` VARCHAR(50) NOT NULL DEFAULT 'offline',
  `base_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `discounted_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `score` INT NOT NULL DEFAULT 0,
  `total_questions` INT NOT NULL DEFAULT 30,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `discount_percent` INT NOT NULL DEFAULT 20,
  `tier_label` VARCHAR(150) NULL DEFAULT NULL,
  `coupon_code` VARCHAR(100) NOT NULL,
  `coupon_unique_id` VARCHAR(64) NOT NULL,
  `is_used` TINYINT(1) NOT NULL DEFAULT 0,
  `used_at` TIMESTAMP NULL DEFAULT NULL,
  `used_by_phone` VARCHAR(30) NULL DEFAULT NULL,
  `used_by_email` VARCHAR(255) NULL DEFAULT NULL,
  `order_id` VARCHAR(100) NULL DEFAULT NULL,
  `max_uses` INT NOT NULL DEFAULT 1,
  `times_used` INT NOT NULL DEFAULT 0,
  `answers_summary` LONGTEXT NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  -- Ultra-fast lookup indexes avoiding full-table locks during 1,000 student check
  KEY `idx_sta_phone_status` (`student_phone`, `attempt_status`),
  KEY `idx_sta_email_status` (`student_email`, `attempt_status`),
  KEY `idx_sta_user_status` (`user_id`, `attempt_status`),
  UNIQUE KEY `idx_sta_coupon_unique` (`coupon_code`),
  KEY `idx_sta_coupon_uid` (`coupon_unique_id`),
  KEY `idx_sta_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. HIGH-THROUGHPUT TABLE: TRAINING APPLICATIONS (LEAD ENGINE)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `training_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_no` VARCHAR(64) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `college` VARCHAR(255) NULL DEFAULT NULL,
  `qualification` VARCHAR(255) NULL DEFAULT NULL,
  `course_domain` VARCHAR(150) NOT NULL,
  `course_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `duration` VARCHAR(50) NOT NULL DEFAULT '45_days',
  `mode` VARCHAR(50) NOT NULL DEFAULT 'offline',
  `batch_start` VARCHAR(100) NULL DEFAULT NULL,
  `otp_code` VARCHAR(10) NULL DEFAULT NULL,
  `otp_verified` TINYINT(1) NOT NULL DEFAULT 1,
  `status` VARCHAR(50) NOT NULL DEFAULT 'pending',
  `payment_status` VARCHAR(50) NOT NULL DEFAULT 'unpaid',
  `amount` DECIMAL(10,2) NULL DEFAULT NULL,
  `plan_type` VARCHAR(100) NULL DEFAULT NULL,
  `transaction_id` VARCHAR(150) NULL DEFAULT NULL,
  `project_title` VARCHAR(255) NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_ta_app_no` (`application_no`),
  KEY `idx_ta_phone_status` (`phone`, `status`),
  KEY `idx_ta_email_status` (`email`, `status`),
  KEY `idx_ta_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. SCALABLE OTP VERIFICATIONS TABLE (FAST CONCURRENCY FALLBACK)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `scholarship_otp_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `phone` VARCHAR(20) NOT NULL,
  `otp_code` VARCHAR(10) NOT NULL,
  `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NOT NULL,
  `attempts` INT NOT NULL DEFAULT 0,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sov_phone_expires` (`phone`, `expires_at`, `is_verified`),
  KEY `idx_sov_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. INDEX HARDENING ON USERS & SESSIONS TABLE
-- ----------------------------------------------------------------------------
-- Accelerates auth lookups and prevents table locks during 1,000 student logins
ALTER TABLE `users` ADD INDEX IF NOT EXISTS `idx_users_phone` (`phone`);
ALTER TABLE `users` ADD INDEX IF NOT EXISTS `idx_users_role_status` (`role`, `status`);

-- ----------------------------------------------------------------------------
-- 7. CLEANUP OLD SESSIONS & VERIFICATIONS (RUN PERIODICALLY)
-- ----------------------------------------------------------------------------
-- DELETE FROM `scholarship_otp_verifications` WHERE `expires_at` < NOW() - INTERVAL 1 DAY;
