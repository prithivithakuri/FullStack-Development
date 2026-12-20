SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `body` text NOT NULL,
  `published_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `announcements` (`announcement_id`, `course_id`, `title`, `body`, `published_at`) VALUES
(1, 1, 'Week 3 SQL Workshop', 'Submit your tested CREATE, INSERT, and SELECT scripts.', '2026-12-20 03:37:44'),
(2, NULL, 'Portal Maintenance', 'Scheduled downtime Sunday 02:00-03:00.', '2026-12-20 03:37:44');

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(150) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `credits` int(11) NOT NULL DEFAULT 15
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `courses` (`course_id`, `course_code`, `course_name`, `instructor_id`, `credits`) VALUES
(1, '5CS045', 'Full Stack Web Development', 1, 20),
(2, '5CS021', 'Numerical Methods and Concurrency', 2, 20),
(3, '5CS099', 'Capstone Research Seminar', 1, 10);

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `department` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `instructors` (`instructor_id`, `full_name`, `department`, `email`) VALUES
(1, 'Dr. Aarav Sharma', 'Computing', 'aarav.sharma@example.edu'),
(2, 'Prof. Maya Gurung', 'Software Engineering', 'maya.gurung@example.edu');

CREATE TABLE `modules` (
  `module_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `week_number` int(11) NOT NULL,
  `title` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `modules` (`module_id`, `course_id`, `week_number`, `title`) VALUES
(1, 1, 1, 'HTTP and Semantic HTML'),
(2, 1, 2, 'CSS Layouts and Forms'),
(3, 1, 3, 'Relational Modeling and SQL'),
(4, 2, 1, 'Threads and Synchronization');

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(16, 'image', 10.00, '2858bfb0d3deb2c3.jpg');

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `resource_type` enum('slides','tutorial','video','reading','code') NOT NULL,
  `url` varchar(255) NOT NULL,
  `duration_mins` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `resources` (`resource_id`, `module_id`, `title`, `resource_type`, `url`, `duration_mins`) VALUES
(1, 1, 'Week 1 Lecture Slides', 'slides', 'https://example.edu/w1-slides', 45),
(2, 2, 'Flexbox and Grid Lab', 'tutorial', 'https://example.edu/w2-lab', 60),
(3, 3, 'Normalization Worksheet', 'reading', 'https://example.edu/w3-norm', 30),
(4, 4, 'Mutex Lab Starter', 'code', 'https://example.edu/w4-mutex', 50);

CREATE TABLE `v_course_resources` (
`course_id` int(11)
,`course_code` varchar(20)
,`course_name` varchar(150)
,`instructor_name` varchar(120)
,`week_number` int(11)
,`resource_id` int(11)
,`resource_title` varchar(180)
,`resource_type` enum('slides','tutorial','video','reading','code')
,`duration_mins` int(11)
);

ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`),
  ADD KEY `fk_announcements_course` (`course_id`);

ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `fk_courses_instructor` (`instructor_id`);

ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `modules`
  ADD PRIMARY KEY (`module_id`),
  ADD KEY `fk_modules_course` (`course_id`);

ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `fk_resources_module` (`module_id`);

ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `modules`
  MODIFY `module_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

DROP TABLE IF EXISTS `v_course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np02cs4a250047`@`localhost` SQL SECURITY DEFINER VIEW `v_course_resources`  AS SELECT `c`.`course_id` AS `course_id`, `c`.`course_code` AS `course_code`, `c`.`course_name` AS `course_name`, `i`.`full_name` AS `instructor_name`, `m`.`week_number` AS `week_number`, `r`.`resource_id` AS `resource_id`, `r`.`title` AS `resource_title`, `r`.`resource_type` AS `resource_type`, `r`.`duration_mins` AS `duration_mins` FROM (((`courses` `c` join `instructors` `i` on(`i`.`instructor_id` = `c`.`instructor_id`)) join `modules` `m` on(`m`.`course_id` = `c`.`course_id`)) join `resources` `r` on(`r`.`module_id` = `m`.`module_id`)) ;

ALTER TABLE `announcements`
  ADD CONSTRAINT `fk_announcements_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON UPDATE CASCADE;

ALTER TABLE `modules`
  ADD CONSTRAINT `fk_modules_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `resources`
  ADD CONSTRAINT `fk_resources_module` FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;
