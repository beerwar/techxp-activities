CREATE TABLE IF NOT EXISTS week16_login_attempts (
    scope VARCHAR(10) NOT NULL,
    attempt_key CHAR(64) NOT NULL,
    failures INT UNSIGNED NOT NULL DEFAULT 0,
    window_started DATETIME NOT NULL,
    PRIMARY KEY (scope, attempt_key)
);

CREATE TABLE IF NOT EXISTS week16_notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    body TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
