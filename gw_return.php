<?php require_once __DIR__ . '/php_compat.php';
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
    if (gw_strpos($base, 'edit') !== false || gw_strpos($base, 'update') !== false) return true;
    foreach ($_GET as $key => $value) {
        $key = strtolower((string)$key);
        if (gw_in_array($key, array('lead_id', 'type', 'status', 'm', 'msg', 'tab', 'page'), true)) continue;
        if ($key === 'edit' || $key === 'reserve_no') return true;
        if ($key === 'id' || gw_substr($key, -3) === '_id' || (gw_strlen($key) > 2 && gw_substr($key, -2) === 'id')) {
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
    if (gw_count($_SESSION['gw_return']) > 40) $_SESSION['gw_return'] = gw_array_slice($_SESSION['gw_return'], -40, 40, true);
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
    if ($targetPath !== '' && gw_substr($targetPath, 0, 1) !== '/') {
        $targetPath = strtolower(dirname(gw_return_script()) . '/' . $targetPath);
    }
    if ($targetPath === gw_return_script()) return $target; // same page (errors / next step)
    if (preg_match('#/(login|logout)\.php$#', $targetPath)) return $target;
    if (!gw_return_same_host($target)) return $target;
    return $back;
}

function gw_return_header_hook() {
    foreach (headers_list() as $h) {
        if (gw_stripos($h, 'Location:') === 0) {
            $target = gw_trim(gw_substr($h, 9));
            $new = gw_return_resolve($target);
            if ($new !== $target) header('Location: ' . $new);
            break;
        }
    }
}

/* A save that cannot continue: show a clear message with a way back to the form (the browser keeps the
 * typed values on Back) instead of a bare line of text on a white page. Escapes $message itself. */
function gw_form_error($message, $status = 422) {
    if (!headers_sent()) http_response_code((int)$status);
    $msg = gw_htmlspecialchars(gw_html_entity_decode((string)$message, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
    echo '<div style="max-width:640px;margin:40px auto;padding:0 16px;font-family:inherit">'
       . '<div style="background:#fff;border:1px solid #f3c2c2;border-left:5px solid #d9363e;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,.08);padding:22px 24px">'
       . '<div style="display:flex;gap:14px;align-items:flex-start">'
       . '<span style="flex:0 0 40px;width:40px;height:40px;border-radius:50%;background:#fdecec;color:#d9363e;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700">!</span>'
       . '<div><div style="font-size:17px;font-weight:700;color:#1e2a4a;margin-bottom:6px">The changes were not saved</div>'
       . '<div style="font-size:14px;color:#374151;line-height:1.5">' . $msg . '</div>'
       . '<div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap">'
       . '<a href="javascript:history.back()" style="display:inline-block;padding:8px 18px;border-radius:8px;background:#1e2a4a;color:#fff;font-weight:600;text-decoration:none">&larr; Back to form</a>'
       . (gw_return_url() !== '' ? '<a href="' . gw_htmlspecialchars(gw_return_url(), ENT_QUOTES, 'UTF-8') . '" style="display:inline-block;padding:8px 18px;border-radius:8px;border:1px solid #d1d5db;color:#374151;font-weight:600;text-decoration:none">Cancel</a>' : '')
       . '</div></div></div></div></div>';
    exit;
}

gw_return_remember();
if (function_exists('header_register_callback')) header_register_callback('gw_return_header_hook');
}
