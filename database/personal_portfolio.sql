-- =====================================================================
-- Personal Portfolio Database
-- Database: personal_portfolio
-- Owner:   Muhammad Owais Khan
-- Engine:  InnoDB (UTF-8 mb4)
--
-- HOW TO USE
--   1. Open phpMyAdmin (XAMPP -> MySQL -> Admin).
--   2. Create a new database named `personal_portfolio`
--      (Collation: utf8mb4_unicode_ci).
--   3. Select the database -> Import -> choose this file -> Go.
--
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `personal_portfolio`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `personal_portfolio`;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 2. profile – single-row owner profile (id = 1)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `profile`;
CREATE TABLE `profile` (
  `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`              VARCHAR(100) NOT NULL,
  `title`             VARCHAR(100) NOT NULL,
  `introduction`      TEXT         DEFAULT NULL,
  `description`       TEXT         DEFAULT NULL,
  `profile_image`     VARCHAR(255) DEFAULT NULL,
  `cv_file`           VARCHAR(255) DEFAULT NULL,
  `degree`            VARCHAR(100) DEFAULT NULL,
  `university`        VARCHAR(150) DEFAULT NULL,
  `current_semester`  VARCHAR(50)  DEFAULT NULL,
  `career_goal`       VARCHAR(100) DEFAULT NULL,
  `about_text`        TEXT         DEFAULT NULL,
  `career_objective`  TEXT         DEFAULT NULL,
  `journey_text`      TEXT         DEFAULT NULL,
  `updated_at`        TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `profile`
(`id`,`name`,`title`,`introduction`,`description`,`profile_image`,`cv_file`,`degree`,`university`,`current_semester`,`career_goal`,`about_text`,`career_objective`,`journey_text`)
VALUES
(1,
 'Muhammad Owais Khan',
 'Full Stack Developer',
 'I am a Software Engineering student passionate about building modern web and mobile applications.',
 'I design and build clean, performant, and user-friendly digital products. From responsive front-end interfaces to secure PHP back-ends and relational databases, I enjoy turning ideas into working software that solves real problems.',
 NULL,
 'Owais-CV.pdf',
 'BS Software Engineering',
 'Riphah International University, Islamabad',
 '5th Semester',
 'Full Stack Developer',
 'I am Muhammad Owais Khan, a BS Software Engineering student at Riphah International University, Islamabad, currently in my 5th semester. My focus is full-stack development, where I combine clean user interfaces with robust, secure back-ends and well-structured databases. I care about code quality, performance, and usability, and I am always learning new tools that help me ship better software.',
 'My career objective is to become a professional Full Stack Developer who can independently design, build, and maintain complete web and mobile applications. I am actively seeking an internship where I can apply my skills in PHP, JavaScript, and databases to real-world projects while learning from experienced engineers.',
 'My journey started with C and C++, where I learned the fundamentals of programming and problem solving. I then moved into web development with HTML, CSS, and JavaScript, followed by PHP and MySQL for full-stack work. Along the way I explored C# and Microsoft SQL Server for desktop applications, and Flutter with Dart for cross-platform mobile apps. Each project has sharpened my ability to plan, build, and deliver complete software solutions.');

-- ---------------------------------------------------------------------
-- 3. projects – portfolio projects
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`         VARCHAR(150) NOT NULL,
  `description`   TEXT         NOT NULL,
  `technologies`  VARCHAR(255) NOT NULL,          -- comma separated
  `thumbnail`     VARCHAR(255) DEFAULT NULL,
  `github_url`    VARCHAR(255) DEFAULT NULL,
  `demo_url`      VARCHAR(255) DEFAULT NULL,
  `sort_order`    INT          DEFAULT 0,
  `created_at`    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects` (`title`,`description`,`technologies`,`thumbnail`,`github_url`,`demo_url`,`sort_order`) VALUES
("Khan's Hostel Management System",
 'A hostel management system designed to manage students, rooms, fees, and complaints. It includes role-based access for administrators and staff, room allocation, fee tracking, and a complaint workflow that keeps hostel operations organised.',
 'C++, HTML, CSS, JavaScript, Microsoft SQL Server',
 'hostel-management.svg', 'https://github.com/Owais891', '#', 1),
('Car Showroom Management System',
 'A system for managing cars, customers, sales, and showroom operations. It tracks inventory, customer records, and sales transactions, and provides reporting for showroom staff to monitor daily operations.',
 'PHP, HTML, CSS, JavaScript, SQL Server',
 'car-showroom.svg', 'https://github.com/Owais891', '#', 2),
('Crust Food Restaurant Website',
 'A web-based restaurant management and food ordering application with a signature yellow and black theme. It features a menu, cart, order placement, and an admin panel for managing items and orders.',
 'PHP, HTML, CSS, JavaScript, MySQL',
 'restaurant-ordering.svg', 'https://github.com/Owais891', '#', 3),
('To-Do List Web Application',
 'A simple task management application for creating and managing daily tasks. Tasks persist in the browser using LocalStorage, with add, complete, and delete operations and a clean, responsive interface.',
 'HTML, CSS, JavaScript, LocalStorage',
 'todo-app.svg', 'https://github.com/Owais891', '#', 4);

-- ---------------------------------------------------------------------
-- 4. skills – grouped by category
--    category: language | web | database | other
--    proficiency is optional; left NULL so the site does NOT show
--    fake percentages (per requirements). The UI groups by category.
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `skills`;
CREATE TABLE `skills` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `category`    VARCHAR(50)  NOT NULL,
  `icon`        VARCHAR(50)  DEFAULT NULL,          -- Font Awesome class
  `proficiency` INT          DEFAULT NULL,           -- optional 0-100
  `sort_order`  INT          DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `skills` (`name`,`category`,`icon`,`sort_order`) VALUES
('C',       'language', 'fab fa-cuttlefish', 1),
('C++',     'language', 'fab fa-cuttlefish', 2),
('C#',      'language', 'fab fa-cuttlefish', 3),
('JavaScript','language','fab fa-js',         4),
('PHP',     'language', 'fab fa-php',         5),
('HTML5',   'web',      'fab fa-html5',       1),
('CSS3',    'web',      'fab fa-css3-alt',    2),
('JavaScript','web',    'fab fa-js',          3),
('PHP',     'web',      'fab fa-php',         4),
('MySQL',   'database', 'fas fa-database',    1),
('Microsoft SQL Server','database','fas fa-database', 2),
('SQL',     'database', 'fas fa-database',    3),
('Flutter', 'other',    'fas fa-mobile-alt',  1),
('Dart',    'other',    'fas fa-code',        2),
('Git',     'other',    'fab fa-git-alt',     3),
('GitHub',  'other',    'fab fa-github',      4);

-- ---------------------------------------------------------------------
-- 5. education – vertical timeline
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `education`;
CREATE TABLE `education` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `degree`      VARCHAR(150) NOT NULL,
  `institution` VARCHAR(150) NOT NULL,
  `start_date`  VARCHAR(50)  DEFAULT NULL,
  `end_date`    VARCHAR(50)  DEFAULT NULL,
  `description` TEXT         DEFAULT NULL,
  `is_current`  TINYINT(1)   DEFAULT 0,
  `sort_order`  INT          DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `education` (`degree`,`institution`,`start_date`,`end_date`,`description`,`is_current`,`sort_order`) VALUES
('BS Software Engineering',
 'Riphah International University, Islamabad',
 '2023', 'Ongoing',
 'Currently studying in the 5th Semester. Coursework covers programming fundamentals, data structures, object-oriented programming, databases, software engineering principles, and web development.',
 1, 1);

-- ---------------------------------------------------------------------
-- 6. experience – internship-seeking entry
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `experience`;
CREATE TABLE `experience` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role`        VARCHAR(150) NOT NULL,
  `organization`VARCHAR(150) DEFAULT NULL,
  `start_date`  VARCHAR(50)  DEFAULT NULL,
  `end_date`    VARCHAR(50)  DEFAULT NULL,
  `description` TEXT         DEFAULT NULL,
  `is_current`  TINYINT(1)   DEFAULT 0,
  `sort_order`  INT          DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `experience` (`role`,`organization`,`start_date`,`end_date`,`description`,`is_current`,`sort_order`) VALUES
('Internship Opportunity (Seeking)',
 NULL, NULL, NULL,
 'Currently seeking an internship opportunity to gain professional experience, improve development skills, and contribute to real-world software development projects. Open to roles in full-stack web development, PHP development, and mobile application development.',
 0, 1);

-- ---------------------------------------------------------------------
-- 7. contact_messages – submitted from the contact form
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL,
  `subject`    VARCHAR(200) NOT NULL,
  `message`    TEXT         NOT NULL,
  `is_read`    TINYINT(1)   DEFAULT 0,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. social_links
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `social_links`;
CREATE TABLE `social_links` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `platform`   VARCHAR(50)  NOT NULL,
  `url`        VARCHAR(255) NOT NULL,
  `icon`       VARCHAR(50)  DEFAULT NULL,
  `sort_order` INT          DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `social_links` (`platform`,`url`,`icon`,`sort_order`) VALUES
('GitHub',   'https://github.com/Owais891','fab fa-github',     1);

SET FOREIGN_KEY_CHECKS = 1;
