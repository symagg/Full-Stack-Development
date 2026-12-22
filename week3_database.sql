-- Week 3 database export: Student Learning Resource Platform
-- Database: np03cs4s260006
-- Tables: courses, resources | View: course_resources

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `level` varchar(30) NOT NULL,
  `duration_weeks` int(11) NOT NULL,
  PRIMARY KEY (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL AUTO_INCREMENT,
  `course_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `resource_type` varchar(30) NOT NULL,
  PRIMARY KEY (`resource_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `courses` (`course_id`, `title`, `description`, `level`, `duration_weeks`) VALUES
(1, 'Web Development Basics', 'HTML and CSS from the start.', 'Beginner', 6),
(2, 'PHP Fundamentals', 'Server-side programming with PHP.', 'Intermediate', 8),
(3, 'Advanced JavaScript', 'Closures, async and modules.', 'Advanced', 7);

INSERT INTO `resources` (`resource_id`, `course_id`, `title`, `resource_type`) VALUES
(1, 1, 'HTML Reference', 'Documentation'),
(2, 1, 'CSS Layout Guide', 'Guide'),
(3, 2, 'PHP Manual', 'Documentation'),
(4, 2, 'Array Exercises', 'Practice');

CREATE VIEW `course_resources` AS
SELECT `c`.`title` AS `course`, `c`.`level` AS `level`, `r`.`title` AS `resource`, `r`.`resource_type` AS `resource_type`
FROM `courses` `c` JOIN `resources` `r` ON `c`.`course_id` = `r`.`course_id`;
