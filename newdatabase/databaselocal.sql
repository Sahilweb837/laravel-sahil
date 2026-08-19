-- ============================================================================
-- Netcoder Technology Complete Local Database Dump (Schema + Full Seed Data)
-- Database Name (as configured in .env): qzzgzqdsgr
-- Platform: Laravel LMS + Rich Blog Studio CMS + Firebase OTP + Analytics
-- Generated for Local Development / phpMyAdmin / MySQL Workbench / CLI Import
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `qzzgzqdsgr` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `qzzgzqdsgr`;

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ----------------------------------------------------------------------------
-- 1. TABLE: users
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NULL UNIQUE,
  `phone` VARCHAR(30) NOT NULL UNIQUE,
  `password` VARCHAR(255) NULL,
  `firebase_uid` VARCHAR(255) NULL UNIQUE,
  `role` ENUM('student', 'instructor', 'admin') NOT NULL DEFAULT 'student',
  `status` ENUM('active', 'suspended', 'pending') NOT NULL DEFAULT 'active',
  `avatar` VARCHAR(255) NULL,
  `remember_token` VARCHAR(100) NULL,
  `email_verified_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. TABLE: password_reset_tokens
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) PRIMARY KEY,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. TABLE: sessions
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(255) PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  INDEX `sessions_user_id_index` (`user_id`),
  INDEX `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. TABLE: user_profiles
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `user_profiles`;
CREATE TABLE `user_profiles` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `bio` TEXT NULL,
  `city` VARCHAR(100) NULL,
  `state` VARCHAR(100) NULL,
  `qualification` VARCHAR(150) NULL,
  `github_url` VARCHAR(255) NULL,
  `linkedin_url` VARCHAR(255) NULL,
  `website` VARCHAR(255) NULL,
  `is_complete` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. TABLE: course_categories
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `course_categories`;
CREATE TABLE `course_categories` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `icon` VARCHAR(100) NULL,
  `description` TEXT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. TABLE: courses
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `instructor_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `subtitle` VARCHAR(255) NULL,
  `description` LONGTEXT NULL,
  `thumbnail` VARCHAR(255) NULL,
  `preview_video_url` VARCHAR(255) NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `sale_price` DECIMAL(10,2) NULL,
  `currency` VARCHAR(10) NOT NULL DEFAULT 'INR',
  `is_free` TINYINT(1) NOT NULL DEFAULT 0,
  `duration_weeks` INT NOT NULL DEFAULT 4,
  `level` ENUM('beginner', 'intermediate', 'advanced', 'all_levels') NOT NULL DEFAULT 'all_levels',
  `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `course_categories`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`instructor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. TABLE: course_prices
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `course_prices`;
CREATE TABLE `course_prices` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `sale_price` DECIMAL(10,2) NULL,
  `starts_at` TIMESTAMP NULL,
  `ends_at` TIMESTAMP NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. TABLE: course_modules
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `course_modules`;
CREATE TABLE `course_modules` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `position` INT NOT NULL DEFAULT 1,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. TABLE: course_lessons
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `course_lessons`;
CREATE TABLE `course_lessons` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `module_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `type` ENUM('video', 'pdf', 'notes', 'quiz') NOT NULL DEFAULT 'video',
  `video_url` VARCHAR(255) NULL,
  `duration_seconds` INT NOT NULL DEFAULT 0,
  `is_preview` TINYINT(1) NOT NULL DEFAULT 0,
  `is_downloadable` TINYINT(1) NOT NULL DEFAULT 0,
  `position` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`module_id`) REFERENCES `course_modules`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. TABLE: course_resources
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `course_resources`;
CREATE TABLE `course_resources` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `lesson_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_type` VARCHAR(50) NOT NULL DEFAULT 'pdf',
  `is_downloadable` TINYINT(1) NOT NULL DEFAULT 1,
  `is_shareable` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. TABLE: live_classes
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `live_classes`;
CREATE TABLE `live_classes` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `instructor_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `meeting_url` VARCHAR(255) NOT NULL,
  `start_at` DATETIME NOT NULL,
  `end_at` DATETIME NOT NULL,
  `status` ENUM('scheduled', 'live', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
  `recording_url` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`instructor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. TABLE: quizzes
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `quizzes`;
CREATE TABLE `quizzes` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `lesson_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `passing_percentage` INT NOT NULL DEFAULT 70,
  `max_attempts` INT NOT NULL DEFAULT 3,
  `time_limit_minutes` INT NOT NULL DEFAULT 20,
  `is_randomized` TINYINT(1) NOT NULL DEFAULT 1,
  `show_answers` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. TABLE: quiz_questions
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `quiz_questions`;
CREATE TABLE `quiz_questions` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `quiz_id` BIGINT UNSIGNED NOT NULL,
  `question_text` TEXT NOT NULL,
  `question_type` ENUM('single', 'multiple', 'text') NOT NULL DEFAULT 'single',
  `points` INT NOT NULL DEFAULT 1,
  `position` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 14. TABLE: quiz_options
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `quiz_options`;
CREATE TABLE `quiz_options` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `question_id` BIGINT UNSIGNED NOT NULL,
  `option_text` TEXT NOT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `position` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`question_id`) REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 15. TABLE: quiz_attempts
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `quiz_attempts`;
CREATE TABLE `quiz_attempts` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `quiz_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `attempt_number` INT NOT NULL DEFAULT 1,
  `started_at` DATETIME NOT NULL,
  `submitted_at` DATETIME NULL,
  `score` INT NOT NULL DEFAULT 0,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `passed` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 16. TABLE: quiz_answers
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `quiz_answers`;
CREATE TABLE `quiz_answers` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `attempt_id` BIGINT UNSIGNED NOT NULL,
  `question_id` BIGINT UNSIGNED NOT NULL,
  `selected_option_id` BIGINT UNSIGNED NULL,
  `answer_text` TEXT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `points_awarded` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`question_id`) REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 17. TABLE: orders
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_number` VARCHAR(50) NOT NULL UNIQUE,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `net_amount` DECIMAL(10,2) NOT NULL,
  `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
  `payment_method` VARCHAR(50) NULL,
  `transaction_id` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 18. TABLE: order_items
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 19. TABLE: payments
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `payment_gateway` VARCHAR(50) NOT NULL DEFAULT 'razorpay',
  `transaction_reference` VARCHAR(100) NOT NULL,
  `payload` LONGTEXT NULL,
  `status` ENUM('success', 'failed', 'pending') NOT NULL DEFAULT 'pending',
  `paid_at` DATETIME NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 20. TABLE: enrollments
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `order_id` BIGINT UNSIGNED NULL,
  `enrolled_at` DATETIME NOT NULL,
  `expires_at` DATETIME NULL,
  `status` ENUM('active', 'completed', 'revoked') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `user_course_unique` (`user_id`, `course_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 21. TABLE: lesson_progress
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `lesson_progress`;
CREATE TABLE `lesson_progress` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `lesson_id` BIGINT UNSIGNED NOT NULL,
  `watched_seconds` INT NOT NULL DEFAULT 0,
  `completed` TINYINT(1) NOT NULL DEFAULT 0,
  `last_position_seconds` INT NOT NULL DEFAULT 0,
  `completed_at` DATETIME NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `user_lesson_unique` (`user_id`, `lesson_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 22. TABLE: course_progress
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `course_progress`;
CREATE TABLE `course_progress` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `completed_lessons_count` INT NOT NULL DEFAULT 0,
  `total_lessons_count` INT NOT NULL DEFAULT 0,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
  `completed_at` DATETIME NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `user_course_progress_unique` (`user_id`, `course_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 23. TABLE: coupons
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `discount_type` ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_order_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `expires_at` DATETIME NULL,
  `usage_limit` INT NULL,
  `times_used` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 24. TABLE: certificates
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `certificates`;
CREATE TABLE `certificates` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `certificate_number` VARCHAR(100) NOT NULL UNIQUE,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `issued_at` DATETIME NOT NULL,
  `certificate_url` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 25. TABLE: categories (Blog Categories)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 26. TABLE: tags (Blog Tags)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `tags`;
CREATE TABLE `tags` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 27. TABLE: blogs (Rich Articles with SEO, Formatting & Views)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `blogs`;
CREATE TABLE `blogs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `excerpt` TEXT NULL,
  `main_content` LONGTEXT NULL,
  `main_image` VARCHAR(255) NULL,
  `author` VARCHAR(255) NOT NULL DEFAULT 'Netcoder Technology',
  `category_id` BIGINT UNSIGNED NULL,
  `category` VARCHAR(255) NOT NULL DEFAULT 'Web Development',
  `tags` VARCHAR(255) NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'published',
  `views` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `reading_time` INT UNSIGNED NOT NULL DEFAULT 3,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` TEXT NULL,
  `meta_keywords` VARCHAR(255) NULL,
  `canonical_url` VARCHAR(255) NULL,
  `og_image` VARCHAR(255) NULL,
  `date_posted` DATE NULL,
  `published_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `blogs_views_index` (`views`),
  INDEX `blogs_category_index` (`category`),
  INDEX `blogs_date_posted_index` (`date_posted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 28. TABLE: blog_tag (Pivot)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `blog_tag`;
CREATE TABLE `blog_tag` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `blog_id` BIGINT UNSIGNED NOT NULL,
  `tag_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tag_id`) REFERENCES `tags`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 29. TABLE: blog_sections (Sub-sections, dynamic headings, videos & images)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `blog_sections`;
CREATE TABLE `blog_sections` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `blog_id` BIGINT UNSIGNED NOT NULL,
  `section_title` VARCHAR(255) NULL,
  `section_content` LONGTEXT NULL,
  `section_image` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 30. TABLE: cache & cache_locks
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` VARCHAR(255) PRIMARY KEY,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  INDEX `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) PRIMARY KEY,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  INDEX `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 31. TABLE: jobs, job_batches, failed_jobs
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  INDEX `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL,
  `cancelled_at` INT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `uuid` VARCHAR(255) NOT NULL UNIQUE,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- PRE-POPULATED SEED & DEMO DATA
-- ============================================================================

-- 1. SEED USERS
-- Password for all seed users is: password (bcrypt hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.eu96l69dO)
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `firebase_uid`, `role`, `status`, `avatar`) VALUES
(1, 'System Admin', 'admin@netcoder.in', '9816732055', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.eu96l69dO', 'admin_firebase_uid_1', 'admin', 'active', 'images/logo.png'),
(2, 'Nitin Kapoor', 'nitin@netcoder.in', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.eu96l69dO', 'instructor_firebase_uid_2', 'instructor', 'active', 'images/Saurabh.jpeg'),
(3, 'Sahil Sandhu', 'sahil@netcoder.in', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.eu96l69dO', 'student_firebase_uid_3', 'student', 'active', 'images/abhishek.png');

-- 2. SEED USER PROFILES
INSERT INTO `user_profiles` (`id`, `user_id`, `bio`, `city`, `state`, `qualification`, `github_url`, `linkedin_url`, `is_complete`) VALUES
(1, 1, 'Founder & System Administrator at Netcoder Technology Institute Dharamshala.', 'Dharamshala', 'Himachal Pradesh', 'M.Tech Computer Science', 'https://github.com', 'https://linkedin.com', 1),
(2, 2, 'Senior Full Stack & Design Instructor with 10+ years industry experience.', 'Dharamshala', 'Himachal Pradesh', 'B.Tech IT', 'https://github.com', 'https://linkedin.com', 1),
(3, 3, 'Enthusiastic Full Stack Development Student at Netcoder Dharamshala.', 'Kangra', 'Himachal Pradesh', 'BCA Student', 'https://github.com', 'https://linkedin.com', 1);

-- 3. SEED COURSE CATEGORIES
INSERT INTO `course_categories` (`id`, `name`, `slug`, `icon`, `description`, `status`) VALUES
(1, 'Design & Multimedia', 'design-multimedia', 'fa-palette', 'Graphic Design, UI/UX, 2D/3D Animation, Motion Graphics', 1),
(2, 'CMS & Web Tech', 'cms-web-tech', 'fa-code', 'Web Development, Full Stack, MERN, MEAN, PHP, WordPress', 1),
(3, 'Digital Marketing', 'digital-marketing-cat', 'fa-bullhorn', 'SEO, Social Media Marketing, PPC, Google Ads', 1),
(4, 'Data & Security', 'data-security', 'fa-shield-halved', 'Data Science, Machine Learning, Data Analytics, Cyber Security, Hacking', 1),
(5, 'Computer Science & DevOps', 'cs-devops', 'fa-server', 'DSA, DevOps, AWS, System Design', 1);

-- 4. SEED COURSES
INSERT INTO `courses` (`id`, `category_id`, `instructor_id`, `title`, `slug`, `subtitle`, `description`, `thumbnail`, `preview_video_url`, `price`, `sale_price`, `currency`, `is_free`, `duration_weeks`, `level`, `status`) VALUES
(1, 2, 2, 'Full Stack Web Development Masterclass', 'fullstack-web-development-masterclass', 'Master HTML, CSS, JavaScript, React, Node.js & MongoDB', 'Learn full stack web engineering from scratch with hands-on projects, REST API building, and deployment.', 'images/full-stact-development.png', 'https://www.youtube.com/embed/pxlXyaw5Hag', 4999.00, 2999.00, 'INR', 0, 24, 'all_levels', 'published'),
(2, 1, 2, 'UI & UX Design Masterclass', 'ui-ux-design-masterclass', 'Figma, Wireframing, Prototyping & Design Systems', 'User research, interactive prototyping, mobile app UI creation, and design system building.', 'images/ui-designing.png', 'https://www.youtube.com/embed/pxlXyaw5Hag', 3999.00, 2499.00, 'INR', 0, 12, 'beginner', 'published'),
(3, 4, 2, 'Cyber Security & Ethical Hacking', 'cyber-security-ethical-hacking', 'Kali Linux, Penetration Testing & Wireshark', 'Hands-on network security, ethical hacking, vulnerability assessments, and penetration testing.', 'images/cyber-security.png', 'https://www.youtube.com/embed/pxlXyaw5Hag', 5999.00, 3499.00, 'INR', 0, 24, 'intermediate', 'published'),
(4, 4, 2, 'Data Science & Machine Learning Masterclass', 'data-science-machine-learning-masterclass', 'Python, NumPy, Pandas, Scikit-Learn & AI Models', 'Comprehensive data analysis, visualization, statistical modeling, and machine learning deployment in Dharamshala.', 'images/data-science.png', 'https://www.youtube.com/embed/pxlXyaw5Hag', 6999.00, 3999.00, 'INR', 0, 24, 'intermediate', 'published'),
(5, 5, 2, 'Data Structures & Algorithms (DSA)', 'data-structures-algorithms', 'Master Logic Building, C++, Java & Problem Solving', 'Prepare for high-paying product company interviews and master competitive programming techniques.', 'images/c-programing.png', 'https://www.youtube.com/embed/pxlXyaw5Hag', 3499.00, 1999.00, 'INR', 0, 16, 'all_levels', 'published');

-- 5. SEED COURSE PRICES
INSERT INTO `course_prices` (`id`, `course_id`, `price`, `sale_price`, `starts_at`, `ends_at`, `is_active`) VALUES
(1, 1, 4999.00, 2999.00, '2026-08-01 00:00:00', '2026-12-31 23:59:59', 1),
(2, 2, 3999.00, 2499.00, '2026-08-01 00:00:00', '2026-12-31 23:59:59', 1),
(3, 3, 5999.00, 3499.00, '2026-08-01 00:00:00', '2026-12-31 23:59:59', 1),
(4, 4, 6999.00, 3999.00, '2026-08-01 00:00:00', '2026-12-31 23:59:59', 1),
(5, 5, 3499.00, 1999.00, '2026-08-01 00:00:00', '2026-12-31 23:59:59', 1);

-- 6. SEED COURSE MODULES
INSERT INTO `course_modules` (`id`, `course_id`, `title`, `description`, `position`, `is_published`) VALUES
(1, 1, 'Module 1: Web Foundations & HTML5/CSS3', 'Learn structural HTML5 markup, modern CSS3 Flexbox and CSS Grid layout techniques.', 1, 1),
(2, 1, 'Module 2: JavaScript ES6+ & DOM Manipulation', 'Master modern JavaScript variables, functions, async/await, DOM manipulation and APIs.', 2, 1),
(3, 1, 'Module 3: React.js Frontend Framework', 'Build single-page web applications with React components, hooks, state, and router.', 3, 1),
(4, 1, 'Module 4: Node.js & Express API Backend', 'Server-side programming, Express routing, middleware, JWT auth, and MongoDB models.', 4, 1);

-- 7. SEED COURSE LESSONS
INSERT INTO `course_lessons` (`id`, `module_id`, `title`, `slug`, `type`, `video_url`, `duration_seconds`, `is_preview`, `is_downloadable`, `position`) VALUES
(1, 1, 'Introduction to Full Stack Web Development', 'intro-full-stack-development', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 600, 1, 0, 1),
(2, 1, 'HTML5 Semantic Elements & Page Structure', 'html5-semantic-elements', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 900, 1, 0, 2),
(3, 1, 'CSS3 Flexbox & Grid Masterclass', 'css3-flexbox-grid', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 1200, 0, 0, 3),
(4, 2, 'JavaScript ES6 Features & Async Programming', 'javascript-es6-async', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 1500, 0, 0, 1),
(5, 3, 'React Components, Props & State Management', 'react-components-state', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 1800, 0, 0, 1),
(6, 4, 'Node.js & Express REST API Setup', 'node-express-rest-api', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 2100, 0, 0, 1);

-- 8. SEED COURSE RESOURCES
INSERT INTO `course_resources` (`id`, `course_id`, `lesson_id`, `title`, `file_path`, `file_type`, `is_downloadable`, `is_shareable`) VALUES
(1, 1, 1, 'Full Stack Web Development Syllabus & Cheatsheet.pdf', 'uploads/resources/Full_Stack_Cheatsheet.pdf', 'pdf', 1, 1),
(2, 1, 4, 'JavaScript ES6 Notes & Code Snippets.pdf', 'uploads/resources/JS_ES6_Notes.pdf', 'pdf', 1, 1);

-- 9. SEED LIVE CLASSES
INSERT INTO `live_classes` (`id`, `course_id`, `instructor_id`, `title`, `description`, `meeting_url`, `start_at`, `end_at`, `status`) VALUES
(1, 1, 2, 'Live Q&A & React Project Code Review', 'Interactive session on building e-commerce carts with React.js', 'https://meet.google.com/xyz-abc-netcoder', '2026-08-25 19:00:00', '2026-08-25 20:30:00', 'scheduled');

-- 10. SEED QUIZZES & QUESTIONS
INSERT INTO `quizzes` (`id`, `course_id`, `lesson_id`, `title`, `description`, `passing_percentage`, `max_attempts`, `time_limit_minutes`) VALUES
(1, 1, 4, 'JavaScript Basics Assessment Quiz', 'Test your knowledge on JavaScript variables, loops, arrays, and ES6 arrow functions.', 70, 3, 15);

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `question_type`, `points`, `position`) VALUES
(1, 1, 'Which keyword is used to declare a block-scoped reassignable variable in JavaScript ES6?', 'single', 1, 1),
(2, 1, 'What is the default return value of an arrow function without curly braces?', 'single', 1, 2);

INSERT INTO `quiz_options` (`id`, `question_id`, `option_text`, `is_correct`, `position`) VALUES
(1, 1, 'var', 0, 1),
(2, 1, 'let', 1, 2),
(3, 1, 'const', 0, 3),
(4, 1, 'static', 0, 4),
(5, 2, 'undefined', 0, 1),
(6, 2, 'Implicit return of the evaluated expression', 1, 2),
(7, 2, 'null', 0, 3),
(8, 2, 'false', 0, 4);

-- 11. SEED ENROLLMENTS
INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `enrolled_at`, `status`) VALUES
(1, 3, 1, '2026-08-10 10:00:00', 'active'),
(2, 3, 2, '2026-08-12 11:30:00', 'active');

-- 12. SEED BLOG CATEGORIES & TAGS
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `status`) VALUES
(1, 'Web Development', 'web-development', 'MERN Stack, React, Laravel, PHP, Backend & Frontend Guides', 'active'),
(2, 'Cyber Security', 'cyber-security', 'Ethical Hacking, Penetration Testing, Kali Linux & Network Defense', 'active'),
(3, 'Data Science & AI', 'data-science-ai', 'Machine Learning, Python, Data Analytics, Pandas & Deep Learning', 'active'),
(4, 'Programming & DSA', 'programming-dsa', 'C++, Java, Algorithms, System Design & Interview Prep', 'active'),
(5, 'UI/UX Design', 'ui-ux-design', 'Figma, Design Systems, Typography, Layouts & Mobile UI', 'active');

INSERT INTO `tags` (`id`, `name`, `slug`) VALUES
(1, 'FullStack', 'fullstack'),
(2, 'Laravel', 'laravel'),
(3, 'Python', 'python'),
(4, 'CyberSecurity', 'cybersecurity'),
(5, 'MERN', 'mern'),
(6, 'AI', 'ai');

-- 13. SEED RICH BLOG ARTICLES (With Full HTML Formatting & DB Views)
INSERT INTO `blogs` (`id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `category_id`, `category`, `tags`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`) VALUES
(1, 'Complete Full Stack Web Development Guide for 2026', 'full-stack-web-development-guide-2026', 'Learn MERN Stack, PHP Laravel, and modern web application architecture for rapid career growth.', '<h2>Why Full Stack Development Dominates Modern IT</h2><p>Full Stack Web Development combines front-end user experience with robust back-end engineering. In 2026, companies prioritize engineers capable of architecting end-to-end cloud applications.</p><blockquote>"Practical coding experience and project-based portfolio building are the fastest ways to break into modern tech careers."</blockquote><h2>Core Technology Pillars in 2026</h2><ul><li><strong>Frontend Engineering:</strong> React 19, Next.js, Tailwind CSS, and TypeScript.</li><li><strong>Backend Systems:</strong> Node.js, Express, PHP Laravel 11, and Python FastAPI.</li><li><strong>Database Architectures:</strong> PostgreSQL, MySQL, MongoDB, and Redis caching.</li><li><strong>DevOps & Deployment:</strong> Docker containers, CI/CD pipelines, AWS, and Vercel.</li></ul><h2>Step-by-Step Implementation Roadmap</h2><p>To master full stack development, start by building solid vanilla JavaScript fundamentals before jumping into frameworks. Netcoder Technology provides hands-on practical industrial training with 100% placement support in Dharamshala.</p><pre><code>// Example Modern Express Server Setup\nimport express from "express";\nconst app = express();\napp.use(express.json());\napp.get("/api/health", (req, res) => res.json({ status: "running", year: 2026 }));\napp.listen(5000, () => console.log("Server listening on port 5000"));</code></pre><h2>Conclusion</h2><p>Invest in building 3-4 end-to-end production-ready applications. Explore courses at Netcoder Technology to learn directly from senior industry mentors.</p>', 'images/full-stact-development.png', 'Netcoder Technology', 1, 'Web Development', 'FullStack, MERN, Laravel, Coding', 'published', 245, 5, 'Full Stack Web Development Guide 2026 | Netcoder Technology', 'Explore the ultimate guide to mastering full stack development in 2026 with MERN, Laravel, and cloud architectures.', 'full stack development, web development, MERN, Laravel, Dharamshala coding', '2026-08-10'),

(2, 'Career Opportunities in Cyber Security & Ethical Hacking', 'cyber-security-ethical-hacking-careers', 'Explore the massive demand for certified ethical hackers, penetration testers, and security engineers in modern IT.', '<h2>The Escalating Demand for Cyber Defense Experts</h2><p>As organizations migrate mission-critical systems to the cloud, protecting digital assets has become paramount. Ethical hackers test infrastructure to uncover vulnerabilities before malicious actors exploit them.</p><h2>Top High-Paying Security Roles</h2><ul><li><strong>Penetration Tester:</strong> Conducting authorized simulated cyber attacks on networks and apps.</li><li><strong>Security Operations Center (SOC) Analyst:</strong> Monitoring real-time telemetry for threat detection.</li><li><strong>Cloud Security Architect:</strong> Designing zero-trust architectures on AWS, Azure, and Google Cloud.</li></ul><blockquote>"Cyber security is not just an IT function—it is a cornerstone of global business continuity."</blockquote><h2>Essential Skills to Learn</h2><p>Hands-on proficiency in Kali Linux, Wireshark, Metasploit, Python scripting, and network protocol analysis provides the foundation for CEH and CompTIA Security+ certifications.</p>', 'images/cyber-security.png', 'Security Team', 2, 'Cyber Security', 'CyberSecurity, EthicalHacking, IT', 'published', 180, 4, 'Cyber Security & Ethical Hacking Careers | Netcoder Tech', 'Discover career pathways in cyber security, ethical hacking tools, and industry certification roadmaps.', 'cyber security, ethical hacking, CEH, penetration testing, IT careers Dharamshala', '2026-08-12'),

(3, 'Mastering Data Science and Machine Learning with Python', 'mastering-data-science-machine-learning', 'Python libraries, predictive models, data analytics pipelines, and industrial project implementation in Dharamshala.', '<h2>How AI and Data Science Transform Decision Making</h2><p>Data Science enables enterprises to extract actionable intelligence from structured and unstructured data. From predictive algorithms to generative AI assistants, Python powers the modern data stack.</p><h2>Essential Python Data Science Stack</h2><ul><li><strong>Data Manipulation:</strong> Pandas and NumPy for multidimensional arrays and dataframe cleaning.</li><li><strong>Visual Exploration:</strong> Matplotlib and Seaborn for statistical chart visualization.</li><li><strong>Machine Learning:</strong> Scikit-Learn for classification, regression, and clustering algorithms.</li><li><strong>Deep Learning:</strong> PyTorch and TensorFlow for neural networks and NLP models.</li></ul><h2>Hands-On Practical Code Example</h2><pre><code>import pandas as pd\nimport numpy as np\nfrom sklearn.model_selection import train_test_split\nfrom sklearn.ensemble import RandomForestClassifier\n\n# Load dataset and prepare features\ndata = pd.read_csv("dataset.csv")\nX = data.drop("target", axis=1)\ny = data["target"]\nX_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)\nmodel = RandomForestClassifier(n_estimators=100)\nmodel.fit(X_train, y_train)\nprint("Model Accuracy:", model.score(X_test, y_test))</code></pre>', 'images/data-science.png', 'Data Science Team', 3, 'Data Science & AI', 'DataScience, Python, AI, MachineLearning', 'published', 312, 6, 'Data Science & Machine Learning with Python | Netcoder', 'Master data science, Python analytics, machine learning algorithms, and AI projects at Netcoder Technology.', 'data science, machine learning, Python, artificial intelligence, Dharamshala', '2026-08-15');

-- 14. SEED BLOG SECTIONS
INSERT INTO `blog_sections` (`id`, `blog_id`, `section_title`, `section_content`, `section_image`) VALUES
(1, 1, '<h2>Next-Gen Frontend Frameworks</h2>', '<p>React remains the undisputed king of web frontends, offering lightning-fast server components, automatic batching, and an immense ecosystem of battle-tested packages.</p>', 'images/full-stact-development.png'),
(2, 2, '<h2>Essential Security Toolkits in Kali Linux</h2>', '<p>Tools like Nmap for port scanning, Burp Suite for HTTP request tampering, and John the Ripper for password hashing analysis are indispensable daily utilities.</p>', 'images/cyber-security.png');

-- 15. SEED BLOG TAG PIVOTS
INSERT INTO `blog_tag` (`id`, `blog_id`, `tag_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 4),
(4, 3, 3),
(5, 3, 6);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- End of Database Dump for Local Setup
-- Database: qzzgzqdsgr
-- ============================================================================
