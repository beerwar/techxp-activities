<?php
header("Content-Security-Policy: default-src 'self'; script-src 'self'; "
    . "style-src 'self'; object-src 'none'; base-uri 'self'; "
    . "frame-ancestors 'none'; form-action 'self'");

header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

if (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") {
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
}
