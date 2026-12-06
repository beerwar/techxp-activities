CREATE TABLE IF NOT EXISTS week16_login_attempts (
    scope VARCHAR(10) NOT NULL,
    attempt_key CHAR(64) NOT NULL,
    failures INT UNSIGNED NOT NULL DEFAULT 0,
    window_started DATETIME NOT NULL,
    PRIMARY KEY (scope, attempt_key)
);
