<?php
function validateEmail($string) {
    if (filter_var($string, FILTER_VALIDATE_EMAIL)) {
        return true;
    }

    return false;
}

function validateDate($string, $format = 'Y-m-d H:i:s') {
    $dateTime = DateTime::createFromFormat($format, $string);
    return $dateTime && $dateTime->format($format) === $string;
}

function createCookie($parameter, $value, $expiration = '30', $domain = 'owli.ai') {
    $expire =  time()+60*60*24*$expiration;
    setcookie($parameter, $value, $expire, '/', $domain);
}

?>