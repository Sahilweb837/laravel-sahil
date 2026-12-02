-- =====================================================================
-- NETCODER TECHNOLOGY - MASTER PRODUCTION DATABASE SETUP & SEED SCRIPT
-- Compatible with MySQL 8.x / MariaDB on Cloudways (qzzgzqdsgr) & Local
-- Safe for repeated runs: Uses IF NOT EXISTS & ON DUPLICATE KEY UPDATE
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. CATEGORIES TABLE
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`)
VALUES
  (1, 'Technology', 'technology', 'active', NOW(), NOW()),
  (2, 'Web Development', 'web-development', 'active', NOW(), NOW()),
  (3, 'Cyber Security', 'cyber-security', 'active', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `status` = VALUES(`status`), `updated_at` = NOW();

-- ---------------------------------------------------------------------
-- 2. BLOGS TABLE
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `main_content` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `main_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Netcoder Team',
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `views` int(11) NOT NULL DEFAULT 0,
  `reading_time` int(11) DEFAULT 5,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keywords` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_posted` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blogs` (
  `id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `tags`,
  `category`, `category_id`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `created_at`, `updated_at`
) VALUES 
(
  1, 'Future of Full Stack Web Development in 2026', 'future-of-full-stack-web-development-2026', 'Discover modern full-stack web engineering with AI integration, microservices and modern UI frameworks.', '<p>Full stack web development is rapidly evolving with cloud-native applications and AI-augmented tools.</p>', NULL, 'Netcoder Team', NULL,
  'Web Development', NULL, 'published', 2, 5, 'Future of Full Stack Web Development in 2026', 'Learn full stack engineering trends in Dharamshala', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
),
(
  2, 'Cyber Security & Ethical Hacking: Roadmap for Beginners', 'cyber-security-ethical-hacking-roadmap', 'Essential tools, network security principles and hands-on skills required to enter cyber defense.', '<p>Cyber defense and penetration testing are vital skills in modern cloud networks.</p>', NULL, 'Netcoder Team', NULL,
  'Cyber Security', NULL, 'published', 3, 6, 'Cyber Security Roadmap for Beginners', 'Learn ethical hacking from Dharamshala experts', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
),
(
  3, 'Top In-Demand Tech Skills for 2026', 'top-in-demand-tech-skills-2026', 'Explore the most valuable technology skills needed to build successful global engineering careers.', '<p>Tech industry demands deep technical problem solving, cloud proficiency and system design.</p>', NULL, 'Netcoder Team', NULL,
  'Technology', NULL, 'published', 2, 4, 'Top In-Demand Tech Skills for 2026', 'Industry ready tech skills at Netcoder', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
),
(
  4, 'Complete Full Stack Web Development Guide for 2026', 'full-stack-web-development-guide-2026', 'Learn MERN Stack, PHP Laravel, and modern web application architecture for career growth.', '<h1>Full Stack Web Development in 2026</h1><p>Full Stack Web Development combines front-end design with back-end engineering. Netcoder Technology provides hands-on practical training on MERN Stack, React.js, Node.js, and Laravel framework.</p>', NULL, 'Netcoder Technology', 'FullStack, MERN, Laravel, Coding',
  'Web Development', NULL, 'published', 5, 3, 'Complete Full Stack Web Development Guide for 2026', 'Learn MERN Stack, PHP Laravel, and modern web application architecture for career growth.', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
),
(
  5, 'Career Opportunities in Cyber Security & Ethical Hacking', 'cyber-security-ethical-hacking-careers', 'Explore the growing demand for certified ethical hackers and security engineers in modern IT.', '<h1>Cyber Security & Hacking Careers</h1><p>With digital expansion comes the critical need for cyber defense. Ethical hackers test software vulnerabilities to protect enterprise infrastructure.</p>', NULL, 'Security Team', 'CyberSecurity, EthicalHacking, IT',
  'Cyber Security', NULL, 'published', 17, 3, 'Career Opportunities in Cyber Security & Ethical Hacking', 'Explore the growing demand for certified ethical hackers and security engineers in modern IT.', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
),
(
  6, 'Mastering Data Science and Machine Learning', 'mastering-data-science-machine-learning', 'Python, AI models, data analytics, and real-world industrial projects in Dharamshala.', '<h1>Data Science & AI Revolution</h1><p>Data Science enables companies to make data-driven decisions. Learn Python, Machine Learning models, and Pandas analytics with Netcoder Technology.</p>', NULL, 'Data Science Team', 'DataScience, Python, AI, MachineLearning',
  'Data Science', NULL, 'published', 24, 3, 'Mastering Data Science and Machine Learning', 'Python, AI models, data analytics, and real-world industrial projects in Dharamshala.', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
)
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `excerpt` = VALUES(`excerpt`),
  `main_content` = VALUES(`main_content`),
  `author` = VALUES(`author`),
  `category` = VALUES(`category`),
  `status` = 'published',
  `updated_at` = NOW();

-- ---------------------------------------------------------------------
-- 3. BLOG SECTIONS TABLE
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `blog_id` bigint(20) unsigned NOT NULL,
  `section_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_heading_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'h2',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `blog_sections_blog_id_foreign` (`blog_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. SEMINAR FEEDBACK TABLE
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `seminar_feedback` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `heard_about` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `overall_assessment` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `seminar_length` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recommend` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `team_experience` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `session_interest` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `suggestions` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interested_courses` json DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seminar_feedback_overall_assessment_index` (`overall_assessment`),
  KEY `seminar_feedback_course_index` (`course`),
  KEY `seminar_feedback_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `seminar_feedback` (`id`, `student_name`, `contact_number`, `email`, `course`, `semester`, `heard_about`, `overall_assessment`, `seminar_length`, `recommend`, `team_experience`, `session_interest`, `suggestions`, `interested_courses`, `status`, `created_at`, `updated_at`)
VALUES
(1, 'Test User', '9876543210', 'test@netcoder.in', 'Full Stack', '1st', 'Social Media', 'Very Satisfied', 'Satisfied', 'Very Likely', 'Excellent', 'Excellent', 'Great session', '[\"Full-Stack Development\"]', 'published', NOW(), NOW()),
(2, 'Testing Form User', '9876543210', 'testform@netcoder.in', 'Full-Stack Web Dev', '3rd Semester', 'Social Media', 'Very Satisfied', 'Satisfied', 'Very Likely', 'Excellent', 'Excellent', 'Keep doing great work!', '[\"Full-Stack Development\",\"Data Science AI & ML\"]', 'published', NOW(), NOW()),
(3, 'Himanshu Sharma', '9816732050', 'himanshu@netcoder.in', 'Computer Science', '5th Semester', 'Search Engine', 'Very Satisfied', 'Very Satisfied', 'Very Likely', 'Excellent', 'Excellent', 'Hands-on training is very helpful', '[\"Data Science AI & ML\"]', 'published', NOW(), NOW()),
(4, 'Simulated User', '9123456789', 'simulated@netcoder.in', 'Data Science AI & ML', '4th Semester', 'Word of Mouth', 'Very Satisfied', 'Satisfied', 'Very Likely', 'Excellent', 'Excellent', 'Great presentation!', '[\"Data Science AI & ML\"]', 'published', NOW(), NOW()),
(5, 'Ankit Verma', '9876543211', 'ankit@example.com', 'B.Tech IT', '4th Semester', 'Search Engine', 'Very Satisfied', 'Very Satisfied', 'Very Likely', 'Excellent', 'Excellent', 'Looking forward to the industrial internship', '[\"Data Science AI & ML\",\"Programming in Python\"]', 'published', NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `student_name` = VALUES(`student_name`),
  `course` = VALUES(`course`),
  `overall_assessment` = VALUES(`overall_assessment`),
  `status` = VALUES(`status`),
  `updated_at` = NOW();

-- ---------------------------------------------------------------------
-- 5. TRAINING APPLICATIONS TABLE
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `training_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `college` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_domain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `duration` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '45_days',
  `mode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `batch_start` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_verified` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `amount` decimal(10,2) DEFAULT NULL,
  `plan_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `training_applications_application_no_unique` (`application_no`),
  KEY `training_applications_phone_index` (`phone`),
  KEY `training_applications_email_index` (`email`),
  KEY `training_applications_status_index` (`status`),
  KEY `training_applications_duration_index` (`duration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. SCHOLARSHIP QUESTIONS TABLE
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `scholarship_questions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_a` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_b` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_c` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_d` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `correct_option` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'intermediate',
  `explanation` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `scholarship_questions_category_index` (`category`),
  KEY `scholarship_questions_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. SCHOLARSHIP TEST ATTEMPTS TABLE
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `scholarship_test_attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `student_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `college` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education_level` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `tech_track` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '45_days',
  `mode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `base_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discounted_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `score` int(11) NOT NULL DEFAULT 0,
  `total_questions` int(11) NOT NULL DEFAULT 40,
  `percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `discount_percent` int(11) NOT NULL DEFAULT 30,
  `tier_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_unique_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `used_at` timestamp NULL DEFAULT NULL,
  `used_by_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `used_by_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_uses` int(11) NOT NULL DEFAULT 1,
  `times_used` int(11) NOT NULL DEFAULT 0,
  `answers_summary` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `scholarship_test_attempts_user_id_index` (`user_id`),
  KEY `scholarship_test_attempts_coupon_code_index` (`coupon_code`),
  KEY `scholarship_test_attempts_coupon_unique_id_index` (`coupon_unique_id`),
  KEY `scholarship_test_attempts_is_used_index` (`is_used`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
