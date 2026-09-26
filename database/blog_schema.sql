-- ============================================================================
-- BLOG SYSTEM COMPLETE SQL SCHEMA (MySQL/MariaDB)
-- Generated from Laravel Migrations for Netcoder Technology
-- ============================================================================

-- 1. CATEGORIES TABLE
-- Stores blog categories with SEO-friendly slugs
CREATE TABLE `categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. TAGS TABLE
-- Stores tags for blog posts with many-to-many relationship
CREATE TABLE `tags` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. BLOGS TABLE (Main table)
-- Core blog posts with full SEO, metadata, and content fields
CREATE TABLE `blogs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `excerpt` TEXT NULL,
    `main_content` LONGTEXT NULL,
    `main_image` VARCHAR(255) NULL,
    `author` VARCHAR(255) NOT NULL DEFAULT 'Admin',
    `category_id` BIGINT UNSIGNED NULL,
    `category` VARCHAR(255) NOT NULL DEFAULT 'Uncategorized',
    `tags` VARCHAR(255) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT 'published', -- draft, published, trash
    `views` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `reading_time` INT UNSIGNED NOT NULL DEFAULT 3, -- in minutes
    `meta_title` VARCHAR(255) NULL,
    `meta_description` TEXT NULL,
    `meta_keywords` VARCHAR(255) NULL,
    `canonical_url` VARCHAR(255) NULL,
    `og_image` VARCHAR(255) NULL,
    `date_posted` DATE NULL,
    `published_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `blogs_slug_unique` (`slug`),
    KEY `blogs_category_id_foreign` (`category_id`),
    KEY `blogs_status_index` (`status`),
    KEY `blogs_date_posted_index` (`date_posted`),
    KEY `blogs_published_at_index` (`published_at`),
    CONSTRAINT `blogs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. BLOG_TAG PIVOT TABLE (Many-to-Many)
-- Junction table for blog-tag relationships
CREATE TABLE `blog_tag` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `blog_id` BIGINT UNSIGNED NOT NULL,
    `tag_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `blog_tag_blog_id_index` (`blog_id`),
    KEY `blog_tag_tag_id_index` (`tag_id`),
    CONSTRAINT `blog_tag_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
    CONSTRAINT `blog_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. BLOG_SECTIONS TABLE
-- Rich dynamic sub-sections for blog posts (headings, content, videos, images)
CREATE TABLE `blog_sections` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `blog_id` BIGINT UNSIGNED NOT NULL,
    `section_title` VARCHAR(255) NULL,
    `section_content` LONGTEXT NULL,
    `section_image` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `blog_sections_blog_id_index` (`blog_id`),
    CONSTRAINT `blog_sections_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SAMPLE DATA INSERTS
-- ============================================================================

-- Sample Categories
INSERT INTO `categories` (`name`, `slug`, `description`, `status`, `created_at`, `updated_at`) VALUES
('Web Development', 'web-development', 'Modern web development tutorials and guides', 'active', NOW(), NOW()),
('Cyber Security', 'cyber-security', 'Cybersecurity, ethical hacking, and penetration testing', 'active', NOW(), NOW()),
('Data Science & AI', 'data-science-ai', 'Data science, machine learning, and AI tutorials', 'active', NOW(), NOW()),
('Programming', 'programming', 'Programming languages and software engineering', 'active', NOW(), NOW()),
('Cloud Computing', 'cloud-computing', 'Cloud platforms and DevOps', 'active', NOW(), NOW());

-- Sample Tags
INSERT INTO `tags` (`name`, `slug`, `created_at`, `updated_at`) VALUES
('Laravel', 'laravel', NOW(), NOW()),
('React', 'react', NOW(), NOW()),
('Python', 'python', NOW(), NOW()),
('PHP', 'php', NOW(), NOW()),
('JavaScript', 'javascript', NOW(), NOW()),
('Security', 'security', NOW(), NOW()),
('AI', 'ai', NOW(), NOW()),
('Career', 'career', NOW(), NOW()),
('Tutorial', 'tutorial', NOW(), NOW()),
('Best Practices', 'best-practices', NOW(), NOW());

-- Sample Blog Posts
INSERT INTO `blogs` (`title`, `slug`, `excerpt`, `main_content`, `main_image`, `author`, `category_id`, `category`, `tags`, `status`, `views`, `reading_time`, `meta_title`, `meta_description`, `meta_keywords`, `date_posted`, `published_at`, `created_at`, `updated_at`) VALUES
(
    'Complete Guide to Full Stack Web Development in 2026',
    'complete-guide-full-stack-web-development-2026',
    'Master the complete full stack development roadmap from frontend to backend with modern tools and best practices.',
    '<h2>Why Full Stack Development Matters in 2026</h2><p>The technology landscape is transforming rapidly. Mastering full stack development gives developers a competitive advantage in modern software engineering.</p><h2>Frontend Technologies</h2><p>React, Vue.js, and Next.js are leading the frontend ecosystem with server-side rendering and improved performance.</p><h2>Backend Technologies</h2><p>Laravel, Node.js, and Python FastAPI provide robust backend solutions with excellent developer experience.</p>',
    'uploads/blogs/fullstack-guide.jpg',
    'Netcoder Team',
    1,
    'Web Development',
    'laravel,react,fullstack,web development,career',
    'published',
    1250,
    8,
    'Complete Guide to Full Stack Web Development 2026 | Netcoder',
    'Learn full stack web development with expert guidance. Master React, Laravel, and modern deployment strategies.',
    'full stack, web development, laravel, react, 2026',
    '2026-01-15',
    '2026-01-15 10:00:00',
    NOW(),
    NOW()
),
(
    'Ethical Hacking Fundamentals: Complete Beginner Guide',
    'ethical-hacking-fundamentals-beginner-guide',
    'Start your cybersecurity journey with this comprehensive guide to ethical hacking, penetration testing, and security best practices.',
    '<h2>Introduction to Ethical Hacking</h2><p>Ethical hacking is the practice of legally testing systems for vulnerabilities...</p><h2>Essential Tools</h2><p>Kali Linux, Burp Suite, Nmap, and Metasploit are fundamental tools...</p>',
    'uploads/blogs/ethical-hacking.jpg',
    'Security Expert',
    2,
    'Cyber Security',
    'security,ethical hacking,penetration testing,cybersecurity,kali linux',
    'published',
    3420,
    10,
    'Ethical Hacking Guide for Beginners 2026 | Netcoder',
    'Learn ethical hacking from scratch. Complete guide to penetration testing tools and methodologies.',
    'ethical hacking, cybersecurity, penetration testing, kali linux',
    '2026-02-20',
    '2026-02-20 10:00:00',
    NOW(),
    NOW()
),
(
    'Data Science with Python: Complete Roadmap 2026',
    'data-science-python-complete-roadmap-2026',
    'From basics to advanced ML models - your complete roadmap to becoming a data scientist with Python.',
    '<h2>Python for Data Science</h2><p>Python is the leading language for data science with powerful libraries...</p><h2>Essential Libraries</h2><p>NumPy, Pandas, Matplotlib, Scikit-learn, TensorFlow, and PyTorch...</p><h2>Building ML Models</h2><p>Step-by-step guide to building and deploying machine learning models...</p>',
    'uploads/blogs/data-science-python.jpg',
    'Data Science Team',
    3,
    'Data Science & AI',
    'python,data science,machine learning,ai,tensorflow,pytorch',
    'published',
    2100,
    12,
    'Data Science Python Roadmap 2026 | Netcoder',
    'Complete data science roadmap with Python. Learn ML, deep learning, and data analysis.',
    'data science, python, machine learning, ai, tensorflow',
    '2026-03-10',
    '2026-03-10 10:00:00',
    NOW(),
    NOW()
);

-- Sample Blog Sections (for the first blog)
INSERT INTO `blog_sections` (`blog_id`, `section_title`, `section_content`, `section_image`, `created_at`, `updated_at`) VALUES
(1, '<h2>Frontend Deep Dive</h2>', '<p>Modern frontend development requires understanding of component-based architecture, state management, and performance optimization.</p>', 'uploads/blogs/frontend-section.jpg', NOW(), NOW()),
(1, '<h2>Backend Architecture</h2>', '<p>Laravel provides an elegant syntax and powerful features for building robust APIs and web applications.</p><div class=\"video-embed\"><iframe src=\"https://www.youtube.com/embed/example\" frameborder=\"0\" allowfullscreen></iframe></div>', NULL, NOW(), NOW());

-- Sample Blog-Tag Relationships
INSERT INTO `blog_tag` (`blog_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 1, NOW(), NOW()), -- Laravel
(1, 2, NOW(), NOW()), -- React
(1, 4, NOW(), NOW()), -- PHP
(1, 9, NOW(), NOW()), -- Tutorial
(1, 10, NOW(), NOW()), -- Best Practices
(2, 6, NOW(), NOW()), -- Security
(2, 9, NOW(), NOW()), -- Tutorial
(3, 3, NOW(), NOW()), -- Python
(3, 7, NOW(), NOW()), -- AI
(3, 9, NOW(), NOW()); -- Tutorial

-- ============================================================================
-- USEFUL QUERIES FOR ADMIN DASHBOARD
-- ============================================================================

-- Get all blogs with category name
SELECT b.*, c.name as category_name 
FROM blogs b 
LEFT JOIN categories c ON b.category_id = c.id 
ORDER BY b.id DESC;

-- Get published blogs only
SELECT * FROM blogs WHERE status = 'published' ORDER BY date_posted DESC;

-- Get blog with tags
SELECT b.*, GROUP_CONCAT(t.name) as tag_names
FROM blogs b
LEFT JOIN blog_tag bt ON b.id = bt.blog_id
LEFT JOIN tags t ON bt.tag_id = t.id
GROUP BY b.id;

-- Get blog with sections
SELECT b.*, bs.section_title, bs.section_content, bs.section_image
FROM blogs b
LEFT JOIN blog_sections bs ON b.id = bs.blog_id
WHERE b.id = 1
ORDER BY bs.id;

-- Top viewed blogs
SELECT * FROM blogs WHERE status = 'published' ORDER BY views DESC LIMIT 10;

-- Blog statistics
SELECT 
    COUNT(*) as total_blogs,
    SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_count,
    SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft_count,
    SUM(views) as total_views
FROM blogs;

-- ============================================================================
-- CRUD OPERATIONS REFERENCE
-- ============================================================================

-- CREATE
INSERT INTO blogs (title, slug, excerpt, main_content, main_image, author, category_id, category, tags, status, reading_time, meta_title, meta_description, meta_keywords, date_posted, published_at)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);

-- READ (by ID)
SELECT * FROM blogs WHERE id = ?;

-- READ (by slug)
SELECT * FROM blogs WHERE slug = ?;

-- UPDATE
UPDATE blogs 
SET title = ?, slug = ?, excerpt = ?, main_content = ?, main_image = ?, 
    author = ?, category_id = ?, category = ?, tags = ?, status = ?,
    reading_time = ?, meta_title = ?, meta_description = ?, meta_keywords = ?,
    date_posted = ?, published_at = ?, updated_at = NOW()
WHERE id = ?;

-- DELETE (with cascade to sections and tags)
DELETE FROM blog_sections WHERE blog_id = ?;
DELETE FROM blog_tag WHERE blog_id = ?;
DELETE FROM blogs WHERE id = ?;

-- TOGGLE STATUS
UPDATE blogs 
SET status = CASE WHEN status = 'published' THEN 'draft' ELSE 'published' END,
    published_at = CASE WHEN status = 'published' THEN NULL ELSE NOW() END,
    updated_at = NOW()
WHERE id = ?;

-- INCREMENT VIEWS
UPDATE blogs SET views = views + 1, updated_at = NOW() WHERE id = ?;