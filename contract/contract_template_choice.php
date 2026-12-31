<?php require_once __DIR__ . '/../php_compat.php';
/* Contract template choice (2026-12-24), shown under Unit Details on contract/edit_contract.php.
 *
 * Lists the contract templates the contract's owner biller profile offers (Biller Profiles → Templates →
 * Contract). The user picks exactly one and saves it; saving asks for the login's email and password again.
 * When a template has been saved, every template of the biller is still listed but only the saved one can
 * be previewed.
 *
 * Stored in its own table, created on first save (no migration needed):
 *   tbl_contract_template_choice: one row per contract (contract_id is the primary key, so only one template). */

require_once __DIR__ . '/../templates/template_helpers.php';

function gateway_ct_choice_table_sql() {
    return "CREATE TABLE IF NOT EXISTS tbl_contract_template_choice (
        contract_id INT NOT NULL,
        biller_profile_id INT NOT NULL DEFAULT 0,
        template_key VARCHAR(64) NOT NULL,
        chosen_by INT NOT NULL DEFAULT 0,
        chosen_by_type INT NOT NULL DEFAULT 0,
        chosen_by_name VARCHAR(191) NOT NULL DEFAULT '',
        chosen_at DATETIME NOT NULL,
        PRIMARY KEY (contract_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
}

/* Every save is also written here, so the panel can show who changed the template and when. */
function gateway_ct_choice_log_table_sql() {
    return "CREATE TABLE IF NOT EXISTS tbl_contract_template_choice_log (
        log_id INT NOT NULL AUTO_INCREMENT,
        contract_id INT NOT NULL,
        biller_profile_id INT NOT NULL DEFAULT 0,
        old_template_key VARCHAR(64) NOT NULL DEFAULT '',
        template_key VARCHAR(64) NOT NULL,
        changed_by INT NOT NULL DEFAULT 0,
        changed_by_type INT NOT NULL DEFAULT 0,
        changed_by_name VARCHAR(191) NOT NULL DEFAULT '',
        changed_at DATETIME NOT NULL,
        PRIMARY KEY (log_id),
        KEY contract_id (contract_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
}

function gateway_ct_choice_role_label($type) {
    $labels = array(5 => 'Super Admin', 1 => 'Admin', 2 => 'Owner', 3 => 'Employee', 4 => 'Tenant');
    return isset($labels[(int)$type]) ? $labels[(int)$type] : 'Staff';
}

function gateway_ct_choice_date($datetime) {
    return $datetime ? gw_date('d M Y, h:i A', gw_strtotime($datetime)) : '';
}

/* The contract's change history, newest first (empty when the log table does not exist yet). */
function gateway_ct_choice_history($contract_id, $link, $limit = 20) {
    $docs = gateway_template_contract_documents();
    $name = function ($key) use ($docs) { return $key === '' ? '' : (isset($docs[$key]) ? $docs[$key]['name'] : $key); };
    $result = @mysql_query('SELECT l.*, b.company_name FROM tbl_contract_template_choice_log l
        LEFT JOIN biller_profiles b ON b.biller_profile_id=l.biller_profile_id
        WHERE l.contract_id=' . (int)$contract_id . ' ORDER BY l.changed_at DESC, l.log_id DESC LIMIT ' . (int)$limit, $link);
    $list = array();
    while ($result && ($row = mysql_fetch_assoc($result))) {
        $list[] = array(
            'from' => $name((string)$row['old_template_key']),
            'to' => $name((string)$row['template_key']),
            'biller' => (string)$row['company_name'],
            'by' => (string)$row['changed_by_name'],
            'role' => gateway_ct_choice_role_label($row['changed_by_type']),
            'at' => gateway_ct_choice_date($row['changed_at']),
        );
    }
    return $list;
}

/* The saved choice of a contract, or false (also when the table does not exist yet). */
function gateway_ct_choice_get($contract_id, $link) {
    $result = @mysql_query('SELECT * FROM tbl_contract_template_choice WHERE contract_id=' . (int)$contract_id . ' LIMIT 1', $link);
    return $result ? mysql_fetch_assoc($result) : false;
}

/* Contract templates a biller profile offers, in catalog order, with what the picker shows. */
function gateway_ct_choice_biller_templates($biller, $link) {
    if (!$biller) return array();
    $docs = gateway_template_contract_documents();
    $selection = gateway_biller_templates($biller, $link);
    $list = array();
    foreach (isset($selection['contract']) ? $selection['contract'] : array() as $key) {
        if (!isset($docs[$key])) continue;
        $d = $docs[$key];
        $list[] = array('key' => $key, 'name' => $d['name'], 'cn' => $d['cn'], 'pages' => (int)$d['pages'],
            'desc' => $d['desc'], 'preview' => WEB_URL . 'templates/template_preview.php?doc=' . rawurlencode($key));
    }
    return $list;
}

/* Everything the picker needs for one biller: its templates and the contract's saved choice. */
function gateway_ct_choice_state($contract_id, $biller, $link) {
    $saved = gateway_ct_choice_get($contract_id, $link);
    $docs = gateway_template_contract_documents();
    $out = array(
        'billerId' => $biller ? (int)$biller['biller_profile_id'] : 0,
        'billerName' => $biller ? (string)$biller['company_name'] : '',
        'templates' => gateway_ct_choice_biller_templates($biller, $link),
        'saved' => null,
        'history' => array(),
    );
    if ($saved) {
        $key = (string)$saved['template_key'];
        $out['saved'] = array(
            'key' => $key,
            'name' => isset($docs[$key]) ? $docs[$key]['name'] : $key,
            'billerId' => (int)$saved['biller_profile_id'],
            'by' => (string)$saved['chosen_by_name'],
            'role' => gateway_ct_choice_role_label($saved['chosen_by_type']),
            'at' => gateway_ct_choice_date($saved['chosen_at']),
        );
        $out['history'] = gateway_ct_choice_history($contract_id, $link);
        $docs_name = isset($docs[$key]) ? $docs[$key]['name'] : $key;
        if (!$out['history']) {
            // Saved before the change log existed: show the saved row as the only entry.
            $out['history'][] = array('from' => '', 'to' => $docs_name, 'biller' => '', 'by' => $out['saved']['by'],
                'role' => $out['saved']['role'], 'at' => $out['saved']['at']);
        }
        $out['saved']['from'] = $out['history'][0]['from'];
        $out['saved']['changes'] = gw_count($out['history']);
        if ((int)$saved['biller_profile_id'] !== $out['billerId']) {
            $r = mysql_query('SELECT company_name FROM biller_profiles WHERE biller_profile_id=' . (int)$saved['biller_profile_id'] . ' LIMIT 1', $link);
            $b = $r ? mysql_fetch_assoc($r) : false;
            $out['saved']['billerName'] = $b ? (string)$b['company_name'] : 'another biller';
        }
    }
    return $out;
}

/* Check the email and password of the account that is logged in now (same tables as index.php). */
function gateway_ct_choice_verify_login($email, $password, $link) {
    $type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
    $user_id = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
    $session_email = isset($_SESSION['objLogin']['email']) ? (string)$_SESSION['objLogin']['email'] : '';
    if (gw_num($user_id) <= 0 || $email === '' || $password === '') return false;
    if (strtolower(gw_trim($email)) !== strtolower(gw_trim($session_email))) return false;
    $map = array(
        5 => array('tblsuper_admin', 'user_id', 'email', 'password'),
        1 => array('tbl_add_admin', 'aid', 'email', 'password'),
        2 => array('tbl_add_owner', 'ownid', 'o_email', 'o_password'),
        3 => array('tbl_add_employee', 'eid', 'e_email', 'e_password'),
        4 => array('tbl_add_rent', 'rid', 'r_email', 'r_password'),
    );
    list($table, $id_col, $email_col, $pass_col) = isset($map[$type]) ? $map[$type] : array('staff', 'staff_id', 's_email', 's_password');
    $result = mysql_query("SELECT `$email_col` AS e, `$pass_col` AS p FROM `$table` WHERE `$id_col`=$user_id LIMIT 1", $link);
    $row = $result ? mysql_fetch_assoc($result) : false;
    if (!$row) return false;
    return strtolower(gw_trim((string)$row['e'])) === strtolower(gw_trim($email)) && hash_equals((string)$row['p'], (string)$password);
}

/* AJAX entry point: edit_contract.php?ct_choice=1&contractid=N (POST, JSON).
 *   action=list  biller=ID                                   → picker state for that biller
 *   action=save  biller=ID template=KEY email=.. password=.. → saves the choice */
function gateway_ct_choice_ajax($link, $unit_scope, $can_change_biller) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $reply = function ($code, $data) { http_response_code($code); echo json_encode($data); exit; };

    $token = isset($_POST['csrf']) ? $_POST['csrf'] : '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['auto_invoice_notes_csrf'])
        || !is_string($token) || !hash_equals($_SESSION['auto_invoice_notes_csrf'], $token)) {
        $reply(403, array('message' => 'Your session has changed. Reload this contract and try again.'));
    }
    $contract_id = isset($_GET['contractid']) ? (int)$_GET['contractid'] : 0;
    $result = mysql_query("SELECT contract_id, contract_type, contract_entity_id FROM tbl_contract WHERE contract_id=$contract_id LIMIT 1", $link);
    $contract = $result ? mysql_fetch_assoc($result) : false;
    if (!$contract) $reply(404, array('message' => 'Contract not found.'));

    require_once __DIR__ . '/../invoice/biller_template_resolver.php';
    $unit_id = gateway_contract_current_unit_id($contract_id, $contract['contract_entity_id'], $link);
    if (!$unit_id || !gateway_contract_billing_unit($unit_id, $link, $unit_scope)) {
        $reply(403, array('message' => 'This contract’s unit is outside your complex access.'));
    }
    $biller_id = isset($_POST['biller']) && is_scalar($_POST['biller']) ? (int)$_POST['biller'] : 0;
    if (gw_num($biller_id) <= 0) $reply(422, array('message' => 'Choose the biller profile first.'));
    try {
        $state = gateway_contract_unit_biller_state($unit_id, $contract['contract_type'], $link, $biller_id, false, false, $can_change_biller);
    } catch (InvalidArgumentException $e) {
        $reply(422, array('message' => $e->getMessage()));
    }
    $biller = $state['biller'];
    if (!$biller || (int)$biller['biller_profile_id'] !== $biller_id) {
        $reply(422, array('message' => 'That biller profile cannot be used for this contract’s unit.'));
    }

    $action = isset($_POST['action']) ? (string)$_POST['action'] : 'list';
    if ($action === 'list') $reply(200, gateway_ct_choice_state($contract_id, $biller, $link));
    if ($action !== 'save') $reply(400, array('message' => 'Unknown request.'));

    // Too many wrong passwords: wait a few minutes.
    $fails = isset($_SESSION['ct_choice_fails']) && is_array($_SESSION['ct_choice_fails']) ? $_SESSION['ct_choice_fails'] : array('n' => 0, 't' => 0);
    if (gw_num($fails['n']) >= 5 && time() - gw_num($fails['t']) < 300) {
        $reply(429, array('message' => 'Too many wrong attempts. Wait ' . gw_ceil((300 - (time() - gw_num($fails['t']))) / 60) . ' minute(s) and try again.', 'field' => 'password'));
    }

    $key = isset($_POST['template']) && is_string($_POST['template']) ? $_POST['template'] : '';
    $offered = array();
    foreach (gateway_ct_choice_biller_templates($biller, $link) as $t) $offered[] = $t['key'];
    if (!gw_in_array($key, $offered, true)) $reply(422, array('message' => 'Choose one of this biller’s contract templates.'));

    $email = isset($_POST['email']) && is_string($_POST['email']) ? gw_trim($_POST['email']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    if ($email === '' || $password === '') $reply(422, array('message' => 'Enter your login email and password.', 'field' => $email === '' ? 'email' : 'password'));
    if (!gateway_ct_choice_verify_login($email, $password, $link)) {
        $fails = array('n' => (gw_num(gw_num($fails['n']) >= 5 ? 0 : $fails['n'])) + 1, 't' => time());
        $_SESSION['ct_choice_fails'] = $fails;
        $reply(401, array('message' => 'The email or password is not correct for the account you are logged in with.', 'field' => 'password'));
    }
    unset($_SESSION['ct_choice_fails']);

    if (!mysql_query(gateway_ct_choice_table_sql(), $link) || !mysql_query(gateway_ct_choice_log_table_sql(), $link)) {
        error_log('Contract template choice: table could not be created: ' . mysql_error($link));
        $reply(503, array('message' => 'The selection could not be saved. Please try again.'));
    }
    $user_id = isset($_SESSION['objLogin']['user_id']) ? (int)$_SESSION['objLogin']['user_id'] : 0;
    $user_type = isset($_SESSION['login_type']) ? (int)$_SESSION['login_type'] : 0;
    $display_name = isset($_SESSION['objLogin']['name']) ? gw_trim((string)$_SESSION['objLogin']['name']) : '';
    if ($display_name === '') $display_name = isset($_SESSION['objLogin']['email']) ? (string)$_SESSION['objLogin']['email'] : 'User #' . $user_id;
    $name = mysql_real_escape_string(gw_substr($display_name, 0, 191), $link);
    $key_sql = mysql_real_escape_string($key, $link);

    // Template saved before: keep it in the log (the first save may predate the log table).
    $previous = gateway_ct_choice_get($contract_id, $link);
    $old_key_sql = $previous ? mysql_real_escape_string((string)$previous['template_key'], $link) : '';
    if ($previous) {
        $logged = mysql_query("SELECT 1 FROM tbl_contract_template_choice_log WHERE contract_id=$contract_id LIMIT 1", $link);
        if ($logged && !mysql_num_rows($logged)) {
            mysql_query("INSERT INTO tbl_contract_template_choice_log (contract_id, biller_profile_id, old_template_key, template_key, changed_by, changed_by_type, changed_by_name, changed_at)
                VALUES ($contract_id, " . (int)$previous['biller_profile_id'] . ", '', '$old_key_sql', " . (int)$previous['chosen_by'] . ", " . (int)$previous['chosen_by_type'] . ",
                '" . mysql_real_escape_string((string)$previous['chosen_by_name'], $link) . "', '" . mysql_real_escape_string((string)$previous['chosen_at'], $link) . "')", $link);
        }
    }
    $sql = "INSERT INTO tbl_contract_template_choice (contract_id, biller_profile_id, template_key, chosen_by, chosen_by_type, chosen_by_name, chosen_at)
            VALUES ($contract_id, $biller_id, '$key_sql', $user_id, $user_type, '$name', NOW())
            ON DUPLICATE KEY UPDATE biller_profile_id=VALUES(biller_profile_id), template_key=VALUES(template_key),
              chosen_by=VALUES(chosen_by), chosen_by_type=VALUES(chosen_by_type), chosen_by_name=VALUES(chosen_by_name), chosen_at=VALUES(chosen_at)";
    if (!mysql_query($sql, $link)) {
        error_log('Contract template choice save failed: ' . mysql_error($link));
        $reply(503, array('message' => 'The selection could not be saved. Please try again.'));
    }
    if (!mysql_query("INSERT INTO tbl_contract_template_choice_log (contract_id, biller_profile_id, old_template_key, template_key, changed_by, changed_by_type, changed_by_name, changed_at)
            VALUES ($contract_id, $biller_id, '$old_key_sql', '$key_sql', $user_id, $user_type, '$name', NOW())", $link)) {
        error_log('Contract template choice log failed: ' . mysql_error($link));
    }
    $out = gateway_ct_choice_state($contract_id, $biller, $link);
    $out['message'] = 'Contract template saved.';
    $reply(200, $out);
}

/* The picker panel (placed inside the Unit Details card). */
function gateway_ct_choice_render($contract_id, $biller, $link) {
    $state = gateway_ct_choice_state($contract_id, $biller, $link);
    $endpoint = WEB_URL . 'contract/edit_contract.php?ct_choice=1&contractid=' . (int)$contract_id;
    $csrf = isset($_SESSION['auto_invoice_notes_csrf']) ? $_SESSION['auto_invoice_notes_csrf'] : '';
    $email = isset($_SESSION['objLogin']['email']) ? (string)$_SESSION['objLogin']['email'] : '';
    $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    ?>
<div class="col-xs-12">
  <div class="gwct" id="gwct" data-endpoint="<?php echo gw_htmlspecialchars($endpoint, ENT_QUOTES, 'UTF-8'); ?>">
    <div class="gwct-head">
      <div class="gwct-head-icon"><i class="fa fa-file-text-o"></i></div>
      <div class="gwct-head-text">
        <div class="gwct-title">Contract Template</div>
        <div class="gwct-sub">Templates offered by <strong class="gwct-biller-name"></strong>. Choose one for this contract.</div>
      </div>
      <span class="gwct-status"></span>
    </div>
    <div class="gwct-audit" hidden></div>
    <div class="gwct-history" hidden></div>
    <div class="gwct-notice" hidden></div>
    <div class="gwct-grid" role="radiogroup" aria-label="Contract template"></div>
    <div class="gwct-foot">
      <div class="gwct-foot-info"><i class="fa fa-shield"></i> Saving asks for your login email and password.</div>
      <button type="button" class="gwct-btn gwct-btn-primary gwct-save" disabled><i class="fa fa-check"></i> Save Template</button>
    </div>
  </div>
</div>

<div class="gwct-modal" id="gwct-login" hidden role="dialog" aria-modal="true" aria-labelledby="gwct-login-title">
  <div class="gwct-modal-box gwct-modal-sm">
    <div class="gwct-modal-head">
      <div><i class="fa fa-lock"></i> <span id="gwct-login-title">Confirm with your login</span></div>
      <button type="button" class="gwct-x" data-gwct-close aria-label="Close">&times;</button>
    </div>
    <div class="gwct-modal-body">
      <p class="gwct-login-lead">Save <strong class="gwct-login-template"></strong> as this contract’s template.</p>
      <div class="gwct-field">
        <label for="gwct-email">Email</label>
        <input type="email" id="gwct-email" autocomplete="username" value="<?php echo gw_htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="gwct-field">
        <label for="gwct-password">Password</label>
        <input type="password" id="gwct-password" autocomplete="current-password">
      </div>
      <div class="gwct-login-error" role="alert" hidden></div>
    </div>
    <div class="gwct-modal-foot">
      <button type="button" class="gwct-btn gwct-btn-ghost" data-gwct-close>Cancel</button>
      <button type="button" class="gwct-btn gwct-btn-primary gwct-confirm"><i class="fa fa-check"></i> Confirm &amp; Save</button>
    </div>
  </div>
</div>

<div class="gwct-modal" id="gwct-preview" hidden role="dialog" aria-modal="true" aria-labelledby="gwct-preview-title">
  <div class="gwct-modal-box gwct-modal-lg">
    <div class="gwct-modal-head">
      <div><i class="fa fa-eye"></i> <span id="gwct-preview-title">Preview</span></div>
      <div>
        <a class="gwct-btn gwct-btn-light gwct-preview-open" href="#" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> Open in new tab</a>
        <button type="button" class="gwct-x" data-gwct-close aria-label="Close">&times;</button>
      </div>
    </div>
    <div class="gwct-preview-frame"><iframe title="Contract template preview"></iframe></div>
  </div>
</div>

<style>
.gwct{margin:6px 0 14px;border:1px solid #dfe5ef;border-radius:10px;background:#fff;overflow:hidden;box-shadow:0 1px 3px rgba(15,23,42,.05)}
.gwct-head{display:flex;align-items:center;gap:12px;padding:12px 16px;background:linear-gradient(90deg,#f5f7fc,#fff);border-bottom:1px solid #e6ebf3}
.gwct-head-icon{width:36px;height:36px;border-radius:8px;background:#364978;color:#fff;display:flex;align-items:center;justify-content:center;font-size:16px;flex:none}
.gwct-head-text{flex:1;min-width:0}
.gwct-title{font-weight:700;color:#1f2d4d;font-size:14px}
.gwct-sub{color:#64748b;font-size:12px;margin-top:2px}
.gwct-status{font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;white-space:nowrap}
.gwct-status.is-saved{background:#e7f6ee;color:#16804a;border:1px solid #bfe6cf}
.gwct-status.is-pending{background:#fff6e5;color:#a15c00;border:1px solid #f6dca8}
.gwct-notice{margin:12px 16px 0;padding:9px 12px;border-radius:6px;font-size:12px;background:#eef3fb;color:#334a74;border:1px solid #d7e1f2}
.gwct-audit{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:12px 16px 0;padding:10px 12px;border:1px solid #dbe3f0;border-left:4px solid #364978;border-radius:6px;background:#f8fafd;font-size:12px;color:#475569}
.gwct-audit-avatar{width:30px;height:30px;border-radius:50%;background:#364978;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;flex:none}
.gwct-audit-main{flex:1;min-width:220px;line-height:1.5}
.gwct-audit-main strong{color:#1f2d4d}
.gwct-audit-role{display:inline-block;font-size:10px;font-weight:600;padding:1px 6px;border-radius:8px;background:#e7ecf6;color:#364978;margin-left:4px;vertical-align:1px}
.gwct-audit-when{color:#64748b;white-space:nowrap}
.gwct-audit-change{color:#334155}
.gwct-audit-change .gwct-old{color:#94a3b8;text-decoration:line-through}
.gwct-link{background:none!important;border:0!important;padding:0;color:#364978!important;font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap}
button.gwct-link:hover,button.gwct-link:focus{background:none!important;border:0!important;color:#2a3a61!important;text-decoration:underline;outline:none}
.gwct-history{margin:8px 16px 0;border:1px solid #e3e8f0;border-radius:6px;overflow:hidden}
.gwct-history table{width:100%;border-collapse:collapse;font-size:12px}
.gwct-history th{background:#364978;color:#fff;font-weight:600;text-align:left;padding:7px 10px}
.gwct-history td{padding:7px 10px;border-top:1px solid #eef1f6;color:#334155;vertical-align:top}
.gwct-history tr:nth-child(even) td{background:#fafbfd}
.gwct-history .gwct-old{color:#94a3b8;text-decoration:line-through}
#gwct-review .gwct-rv-name{color:#16804a;font-weight:700}
#gwct-review .gwct-rv-none{color:#a15c00;font-weight:600}
#gwct-review .gwct-rv-note{font-size:11.5px;color:#64748b;margin-top:2px}
#gwct-review .gwct-rv-warn{margin:0 0 10px;padding:7px 10px;border-radius:6px;background:#fff8eb;border:1px solid #f3dcae;color:#8a5300;font-size:12px}
#gwct-review .gwct-audit-role{display:inline-block;font-size:10px;font-weight:600;padding:1px 6px;border-radius:8px;background:#e7ecf6;color:#364978;margin-left:4px;text-transform:none;letter-spacing:0}
.gwct-notice.is-warn{background:#fff8eb;color:#8a5300;border-color:#f3dcae}
.gwct-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px;padding:14px 16px}
.gwct-card{position:relative;border:1.5px solid #e1e7f0;border-radius:9px;padding:12px 12px 10px;background:#fff;cursor:pointer;transition:border-color .15s,box-shadow .15s,transform .15s;display:flex;flex-direction:column;min-height:150px}
.gwct-card:hover{border-color:#9fb1d6;box-shadow:0 4px 12px rgba(54,73,120,.10)}
.gwct-card:focus-within{outline:2px solid #9fb1d6;outline-offset:1px}
.gwct-card.is-picked{border-color:#364978;box-shadow:0 0 0 3px rgba(54,73,120,.12)}
.gwct-card.is-saved{border-color:#1f9d5c;box-shadow:0 0 0 3px rgba(31,157,92,.12)}
.gwct-card input[type=radio]{position:absolute;opacity:0;pointer-events:none}
.gwct-card-top{display:flex;align-items:flex-start;gap:10px}
.gwct-doc{width:34px;height:42px;border-radius:4px;background:#f1f4fa;border:1px solid #d9e0ec;color:#364978;display:flex;align-items:center;justify-content:center;flex:none;font-size:16px}
.gwct-card.is-saved .gwct-doc{background:#e9f7ef;border-color:#bfe6cf;color:#1f9d5c}
.gwct-name{font-weight:700;color:#1f2d4d;font-size:13px;line-height:1.3}
.gwct-cn{color:#7a879c;font-size:11px;margin-top:2px}
.gwct-radio{margin-left:auto;width:18px;height:18px;border-radius:50%;border:2px solid #c3cddd;flex:none;position:relative}
.gwct-card.is-picked .gwct-radio{border-color:#364978}
.gwct-card.is-picked .gwct-radio:after{content:"";position:absolute;inset:3px;border-radius:50%;background:#364978}
.gwct-desc{color:#5b6678;font-size:11.5px;line-height:1.45;margin:8px 0 10px;flex:1}
.gwct-meta{display:flex;align-items:center;justify-content:space-between;gap:8px}
.gwct-pages{font-size:11px;color:#7a879c}
.gwct-badge{position:absolute;top:-9px;right:10px;font-size:10px;font-weight:700;letter-spacing:.3px;text-transform:uppercase;padding:2px 8px;border-radius:10px;background:#1f9d5c;color:#fff}
.gwct-prev{font-size:11.5px;font-weight:600;padding:4px 10px;border-radius:5px;border:1px solid #c9d3e6;background:#fff;color:#364978;cursor:pointer}
.gwct-prev:hover:not(:disabled){background:#364978;color:#fff;border-color:#364978}
.gwct-prev:disabled{color:#a7b1c2;border-color:#e3e8f0;background:#f7f9fc;cursor:not-allowed}
.gwct-empty{grid-column:1/-1;text-align:center;color:#7a879c;font-size:12.5px;padding:18px 10px;border:1px dashed #d6deea;border-radius:8px;background:#fafbfd}
.gwct-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 16px;border-top:1px solid #eef1f6;background:#fafbfd}
.gwct-foot-info{font-size:11.5px;color:#7a879c}
.gwct-btn{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:600;padding:7px 14px;border-radius:6px;border:1px solid transparent;cursor:pointer;text-decoration:none;line-height:1.2}
.gwct-btn-primary{background:#364978;color:#fff}
.gwct-btn-primary:hover:not(:disabled){background:#2a3a61}
.gwct-btn-primary:disabled{background:#aab5cc;cursor:not-allowed}
.gwct-btn-ghost{background:#fff;color:#364978;border-color:#c9d3e6}
.gwct-btn{transition:background-color .15s,border-color .15s,color .15s,box-shadow .15s;box-shadow:none;text-shadow:none;outline:none}
.gwct-btn:focus{outline:none}
.gwct-btn:focus-visible{box-shadow:0 0 0 3px rgba(54,73,120,.25)}
/* AdminLTE.css paints every button:hover navy with border 0 (!important); keep these buttons readable. */
button.gwct-btn-ghost:hover,button.gwct-btn-ghost:focus{background:#eef2f9!important;color:#2a3a61!important;border:1px solid #364978!important;text-decoration:none}
button.gwct-btn-ghost:active{background:#e1e7f2!important;color:#22304f!important;border:1px solid #22304f!important}
button.gwct-btn-primary:hover:not(:disabled),button.gwct-btn-primary:focus:not(:disabled){background:#2a3a61!important;color:#fff!important;border:1px solid #2a3a61!important}
button.gwct-btn-primary:active:not(:disabled){background:#22304f!important;color:#fff!important;border:1px solid #22304f!important}
button.gwct-btn-primary:disabled:hover{background:#aab5cc!important;color:#fff!important;border:1px solid transparent!important}
button.gwct-prev:hover:not(:disabled){background:#364978!important;color:#fff!important;border:1px solid #364978!important}
button.gwct-prev:disabled:hover{background:#f7f9fc!important;color:#a7b1c2!important;border:1px solid #e3e8f0!important}
button.gwct-x:hover,button.gwct-x:focus{background:rgba(255,255,255,.15)!important;border:0!important;color:#fff!important;border-radius:4px}
.gwct-btn-light{background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.35)}
.gwct-btn-light:hover{background:rgba(255,255,255,.25);color:#fff;text-decoration:none}
.gwct-modal[hidden]{display:none!important}
.gwct-modal{position:fixed;inset:0;z-index:20050;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;padding:20px}
.gwct-modal-box{background:#fff;border-radius:10px;box-shadow:0 20px 50px rgba(15,23,42,.3);display:flex;flex-direction:column;max-height:100%;width:100%}
.gwct-modal-sm{max-width:400px}
.gwct-modal-lg{max-width:900px;height:92vh}
.gwct-modal-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 16px;background:#364978;color:#fff;border-radius:10px 10px 0 0;font-weight:600;font-size:14px}
.gwct-modal-head>div:last-child{display:flex;align-items:center;gap:8px}
.gwct-x{background:none;border:0;color:#fff;font-size:22px;line-height:1;cursor:pointer;opacity:.85;padding:0 4px}
.gwct-x:hover{opacity:1}
.gwct-modal-body{padding:16px}
.gwct-login-lead{font-size:13px;color:#475569;margin:0 0 14px}
.gwct-field{margin-bottom:12px}
.gwct-field label{display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:4px}
.gwct-field input{width:100%;height:36px;padding:6px 10px;border:1px solid #cfd8e6;border-radius:6px;font-size:13px;box-sizing:border-box}
.gwct-field input:focus{outline:none;border-color:#364978;box-shadow:0 0 0 3px rgba(54,73,120,.15)}
.gwct-field input.is-error{border-color:#dc2626}
.gwct-login-error{font-size:12px;color:#b91c1c;background:#fef2f2;border:1px solid #fecaca;border-radius:6px;padding:8px 10px}
.gwct-modal-foot{display:flex;justify-content:flex-end;gap:8px;padding:12px 16px;border-top:1px solid #eef1f6}
.gwct-preview-frame{flex:1;background:#e9edf3;border-radius:0 0 10px 10px;overflow:hidden}
.gwct-preview-frame iframe{width:100%;height:100%;border:0;display:block}
.gwct-toast{position:fixed;right:20px;bottom:20px;z-index:20060;background:#1f9d5c;color:#fff;padding:10px 16px;border-radius:8px;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(15,23,42,.2)}
</style>

<script>
(function () {
  var root = document.getElementById('gwct');
  if (!root) return;
  var endpoint = root.getAttribute('data-endpoint');
  var csrf = <?php echo json_encode($csrf, $flags); ?>;
  var state = <?php echo json_encode($state, $flags); ?>;
  var picked = '';
  var loginModal = document.getElementById('gwct-login');
  var previewModal = document.getElementById('gwct-preview');
  // Keep the dialogs outside the contract form so Enter in them never submits the contract.
  document.body.appendChild(loginModal);
  document.body.appendChild(previewModal);

  var grid = root.querySelector('.gwct-grid');
  var saveBtn = root.querySelector('.gwct-save');
  var status = root.querySelector('.gwct-status');
  var notice = root.querySelector('.gwct-notice');

  function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }
  function savedHere() { return state.saved && state.saved.billerId === state.billerId ? state.saved : null; }

  function render() {
    var saved = savedHere();
    root.querySelector('.gwct-biller-name').textContent = state.billerName || 'the biller profile';
    if (!picked && saved) picked = saved.key;
    var keys = state.templates.map(function (t) { return t.key; });
    if (picked && keys.indexOf(picked) < 0) picked = '';

    if (saved) {
      status.className = 'gwct-status is-saved';
      status.innerHTML = '<i class="fa fa-check-circle"></i> ' + esc(saved.name);
    } else {
      status.className = 'gwct-status is-pending';
      status.innerHTML = '<i class="fa fa-clock-o"></i> Not selected';
    }

    var msg = '', warn = false;
    if (!state.billerId) { msg = 'Choose the biller profile above to see its contract templates.'; }
    else if (state.saved && !saved) {
      warn = true;
      msg = '<i class="fa fa-exclamation-triangle"></i> The saved template <strong>' + esc(state.saved.name) + '</strong> was chosen for <strong>'
        + esc(state.saved.billerName || 'another biller') + '</strong>. Choose a template for this biller and save it.';
    } else if (saved) {
      msg = '<i class="fa fa-info-circle"></i> Only the saved template can be previewed. To use another one, select it and save again.';
    }
    renderAudit();
    notice.hidden = !msg;
    notice.className = 'gwct-notice' + (warn ? ' is-warn' : '');
    notice.innerHTML = msg;

    if (!state.templates.length) {
      grid.innerHTML = '<div class="gwct-empty"><i class="fa fa-folder-open-o"></i> ' + (state.billerId
        ? 'This biller profile has no contract templates. Add them in Biller &rarr; Owner Biller &rarr; Templates.'
        : 'No biller profile selected.') + '</div>';
    } else {
      grid.innerHTML = state.templates.map(function (t) {
        var isSaved = saved && saved.key === t.key;
        var canPreview = !saved || isSaved;
        return '<label class="gwct-card' + (picked === t.key ? ' is-picked' : '') + (isSaved ? ' is-saved' : '') + '">'
          + (isSaved ? '<span class="gwct-badge"><i class="fa fa-check"></i> Selected</span>' : '')
          + '<input type="radio" name="gwct_choice" value="' + esc(t.key) + '"' + (picked === t.key ? ' checked' : '') + '>'
          + '<div class="gwct-card-top"><div class="gwct-doc"><i class="fa fa-file-text-o"></i></div>'
          + '<div><div class="gwct-name">' + esc(t.name) + '</div><div class="gwct-cn">' + esc(t.cn) + '</div></div>'
          + '<span class="gwct-radio" aria-hidden="true"></span></div>'
          + '<div class="gwct-desc">' + esc(t.desc) + '</div>'
          + '<div class="gwct-meta"><span class="gwct-pages"><i class="fa fa-files-o"></i> ' + t.pages + ' pages</span>'
          + '<button type="button" class="gwct-prev" data-key="' + esc(t.key) + '"' + (canPreview ? '' : ' disabled title="Only the saved template can be previewed"')
          + '><i class="fa fa-eye"></i> Preview</button></div></label>';
      }).join('');
    }
    renderReview(saved);
    saveBtn.disabled = !picked || !!(saved && saved.key === picked);
    saveBtn.innerHTML = saved && saved.key !== picked && picked ? '<i class="fa fa-refresh"></i> Change Template' : '<i class="fa fa-check"></i> Save Template';
  }

  // "Contract Template" card in the Update review popup (#gwct-review in edit_contract.php).
  function renderReview(saved) {
    var box = document.getElementById('gwct-review');
    if (!box) return;
    var field = function (label, html, wide) {
      return '<div class="' + (wide ? 'col-xs-12' : 'col-xs-6') + ' form-group"><label>' + label + '</label>' + html + '</div>';
    };
    if (!saved) {
      var why = state.saved ? 'The saved template (' + esc(state.saved.name) + ') was chosen for ' + esc(state.saved.billerName || 'another biller') + '.'
        : 'Choose and save a template in Unit Details → Contract Template.';
      box.innerHTML = field('Template', '<span class="gwct-rv-none"><i class="fa fa-exclamation-circle"></i> Not selected</span><div class="gwct-rv-note">' + why + '</div>', true);
      return;
    }
    var t = state.templates.filter(function (x) { return x.key === saved.key; })[0];
    var html = field('Template', '<span class="gwct-rv-name"><i class="fa fa-check-circle"></i> ' + esc(saved.name) + '</span>'
        + (t ? '<div class="gwct-rv-note">' + esc(t.cn) + ' · ' + t.pages + ' pages</div>' : ''), false)
      + field('Biller', esc(state.billerName || '—'), false)
      + field('Last Changed By', esc(saved.by || 'Unknown user') + (saved.role ? ' <span class="gwct-audit-role">' + esc(saved.role) + '</span>' : ''), false)
      + field('Date &amp; Time', esc(saved.at || '—'), false);
    if (picked && picked !== saved.key) {
      var p = state.templates.filter(function (x) { return x.key === picked; })[0];
      html += '<div class="col-xs-12"><div class="gwct-rv-warn"><i class="fa fa-exclamation-triangle"></i> '
        + esc(p ? p.name : picked) + ' is selected but not saved. Click Change Template to save it.</div></div>';
    }
    box.innerHTML = html;
  }

  // Who saved or changed the template last, and when; the full list under "View history".
  var audit = root.querySelector('.gwct-audit');
  var historyBox = root.querySelector('.gwct-history');
  var historyOpen = false;
  function initials(name) {
    var p = String(name || '?').trim().split(/\s+/);
    return ((p[0] || '?').charAt(0) + (p.length > 1 ? p[p.length - 1].charAt(0) : '')).toUpperCase();
  }
  function changeText(from, to) {
    return from && from !== to ? '<span class="gwct-old">' + esc(from) + '</span> <i class="fa fa-long-arrow-right"></i> <strong>' + esc(to) + '</strong>'
      : '<strong>' + esc(to) + '</strong>';
  }
  function renderAudit() {
    var s = state.saved;
    if (!s) { audit.hidden = true; historyBox.hidden = true; return; }
    var changed = s.from && s.from !== s.name;
    var count = state.history ? state.history.length : 0;
    audit.hidden = false;
    audit.innerHTML = '<div class="gwct-audit-avatar">' + esc(initials(s.by)) + '</div>'
      + '<div class="gwct-audit-main"><div>Last ' + (changed ? 'changed' : 'saved') + ' by <strong>' + esc(s.by || 'Unknown user') + '</strong>'
      + (s.role ? '<span class="gwct-audit-role">' + esc(s.role) + '</span>' : '') + '</div>'
      + '<div class="gwct-audit-change">' + changeText(s.from, s.name) + '</div></div>'
      + '<div class="gwct-audit-when"><i class="fa fa-clock-o"></i> ' + esc(s.at) + '</div>'
      + (count ? '<button type="button" class="gwct-link gwct-history-toggle"><i class="fa fa-history"></i> '
        + (historyOpen ? 'Hide history' : 'View history (' + count + ')') + '</button>' : '');
    historyBox.hidden = !historyOpen || !count;
    if (historyOpen && count) {
      historyBox.innerHTML = '<table><thead><tr><th>Date &amp; Time</th><th>Changed By</th><th>Template</th><th>Biller</th></tr></thead><tbody>'
        + state.history.map(function (h) {
          return '<tr><td style="white-space:nowrap">' + esc(h.at) + '</td><td>' + esc(h.by || 'Unknown user')
            + (h.role ? ' <span class="gwct-audit-role">' + esc(h.role) + '</span>' : '') + '</td><td>' + changeText(h.from, h.to)
            + '</td><td>' + esc(h.biller || '—') + '</td></tr>';
        }).join('') + '</tbody></table>';
    }
  }
  audit.addEventListener('click', function (e) {
    if (e.target.closest('.gwct-history-toggle')) { historyOpen = !historyOpen; renderAudit(); }
  });

  grid.addEventListener('change', function (e) {
    if (e.target.name === 'gwct_choice') { picked = e.target.value; render(); }
  });
  grid.addEventListener('click', function (e) {
    var btn = e.target.closest('.gwct-prev');
    if (!btn) return;
    e.preventDefault(); e.stopPropagation();
    if (btn.disabled) return;
    var t = state.templates.filter(function (x) { return x.key === btn.getAttribute('data-key'); })[0];
    if (t) openPreview(t);
  });

  function openModal(m) { m.hidden = false; document.body.style.overflow = 'hidden'; }
  function closeModal(m) { m.hidden = true; document.body.style.overflow = ''; if (m === previewModal) m.querySelector('iframe').src = 'about:blank'; }
  [loginModal, previewModal].forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m || e.target.closest('[data-gwct-close]')) closeModal(m); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { if (!loginModal.hidden) closeModal(loginModal); else if (!previewModal.hidden) closeModal(previewModal); }
  });

  function openPreview(t) {
    previewModal.querySelector('#gwct-preview-title').textContent = t.name + ' – Preview';
    previewModal.querySelector('.gwct-preview-open').href = t.preview;
    previewModal.querySelector('iframe').src = t.preview;
    openModal(previewModal);
  }

  var emailIn = document.getElementById('gwct-email');
  var passIn = document.getElementById('gwct-password');
  var errBox = loginModal.querySelector('.gwct-login-error');
  var confirmBtn = loginModal.querySelector('.gwct-confirm');

  saveBtn.addEventListener('click', function () {
    if (!picked) return;
    var t = state.templates.filter(function (x) { return x.key === picked; })[0];
    loginModal.querySelector('.gwct-login-template').textContent = t ? t.name : picked;
    passIn.value = ''; errBox.hidden = true;
    emailIn.classList.remove('is-error'); passIn.classList.remove('is-error');
    openModal(loginModal);
    setTimeout(function () { (emailIn.value ? passIn : emailIn).focus(); }, 30);
  });
  [emailIn, passIn].forEach(function (i) {
    i.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); confirmBtn.click(); } });
  });

  function post(data) {
    data.csrf = csrf;
    return $.ajax({ url: endpoint, type: 'POST', dataType: 'json', data: data });
  }
  function failMessage(xhr) {
    return xhr && xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Something went wrong. Please try again.';
  }

  confirmBtn.addEventListener('click', function () {
    emailIn.classList.remove('is-error'); passIn.classList.remove('is-error');
    if (!emailIn.value.trim()) { emailIn.classList.add('is-error'); emailIn.focus(); return; }
    if (!passIn.value) { passIn.classList.add('is-error'); passIn.focus(); return; }
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving…';
    post({ action: 'save', biller: state.billerId, template: picked, email: emailIn.value.trim(), password: passIn.value })
      .done(function (res) {
        state = res; picked = res.saved ? res.saved.key : picked;
        passIn.value = '';
        closeModal(loginModal);
        render();
        var toast = document.createElement('div');
        toast.className = 'gwct-toast';
        toast.innerHTML = '<i class="fa fa-check-circle"></i> ' + esc(res.message || 'Saved.');
        document.body.appendChild(toast);
        setTimeout(function () { toast.parentNode && toast.parentNode.removeChild(toast); }, 3000);
      })
      .fail(function (xhr) {
        var field = xhr.responseJSON && xhr.responseJSON.field;
        errBox.textContent = failMessage(xhr); errBox.hidden = false;
        if (field === 'email') { emailIn.classList.add('is-error'); emailIn.focus(); }
        else { passIn.classList.add('is-error'); passIn.select(); }
      })
      .always(function () { confirmBtn.disabled = false; confirmBtn.innerHTML = '<i class="fa fa-check"></i> Confirm &amp; Save'; });
  });

  // Follow the Biller Profile dropdown above.
  var request;
  function loadBiller(id) {
    if (request) request.abort();
    picked = '';
    if (!id) { state = { billerId: 0, billerName: '', templates: [], saved: state.saved, history: state.history }; render(); return; }
    grid.innerHTML = '<div class="gwct-empty"><i class="fa fa-spinner fa-spin"></i> Loading contract templates…</div>';
    saveBtn.disabled = true;
    request = post({ action: 'list', biller: id }).done(function (res) { state = res; render(); })
      .fail(function (xhr, s) { if (s !== 'abort') grid.innerHTML = '<div class="gwct-empty">' + esc(failMessage(xhr)) + '</div>'; });
  }
  var billerSelect = document.getElementById('contract_unit_biller');
  var startUnit = $('.gj_con_unit_hdn').val();
  if (billerSelect) {
    $(billerSelect).on('change', function () {
      if ($('#con_unit').length && $('#con_unit').val() && $('#con_unit').val() !== startUnit) return;
      var id = parseInt(this.value, 10) || 0;
      if (id !== state.billerId) loadBiller(id);
    });
  }
  // A different unit picked in Change Unit: its biller is saved with the contract first.
  $('body').on('change', '#con_unit', function () {
    if (this.value && this.value !== startUnit) {
      picked = '';
      grid.innerHTML = '<div class="gwct-empty"><i class="fa fa-info-circle"></i> Save the contract with the new unit, then choose its contract template here.</div>';
      saveBtn.disabled = true;
      notice.hidden = true;
    } else {
      var id = billerSelect ? (parseInt(billerSelect.value, 10) || 0) : state.billerId;
      if (id && id !== state.billerId) loadBiller(id); else render();
    }
  });

  render();
})();
</script>
<?php
}
