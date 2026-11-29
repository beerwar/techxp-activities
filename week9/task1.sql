-- WEEK 9 LESSON 1 - TASK 1: Student org schema (students, events, registrations)

DROP TABLE IF EXISTS org_registrations;
DROP TABLE IF EXISTS org_events;
DROP TABLE IF EXISTS org_students;

CREATE TABLE org_students (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email     VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE org_events (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_name VARCHAR(100) NOT NULL,
  event_date DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE org_registrations (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id        INT UNSIGNED NOT NULL,
  event_id          INT UNSIGNED NOT NULL,
  registration_date DATE NOT NULL,
  UNIQUE (student_id, event_id),   -- one registration per student per event
  FOREIGN KEY (student_id) REFERENCES org_students(id) ON DELETE RESTRICT,
  FOREIGN KEY (event_id)   REFERENCES org_events(id)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data
INSERT INTO org_students (full_name, email) VALUES
  ('Agaw',                'agaw@gmail.com'),
  ('Arnold',              'arnold@gmail.com'),
  ('Week10 ni Velarde',   'velarde@gmail.com'),
  ('Beerwar',             'beerwar@gmail.com'),
  ('BenLuga',             'benluga@gmail.com'),
  ('MaUlanNa',            'maulanna@gmail.com');

INSERT INTO org_events (event_name, event_date) VALUES
  ('Sports Fest', '2026-12-15'),
  ('Tech Talk',   '2026-12-18');

INSERT INTO org_registrations (student_id, event_id, registration_date) VALUES
  (1, 1, '2026-11-30'),
  (2, 1, '2026-11-30'),
  (1, 2, '2026-12-01'),
  (4, 2, '2026-12-01');

SELECT * FROM org_students;
SELECT * FROM org_events;
SELECT * FROM org_registrations;
