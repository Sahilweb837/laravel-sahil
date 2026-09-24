-- ============================================================
-- FILE: feedback.sql
-- PURPOSE: Schema and persistent data for seminar_feedback table
--          Netcoder Technology's Seminar/Workshop Feedback Form
-- USAGE: Safe to run anytime. Will NOT drop existing data!
-- ============================================================

-- Create the seminar_feedback table if it does not exist
CREATE TABLE IF NOT EXISTS `seminar_feedback` (
    `id`                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_name`       VARCHAR(255)    NOT NULL                    COMMENT 'Full name of the student',
    `contact_number`     VARCHAR(20)     NOT NULL                    COMMENT 'Phone number of the student',
    `email`              VARCHAR(255)    NULL                        COMMENT 'Email address of the student',
    `course`             VARCHAR(255)    NOT NULL                    COMMENT 'Course the student is enrolled in',
    `semester`           VARCHAR(50)     NOT NULL                    COMMENT 'Current semester of the student',
    `heard_about`        VARCHAR(100)    NOT NULL                    COMMENT 'How the student heard about the seminar',
    `overall_assessment` VARCHAR(100)    NOT NULL                    COMMENT 'Overall satisfaction rating',
    `seminar_length`     VARCHAR(100)    NOT NULL                    COMMENT 'Satisfaction with seminar length',
    `recommend`          VARCHAR(100)    NOT NULL                    COMMENT 'Likelihood of recommending the seminar',
    `team_experience`    VARCHAR(100)    NOT NULL                    COMMENT 'Experience rating of the team',
    `session_interest`   VARCHAR(100)    NOT NULL                    COMMENT 'Interest level of the session content',
    `suggestions`        TEXT            NULL                        COMMENT 'Optional suggestions for improvement',
    `interested_courses` JSON            NULL                        COMMENT 'JSON array of course interests',
    `created_at`         TIMESTAMP       NULL     DEFAULT NULL       COMMENT 'Record creation time (set by Laravel)',
    `updated_at`         TIMESTAMP       NULL     DEFAULT NULL       COMMENT 'Record update time (set by Laravel)',

    PRIMARY KEY (`id`),

    -- Indexes for common admin filter queries
    INDEX `idx_overall_assessment` (`overall_assessment`),
    INDEX `idx_course`             (`course`),
    INDEX `idx_email`              (`email`),
    INDEX `idx_created_at`         (`created_at`)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Stores seminar/workshop feedback submitted by students';

-- ============================================================
-- Persistent feedback data (Safe Upsert - ON DUPLICATE KEY UPDATE)
-- ============================================================
INSERT INTO `seminar_feedback`
    (`id`, `student_name`, `contact_number`, `email`, `course`, `semester`,
     `heard_about`, `overall_assessment`, `seminar_length`,
     `recommend`, `team_experience`, `session_interest`,
     `suggestions`, `interested_courses`, `created_at`, `updated_at`)
VALUES
    (1, 'Test User', '9876543210', NULL, 'Full Stack', '1st',
     'Social Media', 'Very Satisfied', 'Satisfied',
     'Very Likely', 'Excellent', 'Excellent',
     'Test suggestion', '["Full-Stack Development"]',
     '2026-09-23 11:50:32', '2026-09-23 11:50:32'),

    (2, 'Testing Form User', '9876543210', NULL, 'Full-Stack Web Dev', '3rd Semester',
     'Social Media', 'Very Satisfied', 'Satisfied',
     'Very Likely', 'Excellent', 'Excellent',
     'Keep doing great work!', '["Full-Stack Development","Data Science AI & ML"]',
     '2026-09-23 12:12:04', '2026-09-23 12:12:04'),

    (3, 'test', 'test', NULL, 'test', 'test',
     'Search Engine', 'Satisfied', 'Very Satisfied',
     'Very Likely', 'Excellent', 'Excellent',
     'test', '["Data Science AI & ML"]',
     '2026-09-24 05:34:45', '2026-09-24 05:34:45'),

    (4, 'Simulated User', '9123456789', 'simulated@netcoder.in', 'Data Science AI & ML', '4th Semester',
     'Word of Mouth', 'Very Satisfied', 'Satisfied',
     'Very Likely', 'Excellent', 'Excellent',
     'Great presentation!', '["Data Science AI & ML"]',
     '2026-09-24 06:16:12', '2026-09-24 06:16:12')
ON DUPLICATE KEY UPDATE
    `student_name`       = VALUES(`student_name`),
    `contact_number`     = VALUES(`contact_number`),
    `email`              = VALUES(`email`),
    `course`             = VALUES(`course`),
    `semester`           = VALUES(`semester`),
    `heard_about`        = VALUES(`heard_about`),
    `overall_assessment` = VALUES(`overall_assessment`),
    `seminar_length`     = VALUES(`seminar_length`),
    `recommend`          = VALUES(`recommend`),
    `team_experience`    = VALUES(`team_experience`),
    `session_interest`   = VALUES(`session_interest`),
    `suggestions`        = VALUES(`suggestions`),
    `interested_courses` = VALUES(`interested_courses`),
    `updated_at`         = VALUES(`updated_at`);
