<?php require_once __DIR__ . '/php_compat.php';
// Copy to config.php and set the deployment values before launching the app.
date_default_timezone_set(getenv('GATEWAYASIA_TIMEZONE') ?: 'Asia/Phnom_Penh');

define('CURRENCY', '$');
if (!function_exists('gatewayasia_detect_web_url')) {
    // Build the base URL from the host the visitor actually used (domain or IP).
    function gatewayasia_detect_web_url($fallback)
    {
        if (empty($_SERVER['HTTP_HOST'])) {
            return $fallback;
        }
        $https = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && gw_num($_SERVER['SERVER_PORT']) == 443)
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
        $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST']);
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
        $appRoot = realpath(__DIR__);
        $path = '';
        if ($docRoot && $appRoot) {
            $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
            $appRoot = rtrim(str_replace('\\', '/', $appRoot), '/');
            if (gw_stripos($appRoot, $docRoot) === 0) {
                $path = gw_trim(gw_substr($appRoot, gw_strlen($docRoot)), '/');
            }
        }
        return ($https ? 'https' : 'http') . '://' . $host . ($path !== '' ? '/' . $path : '');
    }
}
define('WEB_URL', rtrim(getenv('GATEWAYASIA_WEB_URL') ?: gatewayasia_detect_web_url('http://localhost/gatewayasia'), '/') . '/');
define('ROOT_PATH', __DIR__ . '/');
define('EPMS_URL', getenv('GATEWAYASIA_EPMS_URL') ?: '');
define('DB_HOSTNAME', getenv('GATEWAYASIA_DB_HOST') ?: 'localhost');
define('DB_USERNAME', (string) getenv('GATEWAYASIA_DB_USER'));
define('DB_PASSWORD', (string) getenv('GATEWAYASIA_DB_PASSWORD'));
define('DB_DATABASE', (string) getenv('GATEWAYASIA_DB_NAME'));

if (!DB_USERNAME || !DB_DATABASE) {
    http_response_code(500);
    exit('Database configuration is required.');
}
$link = mysql_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD);
if (!$link || !mysql_select_db(DB_DATABASE, $link) || !mysql_set_charset('utf8', $link)) {
    http_response_code(500);
    exit('Database connection failed.');
}
