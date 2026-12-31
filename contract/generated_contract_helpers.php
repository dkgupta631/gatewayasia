<?php require_once __DIR__ . '/../php_compat.php';
/* Generated contracts (2026-12-28).
 * Every time a contract PDF is generated (contract_template_view.php or contract_document.php), the server keeps
 * a copy of the document exactly as it was at that moment. "View Generated Contract" on contract_list.php opens
 * the latest copy (generated_contract_view.php), so later edits of the contract do not change it.
 *
 * The copy is the HTML the server rendered itself: the browser sends only its hash, never the document.
 * Own table, created on first use (no migration needed). Undo: DROP TABLE tbl_contract_generated; */

function gateway_generated_contract_table_sql() {
    return "CREATE TABLE IF NOT EXISTS tbl_contract_generated (
        generated_id INT NOT NULL AUTO_INCREMENT,
        contract_id INT NOT NULL,
        doc_kind VARCHAR(20) NOT NULL,
        doc_title VARCHAR(191) NOT NULL DEFAULT '',
        file_name VARCHAR(191) NOT NULL DEFAULT '',
        doc_hash CHAR(64) NOT NULL,
        doc_css MEDIUMBLOB NOT NULL,
        doc_html LONGBLOB NOT NULL,
        generated_by INT NOT NULL DEFAULT 0,
        generated_by_type INT NOT NULL DEFAULT 0,
        generated_by_name VARCHAR(191) NOT NULL DEFAULT '',
        generated_at DATETIME NOT NULL,
        PRIMARY KEY (generated_id),
        KEY contract_id (contract_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
}

/* Same session token as the actions on contract_list.php. */
function gateway_generated_contract_token() {
    if (empty($_SESSION['gateway_contract_action_token'])) {
        $_SESSION['gateway_contract_action_token'] = bin2hex(openssl_random_pseudo_bytes(32));
    }
    return $_SESSION['gateway_contract_action_token'];
}

function gateway_generated_contract_hash($kind, $css, $html) {
    return hash('sha256', $kind . "\n" . $css . "\n" . $html);
}

function gateway_generated_contract_url($contract_id) {
    return WEB_URL . 'contract/generated_contract_view.php?contractid=' . (int)$contract_id;
}

/* Answers the page's "PDF was generated" POST with JSON and exits; does nothing for a normal page view.
 * $kind: 'template' (A4 .tf-page document) or 'standard' (contract_document.php). */
function gateway_generated_contract_handle_post($contract_id, $kind, $title, $file_name, $css, $html, $link) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['gw_generated'])) return;
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $reply = function ($code, $data) { http_response_code($code); echo json_encode($data); exit; };
    $token = isset($_POST['token']) && is_string($_POST['token']) ? $_POST['token'] : '';
    if (!hash_equals(gateway_generated_contract_token(), $token)) {
        $reply(403, array('message' => 'Your session has changed. Reload this page and generate the PDF again.'));
    }
    $contract_id = (int)$contract_id;
    $hash = gateway_generated_contract_hash($kind, $css, $html);
    // The PDF was made from the page as it was loaded: do not store a different document under its name.
    if (!isset($_POST['hash']) || !is_string($_POST['hash']) || !hash_equals($hash, $_POST['hash'])) {
        $reply(409, array('message' => 'This contract was changed after the page was opened. Reload the page and generate the PDF again.'));
    }
    $user_id = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
    $user_type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
    $name = isset($_SESSION['objLogin']['name']) ? gw_trim((string)$_SESSION['objLogin']['name']) : '';
    if ($name === '') $name = isset($_SESSION['objLogin']['email']) ? (string)$_SESSION['objLogin']['email'] : 'User #' . $user_id;
    $q = function ($value) use ($link) { return "'" . mysql_real_escape_string((string)$value, $link) . "'"; };
    $cut = function ($value) { return mb_substr((string)$value, 0, 191, 'UTF-8'); };

    $ok = mysql_query(gateway_generated_contract_table_sql(), $link);
    if ($ok) {
        $r = mysql_query("SELECT generated_id, doc_hash FROM tbl_contract_generated WHERE contract_id=$contract_id ORDER BY generated_id DESC LIMIT 1", $link);
        $last = $r ? mysql_fetch_assoc($r) : false;
        if ($last && $last['doc_hash'] === $hash) { // same document generated again: only the date and user change
            $ok = mysql_query('UPDATE tbl_contract_generated SET generated_by=' . $user_id . ', generated_by_type=' . $user_type . ', generated_by_name=' . $q($cut($name))
                . ', generated_at=NOW() WHERE generated_id=' . (int)$last['generated_id'], $link);
        } else {
            $ok = mysql_query('INSERT INTO tbl_contract_generated (contract_id, doc_kind, doc_title, file_name, doc_hash, doc_css, doc_html, generated_by, generated_by_type, generated_by_name, generated_at)
                VALUES (' . $contract_id . ', ' . $q($kind) . ', ' . $q($cut($title)) . ', ' . $q($cut($file_name)) . ', ' . $q($hash) . ', ' . $q($css) . ', ' . $q($html)
                . ', ' . $user_id . ', ' . $user_type . ', ' . $q($cut($name)) . ', NOW())', $link);
        }
    }
    if (!$ok) {
        error_log('Generated contract copy could not be saved: ' . mysql_error($link));
        $reply(503, array('message' => 'The PDF was generated, but its copy could not be saved. Please generate it again.'));
    }
    $reply(200, array('url' => gateway_generated_contract_url($contract_id)));
}

/* gwContractGenerated(): the page calls it after its PDF was made. Resolves with the copy's URL. */
function gateway_generated_contract_script($contract_id, $kind, $css, $html) {
    $flags = JSON_HEX_TAG | JSON_HEX_AMP;
    return '<script>
window.gwContractGenerated = function () {
  var body = new FormData();
  body.append("gw_generated", "1");
  body.append("token", ' . json_encode(gateway_generated_contract_token(), $flags) . ');
  body.append("hash", ' . json_encode(gateway_generated_contract_hash($kind, $css, $html), $flags) . ');
  return fetch(location.href, { method: "POST", body: body, credentials: "same-origin" }).then(function (r) {
    return r.json().catch(function () { return {}; }).then(function (data) {
      if (!r.ok || !data.url) throw new Error(data.message || "The PDF was generated, but its copy could not be saved. Reload the page and try again.");
      // an open contract list adds its "View Generated Contract" button
      try { localStorage.setItem("gwContractGenerated", JSON.stringify({ id: ' . (int)$contract_id . ', url: data.url, t: Date.now() })); } catch (e) {}
      return data.url;
    });
  });
};
</script>';
}

/* contract_id => who/when of the latest copy, for the contracts of a list. */
function gateway_generated_contract_map($contract_ids, $link) {
    $ids = gw_array_filter(gw_array_map('intval', $contract_ids));
    if (!$ids) return array();
    $r = @mysql_query('SELECT g.contract_id, g.generated_by_name, g.generated_at FROM tbl_contract_generated g
        INNER JOIN (SELECT MAX(generated_id) AS id FROM tbl_contract_generated WHERE contract_id IN (' . gw_implode(',', $ids) . ') GROUP BY contract_id) latest ON latest.id=g.generated_id', $link);
    $map = array();
    while ($r && ($row = mysql_fetch_assoc($r))) $map[(int)$row['contract_id']] = $row;
    return $map; // empty when the table does not exist yet
}
