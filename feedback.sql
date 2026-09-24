-- ============================================================
-- FILE: feedback.sql
-- PURPOSE: Create the seminar_feedback table for
--          Netcoder Technology's Seminar/Workshop Feedback Form
-- USAGE: Run this SQL in phpMyAdmin or via MySQL CLI:
--        mysql -u root -p your_database_name < feedback.sql
-- ============================================================

-- Drop table if it already exists (safe re-run)
DROP TABLE IF EXISTS `seminar_feedback`;

-- Create the seminar_feedback table
CREATE TABLE `seminar_feedback` (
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
-- Sample data (optional – remove before production import)
-- ============================================================
INSERT INTO `seminar_feedback`
    (`student_name`, `contact_number`, `email`, `course`, `semester`,
     `heard_about`, `overall_assessment`, `seminar_length`,
     `recommend`, `team_experience`, `session_interest`,
     `suggestions`, `interested_courses`, `created_at`, `updated_at`)
VALUES
    ('Rahul Sharma',    '9876543210', 'rahul.sharma@gmail.com', 'Web Development',    '3rd Semester',
     'Social Media',  'Very Satisfied', 'Satisfied',
     'Very Likely',   'Excellent',       'Excellent',
     'Please add more hands-on coding sessions.',
     '["Full-Stack Development","Data Science AI & ML"]',
     NOW(), NOW()),

    ('Priya Singh',     '9812345678', 'priya.singh@gmail.com', 'Data Science',        '2nd Semester',
     'Word of Mouth', 'Satisfied',    'Satisfied',
     'Likely',        'Good',          'Good',
     'Would love industry expert guest speakers.',
     '["Data Analytics","Data Science AI & ML","Programming in Python"]',
     NOW(), NOW()),

    ('Amit Verma',      '9988776655', 'Graphic Design',      '4th Semester',
     'Advertisement', 'Neutral',      'Neutral',
     'Neutral',       'Average',       'Good',
     NULL,
     '["Graphic Design","UI/UX Design"]',
     NOW(), NOW());

-- ============================================================
-- Verify the table was created successfully
-- ============================================================
SELECT
    id, student_name, course, overall_assessment, created_at
FROM
    `seminar_feedback`
ORDER BY
    created_at DESC;
