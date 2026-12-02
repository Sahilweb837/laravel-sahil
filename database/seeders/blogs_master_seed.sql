-- =====================================================================
-- NETCODER TECHNOLOGY - MASTER BLOG DATABASE SEED & RESTORE SCRIPT
-- Run this script directly in phpMyAdmin / Cloudways MySQL database (qzzgzqdsgr)
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Ensure Categories Table Exists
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

-- Insert Master Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`)
VALUES
  (1, 'Technology', 'technology', 'active', NOW(), NOW()),
  (2, 'Web Development', 'web-development', 'active', NOW(), NOW()),
  (3, 'Cyber Security', 'cyber-security', 'active', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `status` = VALUES(`status`), `updated_at` = NOW();

-- 2. Ensure Blogs Table Exists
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

-- Insert / Upsert All 6 Master Blog Articles
INSERT INTO `blogs` (
  `id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `tags`,
  `category`, `category_id`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `created_at`, `updated_at`
) VALUES (
  1, 'Future of Full Stack Web Development in 2026', 'future-of-full-stack-web-development-2026', 'Discover modern full-stack web engineering with AI integration, microservices and modern UI frameworks.', '<p>Full stack web development is rapidly evolving with cloud-native applications and AI-augmented tools.</p>', NULL, 'Netcoder Team', NULL,
  'Web Development', NULL, 'published', 2, 5, 'Future of Full Stack Web Development in 2026', 'Learn full stack engineering trends in Dharamshala', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
) ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `excerpt` = VALUES(`excerpt`),
  `main_content` = VALUES(`main_content`),
  `author` = VALUES(`author`),
  `category` = VALUES(`category`),
  `status` = 'published',
  `updated_at` = NOW();

INSERT INTO `blogs` (
  `id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `tags`,
  `category`, `category_id`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `created_at`, `updated_at`
) VALUES (
  2, 'Cyber Security & Ethical Hacking: Roadmap for Beginners', 'cyber-security-ethical-hacking-roadmap', 'Essential tools, network security principles and hands-on skills required to enter cyber defense.', '<p>Cyber defense and penetration testing are vital skills in modern cloud networks.</p>', NULL, 'Netcoder Team', NULL,
  'Cyber Security', NULL, 'published', 3, 6, 'Cyber Security Roadmap for Beginners', 'Learn ethical hacking from Dharamshala experts', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
) ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `excerpt` = VALUES(`excerpt`),
  `main_content` = VALUES(`main_content`),
  `author` = VALUES(`author`),
  `category` = VALUES(`category`),
  `status` = 'published',
  `updated_at` = NOW();

INSERT INTO `blogs` (
  `id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `tags`,
  `category`, `category_id`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `created_at`, `updated_at`
) VALUES (
  3, 'Top In-Demand Tech Skills for 2026', 'top-in-demand-tech-skills-2026', 'Explore the most valuable technology skills needed to build successful global engineering careers.', '<p>Tech industry demands deep technical problem solving, cloud proficiency and system design.</p>', NULL, 'Netcoder Team', NULL,
  'Technology', NULL, 'published', 2, 4, 'Top In-Demand Tech Skills for 2026', 'Industry ready tech skills at Netcoder', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
) ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `excerpt` = VALUES(`excerpt`),
  `main_content` = VALUES(`main_content`),
  `author` = VALUES(`author`),
  `category` = VALUES(`category`),
  `status` = 'published',
  `updated_at` = NOW();

INSERT INTO `blogs` (
  `id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `tags`,
  `category`, `category_id`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `created_at`, `updated_at`
) VALUES (
  4, 'Complete Full Stack Web Development Guide for 2026', 'full-stack-web-development-guide-2026', 'Learn MERN Stack, PHP Laravel, and modern web application architecture for career growth.', '<h1>Full Stack Web Development in 2026</h1><p>Full Stack Web Development combines front-end design with back-end engineering. Netcoder Technology provides hands-on practical training on MERN Stack, React.js, Node.js, and Laravel framework.</p>', NULL, 'Netcoder Technology', 'FullStack, MERN, Laravel, Coding',
  'Web Development', NULL, 'published', 5, 3, 'Complete Full Stack Web Development Guide for 2026', 'Learn MERN Stack, PHP Laravel, and modern web application architecture for career growth.', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
) ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `excerpt` = VALUES(`excerpt`),
  `main_content` = VALUES(`main_content`),
  `author` = VALUES(`author`),
  `category` = VALUES(`category`),
  `status` = 'published',
  `updated_at` = NOW();

INSERT INTO `blogs` (
  `id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `tags`,
  `category`, `category_id`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `created_at`, `updated_at`
) VALUES (
  5, 'Career Opportunities in Cyber Security & Ethical Hacking', 'cyber-security-ethical-hacking-careers', 'Explore the growing demand for certified ethical hackers and security engineers in modern IT.', '<h1>Cyber Security & Hacking Careers</h1><p>With digital expansion comes the critical need for cyber defense. Ethical hackers test software vulnerabilities to protect enterprise infrastructure.</p>', NULL, 'Security Team', 'CyberSecurity, EthicalHacking, IT',
  'Cyber Security', NULL, 'published', 17, 3, 'Career Opportunities in Cyber Security & Ethical Hacking', 'Explore the growing demand for certified ethical hackers and security engineers in modern IT.', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
) ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `excerpt` = VALUES(`excerpt`),
  `main_content` = VALUES(`main_content`),
  `author` = VALUES(`author`),
  `category` = VALUES(`category`),
  `status` = 'published',
  `updated_at` = NOW();

INSERT INTO `blogs` (
  `id`, `title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `tags`,
  `category`, `category_id`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `created_at`, `updated_at`
) VALUES (
  6, 'Mastering Data Science and Machine Learning', 'mastering-data-science-machine-learning', 'Python, AI models, data analytics, and real-world industrial projects in Dharamshala.', '<h1>Data Science & AI Revolution</h1><p>Data Science enables companies to make data-driven decisions. Learn Python, Machine Learning models, and Pandas analytics with Netcoder Technology.</p>', NULL, 'Data Science Team', 'DataScience, Python, AI, MachineLearning',
  'Data Science', NULL, 'published', 24, 3, 'Mastering Data Science and Machine Learning', 'Python, AI models, data analytics, and real-world industrial projects in Dharamshala.', 'IT training, coding, Netcoder Technology', CURDATE(), NOW(), NOW()
) ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `excerpt` = VALUES(`excerpt`),
  `main_content` = VALUES(`main_content`),
  `author` = VALUES(`author`),
  `category` = VALUES(`category`),
  `status` = 'published',
  `updated_at` = NOW();

-- 3. Ensure Blog Sections Table Exists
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

SET FOREIGN_KEY_CHECKS = 1;
