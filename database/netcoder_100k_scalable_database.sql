-- ============================================================================
-- NETCODER TECHNOLOGY & LMS PLATFORM - 100,000+ USER SCALABLE PRODUCTION MASTER SQL
-- Live Server Database Target: `erezkhgumn` | User: `erezkhgumn`
-- Database Architecture: MySQL 8.0+ / MariaDB 10.5+ / AWS RDS / Aurora / Google Cloud SQL
-- Target Capacity: 100,000+ Concurrent Learners, Millions of Pageviews & Test Attempts
-- Features:
--   1. Storage: InnoDB, ROW_FORMAT=DYNAMIC, utf8mb4_unicode_ci for full Unicode & emojis.
--   2. Indexing Strategy: B-Tree for FKs & lookups, Composite indexes for common query
--      filters, and FULLTEXT indexes for instant sub-millisecond search without table scans.
--   3. High-Traffic Visitor Analytics: Pre-aggregated daily visitor stats & asynchronous
--      hit logging to eliminate DB lock contention at high volumes.
--   4. Modular Inner Blog CMS: Article parent, inner sections, comments, tags & categories.
--   5. Student LMS & Cohorts: Cohort scheduling, members, modules, lessons, course materials
--      and download tracking.
--   6. Scholarship Assessment: Dual-window test attempts, 1-time unique coupons & leads.
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ============================================================================
-- 1. ROLES & PERMISSIONS (RBAC)
-- ============================================================================
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

INSERT INTO `roles` (`id`, `role_name`, `slug`, `description`) VALUES
(1, 'Super Administrator', 'super-admin', 'Full root access to all system configurations and infrastructure'),
(2, 'Administrator', 'admin', 'Institute manager with CMS, course and student management rights'),
(3, 'Lead Instructor', 'instructor', 'Teaching faculty managing course lectures, modules and assignments'),
(4, 'Academic Mentor', 'mentor', 'Assigned mentor for cohort support and code reviews'),
(5, 'Student Learner', 'student', 'Enrolled learner accessing coursework, quizzes and LMS portal');

-- ============================================================================
-- 2. USERS TABLE (Optimized for 100,000+ Users with Fast Unique Lookups)
-- ============================================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `phone` VARCHAR(25) DEFAULT NULL,
  `password` VARCHAR(255) DEFAULT NULL,
  `role` ENUM('student', 'instructor', 'mentor', 'admin', 'super-admin') NOT NULL DEFAULT 'student',
  `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('active', 'pending', 'suspended', 'graduated') NOT NULL DEFAULT 'active',
  `avatar` VARCHAR(255) DEFAULT NULL,
  `backend_user_id` BIGINT UNSIGNED DEFAULT NULL,
  `firebase_uid` VARCHAR(191) DEFAULT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  UNIQUE KEY `users_firebase_uid_unique` (`firebase_uid`),
  KEY `idx_users_role_status` (`role`, `status`),
  KEY `idx_users_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 3. USER PROFILES
-- ============================================================================
DROP TABLE IF EXISTS `user_profiles`;
CREATE TABLE `user_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `bio` TEXT DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `state` VARCHAR(100) DEFAULT NULL,
  `qualification` VARCHAR(150) DEFAULT NULL,
  `github_url` VARCHAR(255) DEFAULT NULL,
  `linkedin_url` VARCHAR(255) DEFAULT NULL,
  `website` VARCHAR(255) DEFAULT NULL,
  `is_complete` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_profiles_user_id_unique` (`user_id`),
  KEY `idx_user_profiles_city` (`city`),
  CONSTRAINT `fk_user_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 4. PERSONAL ACCESS TOKENS & SESSIONS (Sanctum / Stateless API)
-- ============================================================================
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(150) NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` TEXT DEFAULT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `idx_tokenable` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(191) NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sessions_user_id` (`user_id`),
  KEY `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(150) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 5. TOTAL SITE VISITORS & HIGH-TRAFFIC ANALYTICS
--    Designed to handle 100,000+ daily visitors without lock contention.
-- ============================================================================
DROP TABLE IF EXISTS `daily_visitor_stats`;
CREATE TABLE `daily_visitor_stats` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `stat_date` DATE NOT NULL,
  `total_pageviews` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `unique_visitors` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `desktop_views` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `mobile_views` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `tablet_views` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `new_leads_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `daily_visitor_stats_date_unique` (`stat_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `site_visitors`;
CREATE TABLE `site_visitors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` VARCHAR(100) DEFAULT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `ip_hash` VARCHAR(64) NOT NULL,
  `page_url` VARCHAR(255) NOT NULL,
  `route_name` VARCHAR(100) DEFAULT NULL,
  `referer` VARCHAR(255) DEFAULT NULL,
  `device_type` ENUM('desktop', 'mobile', 'tablet', 'bot') NOT NULL DEFAULT 'desktop',
  `browser` VARCHAR(100) DEFAULT NULL,
  `operating_system` VARCHAR(100) DEFAULT NULL,
  `visited_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_visitors_visited_at` (`visited_at`),
  KEY `idx_visitors_ip_hash_visited` (`ip_hash`, `visited_at`),
  KEY `idx_visitors_route_name` (`route_name`),
  KEY `idx_visitors_user_id` (`user_id`),
  CONSTRAINT `fk_site_visitors_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 6. BLOG CMS & INNER BLOG ARTICLES (Full SEO & Rich Sections)
-- ============================================================================
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `icon` VARCHAR(100) DEFAULT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `tags`;
CREATE TABLE `tags` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `blogs`;
CREATE TABLE `blogs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `excerpt` TEXT DEFAULT NULL,
  `main_content` LONGTEXT DEFAULT NULL,
  `main_image` VARCHAR(255) DEFAULT NULL,
  `banner_image` VARCHAR(255) DEFAULT NULL,
  `author_id` BIGINT UNSIGNED DEFAULT NULL,
  `author` VARCHAR(150) NOT NULL DEFAULT 'Netcoder Editorial',
  `category_id` BIGINT UNSIGNED DEFAULT NULL,
  `category` VARCHAR(150) NOT NULL DEFAULT 'Technology',
  `tags` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  `views` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `reading_time` INT UNSIGNED NOT NULL DEFAULT 5,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_trending` TINYINT(1) NOT NULL DEFAULT 0,
  `meta_title` VARCHAR(255) DEFAULT NULL,
  `meta_description` TEXT DEFAULT NULL,
  `meta_keywords` VARCHAR(255) DEFAULT NULL,
  `canonical_url` VARCHAR(255) DEFAULT NULL,
  `og_image` VARCHAR(255) DEFAULT NULL,
  `date_posted` DATE DEFAULT NULL,
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`),
  KEY `idx_blogs_status_published` (`status`, `published_at`),
  KEY `idx_blogs_category_id` (`category_id`),
  KEY `idx_blogs_views` (`views`),
  KEY `idx_blogs_is_featured` (`is_featured`),
  FULLTEXT KEY `ft_blogs_search` (`title`, `excerpt`, `main_content`),
  CONSTRAINT `fk_blogs_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_blogs_author_id` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `blog_sections`;
CREATE TABLE `blog_sections` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blog_id` BIGINT UNSIGNED NOT NULL,
  `section_title` VARCHAR(255) DEFAULT NULL,
  `section_content` LONGTEXT DEFAULT NULL,
  `section_image` VARCHAR(255) DEFAULT NULL,
  `code_snippet` TEXT DEFAULT NULL,
  `quote_text` TEXT DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_blog_sections_blog_sort` (`blog_id`, `sort_order`),
  CONSTRAINT `fk_blog_sections_blog_id` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `blog_tag`;
CREATE TABLE `blog_tag` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blog_id` BIGINT UNSIGNED NOT NULL,
  `tag_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_blog_tag` (`blog_id`, `tag_id`),
  KEY `idx_blog_tag_tag_id` (`tag_id`),
  CONSTRAINT `fk_blog_tag_blog_id` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_blog_tag_tag_id` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `blog_comments`;
CREATE TABLE `blog_comments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blog_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `parent_id` BIGINT UNSIGNED DEFAULT NULL,
  `author_name` VARCHAR(150) NOT NULL,
  `author_email` VARCHAR(150) NOT NULL,
  `comment_text` TEXT NOT NULL,
  `status` ENUM('pending', 'approved', 'spam') NOT NULL DEFAULT 'approved',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_blog_comments_blog_status` (`blog_id`, `status`),
  KEY `idx_blog_comments_parent_id` (`parent_id`),
  CONSTRAINT `fk_blog_comments_blog_id` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_blog_comments_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_blog_comments_parent_id` FOREIGN KEY (`parent_id`) REFERENCES `blog_comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `blog_views`;
CREATE TABLE `blog_views` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blog_id` BIGINT UNSIGNED NOT NULL,
  `ip_hash` VARCHAR(64) NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `viewed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_blog_views_blog_viewed` (`blog_id`, `viewed_at`),
  KEY `idx_blog_views_ip_hash` (`ip_hash`, `blog_id`),
  CONSTRAINT `fk_blog_views_blog_id` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 7. COURSES, MODULES & LESSONS (Core LMS Structure)
-- ============================================================================
DROP TABLE IF EXISTS `course_categories`;
CREATE TABLE `course_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `icon` VARCHAR(100) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `instructor_id` BIGINT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `subtitle` VARCHAR(255) DEFAULT NULL,
  `description` LONGTEXT DEFAULT NULL,
  `thumbnail` VARCHAR(255) DEFAULT NULL,
  `preview_video_url` VARCHAR(255) DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `sale_price` DECIMAL(10,2) DEFAULT NULL,
  `currency` VARCHAR(10) NOT NULL DEFAULT 'INR',
  `is_free` TINYINT(1) NOT NULL DEFAULT 0,
  `duration_weeks` INT NOT NULL DEFAULT 6,
  `level` ENUM('beginner', 'intermediate', 'advanced', 'all_levels') NOT NULL DEFAULT 'all_levels',
  `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_slug_unique` (`slug`),
  KEY `idx_courses_category_status` (`category_id`, `status`),
  KEY `idx_courses_instructor_id` (`instructor_id`),
  FULLTEXT KEY `ft_courses_search` (`title`, `subtitle`, `description`),
  CONSTRAINT `fk_courses_category_id` FOREIGN KEY (`category_id`) REFERENCES `course_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_courses_instructor_id` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `course_prices`;
CREATE TABLE `course_prices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `sale_price` DECIMAL(10,2) DEFAULT NULL,
  `starts_at` TIMESTAMP NULL DEFAULT NULL,
  `ends_at` TIMESTAMP NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_course_prices_course_id` (`course_id`),
  CONSTRAINT `fk_course_prices_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `course_modules`;
CREATE TABLE `course_modules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 1,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_course_modules_course_sort` (`course_id`, `sort_order`),
  CONSTRAINT `fk_course_modules_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `course_lessons`;
CREATE TABLE `course_lessons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `module_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `video_url` VARCHAR(255) DEFAULT NULL,
  `duration_seconds` INT NOT NULL DEFAULT 0,
  `is_preview` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 1,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_course_lessons_module_sort` (`module_id`, `sort_order`),
  KEY `idx_course_lessons_course_id` (`course_id`),
  CONSTRAINT `fk_course_lessons_module_id` FOREIGN KEY (`module_id`) REFERENCES `course_modules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_course_lessons_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 8. USER COHORTS & COURSE MATERIALS MANAGEMENT
-- ============================================================================
DROP TABLE IF EXISTS `cohorts`;
CREATE TABLE `cohorts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` BIGINT UNSIGNED DEFAULT NULL,
  `mentor_id` BIGINT UNSIGNED DEFAULT NULL,
  `cohort_code` VARCHAR(50) DEFAULT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `starts_at` DATETIME DEFAULT NULL,
  `ends_at` DATETIME DEFAULT NULL,
  `status` ENUM('upcoming', 'open', 'active', 'completed', 'cancelled') NOT NULL DEFAULT 'open',
  `seats_total` INT UNSIGNED NOT NULL DEFAULT 30,
  `seats_booked` INT UNSIGNED NOT NULL DEFAULT 0,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `sale_price` DECIMAL(10,2) DEFAULT NULL,
  `mode` ENUM('offline', 'online', 'hybrid') NOT NULL DEFAULT 'offline',
  `image` VARCHAR(255) DEFAULT NULL,
  `mentor_name` VARCHAR(150) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cohorts_cohort_code_unique` (`cohort_code`),
  KEY `idx_cohorts_status_starts` (`status`, `starts_at`),
  KEY `idx_cohorts_course_id` (`course_id`),
  KEY `idx_cohorts_mentor_id` (`mentor_id`),
  CONSTRAINT `fk_cohorts_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_cohorts_mentor_id` FOREIGN KEY (`mentor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `cohort_members`;
CREATE TABLE `cohort_members` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cohort_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role` ENUM('student', 'lead', 'teaching_assistant') NOT NULL DEFAULT 'student',
  `status` ENUM('active', 'completed', 'dropped') NOT NULL DEFAULT 'active',
  `joined_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cohort_members` (`cohort_id`, `user_id`),
  KEY `idx_cohort_members_user_id` (`user_id`),
  CONSTRAINT `fk_cohort_members_cohort_id` FOREIGN KEY (`cohort_id`) REFERENCES `cohorts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cohort_members_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `course_resources`;
CREATE TABLE `course_resources` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `module_id` BIGINT UNSIGNED DEFAULT NULL,
  `lesson_id` BIGINT UNSIGNED DEFAULT NULL,
  `cohort_id` BIGINT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `file_type` VARCHAR(50) NOT NULL DEFAULT 'pdf',
  `file_size_kb` INT UNSIGNED DEFAULT 0,
  `download_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `is_downloadable` TINYINT(1) NOT NULL DEFAULT 1,
  `is_shareable` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_resources_course_cohort` (`course_id`, `cohort_id`),
  KEY `idx_resources_lesson_id` (`lesson_id`),
  CONSTRAINT `fk_course_resources_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_course_resources_module_id` FOREIGN KEY (`module_id`) REFERENCES `course_modules` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_course_resources_lesson_id` FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_course_resources_cohort_id` FOREIGN KEY (`cohort_id`) REFERENCES `cohorts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `resource_downloads`;
CREATE TABLE `resource_downloads` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `resource_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_res_downloads_resource_created` (`resource_id`, `created_at`),
  KEY `idx_res_downloads_user_id` (`user_id`),
  CONSTRAINT `fk_resource_downloads_resource_id` FOREIGN KEY (`resource_id`) REFERENCES `course_resources` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_resource_downloads_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `cohort_id` BIGINT UNSIGNED DEFAULT NULL,
  `enrolled_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `status` ENUM('active', 'completed', 'expired', 'cancelled') NOT NULL DEFAULT 'active',
  `payment_id` VARCHAR(150) DEFAULT NULL,
  `amount_paid` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `program_type` VARCHAR(100) DEFAULT 'Online Live',
  `custom_options` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_enrollments_user_course` (`user_id`, `course_id`),
  KEY `idx_enrollments_user_id` (`user_id`),
  KEY `idx_enrollments_course_id` (`course_id`),
  KEY `idx_enrollments_status` (`status`),
  CONSTRAINT `fk_enrollments_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_enrollments_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_enrollments_cohort_id` FOREIGN KEY (`cohort_id`) REFERENCES `cohorts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `lesson_progress`;
CREATE TABLE `lesson_progress` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `lesson_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `is_completed` TINYINT(1) NOT NULL DEFAULT 0,
  `watch_time_seconds` INT NOT NULL DEFAULT 0,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_lesson_progress` (`user_id`, `lesson_id`),
  KEY `idx_lesson_progress_course_user` (`course_id`, `user_id`),
  CONSTRAINT `fk_lesson_progress_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lesson_progress_lesson_id` FOREIGN KEY (`lesson_id`) REFERENCES `course_lessons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lesson_progress_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `course_progress`;
CREATE TABLE `course_progress` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `completed_lessons_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_lessons_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `progress_percent` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `last_accessed_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_course_progress_user_course` (`user_id`, `course_id`),
  CONSTRAINT `fk_course_progress_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_course_progress_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 9. LMS TASKS, ASSIGNMENTS & LIVE CLASSES
-- ============================================================================
DROP TABLE IF EXISTS `lms_tasks`;
CREATE TABLE `lms_tasks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` BIGINT UNSIGNED DEFAULT NULL,
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `task_key` VARCHAR(120) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `due_at` DATETIME DEFAULT NULL,
  `max_marks` INT NOT NULL DEFAULT 100,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lms_tasks_task_key_unique` (`task_key`),
  KEY `idx_lms_tasks_course_id` (`course_id`),
  CONSTRAINT `fk_lms_tasks_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_lms_tasks_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `lms_task_submissions`;
CREATE TABLE `lms_task_submissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `task_id` BIGINT UNSIGNED DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `task_key` VARCHAR(120) NOT NULL,
  `course_slug` VARCHAR(120) DEFAULT NULL,
  `submission_url` TEXT DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `marks_awarded` INT DEFAULT NULL,
  `feedback` TEXT DEFAULT NULL,
  `status` ENUM('submitted', 'reviewed', 'rejected') NOT NULL DEFAULT 'submitted',
  `submitted_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_task_submissions_user_task` (`user_id`, `task_key`),
  KEY `idx_task_submissions_user_id` (`user_id`),
  CONSTRAINT `fk_task_submissions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `live_classes`;
CREATE TABLE `live_classes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `instructor_id` BIGINT UNSIGNED NOT NULL,
  `cohort_id` BIGINT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `meeting_url` VARCHAR(255) NOT NULL,
  `recording_url` VARCHAR(255) DEFAULT NULL,
  `starts_at` DATETIME NOT NULL,
  `duration_minutes` INT NOT NULL DEFAULT 60,
  `status` ENUM('scheduled', 'live', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_live_classes_course_starts` (`course_id`, `starts_at`),
  KEY `idx_live_classes_cohort_id` (`cohort_id`),
  CONSTRAINT `fk_live_classes_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_live_classes_instructor_id` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_live_classes_cohort_id` FOREIGN KEY (`cohort_id`) REFERENCES `cohorts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 10. SCHOLARSHIP ASSESSMENT, ONE-TIME COUPONS & LEADS
-- ============================================================================
DROP TABLE IF EXISTS `scholarship_questions`;
CREATE TABLE `scholarship_questions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `track` VARCHAR(100) NOT NULL,
  `course_slug` VARCHAR(100) NOT NULL,
  `section_window` TINYINT NOT NULL DEFAULT 1,
  `question` TEXT NOT NULL,
  `option_a` TEXT NOT NULL,
  `option_b` TEXT NOT NULL,
  `option_c` TEXT NOT NULL,
  `option_d` TEXT NOT NULL,
  `correct_option` VARCHAR(5) NOT NULL,
  `explanation` TEXT DEFAULT NULL,
  `difficulty` ENUM('easy', 'medium', 'hard') NOT NULL DEFAULT 'medium',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_scholarship_q_track_slug` (`track`, `course_slug`, `section_window`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `scholarship_test_attempts`;
CREATE TABLE `scholarship_test_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `student_name` VARCHAR(150) NOT NULL,
  `student_email` VARCHAR(150) NOT NULL,
  `student_phone` VARCHAR(25) NOT NULL,
  `tech_track` VARCHAR(100) NOT NULL,
  `course_slug` VARCHAR(100) NOT NULL,
  `score` INT NOT NULL DEFAULT 0,
  `total_questions` INT NOT NULL DEFAULT 40,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `discount_percent` INT NOT NULL DEFAULT 15,
  `tier_label` VARCHAR(150) NOT NULL DEFAULT 'Participation Award',
  `coupon_code` VARCHAR(50) DEFAULT NULL,
  `coupon_unique_id` VARCHAR(100) DEFAULT NULL,
  `is_used` TINYINT(1) NOT NULL DEFAULT 0,
  `used_at` DATETIME DEFAULT NULL,
  `used_by_phone` VARCHAR(25) DEFAULT NULL,
  `used_by_email` VARCHAR(150) DEFAULT NULL,
  `order_id` VARCHAR(100) DEFAULT NULL,
  `max_uses` INT NOT NULL DEFAULT 1,
  `times_used` INT NOT NULL DEFAULT 0,
  `answers_summary` JSON DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_scholarship_attempts_phone` (`student_phone`),
  KEY `idx_scholarship_attempts_email` (`student_email`),
  KEY `idx_scholarship_attempts_coupon` (`coupon_code`),
  KEY `idx_scholarship_attempts_unique_id` (`coupon_unique_id`),
  KEY `idx_scholarship_attempts_user_id` (`user_id`),
  CONSTRAINT `fk_scholarship_attempts_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `training_applications`;
CREATE TABLE `training_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_no` VARCHAR(50) NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `college` VARCHAR(200) DEFAULT NULL,
  `qualification` VARCHAR(150) DEFAULT NULL,
  `course_domain` VARCHAR(150) NOT NULL,
  `course_id` BIGINT UNSIGNED DEFAULT NULL,
  `duration` VARCHAR(50) NOT NULL DEFAULT '45_days',
  `mode` VARCHAR(50) NOT NULL DEFAULT 'offline',
  `batch_start` DATE DEFAULT NULL,
  `status` ENUM('pending', 'verified', 'admitted', 'rejected') NOT NULL DEFAULT 'pending',
  `notes` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `training_applications_app_no_unique` (`application_no`),
  KEY `idx_training_apps_email_phone` (`email`, `phone`),
  KEY `idx_training_apps_status` (`status`),
  KEY `idx_training_apps_user_id` (`user_id`),
  CONSTRAINT `fk_training_apps_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_training_apps_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 11. COMMERCE, ORDERS, PAYMENTS & COUPONS
-- ============================================================================
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `discount_type` ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` DECIMAL(10,2) NOT NULL,
  `max_discount_amount` DECIMAL(10,2) DEFAULT NULL,
  `min_order_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `usage_limit` INT DEFAULT NULL,
  `usage_count` INT NOT NULL DEFAULT 0,
  `user_specific_phone` VARCHAR(25) DEFAULT NULL,
  `is_one_time` TINYINT(1) NOT NULL DEFAULT 0,
  `starts_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  KEY `idx_coupons_active_expires` (`is_active`, `expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(100) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `net_amount` DECIMAL(10,2) NOT NULL,
  `coupon_code` VARCHAR(50) DEFAULT NULL,
  `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
  `payment_method` VARCHAR(50) DEFAULT 'razorpay',
  `transaction_id` VARCHAR(150) DEFAULT NULL,
  `payment_gateway_response` JSON DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `idx_orders_user_id` (`user_id`),
  KEY `idx_orders_payment_status` (`payment_status`),
  CONSTRAINT `fk_orders_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `item_type` ENUM('course', 'cohort', 'masterclass', 'scholarship_ticket') NOT NULL DEFAULT 'course',
  `item_id` BIGINT UNSIGNED NOT NULL,
  `item_title` VARCHAR(255) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order_id` (`order_id`),
  CONSTRAINT `fk_order_items_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 12. CERTIFICATES, PLACEMENTS & MASTERCLASSES
-- ============================================================================
DROP TABLE IF EXISTS `certificates`;
CREATE TABLE `certificates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `course_id` BIGINT UNSIGNED NOT NULL,
  `certificate_number` VARCHAR(100) NOT NULL,
  `issue_date` DATE NOT NULL,
  `email_sent_at` TIMESTAMP NULL DEFAULT NULL,
  `verification_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificates_cert_number_unique` (`certificate_number`),
  KEY `idx_certificates_user_course` (`user_id`, `course_id`),
  CONSTRAINT `fk_certificates_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_certificates_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `placed_students`;
CREATE TABLE `placed_students` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `course_name` VARCHAR(150) NOT NULL,
  `company_name` VARCHAR(150) NOT NULL,
  `package_lpa` DECIMAL(5,2) DEFAULT NULL,
  `student_photo` VARCHAR(255) DEFAULT NULL,
  `placement_year` INT NOT NULL DEFAULT 2026,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_placed_students_year` (`placement_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `masterclasses`;
CREATE TABLE `masterclasses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` BIGINT UNSIGNED DEFAULT NULL,
  `instructor_id` BIGINT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `starts_at` DATETIME DEFAULT NULL,
  `ends_at` DATETIME DEFAULT NULL,
  `meeting_url` VARCHAR(255) DEFAULT NULL,
  `recording_url` VARCHAR(255) DEFAULT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'upcoming',
  `instructor_name` VARCHAR(150) DEFAULT NULL,
  `instructor_role` VARCHAR(150) DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `banner_image` VARCHAR(255) DEFAULT NULL,
  `duration_minutes` INT NOT NULL DEFAULT 90,
  `max_attendees` INT NOT NULL DEFAULT 200,
  `registered_count` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_masterclasses_status_starts` (`status`, `starts_at`),
  CONSTRAINT `fk_masterclasses_course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_masterclasses_instructor_id` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `masterclass_registrations`;
CREATE TABLE `masterclass_registrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `masterclass_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_masterclass_registrations` (`masterclass_id`, `user_id`),
  CONSTRAINT `fk_masterclass_reg_mc_id` FOREIGN KEY (`masterclass_id`) REFERENCES `masterclasses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_masterclass_reg_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- ============================================================================
-- 13. SEED DATA (Ready Out-Of-The-Box for Production & Local Development)
-- ============================================================================

-- Seed Default Admin & Students (Passwords: admin123 / student123)
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `is_admin`, `status`) VALUES
(1, 'Netcoder SuperAdmin', 'admin@netcoder.in', '9816732055', '$2y$12$6Kx7v0Gk65Wj9fF9mC3N5u8i.51F1K4yZ0R8aPqY9qY5tF0fW2P9S', 'super-admin', 1, 'active'),
(2, 'Er. Sahil Sharma (Mentor)', 'mentor@netcoder.in', '7590832055', '$2y$12$6Kx7v0Gk65Wj9fF9mC3N5u8i.51F1K4yZ0R8aPqY9qY5tF0fW2P9S', 'mentor', 1, 'active'),
(3, 'Aman Verma (Student)', 'aman@student.netcoder.in', '9876543210', '$2y$12$6Kx7v0Gk65Wj9fF9mC3N5u8i.51F1K4yZ0R8aPqY9qY5tF0fW2P9S', 'student', 0, 'active');

INSERT INTO `user_profiles` (`id`, `user_id`, `bio`, `city`, `state`, `qualification`, `is_complete`) VALUES
(1, 1, 'Chief Technical Officer & Lead Architect at Netcoder Technology.', 'Dharamshala', 'Himachal Pradesh', 'M.Tech CSE', 1),
(2, 2, 'Senior Full-Stack Architect & Industrial Mentor.', 'Dharamshala', 'Himachal Pradesh', 'B.Tech IT', 1),
(3, 3, 'Computer Science Undergrad focusing on modern React & Laravel ecosystems.', 'Kangra', 'Himachal Pradesh', 'B.Tech CSE', 1);

-- Seed Initial Daily Visitor Stats Baseline
INSERT INTO `daily_visitor_stats` (`stat_date`, `total_pageviews`, `unique_visitors`, `desktop_views`, `mobile_views`, `tablet_views`, `new_leads_count`) VALUES
(CURDATE(), 1250, 480, 710, 520, 20, 15),
(DATE_SUB(CURDATE(), INTERVAL 1 DAY), 2140, 890, 1220, 880, 40, 28),
(DATE_SUB(CURDATE(), INTERVAL 2 DAY), 1980, 760, 1100, 840, 40, 22);

-- Seed Blog Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `status`) VALUES
(1, 'Web Development & Architecture', 'web-development', 'Modern full-stack engineering, Laravel, React, Node.js and REST architectures', 'fa-code', 'active'),
(2, 'Artificial Intelligence & Python', 'ai-machine-learning', 'Deep learning, neural networks, PyTorch, OpenAI API, and automated reasoning', 'fa-robot', 'active'),
(3, 'Cyber Security & Ethical Hacking', 'cyber-security', 'Network penetration testing, defensive DevOps and OWASP vulnerability auditing', 'fa-shield-halved', 'active'),
(4, 'UI/UX Design & Design Systems', 'ui-ux-design', 'Figma design tokens, micro-interactions, responsive design and accessibility', 'fa-palette', 'active');

-- Seed Comprehensive Blog Articles With Modular Inner Sections
INSERT INTO `blogs` (`id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author_id`, `author`, `category_id`, `category`, `status`, `views`, `reading_time`, `is_featured`, `is_trending`, `meta_title`, `meta_description`, `date_posted`, `published_at`) VALUES
(1, 'Building High-Concurrency Web Applications in 2026: Architecting for 100,000+ Active Users', 'building-high-concurrency-web-apps-2026', 'How to design scalable MySQL architectures, resilient caching layers, and asynchronous worker queues that easily handle massive user surges without downtime.', '<p>Architecting web applications for over 100,000 active users requires careful attention to database connection pooling, indexing strategies, and asynchronous job processing.</p><p>In this comprehensive guide, we dissect the database and backend patterns utilized by high-scale software teams.</p>', 'images/Rectangle.png', 1, 'Netcoder Engineering Team', 1, 'Web Development & Architecture', 'published', 3420, 6, 1, 1, 'Architecting for 100,000+ Users | Netcoder Tech', 'A practical guide to database indexing, asynchronous queues, and resilient scaling for high-traffic platforms.', CURDATE(), NOW()),
(2, 'The Complete Roadmap to Full-Stack Web Development in Himachal Pradesh: 2026 Edition', 'full-stack-web-development-roadmap-2026', 'From Dharamshala to global remote tech hubs: a step-by-step roadmap to mastering frontend reactivity, backend scalability, and cloud deployments.', '<p>The demand for skilled software engineers who understand both frontend interfaces and scalable backend services continues to rise dramatically.</p><p>Here is your exact timeline to build production-grade web applications from scratch.</p>', 'images/Rectangle.png', 2, 'Er. Sahil Sharma', 1, 'Web Development & Architecture', 'published', 2150, 8, 1, 0, 'Full-Stack Web Dev Roadmap 2026 | Netcoder Dharamshala', 'Step-by-step guide to becoming an industry-ready full-stack developer with real-world capstone projects.', CURDATE(), NOW());

-- Seed Inner Blog Sections for Article 1
INSERT INTO `blog_sections` (`id`, `blog_id`, `section_title`, `section_content`, `code_snippet`, `sort_order`) VALUES
(1, 1, '1. Overcoming the Row-Lock Bottleneck in Relational Databases', '<p>Under high concurrency, naive write queries such as directly updating view counters on every single HTTP GET request create severe database lock contention. To eliminate this bottleneck, implement write-behind buffering or pre-aggregated statistical tables.</p>', 'CREATE TABLE daily_visitor_stats (\n  stat_date DATE PRIMARY KEY,\n  total_pageviews BIGINT UNSIGNED NOT NULL DEFAULT 0\n);', 1),
(2, 1, '2. The Power of Covering Indexes and B-Tree Traversal', '<p>When a query can be satisfied entirely from the index tree without touching the primary row data on disk (a covering index), query latency drops from hundreds of milliseconds to single-digit microseconds.</p>', 'ALTER TABLE users ADD INDEX idx_users_role_status (role, status);', 2),
(3, 1, '3. Asynchronous Worker Pipelines with Laravel Queues', '<p>Offload heavy operations—such as PDF generation, welcome email broadcasts, and third-party SMS OTP verification—into background worker queues powered by Redis or MySQL job batches.</p>', 'php artisan queue:work --queue=high,default --tries=3', 3);

-- Seed Course Categories & Sample Courses
INSERT INTO `course_categories` (`id`, `name`, `slug`, `icon`, `description`, `status`) VALUES
(1, 'Full-Stack Software Engineering', 'full-stack-software-engineering', 'fa-code', 'Industry-aligned web engineering programs with live project immersion', 1),
(2, 'Data Science & Machine Learning', 'data-science-machine-learning', 'fa-brain', 'Practical Python, AI algorithms, neural models and data pipelines', 1);

INSERT INTO `courses` (`id`, `category_id`, `instructor_id`, `title`, `slug`, `subtitle`, `description`, `price`, `sale_price`, `duration_weeks`, `status`) VALUES
(1, 1, 2, 'Full-Stack Web Development Masterclass', 'full-stack-web-development', 'Master Laravel 12, React 19, RESTful APIs & Cloud Deployment', 'Comprehensive 6-month industrial internship & training program with live projects, microservices and job placement assistance.', 25000.00, 17500.00, 24, 'published'),
(2, 2, 2, 'Python AI & Machine Learning Engineering', 'data-science-machine-learning', 'From Python Fundamentals to Transformer Neural Architectures', 'Deep dive into computer vision, NLP, PyTorch, model deployment, and real-time inference services.', 28000.00, 19600.00, 24, 'published');

-- Seed Sample Cohorts & Cohort Members
INSERT INTO `cohorts` (`id`, `course_id`, `mentor_id`, `cohort_code`, `name`, `description`, `starts_at`, `ends_at`, `status`, `seats_total`, `seats_booked`, `price`, `sale_price`, `mode`, `mentor_name`) VALUES
(1, 1, 2, 'FSW-2026-ALPHA', 'Full-Stack Spring Alpha 2026', 'Intensive Dharamshala HQ offline cohort with dedicated lab workstations and daily code reviews.', DATE_ADD(NOW(), INTERVAL 7 DAY), DATE_ADD(NOW(), INTERVAL 180 DAY), 'open', 25, 14, 25000.00, 17500.00, 'offline', 'Er. Sahil Sharma'),
(2, 1, 2, 'FSW-2026-ONLINE', 'Full-Stack Remote Live Spring 2026', 'Interactive evening live lectures with weekend hackathons and mentor 1-on-1 office hours.', DATE_ADD(NOW(), INTERVAL 14 DAY), DATE_ADD(NOW(), INTERVAL 180 DAY), 'open', 40, 28, 20000.00, 14000.00, 'online', 'Er. Sahil Sharma');

INSERT INTO `cohort_members` (`id`, `cohort_id`, `user_id`, `role`, `status`) VALUES
(1, 1, 3, 'student', 'active');

-- Seed Course Materials / Resources
INSERT INTO `course_resources` (`id`, `course_id`, `cohort_id`, `title`, `description`, `file_path`, `file_type`, `file_size_kb`, `download_count`, `is_downloadable`) VALUES
(1, 1, 1, 'Full-Stack Engineering Handbook (PDF)', 'Complete syllabus, weekly milestones, coding guidelines, and Git workflow cheat sheet.', 'resources/fullstack_handbook_2026.pdf', 'pdf', 4500, 312, 1),
(2, 1, 1, 'Database Design & Schema Optimization Guide', 'Advanced SQL normalization, indexing patterns, and performance tuning slides.', 'resources/sql_optimization_guide.pdf', 'pdf', 3200, 248, 1),
(3, 1, 2, 'React 19 & Tailwind Starter Repository', 'Boilerplate repository with pre-configured Vite, ESLint, TypeScript and component library.', 'resources/starter_repo_fsw.zip', 'zip', 12800, 189, 1);

-- Seed Sample Scholarship Questions (Dual Window Test Bank)
INSERT INTO `scholarship_questions` (`id`, `track`, `course_slug`, `section_window`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `difficulty`) VALUES
(1, 'General Aptitude', 'general-aptitude', 1, 'If a train 150m long passes an electric pole in 9 seconds, what is its speed in km/h?', '50 km/h', '60 km/h', '75 km/h', '80 km/h', 'B', 'medium'),
(2, 'General Aptitude', 'general-aptitude', 1, 'A can complete a project in 12 days and B can do it in 24 days. Working together, in how many days can they complete the project?', '6 days', '8 days', '10 days', '16 days', 'B', 'medium'),
(3, 'Full-Stack Web Development', 'full-stack-web-development', 2, 'Which HTTP status code is most appropriate when a REST API client successfully creates a new resource on the server?', '200 OK', '201 Created', '202 Accepted', '204 No Content', 'B', 'easy'),
(4, 'Full-Stack Web Development', 'full-stack-web-development', 2, 'In relational database theory, what type of index allows queries to be resolved purely from the index without reading row data from disk?', 'Clustered Index', 'Covering Index', 'Spatial Index', 'Bitmap Index', 'B', 'medium');

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- END OF 100K+ USER SCALABLE PRODUCTION MASTER SQL SCHEMA
-- ============================================================================

