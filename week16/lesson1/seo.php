<?php

function publicPageUrl(string $path): string
{
    global $config, $https, $local;

    $origin = $config["site_origin"] ?? "";

    if ($origin === "") {
        $host = $_SERVER["SERVER_NAME"] ?? "";
        if (!preg_match('/^[a-zA-Z0-9.-]+$/D', $host)) {
            return "";
        }

        $origin = ($https || !$local ? "https://" : "http://") . $host;
    }

    return rtrim($origin, "/") . appUrl($path);
}
