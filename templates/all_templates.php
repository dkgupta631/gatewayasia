<?php
/* All Templates (2026-12-15): every document template in one place, section by section, with previews.
 * Read only – templates are still edited in Masters -> Contract Templates and Biller Profiles. */
include('../header.php');
if (!isset($_SESSION['objLogin'])) { header('Location: ' . WEB_URL . 'logout.php'); die(); }
require_once __DIR__ . '/template_helpers.php';
require_once __DIR__ . '/../invoice/invoice_layouts.php';
require_once __DIR__ . '/../invoice/document_access.php';
if (!gateway_all_templates_allowed($link)) {
    echo '<section class="content"><div class="alert alert-warning">You do not have access to templates.</div></section>';
    include('../footer.php');
    exit;
}

$e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$one = function ($sql) use ($link) {
    $r = mysql_query($sql, $link);
    return $r ? mysql_fetch_assoc($r) : false;
};

/* ---- Contract templates ---- */
$contract_cards = array();
foreach (gateway_template_contract_documents() as $key => $d) {
    $contract_cards[] = array(
        'name' => $d['name'], 'sub' => $d['cn'], 'desc' => $d['desc'],
        'badges' => array($d['pages'] . ' pages', 'Create Contract'),
        'url' => WEB_URL . 'templates/template_preview.php?doc=' . $key, 'kind' => 'doc',
    );
}
$own_only = isset($role_qu) && is_array($role_qu) && ((int)$role_qu['role_id'] === 15 || (int)$role_qu['asigned_role_id'] === 15);
$tpl_result = mysql_query("SELECT template_id, template_name, template_type FROM tbl_contract_template WHERE template_status=1"
    . ($own_only ? " AND user_id=" . (int)$_SESSION['objLogin']['user_id'] : '') . " ORDER BY template_name", $link);
$type_names = array('rent' => 'Leasing', 'rental' => 'Leasing', 'lease' => 'Leasing', 'leasing' => 'Leasing',
    'chinese_rent' => 'Leasing (Chinese)', 'sale' => 'Sales', 'deal' => 'Sales', 'scon' => 'Sales');
while ($tpl_result && ($t = mysql_fetch_assoc($tpl_result))) {
    $type = strtolower((string)$t['template_type']);
    $contract_cards[] = array(
        'name' => $t['template_name'], 'sub' => '', 'desc' => 'Template from Masters → Contract Templates.',
        'badges' => array(isset($type_names[$type]) ? $type_names[$type] : ucfirst($type), 'Masters'),
        'url' => WEB_URL . 'templates/template_preview.php?doc=master&id=' . (int)$t['template_id'], 'kind' => 'doc',
        'edit' => WEB_URL . 'contract_template/contract_temp_add.php?id=' . (int)$t['template_id'],
    );
}

/* ---- Invoice / receipt templates: one per invoice layout, with the biller profiles using it ---- */
$layouts = gateway_invoice_layout_options();
$layout_billers = array();
foreach ($layouts as $k => $label) $layout_billers[$k] = array();
$bp = mysql_query("SELECT * FROM biller_profiles WHERE is_active=1 ORDER BY party_type, company_name", $link);
while ($bp && ($b = mysql_fetch_assoc($bp))) {
    if (!gateway_template_biller_visible($b, $link)) continue;
    $layout_billers[gateway_biller_invoice_layout($b)][] = $b;
}
$latest_invoice = $one("SELECT MAX(invoice_id) id FROM invoice WHERE COALESCE(is_delete,0)<>1");
$latest_receipt = $one("SELECT MAX(r.receipt_id) id FROM receipt r JOIN invoice i ON i.invoice_id=r.invoice_no WHERE COALESCE(r.is_delete,0)<>1");
$receipt_kind = function ($layout) {
    if ($layout === 'pfm_ot_tax') return 'Tax Receipt';
    if ($layout === 'standard') return 'Receipt / Tax Receipt';
    return 'Receipt';
};
$invoice_cards = $receipt_cards = array();
foreach ($layouts as $key => $label) {
    $billers = $layout_billers[$key];
    $names = array();
    foreach ($billers as $b) $names[] = trim(gateway_biller_document_name($b)) . ' (' . $b['party_type'] . ')';
    // preview with the biller that has the newest invoice, else the first biller using this layout
    $pick = $billers ? $billers[0] : false;
    $inv = $rec = false;
    foreach ($billers as $b) {
        $bid = (int)$b['biller_profile_id'];
        $i = $one("SELECT MAX(invoice_id) id FROM invoice WHERE invoice_developer=$bid AND COALESCE(is_delete,0)<>1");
        if ($i && $i['id'] && (!$inv || $i['id'] > $inv)) { $inv = (int)$i['id']; $pick = $b; }
    }
    if ($pick) {
        $bid = (int)$pick['biller_profile_id'];
        $r = $one("SELECT MAX(r.receipt_id) id FROM receipt r JOIN invoice i ON i.invoice_id=r.invoice_no WHERE i.invoice_developer=$bid AND COALESCE(r.is_delete,0)<>1");
        $rec = $r && $r['id'] ? (int)$r['id'] : false;
    }
    $sample_inv = $inv ? $inv : ($latest_invoice ? (int)$latest_invoice['id'] : 0);
    $sample_rec = $rec ? $rec : ($latest_receipt ? (int)$latest_receipt['id'] : 0);
    $pb = $pick ? '&preview_biller=' . (int)$pick['biller_profile_id'] : '';
    $used = $billers ? 'Used by ' . count($billers) . ' biller' . (count($billers) > 1 ? 's' : '') : 'Not used by any biller';
    $label = preg_replace('/\s*\(current layout\)/i', '', $label);
    $invoice_cards[] = array(
        'name' => $label, 'sub' => $key === 'standard' ? 'Default' : '', 'billers' => $names,
        'desc' => $pick ? 'Preview: ' . trim(gateway_biller_document_name($pick)) . ($inv ? '' : ' (sample data)') : 'No biller uses this layout yet.',
        'badges' => array($used),
        'url' => $pick && $sample_inv ? WEB_URL . 'invoice/view_invoice.php?id=' . $sample_inv . $pb : '', 'kind' => 'page',
        'edit' => $pick ? WEB_URL . 'unit/biller_profiles.php?profile_type=' . strtolower($pick['party_type']) . '&spid=' . (int)$pick['biller_profile_id'] : '',
    );
    $receipt_cards[] = array(
        'name' => $label . ' – ' . $receipt_kind($key), 'sub' => $key === 'standard' ? 'Default' : '', 'billers' => $names,
        'desc' => $key === 'standard' ? 'A Tax Receipt is printed when the invoice has VAT.' : ($pick ? 'Preview: ' . trim(gateway_biller_document_name($pick)) . ($rec ? '' : ' (sample data)') : 'No biller uses this layout yet.'),
        'badges' => array($used),
        'url' => $pick && $sample_rec ? WEB_URL . 'invoice/view_receipt.php?id=' . $sample_rec . $pb : '', 'kind' => 'page',
        'edit' => $pick ? WEB_URL . 'unit/biller_profiles.php?profile_type=' . strtolower($pick['party_type']) . '&spid=' . (int)$pick['biller_profile_id'] : '',
    );
}

/* ---- Deposit templates: only the default templates exist ---- */
$dep = $one("SELECT contract_id, contract_booking_id FROM tbl_contract WHERE contract_booking_id>0 ORDER BY contract_id DESC LIMIT 1");
$cdep = $one("SELECT contract_id FROM tbl_contract WHERE CAST(COALESCE(NULLIF(contract_deposit,''),'0') AS DECIMAL(14,2))>0 ORDER BY contract_id DESC LIMIT 1");
if (!$cdep) $cdep = $dep;
$deposit_cards = array(
    array('name' => 'Booking Deposit Receipt', 'sub' => 'Default', 'desc' => 'Printed from Bookings → Deposit Receipt.',
        'badges' => array('Default template'), 'kind' => 'page',
        'url' => $dep ? WEB_URL . 'contract/deposit_receipt.php?his_id=' . (int)$dep['contract_booking_id'] . '&eid=' . (int)$dep['contract_id'] : ''),
    array('name' => 'Contract Deposit Receipt', 'sub' => 'Default', 'desc' => 'Printed from Edit Contract and Deposit History.',
        'badges' => array('Default template'), 'kind' => 'page',
        'url' => $cdep ? WEB_URL . 'contract/con_deposit_receipt.php?c_id=' . (int)$cdep['contract_id'] : ''),
);

$sections = array(
    array('id' => 'contract', 'icon' => 'fa-file-text-o', 'title' => 'Contract Templates', 'cards' => $contract_cards,
        'note' => 'XXXX marks the values filled in from the booking when a contract is created.'),
    array('id' => 'invoice', 'icon' => 'fa-file-o', 'title' => 'Invoice Templates', 'cards' => $invoice_cards,
        'note' => 'Each biller profile picks one of these layouts (Biller Profiles → Invoice Layout). Previews use a recent invoice.'),
    array('id' => 'receipt', 'icon' => 'fa-check-square-o', 'title' => 'Receipt Templates', 'cards' => $receipt_cards,
        'note' => 'The receipt follows the invoice layout of its biller. Previews use a recent receipt.'),
    array('id' => 'deposit', 'icon' => 'fa-money', 'title' => 'Deposit Templates', 'cards' => $deposit_cards,
        'note' => 'No biller-specific deposit template is set up, so the default templates are shown.'),
);
?>
<style>
.gwt{padding:15px 20px 40px}
.gwt-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px}
.gwt-head h1{margin:0;font-size:24px;font-weight:700;color:#364978}
.gwt-head p{margin:4px 0 0;color:#64748b}
.gwt-nav{position:sticky;top:50px;z-index:20;display:flex;flex-wrap:wrap;gap:8px;padding:10px 0;background:#ecf0f5;margin-bottom:6px}
.gwt-nav a{display:inline-flex;align-items:center;gap:7px;padding:7px 14px;border-radius:18px;background:#fff;border:1px solid #d5deea;color:#364978;font-weight:600;text-decoration:none}
.gwt-nav a:hover,.gwt-nav a.is-on{background:#364978;color:#fff;border-color:#364978}
.gwt-nav b{font-size:11px;padding:1px 7px;border-radius:10px;background:#eef2f9;color:#364978}
.gwt-nav a:hover b,.gwt-nav a.is-on b{background:rgba(255,255,255,.2);color:#fff}
.gwt-sec{background:#fff;border:1px solid #e2e8f0;border-radius:8px;margin:14px 0 22px;box-shadow:0 1px 3px rgba(15,23,42,.05);scroll-margin-top:110px}
.gwt-sec>h2{margin:0;padding:12px 18px;background:#364978;color:#fff;font-size:16px;font-weight:600;border-radius:8px 8px 0 0;display:flex;align-items:center;gap:9px}
.gwt-sec>h2 small{color:#c9d3ea;font-size:12px;margin-left:auto}
.gwt-note{margin:0;padding:10px 18px;color:#475569;background:#f8fafc;border-bottom:1px solid #eef2f6;font-size:13px}
.gwt-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:18px;padding:18px}
.gwt-card{display:flex;flex-direction:column;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;background:#fff;transition:box-shadow .15s,border-color .15s}
.gwt-card:hover{border-color:#9fb0d6;box-shadow:0 4px 14px rgba(54,73,120,.15)}
.gwt-thumb{position:relative;height:300px;overflow:hidden;background:#e9edf3;cursor:zoom-in;border-bottom:1px solid #e2e8f0}
.gwt-thumb iframe{position:absolute;top:0;left:50%;width:1000px;height:1250px;border:0;transform:translateX(-50%) scale(.27);transform-origin:top center;pointer-events:none;background:#fff}
.gwt-thumb .gwt-load{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:13px}
.gwt-thumb.is-none{cursor:default}
.gwt-body{padding:12px 14px;flex:1;display:flex;flex-direction:column;gap:6px}
.gwt-body h3{margin:0;font-size:15px;font-weight:700;color:#1e293b}
.gwt-body h3 span{font-weight:400;color:#64748b;font-size:13px;margin-left:4px}
.gwt-body p{margin:0;font-size:12.5px;color:#64748b}
.gwt-badges{display:flex;flex-wrap:wrap;gap:5px}
.gwt-badges span{font-size:11px;padding:2px 8px;border-radius:10px;background:#eef2f9;color:#364978;font-weight:600}
.gwt-badges span.is-def{background:#e8f5e9;color:#2e7d32}
.gwt-billers{font-size:12px;color:#475569}
.gwt-billers summary{cursor:pointer;color:#364978}
.gwt-billers ul{margin:4px 0 0;padding-left:18px}
.gwt-acts{display:flex;gap:6px;padding:0 14px 14px}
.gwt-acts a,.gwt-acts button{flex:1;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:6px 8px;border-radius:5px;font-size:12.5px;font-weight:600;border:1px solid #364978;background:#fff;color:#364978;text-decoration:none}
.gwt-acts .is-pri{background:#364978;color:#fff}
.gwt-acts a:hover,.gwt-acts button:hover{opacity:.88;text-decoration:none}
.gwt-acts [disabled]{opacity:.45;cursor:not-allowed}
.gwt-modal{position:fixed;inset:0;z-index:2000;background:rgba(15,23,42,.6);display:none;align-items:stretch;justify-content:center;padding:24px}
.gwt-modal.is-open{display:flex}
.gwt-modal-box{background:#fff;border-radius:8px;width:min(1100px,100%);display:flex;flex-direction:column;overflow:hidden}
.gwt-modal-bar{display:flex;align-items:center;gap:10px;padding:10px 14px;background:#364978;color:#fff}
.gwt-modal-bar h4{margin:0;font-size:16px;flex:1}
.gwt-modal-bar a,.gwt-modal-bar button{color:#fff;background:rgba(255,255,255,.15);border:0;border-radius:5px;padding:5px 10px;font-size:13px;text-decoration:none}
.gwt-modal iframe{flex:1;border:0;width:100%;background:#e9edf3}
@media (max-width:600px){.gwt{padding:10px}.gwt-modal{padding:0}.gwt-nav{top:50px}}
</style>

<section class="content gwt">
  <div class="gwt-head">
    <div>
      <h1><i class="fa fa-files-o"></i> All Templates</h1>
      <p>Every contract, invoice, receipt and deposit template, with a preview.</p>
    </div>
  </div>
  <nav class="gwt-nav" id="gwtNav">
    <?php foreach ($sections as $s) { ?>
      <a href="#gwt-<?php echo $s['id']; ?>"><i class="fa <?php echo $s['icon']; ?>"></i><?php echo $e($s['title']); ?> <b><?php echo count($s['cards']); ?></b></a>
    <?php } ?>
  </nav>

  <?php foreach ($sections as $s) { ?>
    <div class="gwt-sec" id="gwt-<?php echo $s['id']; ?>">
      <h2><i class="fa <?php echo $s['icon']; ?>"></i> <?php echo $e($s['title']); ?> <small><?php echo count($s['cards']); ?> template<?php echo count($s['cards']) == 1 ? '' : 's'; ?></small></h2>
      <p class="gwt-note"><i class="fa fa-info-circle"></i> <?php echo $e($s['note']); ?></p>
      <div class="gwt-grid">
        <?php foreach ($s['cards'] as $c) { ?>
          <div class="gwt-card">
            <div class="gwt-thumb<?php echo $c['url'] ? '' : ' is-none'; ?>"<?php if ($c['url']) { ?> data-src="<?php echo $e($c['url']); ?>" data-kind="<?php echo $c['kind']; ?>" data-title="<?php echo $e($c['name']); ?>" title="Click to preview"<?php } ?>>
              <div class="gwt-load"><?php echo $c['url'] ? '<i class="fa fa-spinner fa-spin"></i>&nbsp;Loading preview…' : 'No sample document to preview yet'; ?></div>
            </div>
            <div class="gwt-body">
              <h3><?php echo $e($c['name']); ?><?php if ($c['sub'] !== '') { ?><span><?php echo $e($c['sub']); ?></span><?php } ?></h3>
              <div class="gwt-badges"><?php foreach ($c['badges'] as $bdg) { ?><span<?php echo stripos($bdg, 'default') !== false ? ' class="is-def"' : ''; ?>><?php echo $e($bdg); ?></span><?php } ?></div>
              <p><?php echo $e($c['desc']); ?></p>
              <?php if (!empty($c['billers'])) { ?>
                <details class="gwt-billers"><summary>Biller profiles (<?php echo count($c['billers']); ?>)</summary>
                  <ul><?php foreach ($c['billers'] as $n) { ?><li><?php echo $e($n); ?></li><?php } ?></ul>
                </details>
              <?php } ?>
            </div>
            <div class="gwt-acts">
              <button type="button" class="is-pri gwt-open" <?php echo $c['url'] ? 'data-src="' . $e($c['url']) . '" data-kind="' . $c['kind'] . '" data-title="' . $e($c['name']) . '"' : 'disabled'; ?>><i class="fa fa-eye"></i> Preview</button>
              <?php if (!empty($c['edit'])) { ?><a href="<?php echo $e($c['edit']); ?>"><i class="fa fa-pencil"></i> Edit</a><?php } ?>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  <?php } ?>
</section>

<div class="gwt-modal" id="gwtModal" aria-hidden="true">
  <div class="gwt-modal-box" role="dialog" aria-modal="true" aria-labelledby="gwtModalTitle">
    <div class="gwt-modal-bar">
      <h4 id="gwtModalTitle"></h4>
      <a id="gwtModalNew" href="#" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> Open in new tab</a>
      <button type="button" id="gwtModalClose" aria-label="Close"><i class="fa fa-times"></i></button>
    </div>
    <iframe id="gwtModalFrame" title="Template preview"></iframe>
  </div>
</div>

<script>
(function () {
    // Pages with the normal header/sidebar (invoice, receipt, deposit) are shown without the app chrome.
    var CHROME = '.main-header,.main-sidebar,.main-footer,.content-header,#gw-bottom-nav,.gw-bottom-nav,.topbackplusadd,.breadcrumb{display:none!important}'
        + '.content-wrapper,.right-side{margin-left:0!important;padding-top:0!important;min-height:0!important}'
        + 'body,.wrapper{background:#fff!important;padding:0!important;overflow-x:hidden}';
    function strip(frame, kind) {
        try {
            var d = frame.contentDocument;
            if (!d || !d.head) return;
            var st = d.createElement('style');
            st.textContent = kind === 'page' ? CHROME : '';
            if (frame.dataset.thumb) st.textContent += 'html,body{overflow:hidden!important}';
            d.head.appendChild(st);
        } catch (err) {}
    }
    function load(thumb) {
        if (thumb.dataset.loaded) return;
        thumb.dataset.loaded = 1;
        var f = document.createElement('iframe');
        f.setAttribute('tabindex', '-1');
        f.setAttribute('aria-hidden', 'true');
        f.dataset.thumb = 1;
        f.addEventListener('load', function () {
            strip(f, thumb.dataset.kind);
            var l = thumb.querySelector('.gwt-load');
            if (l) l.parentNode.removeChild(l);
        });
        f.src = thumb.dataset.src;
        thumb.appendChild(f);
    }
    var thumbs = document.querySelectorAll('.gwt-thumb[data-src]');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (es) {
            es.forEach(function (x) { if (x.isIntersecting) { io.unobserve(x.target); load(x.target); } });
        }, { rootMargin: '300px' });
        Array.prototype.forEach.call(thumbs, function (t) { io.observe(t); });
    } else {
        Array.prototype.forEach.call(thumbs, load);
    }

    var modal = document.getElementById('gwtModal'), frame = document.getElementById('gwtModalFrame');
    function open(el) {
        document.getElementById('gwtModalTitle').textContent = el.dataset.title;
        document.getElementById('gwtModalNew').href = el.dataset.src;
        frame.onload = function () { strip(frame, el.dataset.kind); };
        frame.src = el.dataset.src;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        frame.src = 'about:blank';
        document.body.style.overflow = '';
    }
    document.addEventListener('click', function (ev) {
        var el = ev.target.closest('.gwt-open:not([disabled]), .gwt-thumb[data-src]');
        if (el) { ev.preventDefault(); open(el); }
    });
    document.getElementById('gwtModalClose').addEventListener('click', close);
    modal.addEventListener('click', function (ev) { if (ev.target === modal) close(); });
    document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape' && modal.classList.contains('is-open')) close(); });

    // section chips: smooth scroll + highlight the section in view
    var links = document.querySelectorAll('#gwtNav a');
    Array.prototype.forEach.call(links, function (a) {
        a.addEventListener('click', function (ev) {
            var t = document.querySelector(a.getAttribute('href'));
            if (t) { ev.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });
    function spy() {
        var cur = null;
        Array.prototype.forEach.call(links, function (a) {
            var t = document.querySelector(a.getAttribute('href'));
            if (t && t.getBoundingClientRect().top < 160) cur = a;
        });
        Array.prototype.forEach.call(links, function (a) { a.classList.toggle('is-on', a === (cur || links[0])); });
    }
    window.addEventListener('scroll', spy, { passive: true });
    spy();
})();
</script>
<?php include('../footer.php'); ?>
