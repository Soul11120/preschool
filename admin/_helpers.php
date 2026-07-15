<?php
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function get_value($key, $default = '') {
    return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
}

function post_value($key, $default = '') {
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
}

function esc($conn, $value) {
    return mysqli_real_escape_string($conn, trim((string)($value ?? '')));
}

function selected($actual, $expected) {
    return ((string)$actual === (string)$expected) ? 'selected' : '';
}

function checked($actual, $expected) {
    return ((string)$actual === (string)$expected) ? 'checked' : '';
}

function format_money($amount) {
    return number_format((float)$amount, 2);
}
?>
