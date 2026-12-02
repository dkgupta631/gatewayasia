<?php
function gatewayAsiaSiteKey($name)
{
    static $keys;
    if ($keys === null) {
        $file = dirname(__DIR__) . '/site_keys.local.php';
        $keys = is_file($file) ? require $file : array();
    }
    return isset($keys[$name]) ? $keys[$name] : (string) getenv('GATEWAYASIA_' . strtoupper($name) . '_KEY');
}
