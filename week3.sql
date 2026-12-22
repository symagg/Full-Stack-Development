-- Week 3: Student Learning Resource Platform

-- 1. CREATE TABLES
CREATE TABLE courses (
  course_id      INT AUTO_INCREMENT PRIMARY KEY,
  title          VARCHAR(100) NOT NULL,
  description    TEXT,
  level          VARCHAR(30) NOT NULL,
  duration_weeks INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE resources (
  resource_id   INT AUTO_INCREMENT PRIMARY KEY,
  course_id     INT NOT NULL,
  title         VARCHAR(100) NOT NULL,
  resource_type VARCHAR(30) NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(course_id)
) ENGINE=InnoDB;

-- 2. INSERT SAMPLE DATA (course 3 has no resources on purpose)
INSERT INTO courses (course_id, title, description, level, duration_weeks) VALUES
(1, 'Web Development Basics', 'HTML and CSS from the start.', 'Beginner', 6),
(2, 'PHP Fundamentals', 'Server-side programming with PHP.', 'Intermediate', 8),
(3, 'Advanced JavaScript', 'Closures, async and modules.', 'Advanced', 7);

INSERT INTO resources (resource_id, course_id, title, resource_type) VALUES
(1, 1, 'HTML Reference', 'Documentation'),
(2, 1, 'CSS Layout Guide', 'Guide'),
(3, 2, 'PHP Manual', 'Documentation'),
(4, 2, 'Array Exercises', 'Practice');

-- 3. INNER JOIN
SELECT c.title AS course, r.title AS resource, r.resource_type
FROM courses c
INNER JOIN resources r ON c.course_id = r.course_id;

-- 4. LEFT JOIN
SELECT c.title AS course, r.title AS resource
FROM courses c
LEFT JOIN resources r ON c.course_id = r.course_id;

-- 5. VIEW
CREATE VIEW course_resources AS
SELECT c.title AS course, c.level, r.title AS resource, r.resource_type
FROM courses c
INNER JOIN resources r ON c.course_id = r.course_id;

SELECT * FROM course_resources;

-- 6. GROUP BY
SELECT c.title AS course, COUNT(r.resource_id) AS resource_count
FROM courses c
LEFT JOIN resources r ON c.course_id = r.course_id
GROUP BY c.course_id, c.title;

-- 7. CTE
WITH resource_counts AS (
  SELECT course_id, COUNT(*) AS resource_count
  FROM resources
  GROUP BY course_id
)
SELECT c.title, rc.resource_count
FROM resource_counts rc
INNER JOIN courses c ON c.course_id = rc.course_id
WHERE rc.resource_count > 1;
