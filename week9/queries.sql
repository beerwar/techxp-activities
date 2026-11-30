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

-- Arnold, Student 7, Week10 ni Velarde, Agaw, MaUlanNa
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


-- full_name, code, grade (Agaw, IT311, 1.75) (Agaw, IT312, 2.00) (Agaw, IT321, NULL) (Arnold, IT311, 2.25) (Arnold, IT312, NULL) (Arnold, IT321, 1.75) (Beerwar, IT311, NULL) (Beerwar, IT312, 1.50) (Beerwar, GE101, 2.00) (BenLuga, IT311, 3.00) (BenLuga, IT321, 2.50) (MaUlanNa, IT311, 1.25) (MaUlanNa, IT312, 1.75) (MaUlanNa, GE101, NULL) (Student 7, IT321, 2.00) (Week10 ni Velarde, IT311, NULL) (Week10 ni Velarde, IT312, 1.50) (Week10 ni Velarde, GE101, 2.00))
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

-- code, enrolled, graded, avg_grade (GE101, 4, 3, 1.83) (IT311, 6, 5, 2.08) (IT312, 5, 4, 1.88) (IT321, 5, 5, 2.00)
SELECT sub.code,
       COUNT(*)                 AS enrolled,
       COUNT(e.grade)           AS graded,
       ROUND(AVG(e.grade), 2)   AS avg_grade
FROM   enrollments e
JOIN   subjects sub ON sub.id = e.subject_id
GROUP BY sub.code
ORDER BY sub.code;

-- code, enrolled (IT311, 6) (IT312, 5) (IT321, 5)
SELECT sub.code,
       COUNT(*) AS enrolled
FROM   enrollments e
JOIN   subjects sub ON sub.id = e.subject_id
GROUP BY sub.code
HAVING COUNT(*) > 3
ORDER BY enrolled DESC, sub.code;