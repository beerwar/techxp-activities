<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

require __DIR__ . "/../week16/lesson1/validation.php";

$failures = 0;

function check($label, $expected, $actual): void
{
    global $failures;

    if ($expected === $actual) {
        echo "PASS  $label\n";
    } else {
        $failures++;
        echo "FAIL  $label -- expected ", var_export($expected, true),
            ", got ", var_export($actual, true), "\n";
    }
}

$name = "Beluga";
$email = "beluga@example.test";
$password = "StudentPass123!";

check("valid registration", true, validRegistration($name, $email, $password));
check("empty name", false, validRegistration("", $email, $password));
check("zero as password", false, validRegistration($name, $email, "0"));
check("empty password", false, validRegistration($name, $email, ""));
check("numeric zero", false, validRegistration($name, $email, 0));
check("negative number", false, validRegistration($name, $email, -1));
check("enormous password", false, validRegistration($name, $email, str_repeat("a", 10000)));
check("blank password", false, validRegistration($name, $email, str_repeat(" ", 12)));
check("wrong type", false, validRegistration($name, $email, []));
check("invalid email", false, validRegistration($name, "not-an-email", $password));
check("11-byte password", false, validRegistration($name, $email, str_repeat("a", 11)));
check("12-byte password", true, validRegistration($name, $email, str_repeat("a", 12)));
check("72-byte password", true, validRegistration($name, $email, str_repeat("a", 72)));
check("73-byte password", false, validRegistration($name, $email, str_repeat("a", 73)));
check("null byte in password", false, validRegistration($name, $email, $password . "\0"));
check("password containing spaces", true, validRegistration($name, $email, "A long passphrase"));
check("121-character name", false, validRegistration(str_repeat("a", 121), $email, $password));

echo "\nFailures: $failures\n";
exit($failures === 0 ? 0 : 1);
