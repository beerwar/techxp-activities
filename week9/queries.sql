-- WEEK 9 LESSON 2 - queries.sql
-- Database: wst_week9 (tables: students, subjects, enrollments)

DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS students;

CREATE TABLE students (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(120) NOT NULL,
  email      VARCHAR(120) NOT NULL UNIQUE,
  year_level TINYINT      NOT NULL DEFAULT 1,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE subjects (
  id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code  VARCHAR(10)  NOT NULL UNIQUE,
  title VARCHAR(150) NOT NULL,
  units TINYINT      NOT NULL DEFAULT 3
) ENGINE=InnoDB;

CREATE TABLE enrollments (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  subject_id INT UNSIGNED NOT NULL,
  grade      DECIMAL(3,2) NULL,          -- NULL = not yet graded
  UNIQUE (student_id, subject_id),
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 8 students (BenLuga and Student 8 are enrolled in nothing)
INSERT INTO students (full_name, email, year_level) VALUES
  ('Agaw',              'agaw@gmail.com',     3),
  ('Arnold',            'arnold@gmail.com',   4),
  ('Week10 ni Velarde', 'velarde@gmail.com',  3),
  ('Beerwar',           'beerwar@gmail.com',  2),
  ('BenLuga',           'benluga@gmail.com',  1),
  ('MaUlanNa',          'maulanna@gmail.com', 3),
  ('Student 7',         'student7@gmail.com', 4),
  ('Student 8',         'student8@gmail.com', 2);

-- 4 subjects
INSERT INTO subjects (code, title, units) VALUES
  ('IT311', 'Web Systems Technologies', 3),
  ('IT312', 'Information Management',   3),
  ('IT321', 'Systems Integration',      3),
  ('GE101', 'Purposive Communication',  2);

-- 15 enrolments (4 ungraded: grade is NULL)
INSERT INTO enrollments (student_id, subject_id, grade) VALUES
  (1, 1, 1.75), (1, 2, 2.00), (1, 3, NULL),
  (2, 1, 2.25), (2, 2, NULL), (2, 3, 1.75),
  (3, 1, NULL), (3, 2, 1.50), (3, 4, 2.00),
  (4, 1, 3.00), (4, 3, 2.50),
  (6, 1, 1.25), (6, 2, 1.75), (6, 4, NULL),
  (7, 3, 2.00);

-- Check: expect 8, 4, 15
SELECT (SELECT COUNT(*) FROM students)    AS students,
       (SELECT COUNT(*) FROM subjects)    AS subjects,
       (SELECT COUNT(*) FROM enrollments) AS enrollments;


-- Agaw, Arnold, Beerwar, BenLuga, MaUlanNa, Student 7, Student 8, Week10 ni Velarde
SELECT id, full_name, year_level
FROM   students
ORDER BY full_name;

-- Arnold, Student 7, Agaw, MaUlanNa, Week10 ni Velarde
SELECT full_name, year_level
FROM   students
WHERE  year_level IN (3, 4)
ORDER BY year_level DESC, full_name ASC;

-- Web Systems Technologies, Information Management, Systems Integration
SELECT code, title, units
FROM   subjects
WHERE  code LIKE 'IT3%';

-- id, student_id, subject_id (3, 1, 3) (5, 2, 2) (7, 3, 1) (14, 6, 4)
SELECT id, student_id, subject_id
FROM   enrollments
WHERE  grade IS NULL;

-- BenLuga, MaUlanNa, Student 7, Student 8, Week10 ni Velarde
SELECT full_name
FROM   students
ORDER BY full_name
LIMIT  5 OFFSET 3;


-- full_name, code, grade (Agaw, IT311, 1.75) (Agaw, IT312, 2.00) (Agaw, IT321, NULL) (Arnold, IT311, 2.25) (Arnold, IT312, NULL) (Arnold, IT321, 1.75) (Beerwar, IT311, 3.00) (Beerwar, IT321, 2.50) (MaUlanNa, GE101, NULL) (MaUlanNa, IT311, 1.25) (MaUlanNa, IT312, 1.75) (Student 7, IT321, 2.00) (Week10 ni Velarde, GE101, 2.00) (Week10 ni Velarde, IT311, NULL) (Week10 ni Velarde, IT312, 1.50) 
SELECT s.full_name, sub.code, e.grade
FROM   enrollments e
JOIN   students s   ON s.id   = e.student_id
JOIN   subjects sub ON sub.id = e.subject_id
ORDER BY s.full_name, sub.code;

-- full_name (BenLuga, Student 8)
SELECT s.full_name
FROM   students s
LEFT JOIN enrollments e ON e.student_id = s.id
WHERE  e.id IS NULL
ORDER BY s.full_name;

-- code, enrolled, graded, avg_grade (GE101 2/1/2.00, IT311 5/4/2.06, IT312 4/3/1.75, IT321 4/3/2.08)
SELECT sub.code,
       COUNT(*)                 AS enrolled,
       COUNT(e.grade)           AS graded,
       ROUND(AVG(e.grade), 2)   AS avg_grade
FROM   enrollments e
JOIN   subjects sub ON sub.id = e.subject_id
GROUP BY sub.code
ORDER BY sub.code;

-- code, enrolled (IT311 5, IT312 4, IT321 4)
SELECT sub.code,
       COUNT(*) AS enrolled
FROM   enrollments e
JOIN   subjects sub ON sub.id = e.subject_id
GROUP BY sub.code
HAVING COUNT(*) > 3
ORDER BY enrolled DESC, sub.code;


-- Output: 120 rows. 8 x 15 = 120, so yes, it is exactly the product of the two tables. No error.
-- Diagnosis: with no ON clause every student is paired with every enrolment (a cartesian product).
SELECT COUNT(*) AS students    FROM students;      -- 8
SELECT COUNT(*) AS enrollments FROM enrollments;   -- 15
SELECT COUNT(*) AS joined_rows FROM students JOIN enrollments;

-- Output: 0 rows, no error.
SELECT * FROM enrollments WHERE grade = NULL;
-- Output: 4 rows (ids 3, 5, 7, 14).
-- Diagnosis: any comparison with NULL is "unknown", and WHERE discards unknown rows, so = NULL
--            silently finds nothing.
SELECT * FROM enrollments WHERE grade IS NULL;

-- Output: #1054 - Unknown column 'hours' in 'where clause'
-- Diagnosis: WHERE runs before SELECT, so the alias does not exist yet.
SELECT code, units * 3 AS hours FROM subjects WHERE hours > 6;


-- Fix A: repeat the expression in WHERE
-- Output: IT311 9, IT312 9, IT321 9 (GE101 has 6 hours, so it is excluded)
SELECT code, units * 3 AS hours FROM subjects WHERE units * 3 > 6;


-- Fix B: HAVING runs after SELECT, so the alias exists
-- Output: IT311 9, IT312 9, IT321 9
SELECT code, units * 3 AS hours FROM subjects HAVING hours > 6;


-- Output: no error, 4 rows (GE101 2.00 2) (IT311 1.75 5) (IT312 2.00 4) (IT321 NULL 4)
-- Diagnosis: each subject's group holds many grades, so the database cannot know which one to show.
--            This server does not enforce ONLY_FULL_GROUP_BY, so it silently picked one grade per group
--            (IT321 got a NULL one). Wrong but silent; with ONLY_FULL_GROUP_BY on it would be error #1055.
SELECT sub.code, e.grade, COUNT(*) AS enrolled
FROM   enrollments e
JOIN   subjects sub ON sub.id = e.subject_id
GROUP BY sub.code;


-- Output (before the index): type = ALL, possible_keys = NULL, key = NULL, rows = 8, Extra = Using where
EXPLAIN SELECT * FROM students WHERE year_level = 3;

CREATE INDEX idx_students_year ON students(year_level);

-- Output (after the index): type = ALL (did not change), possible_keys = idx_students_year, key = NULL, rows = 8
-- Diagnosis: MySQL saw the index but chose a full scan, because with only 8 rows (3 in year 3)
--            reading the whole table is cheaper than using the index. Indexes pay off on large tables.
EXPLAIN SELECT * FROM students WHERE year_level = 3;