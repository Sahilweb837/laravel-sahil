                                                                        -- ============================================================================
                                                                        -- Netcoder Online Learning Platform Demo Data Seed
                                                                        -- Pre-populated Dummy Users, Categories, Courses, Modules & Quizzes
                                                                        -- ============================================================================

                                                                        SET FOREIGN_KEY_CHECKS = 0;

                                                                        -- 1. SEED USERS (Admin, Instructor, Student)
                                                                        INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `firebase_uid`, `role`, `status`, `avatar`) VALUES
                                                                        (1, 'System Admin', 'admin@netcoder.in', '9816732055', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.eu96l69dO', 'admin_firebase_dummy', 'admin', 'active', 'images/logo.png'),
                                                                        (2, 'Nitin Kapoor', 'nitin@netcoder.in', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.eu96l69dO', 'instructor_firebase_dummy', 'instructor', 'active', 'images/Saurabh.jpeg'),
                                                                        (3, 'Sahil Sandhu', 'sahil@netcoder.in', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.eu96l69dO', 'student_firebase_dummy', 'student', 'active', 'images/abhishek.png');

                                                                        -- 2. SEED USER PROFILES
                                                                        INSERT INTO `user_profiles` (`id`, `user_id`, `bio`, `city`, `state`, `qualification`, `github_url`, `linkedin_url`, `is_complete`) VALUES
                                                                        (1, 1, 'Founder & Administrator at Netcoder Technology Institute Dharamshala.', 'Dharamshala', 'Himachal Pradesh', 'M.Tech Computer Science', 'https://github.com', 'https://linkedin.com', 1),
                                                                        (2, 2, 'Senior Full Stack & Design Instructor with 10+ years industry experience.', 'Dharamshala', 'Himachal Pradesh', 'B.Tech IT', 'https://github.com', 'https://linkedin.com', 1),
                                                                        (3, 3, 'Enthusiastic Full Stack Development Student at Netcoder Dharamshala.', 'Kangra', 'Himachal Pradesh', 'BCA Student', 'https://github.com', 'https://linkedin.com', 1);

                                                                        -- 3. SEED COURSE CATEGORIES
                                                                        INSERT INTO `course_categories` (`id`, `name`, `slug`, `icon`, `description`, `status`) VALUES
                                                                        (1, 'Design & Multimedia', 'design-multimedia', 'fa-palette', 'Graphic Design, UI/UX, 2D/3D Animation, Motion Graphics', 1),
                                                                        (2, 'CMS & Web Tech', 'cms-web-tech', 'fa-code', 'Web Development, Full Stack, MERN, MEAN, PHP, WordPress', 1),
                                                                        (3, 'Digital Marketing', 'digital-marketing-cat', 'fa-bullhorn', 'SEO, Social Media Marketing, PPC, Google Ads', 1),
                                                                        (4, 'Data & Security', 'data-security', 'fa-shield-halved', 'Data Science, Machine Learning, Data Analytics, Cyber Security, Hacking', 1),
                                                                        (5, 'Computer Science & DevOps', 'cs-devops', 'fa-server', 'DSA, DevOps, AWS, System Design', 1);

                                                                        -- 4. SEED DEMO COURSES
                                                                        INSERT INTO `courses` (`id`, `category_id`, `instructor_id`, `title`, `slug`, `subtitle`, `description`, `thumbnail`, `preview_video_url`, `price`, `sale_price`, `currency`, `is_free`, `duration_weeks`, `level`, `status`) VALUES
                                                                        (1, 2, 2, 'Full Stack Web Development Masterclass', 'fullstack-web-development-masterclass', 'Master HTML, CSS, JavaScript, React, Node.js & MongoDB', 'Learn full stack web engineering from scratch with hands-on projects, REST API building, and deployment.', 'images/full-stact-development.png', 'https://www.youtube.com/watch?v=pxlXyaw5Hag', 4999.00, 2999.00, 'INR', 0, 24, 'all_levels', 'published'),
                                                                        (2, 1, 2, 'UI & UX Design Masterclass', 'ui-ux-design-masterclass', 'Figma, Wireframing, Prototyping & Design Systems', 'User research, interactive prototyping, mobile app UI creation, and design system building.', 'images/ui-designing.png', 'https://www.youtube.com/watch?v=pxlXyaw5Hag', 3999.00, 2499.00, 'INR', 0, 12, 'beginner', 'published'),
                                                                        (3, 4, 2, 'Cyber Security & Ethical Hacking', 'cyber-security-ethical-hacking', 'Kali Linux, Penetration Testing & Wireshark', 'Hands-on network security, ethical hacking, vulnerability assessments, and penetration testing.', 'images/cyber-security.png', 'https://www.youtube.com/watch?v=pxlXyaw5Hag', 5999.00, 3499.00, 'INR', 0, 24, 'intermediate', 'published');

                                                                        -- 5. SEED DYNAMIC PRICES
                                                                        INSERT INTO `course_prices` (`id`, `course_id`, `price`, `sale_price`, `starts_at`, `ends_at`, `is_active`) VALUES
                                                                        (1, 1, 4999.00, 2999.00, '2026-08-01 00:00:00', '2026-08-31 23:59:59', 1),
                                                                        (2, 2, 3999.00, 2499.00, '2026-08-01 00:00:00', '2026-08-31 23:59:59', 1),
                                                                        (3, 3, 5999.00, 3499.00, '2026-08-01 00:00:00', '2026-08-31 23:59:59', 1);

                                                                        -- 6. SEED COURSE MODULES
                                                                        INSERT INTO `course_modules` (`id`, `course_id`, `title`, `description`, `position`, `is_published`) VALUES
                                                                        (1, 1, 'Module 1: Web Foundations & HTML5/CSS3', 'Learn structural HTML5 markup, modern CSS3 Flexbox and CSS Grid layout techniques.', 1, 1),
                                                                        (2, 1, 'Module 2: JavaScript ES6+ & DOM Manipulation', 'Master modern JavaScript variables, functions, async/await, DOM manipulation and APIs.', 2, 1),
                                                                        (3, 1, 'Module 3: React.js Frontend Framework', 'Build single-page web applications with React components, hooks, state, and router.', 3, 1),
                                                                        (4, 1, 'Module 4: Node.js & Express API Backend', 'Server-side programming, Express routing, middleware, JWT auth, and MongoDB models.', 4, 1);

                                                                        -- 7. SEED LESSONS
                                                                        INSERT INTO `course_lessons` (`id`, `module_id`, `title`, `slug`, `type`, `video_url`, `duration_seconds`, `is_preview`, `is_downloadable`, `position`) VALUES
                                                                        (1, 1, 'Introduction to Full Stack Web Development', 'intro-full-stack-development', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 600, 1, 0, 1),
                                                                        (2, 1, 'HTML5 Semantic Elements & Page Structure', 'html5-semantic-elements', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 900, 1, 0, 2),
                                                                        (3, 1, 'CSS3 Flexbox & Grid Masterclass', 'css3-flexbox-grid', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 1200, 0, 0, 3),
                                                                        (4, 2, 'JavaScript ES6 Features & Async Programming', 'javascript-es6-async', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 1500, 0, 0, 1),
                                                                        (5, 3, 'React Components, Props & State', 'react-components-state', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 1800, 0, 0, 1),
                                                                        (6, 4, 'Node.js Express REST API Setup', 'node-express-rest-api', 'video', 'https://www.youtube.com/embed/pxlXyaw5Hag', 2100, 0, 0, 1);

                                                                        -- 8. SEED RESOURCES
                                                                        INSERT INTO `course_resources` (`id`, `course_id`, `lesson_id`, `title`, `file_path`, `file_type`, `is_downloadable`, `is_shareable`) VALUES
                                                                        (1, 1, 1, 'Full Stack Web Development Syllabus & Cheatsheet.pdf', 'uploads/resources/Full_Stack_Cheatsheet.pdf', 'pdf', 1, 1),
                                                                        (2, 1, 4, 'JavaScript ES6 Notes & Code Snippets.pdf', 'uploads/resources/JS_ES6_Notes.pdf', 'pdf', 1, 1);

                                                                        -- 9. SEED LIVE CLASSES
                                                                        INSERT INTO `live_classes` (`id`, `course_id`, `instructor_id`, `title`, `description`, `meeting_url`, `start_at`, `end_at`, `status`) VALUES
                                                                        (1, 1, 2, 'Live Q&A & React Project Code Review', 'Interactive session on building e-commerce carts with React.js', 'https://meet.google.com/xyz-abc-netcoder', '2026-08-15 19:00:00', '2026-08-15 20:30:00', 'scheduled');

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

                                                                        -- 11. SEED ENROLLMENT & DEMO STUDENT ACCESS
                                                                        INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `enrolled_at`, `status`) VALUES
                                                                        (1, 3, 1, '2026-08-10 10:00:00', 'active');

                                                                        SET FOREIGN_KEY_CHECKS = 1;
