-- =========================================================================================
-- NETCODER TECHNOLOGY - SCHOLARSHIP & TRAINING CANDIDATES SQL DATABASE SCHEMA
-- File: database/scholarship_tables_and_archive.sql
-- Description: Full MySQL structure for Active Attempts, SQL Permanent Archive, and Applications
-- =========================================================================================

-- 1. SCHOLARSHIP TEST ATTEMPTS TABLE (Active Candidates & Retake Guard)
-- Ye table student ke active test results aur coupon codes store karti hai.
CREATE TABLE IF NOT EXISTS `scholarship_test_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `student_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `college` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education_level` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `attempt_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `tech_track` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '45_days',
  `mode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `base_fee` decimal(10,2) NOT NULL DEFAULT '4500.00',
  `discounted_fee` decimal(10,2) NOT NULL DEFAULT '3150.00',
  `score` int NOT NULL DEFAULT '0',
  `total_questions` int NOT NULL DEFAULT '30',
  `percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `discount_percent` int NOT NULL DEFAULT '20',
  `tier_label` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_code` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_unique_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT '0',
  `used_at` timestamp NULL DEFAULT NULL,
  `used_by_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `used_by_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_uses` int NOT NULL DEFAULT '1',
  `times_used` int NOT NULL DEFAULT '0',
  `answers_summary` longtext COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sch_phone` (`student_phone`),
  KEY `idx_sch_email` (`student_email`),
  KEY `idx_sch_coupon` (`coupon_code`),
  KEY `idx_sch_user_id` (`user_id`),
  KEY `idx_sch_used` (`is_used`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 2. SCHOLARSHIP ATTEMPTS ARCHIVE TABLE (Permanent SQL Storage - Never Deleted)
-- Jab Admin 'Delete & Allow Retake' karta hai, student ka record yahan permanently save rehta hai,
-- taaki student test dubara de sake aur Admin kabhi bhi pura historical data CSV me export kar sake.
CREATE TABLE IF NOT EXISTS `scholarship_attempts_archive` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `original_attempt_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `student_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `college` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education_level` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `tech_track` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '45_days',
  `mode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `base_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discounted_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `score` int NOT NULL DEFAULT '0',
  `total_questions` int NOT NULL DEFAULT '30',
  `percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `discount_percent` int NOT NULL DEFAULT '20',
  `tier_label` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_code` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_unique_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT '0',
  `used_at` timestamp NULL DEFAULT NULL,
  `used_by_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `used_by_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_uses` int NOT NULL DEFAULT '1',
  `times_used` int NOT NULL DEFAULT '0',
  `answers_summary` longtext COLLATE utf8mb4_unicode_ci,
  `archive_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active', -- 'active', 'retake_reset', 'deleted_by_admin'
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_arch_orig_id` (`original_attempt_id`),
  KEY `idx_arch_phone` (`student_phone`),
  KEY `idx_arch_email` (`student_email`),
  KEY `idx_arch_coupon` (`coupon_code`),
  KEY `idx_arch_status` (`archive_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3. INDUSTRIAL TRAINING APPLICATIONS TABLE (Full Lead Applications)
CREATE TABLE IF NOT EXISTS `training_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `college` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_domain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_id` bigint unsigned DEFAULT NULL,
  `duration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '45_days',
  `mode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `batch_start` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_verified` tinyint(1) NOT NULL DEFAULT '1',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `amount` decimal(10,2) DEFAULT NULL,
  `plan_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `training_applications_application_no_unique` (`application_no`),
  KEY `training_applications_email_index` (`email`),
  KEY `training_applications_phone_index` (`phone`),
  KEY `training_applications_duration_index` (`duration`),
  KEY `training_applications_status_index` (`status`),
  KEY `training_applications_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =========================================================================================
-- HELPFUL SQL QUERIES (Copy-Paste Ready for phpMyAdmin / MySQL Workbench)
-- =========================================================================================

-- Query A: View All Active Scholarship Candidates
SELECT 
    id, student_name, student_phone, student_email, college, tech_track, 
    duration, score, percentage, discount_percent, coupon_code, payment_status, created_at 
FROM scholarship_test_attempts 
ORDER BY id DESC;

-- Query B: View All Archived & Retake Reset Candidates (Safe Historical Data)
SELECT 
    id, original_attempt_id, student_name, student_phone, student_email, college, 
    score, percentage, discount_percent, coupon_code, archive_status, archived_at, created_at 
FROM scholarship_attempts_archive 
ORDER BY id DESC;

-- Query C: Export All Candidates (Active + Archived) with Clean Headers for CSV Report
SELECT 
    'Active Candidate' AS candidate_type,
    a.id AS record_id,
    a.student_name,
    a.student_phone,
    a.student_email,
    COALESCE(a.college, 'Direct Candidate') AS college,
    a.tech_track,
    a.duration,
    a.mode,
    a.score,
    a.total_questions,
    CONCAT(a.percentage, '%') AS percentage,
    CONCAT(a.discount_percent, '%') AS scholarship_discount,
    a.base_fee,
    a.discounted_fee,
    a.coupon_code,
    CASE WHEN a.is_used = 1 THEN 'REDEEMED' ELSE 'AVAILABLE' END AS coupon_status,
    UPPER(a.payment_status) AS payment_status,
    DATE_FORMAT(a.created_at, '%d-%b-%Y %h:%i %p') AS attempt_date
FROM scholarship_test_attempts a

UNION ALL

SELECT 
    CASE WHEN arc.archive_status = 'retake_reset' THEN 'Retake Allowed (Previous Attempt)' ELSE 'Archived Record' END AS candidate_type,
    arc.id AS record_id,
    arc.student_name,
    arc.student_phone,
    arc.student_email,
    COALESCE(arc.college, 'Direct Candidate') AS college,
    arc.tech_track,
    arc.duration,
    arc.mode,
    arc.score,
    arc.total_questions,
    CONCAT(arc.percentage, '%') AS percentage,
    CONCAT(arc.discount_percent, '%') AS scholarship_discount,
    arc.base_fee,
    arc.discounted_fee,
    arc.coupon_code,
    CASE WHEN arc.is_used = 1 THEN 'REDEEMED' ELSE 'AVAILABLE' END AS coupon_status,
    UPPER(arc.payment_status) AS payment_status,
    DATE_FORMAT(arc.created_at, '%d-%b-%Y %h:%i %p') AS attempt_date
FROM scholarship_attempts_archive arc
WHERE arc.coupon_code NOT IN (SELECT COALESCE(coupon_code, '') FROM scholarship_test_attempts)

ORDER BY record_id DESC;
