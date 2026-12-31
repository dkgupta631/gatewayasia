<?php require_once __DIR__ . '/php_compat.php';
// Prints the JS helpers gwNow() / gwTodayYmd() into a page <head>.
// They return "now" in the app time zone (config.php: Asia/Phnom_Penh, UTC+7),
// synced to the server clock, so every role sees Cambodia time whatever the
// browser's own time zone or clock is. Included once by every header_*.php.
if (!defined('GW_TIME_JS_PRINTED')) {
    define('GW_TIME_JS_PRINTED', 1);
    $gwTzOffsetSec = (int) gw_date('Z');
    $gwServerMs = sprintf('%.0f', gw_num(microtime(true)) * 1000);
    ?>
<script>
(function (w) {
    var tzOffsetMs = <?php echo $gwTzOffsetSec; ?> * 1000;
    var skewMs = <?php echo $gwServerMs; ?> - Date.now();
    // Date whose local getters (getHours, getDate, ...) read app-zone time.
    w.gwNow = function () {
        var ms = Date.now() + skewMs;
        var probe = new Date(ms);
        return new Date(ms + probe.getTimezoneOffset() * 60000 + tzOffsetMs);
    };
    // Today's app-zone date as YYYY-MM-DD.
    w.gwTodayYmd = function () {
        var d = w.gwNow(), p = function (n) { return (n < 10 ? '0' : '') + n; };
        return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate());
    };
})(window);
</script>
<?php
}
