<?php
/**
 * PHP 5.6 -> 8.4 compatibility layer.
 *
 * Lets the same code run unchanged on PHP 5.6 and PHP 8.x:
 *  - provides the removed mysql_* functions on top of mysqli;
 *  - gw_*() helpers keep the PHP 5.6 result where PHP 8 would throw an error
 *    or silently compare/convert differently (e.g. "" == 0, "" + 1, count(null)).
 * On PHP 5.6 the helpers simply call the native function.
 * Must stay valid PHP 5.6 syntax.
 */
if (!defined('GW_PHP_COMPAT')) {
    define('GW_PHP_COMPAT', 1);
    define('GW_PHP8', PHP_VERSION_ID >= 80000);

    if (GW_PHP8) {
        // PHP 5.6 json_encode() printed floats with 14 digits.
        ini_set('serialize_precision', '14');

        // These were silent notices on 5.6 but are visible warnings on PHP 8.
        set_error_handler(function ($no, $msg) {
            return $no === E_DEPRECATED || (bool) preg_match(
                '/^(Constant \w+ already defined|Undefined (variable|array key|property|global variable|offset|index)|Trying to access array offset|Attempt to read property|Array to string conversion|A non-numeric value|Uninitialized string offset|Only variables should be)/',
                $msg
            );
        }, E_WARNING | E_NOTICE | E_DEPRECATED);
    }

    /** Text used as a number: same value PHP 5.6 gave it. Anything else is returned unchanged. */
    function gw_num($v)
    {
        if (!GW_PHP8 || !is_string($v)) {
            return $v;
        }
        if (is_numeric($v)) {
            return $v + 0;
        }
        if (preg_match('/^[ \t\n\r\v\f]*[+-]?(\d+(\.\d*)?|\.\d+)([eE][+-]?\d+)?/', $v, $m)) {
            return trim($m[0]) + 0;
        }
        return 0;
    }

    /** a / b: PHP 5.6 returned false (with a warning) on division by zero. */
    function gw_div($a, $b)
    {
        $a = gw_num($a);
        $b = gw_num($b);
        if (GW_PHP8 && $b == 0) {
            return false;
        }
        return $a / $b;
    }

    function gw_mod($a, $b)
    {
        $a = gw_num($a);
        $b = gw_num($b);
        if (GW_PHP8 && (int) $b === 0) {
            return false;
        }
        return $a % $b;
    }

    /** PHP 5.6 loose equality. */
    function gw_eq($a, $b)
    {
        if (GW_PHP8) {
            if (is_string($a) && (is_int($b) || is_float($b))) {
                $a = gw_num($a);
            } elseif (is_string($b) && (is_int($a) || is_float($a))) {
                $b = gw_num($b);
            }
        }
        return $a == $b;
    }

    /** PHP 5.6 ordering: is $a less than $b? */
    function gw_lt($a, $b)
    {
        if (GW_PHP8) {
            if (is_string($a) && (is_int($b) || is_float($b))) {
                $a = gw_num($a);
            } elseif (is_string($b) && (is_int($a) || is_float($a))) {
                $b = gw_num($b);
            }
        }
        return $a < $b;
    }

    /** PHP 5.6 result of $a <, <=, >, >= $b. */
    function gw_rel($a, $op, $b)
    {
        if (GW_PHP8) {
            if (is_string($a) && (is_int($b) || is_float($b))) {
                $a = gw_num($a);
            } elseif (is_string($b) && (is_int($a) || is_float($a))) {
                $b = gw_num($b);
            }
        }
        switch ($op) {
            case '<': return $a < $b;
            case '<=': return $a <= $b;
            case '>': return $a > $b;
            default: return $a >= $b;
        }
    }

    /** Call a native function; a wrong argument gives $bad (as in 5.6) instead of a fatal error. */
    function gw_call($fn, $args, $bad = null)
    {
        if (!GW_PHP8) {
            return call_user_func_array($fn, $args);
        }
        try {
            return call_user_func_array($fn, $args);
        } catch (TypeError $e) {
            return $bad;
        } catch (ValueError $e) {
            return $bad;
        }
    }

    function gw_count($v)
    {
        if (is_array($v) || $v instanceof Countable) {
            return count($v);
        }
        return $v === null ? 0 : 1;
    }

    /**
     * round() exactly as PHP 5.6 did it (with "pre-rounding").
     * PHP 8.4 dropped that step, so e.g. 1148.255 became 1148.25 instead of 1148.26.
     */
    function gw_round($v, $p = 0)
    {
        if (is_array($v)) {
            return false;
        }
        $v = gw_num($v);
        $p = (int) gw_num($p);
        if (!GW_PHP8) {
            return round($v, $p);
        }
        if (is_int($v) && $p >= 0) {
            return (float) $v;
        }
        $v = (float) $v;
        if ($v == 0 || !is_finite($v)) {
            return $v;
        }
        $f = pow(10.0, abs($p));
        $digits = 14 - (int) floor(log10(abs($v)));
        if ($digits > $p && $digits - $p < 15) {
            $use = max(-60, min(60, $digits));
            $t = $use >= 0 ? $v * pow(10.0, $use) : $v / pow(10.0, -$use);
            $t = $t >= 0 ? floor($t + 0.5) : ceil($t - 0.5);
            $t = $t / pow(10.0, abs($p - $use));
        } else {
            $t = $p >= 0 ? $v * $f : $v / $f;
            if (abs($t) >= 1e15) {
                return $v;
            }
        }
        $t = $t >= 0 ? floor($t + 0.5) : ceil($t - 0.5);
        return $p > 0 ? $t / $f : $t * $f;
    }
    function gw_floor($v) { return is_array($v) ? false : floor(gw_num($v)); }
    function gw_ceil($v) { return is_array($v) ? false : ceil(gw_num($v)); }
    function gw_abs($v) { return is_array($v) ? false : abs(gw_num($v)); }
    function gw_number_format($v, $dec = 0)
    {
        $a = func_get_args();
        if (GW_PHP8) {
            // 5.6 returned null for text that is not a number (prints nothing).
            if (is_array($v) || (is_string($v) && !preg_match('/^\s*[+-]?\.?\d/', $v))) {
                return null;
            }
            $a[0] = gw_round($v, max(0, (int) gw_num($dec)));
            if (isset($a[1])) {
                $a[1] = (int) gw_num($a[1]);
            }
        }
        $out = gw_call('number_format', $a);
        // 5.6 kept the minus sign on negative amounts that round to zero.
        return GW_PHP8 && $a[0] == 0 && gw_num($v) < 0 ? '-' . $out : $out;
    }
    /**
     * strtotime(): PHP 5.6 on Windows returned false for "0000-00-00" (32-bit range);
     * PHP 8 returns a date in the year -1, which made empty dates look valid.
     */
    function gw_strtotime()
    {
        $t = gw_call('strtotime', func_get_args(), false);
        return GW_PHP8 && DIRECTORY_SEPARATOR === '\\' && $t !== false && $t < -2147483648 ? false : $t;
    }

    /** substr(): 5.6 returned false (not "") when there was nothing to return. */
    function gw_substr($s, $f, $l = null)
    {
        if (!GW_PHP8) {
            return func_num_args() > 2 ? substr($s, $f, $l) : substr($s, $f);
        }
        if (is_array($s) || is_object($s) && !method_exists($s, '__toString')) {
            return null;
        }
        $s = (string) $s;
        $n = strlen($s);
        $f = (int) gw_num($f);
        $l = func_num_args() > 2 ? (int) gw_num($l) : $n;
        if ($n === 0 || $f >= $n || $l < -$n || ($l < 0 && $l + $n - $f < 0)) {
            return false;
        }
        return substr($s, $f, $l);
    }

    /** PHP 8 accepts trailing spaces ("5 "); 5.6 did not. */
    function gw_is_numeric($v)
    {
        return is_numeric($v) && !(GW_PHP8 && is_string($v) && rtrim($v) !== $v);
    }

    /** PHP 8 finds an empty search text at position 0; 5.6 returned false. */
    function gw_strpos($h, $n, $o = 0)
    {
        return GW_PHP8 && (string) $n === '' ? false : gw_call('strpos', array($h, $n, $o), false);
    }
    function gw_stripos($h, $n, $o = 0)
    {
        return GW_PHP8 && (string) $n === '' ? false : gw_call('stripos', array($h, $n, $o), false);
    }

    /** A constant that may not be defined yet: 5.6 used its name as text. */
    function gw_const($name)
    {
        return defined($name) ? constant($name) : $name;
    }

    /** An empty timestamp means 1970 as in 5.6; PHP 8 would print today's date for null. */
    function gw_date($format, $ts = 0)
    {
        if (func_num_args() < 2) {
            return date($format);
        }
        if (GW_PHP8) {
            if ($ts === null) {
                $ts = 0;
            } elseif (is_string($ts)) {
                if (!preg_match('/^\s*[+-]?\.?\d/', $ts)) {
                    return false;
                }
                $ts = (int) gw_num($ts);
            }
        }
        return gw_call('date', array($format, $ts), false);
    }
    function gw_implode() { return gw_call('implode', func_get_args()); }
    function gw_explode() { return gw_call('explode', func_get_args(), false); }
    function gw_trim() { return gw_call('trim', func_get_args()); }
    function gw_strlen() { return gw_call('strlen', func_get_args()); }
    function gw_str_repeat() { return gw_call('str_repeat', func_get_args()); }
    function gw_array_unique() { return gw_call('array_unique', func_get_args()); }
    function gw_array_filter() { return gw_call('array_filter', func_get_args()); }
    function gw_array_values() { return gw_call('array_values', func_get_args()); }
    function gw_array_map() { return gw_call('array_map', func_get_args()); }
    function gw_array_keys() { return gw_call('array_keys', func_get_args()); }
    function gw_array_merge() { return gw_call('array_merge', func_get_args()); }
    function gw_array_key_exists() { return gw_call('array_key_exists', func_get_args(), false); }
    function gw_array_intersect() { return gw_call('array_intersect', func_get_args()); }
    function gw_array_reverse() { return gw_call('array_reverse', func_get_args()); }
    function gw_array_diff() { return gw_call('array_diff', func_get_args()); }
    function gw_array_slice() { return gw_call('array_slice', func_get_args()); }
    function gw_array_sum() { return gw_call('array_sum', func_get_args()); }
    function gw_array_column() { return gw_call('array_column', func_get_args(), false); }

    /** PHP 8.1 started escaping single quotes by default; keep the 5.6 output. */
    function gw_htmlspecialchars($s, $flags = 2, $enc = 'UTF-8', $double = true)
    {
        return gw_call('htmlspecialchars', array($s, $flags, $enc, $double));
    }
    function gw_htmlentities($s, $flags = 2, $enc = 'UTF-8', $double = true)
    {
        return gw_call('htmlentities', array($s, $flags, $enc, $double));
    }
    function gw_html_entity_decode($s, $flags = 2, $enc = 'UTF-8')
    {
        return gw_call('html_entity_decode', array($s, $flags, $enc));
    }

    function gw_in_array($needle, $hay, $strict = false)
    {
        if (!GW_PHP8) {
            return in_array($needle, $hay, $strict);
        }
        if (!is_array($hay)) {
            return null;
        }
        if ($strict) {
            return in_array($needle, $hay, true);
        }
        foreach ($hay as $v) {
            if (gw_eq($needle, $v)) {
                return true;
            }
        }
        return false;
    }

    function gw_array_search($needle, $hay, $strict = false)
    {
        if (!GW_PHP8) {
            return array_search($needle, $hay, $strict);
        }
        if (!is_array($hay)) {
            return null;
        }
        foreach ($hay as $k => $v) {
            if ($strict ? $needle === $v : gw_eq($needle, $v)) {
                return $k;
            }
        }
        return false;
    }

    function gw_max()
    {
        $a = func_get_args();
        if (!GW_PHP8) {
            return call_user_func_array('max', $a);
        }
        $list = count($a) === 1 ? $a[0] : $a;
        if (!is_array($list) || !$list) {
            return is_array($list) ? false : null;
        }
        $best = array_shift($list);
        foreach ($list as $v) {
            if (gw_lt($best, $v)) {
                $best = $v;
            }
        }
        return $best;
    }

    function gw_min()
    {
        $a = func_get_args();
        if (!GW_PHP8) {
            return call_user_func_array('min', $a);
        }
        $list = count($a) === 1 ? $a[0] : $a;
        if (!is_array($list) || !$list) {
            return is_array($list) ? false : null;
        }
        $best = array_shift($list);
        foreach ($list as $v) {
            if (gw_lt($v, $best)) {
                $best = $v;
            }
        }
        return $best;
    }

    function gw_end(&$a) { return is_array($a) ? end($a) : null; }
    function gw_reset(&$a) { return is_array($a) ? reset($a) : null; }
    function gw_key(&$a) { return is_array($a) ? key($a) : null; }
    function gw_array_push(&$a, $v)
    {
        if (!is_array($a)) {
            return null;
        }
        foreach (array_slice(func_get_args(), 1) as $x) {
            $a[] = $x;
        }
        return count($a);
    }
}

if (!function_exists('mysql_connect')) {
    define('MYSQL_ASSOC', 1);
    define('MYSQL_NUM', 2);
    define('MYSQL_BOTH', 3);
    // PHP 8.1+ throws on SQL errors by default; mysql_* returned false.
    mysqli_report(MYSQLI_REPORT_OFF);
    $GLOBALS['gw_mysql_link'] = null;

    /** The link to use: the one passed in, or the last one opened. */
    function gw_mysql_link($args, $pos)
    {
        $l = array_key_exists($pos, $args) ? $args[$pos] : $GLOBALS['gw_mysql_link'];
        return $l instanceof mysqli ? $l : null;
    }

    /** Run a mysqli call; closed links and freed results give false, as before. */
    function gw_mysql_do($fn, $args)
    {
        try {
            return call_user_func_array($fn, $args);
        } catch (Error $e) {
            trigger_error($e->getMessage(), E_USER_WARNING);
            return false;
        }
    }

    function mysql_connect($host = null, $user = null, $pass = null)
    {
        $l = @mysqli_connect($host, $user, $pass);
        if (!$l) {
            return false;
        }
        return $GLOBALS['gw_mysql_link'] = $l;
    }
    function mysql_pconnect($host = null, $user = null, $pass = null) { return mysql_connect($host, $user, $pass); }
    function mysql_select_db($db, $link = null)
    {
        $l = gw_mysql_link(func_get_args(), 1);
        return $l ? gw_mysql_do('mysqli_select_db', array($l, $db)) : false;
    }
    function mysql_set_charset($cs, $link = null)
    {
        $l = gw_mysql_link(func_get_args(), 1);
        return $l ? gw_mysql_do('mysqli_set_charset', array($l, $cs)) : false;
    }
    function mysql_close($link = null)
    {
        // mysql_close() without a link only dropped the default link; the
        // variable holding the connection stayed usable.
        if (func_num_args() === 0) {
            $had = $GLOBALS['gw_mysql_link'] !== null;
            $GLOBALS['gw_mysql_link'] = null;
            return $had;
        }
        if (!$link instanceof mysqli) {
            return null;
        }
        if ($link === $GLOBALS['gw_mysql_link']) {
            $GLOBALS['gw_mysql_link'] = null;
        }
        return gw_mysql_do('mysqli_close', array($link));
    }
    function mysql_query($sql, $link = null)
    {
        $l = gw_mysql_link(func_get_args(), 1);
        if (!$l || (string) $sql === '') {
            return false;
        }
        return gw_mysql_do('mysqli_query', array($l, $sql));
    }
    function mysql_real_escape_string($s, $link = null)
    {
        $l = gw_mysql_link(func_get_args(), 1);
        if (!$l) {
            return false;
        }
        return is_array($s) ? null : gw_mysql_do('mysqli_real_escape_string', array($l, (string) $s));
    }
    function mysql_error($link = null)
    {
        $l = gw_mysql_link(func_get_args(), 0);
        return $l ? gw_mysql_do('mysqli_error', array($l)) : (string) mysqli_connect_error();
    }
    function mysql_errno($link = null)
    {
        $l = gw_mysql_link(func_get_args(), 0);
        return $l ? gw_mysql_do('mysqli_errno', array($l)) : mysqli_connect_errno();
    }
    function mysql_insert_id($link = null)
    {
        $l = gw_mysql_link(func_get_args(), 0);
        return $l ? gw_mysql_do('mysqli_insert_id', array($l)) : false;
    }
    function mysql_affected_rows($link = null)
    {
        $l = gw_mysql_link(func_get_args(), 0);
        return $l ? gw_mysql_do('mysqli_affected_rows', array($l)) : false;
    }
    function mysql_info($link = null)
    {
        $l = gw_mysql_link(func_get_args(), 0);
        $i = $l ? gw_mysql_do('mysqli_info', array($l)) : false;
        return $i === null ? false : $i;
    }
    function mysql_fetch_array($r, $type = 3)
    {
        if (!$r instanceof mysqli_result) {
            return null;
        }
        $row = gw_mysql_do('mysqli_fetch_array', array($r, $type));
        return $row === null ? false : $row;
    }
    function mysql_fetch_assoc($r) { return mysql_fetch_array($r, 1); }
    function mysql_fetch_row($r) { return mysql_fetch_array($r, 2); }
    function mysql_fetch_object($r, $class = 'stdClass')
    {
        if (!$r instanceof mysqli_result) {
            return null;
        }
        $row = gw_mysql_do('mysqli_fetch_object', array($r, $class));
        return $row === null ? false : $row;
    }
    function mysql_num_rows($r)
    {
        return $r instanceof mysqli_result ? gw_mysql_do('mysqli_num_rows', array($r)) : null;
    }
    function mysql_free_result($r)
    {
        if (!$r instanceof mysqli_result) {
            return null;
        }
        return gw_mysql_do('mysqli_free_result', array($r)) === false ? false : true;
    }
    function mysql_data_seek($r, $n)
    {
        return $r instanceof mysqli_result ? gw_mysql_do('mysqli_data_seek', array($r, (int) $n)) : null;
    }
    function mysql_result($r, $n, $field = 0)
    {
        if (!$r instanceof mysqli_result || !gw_mysql_do('mysqli_data_seek', array($r, (int) $n))) {
            return false;
        }
        $row = mysqli_fetch_array($r, MYSQLI_BOTH);
        return $row && array_key_exists($field, $row) ? $row[$field] : false;
    }
}
