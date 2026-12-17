<?php
/*
 * Return-to-previous-page after Edit/Update (2026-12-16).
 *
 * When an edit page is opened (GET) from another page of this site, that page's URL is remembered
 * in the session. When the edit page is then saved (POST) and the code redirects somewhere else,
 * the redirect is sent back to the remembered page instead - e.g. Contract List (?type=deal&lead_id=929)
 * -> Edit Contract -> Update -> back to that same Contract List URL.
 *
 * Only applies when:
 *  - the request is a normal (non-AJAX) POST,
 *  - the page is an edit page (file name contains "edit"/"update", or it was opened with a record id),
 *  - the original redirect goes to a different page (redirects back to the same page, e.g. for
 *    validation errors or multi-step forms, are left alone).
 */
if (!function_exists('gw_return_script')) {

function gw_return_script() {
    return strtolower((string)parse_url(isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '', PHP_URL_PATH));
}

function gw_return_same_host($url) {
    $host = parse_url($url, PHP_URL_HOST);
    if ($host === null || $host === false || $host === '') return true; // relative URL
    $current = isset($_SERVER['HTTP_HOST']) ? strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'])) : '';
    return strtolower($host) === $current;
}

function gw_return_is_edit_page() {
    $base = strtolower(basename(gw_return_script()));
    if (strpos($base, 'edit') !== false || strpos($base, 'update') !== false) return true;
    foreach ($_GET as $key => $value) {
        $key = strtolower((string)$key);
        if (in_array($key, array('lead_id', 'type', 'status', 'm', 'msg', 'tab', 'page'), true)) continue;
        if ($key === 'edit' || $key === 'reserve_no') return true;
        if ($key === 'id' || substr($key, -3) === '_id' || (strlen($key) > 2 && substr($key, -2) === 'id')) {
            if (is_scalar($value) && ctype_digit((string)$value) && (int)$value > 0) return true;
        }
    }
    return false;
}

function gw_return_remember() {
    if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'GET') return;
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) return;
    if (session_id() === '' || !gw_return_is_edit_page()) return;
    $ref = isset($_SERVER['HTTP_REFERER']) ? (string)$_SERVER['HTTP_REFERER'] : '';
    if ($ref === '' || !gw_return_same_host($ref)) return;
    $refPath = strtolower((string)parse_url($ref, PHP_URL_PATH));
    if ($refPath === '' || $refPath === gw_return_script()) return; // reload of the same page: keep what we have
    if (preg_match('#/(login|logout|index)\.php$#', $refPath)) return;
    if (!isset($_SESSION['gw_return']) || !is_array($_SESSION['gw_return'])) $_SESSION['gw_return'] = array();
    unset($_SESSION['gw_return'][gw_return_script()]);
    $_SESSION['gw_return'][gw_return_script()] = $ref;
    if (count($_SESSION['gw_return']) > 40) $_SESSION['gw_return'] = array_slice($_SESSION['gw_return'], -40, 40, true);
}

/* The page to go back to after saving this edit page, or '' if there is none. */
function gw_return_url() {
    $key = gw_return_script();
    return isset($_SESSION['gw_return'][$key]) ? (string)$_SESSION['gw_return'][$key] : '';
}

/* Decide where a redirect issued by this request should go. */
function gw_return_resolve($target) {
    $target = (string)$target;
    if (!isset($_SERVER['REQUEST_METHOD']) || strtoupper($_SERVER['REQUEST_METHOD']) !== 'POST') return $target;
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) return $target;
    if (!gw_return_is_edit_page()) return $target;
    $back = gw_return_url();
    if ($back === '') return $target;
    $targetPath = strtolower((string)parse_url($target, PHP_URL_PATH));
    if ($targetPath !== '' && substr($targetPath, 0, 1) !== '/') {
        $targetPath = strtolower(dirname(gw_return_script()) . '/' . $targetPath);
    }
    if ($targetPath === gw_return_script()) return $target; // same page (errors / next step)
    if (preg_match('#/(login|logout)\.php$#', $targetPath)) return $target;
    if (!gw_return_same_host($target)) return $target;
    return $back;
}

function gw_return_header_hook() {
    foreach (headers_list() as $h) {
        if (stripos($h, 'Location:') === 0) {
            $target = trim(substr($h, 9));
            $new = gw_return_resolve($target);
            if ($new !== $target) header('Location: ' . $new);
            break;
        }
    }
}

gw_return_remember();
if (function_exists('header_register_callback')) header_register_callback('gw_return_header_hook');
}
