<?php

function validRegistration($name, $email, $password): bool
{
    if (!is_string($name) || !is_string($email) || !is_string($password)) {
        return false;
    }

    return $name !== "" && mb_strlen($name) <= 120
        && strlen($email) <= 120 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        && trim($password) !== ""
        && strlen($password) >= 12 && strlen($password) <= 72
        && !str_contains($password, "\0");
}
