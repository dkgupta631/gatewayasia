<?php require_once __DIR__ . '/../php_compat.php';

function gateway_contract_templates($contract_type, $current_template_id, $link) {
    $contract_type = strtolower((string)$contract_type);
    $type_filter = '';
    if (gw_in_array($contract_type, array('deal','sale','scon'), true)) {
        $type_filter = " AND template_type IN ('sale','deal','scon')";
    } elseif (gw_in_array($contract_type, array('rent','rental','lease','leasing','rcon'), true)) {
        $type_filter = " AND template_type IN ('rent','rental','lease','leasing','chinese_rent')";
    }
    return mysql_query(
        'SELECT template_id,template_name FROM tbl_contract_template
         WHERE (template_status=1'.$type_filter.')
            OR template_id='.(int)$current_template_id.'
         ORDER BY template_name, template_id', $link
    );
}

function gateway_validate_contract_template($template_id, $contract_type, $current_template_id, $link) {
    if (!$template_id || $template_id === (int)$current_template_id) return;
    $available = gateway_contract_templates($contract_type, $current_template_id, $link);
    while ($available && ($template = mysql_fetch_assoc($available))) {
        if ((int)$template['template_id'] === $template_id) return;
    }
    throw new InvalidArgumentException('Select an available template for this contract type.');
}

function gateway_contract_template_selection($value, $contract_type, $current_template_id, $link) {
    if ($value === null || $value === '') return 0;
    if (!is_scalar($value) || !ctype_digit((string)$value)) {
        throw new InvalidArgumentException('Select an available template for this contract type.');
    }
    $template_id = (int)$value;
    gateway_validate_contract_template($template_id, $contract_type, $current_template_id, $link);
    return $template_id;
}

function gateway_contract_merge_template($html, $values) {
    $tokens = array();
    foreach ($values as $key => $value) $tokens['{'.$key.'}'] = $value;
    return strtr((string)$html, $tokens);
}

function gateway_contract_document_html($html) {
    // Keep CKEditor document structure and formatting, excluding interactive content.
    $document = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $loaded = $document->loadHTML('<!doctype html><html><head><meta charset="utf-8"></head><body>'.$html.'</body></html>', LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    if (!$loaded) return '';

    $xpath = new DOMXPath($document);
    foreach ($xpath->query('//script|//iframe|//object|//embed|//form|//input|//button|//style|//link|//base|//svg|//video|//audio|//meta') as $node) {
        $node->parentNode->removeChild($node);
    }
    foreach ($xpath->query('//body//*[@*]') as $node) {
        $attributes = array();
        foreach ($node->attributes as $attribute) $attributes[] = $attribute;
        foreach ($attributes as $attribute) {
            $name = strtolower($attribute->name);
            if (gw_in_array($name, array('href','src'), true)
                && preg_match('~^(?:https?://|[./#]|mailto:|tel:|[a-z0-9_/-]+[.][a-z0-9])~i', gw_trim($attribute->value))) continue;
            if ($name === 'style' && !preg_match('~url\s*\(|expression\s*\(|@import|behavior\s*:~i', $attribute->value)) continue;
            if (gw_in_array($name, array('id','class','lang','dir','align','valign','width','height','border','cellspacing',
                'cellpadding','colspan','rowspan','alt','title','scope'), true)) continue;
            $node->removeAttributeNode($attribute);
        }
    }
    $body = $document->getElementsByTagName('body')->item(0);
    $result = '';
    if ($body) foreach ($body->childNodes as $node) $result .= $document->saveHTML($node);
    return $result;
}
