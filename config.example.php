<?php
// Copy to config.php and set the deployment values before launching the app.
date_default_timezone_set(getenv('GATEWAYASIA_TIMEZONE') ?: 'Asia/Phnom_Penh');

define('CURRENCY', '$');
define('WEB_URL', rtrim(getenv('GATEWAYASIA_WEB_URL') ?: 'http://localhost/gatewayasia', '/') . '/');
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
