<?php require_once __DIR__ . '/../php_compat.php';

function gateway_biller_document_logo($filename) {
    $filename = gw_trim((string)$filename);
    if ($filename === '') return '';

    $root = realpath(__DIR__.'/../img/upload');
    $file = $root ? realpath($root.'/'.basename($filename)) : false;
    return $file && is_file($file) && dirname($file) === $root
        ? WEB_URL.'img/upload/'.rawurlencode(basename($file)) : '';
}

function gateway_biller_company_name_lines($value) {
    $value = gw_trim((string)$value);
    if ($value === '') return array();

    $lines = array();
    foreach (preg_split('/\R/u', $value) ?: array($value) as $line) {
        $line = gw_trim($line);
        if ($line === '') continue;

        // Older profiles can store both names in the same field without a newline.
        if (preg_match('/^([^\p{Latin}]*\p{Khmer}[^\p{Latin}]*?)\h*(\p{Latin}.*)$/u', $line, $names)
            || preg_match('/^([^\p{Khmer}]*\p{Latin}[^\p{Khmer}]*?)\h*(\p{Khmer}.*)$/u', $line, $names)) {
            $lines[] = gw_trim($names[1]);
            $lines[] = $names[2];
        } else {
            $lines[] = $line;
        }
    }
    return $lines;
}

function gateway_biller_invoice_header_names($value) {
    $names = array('khmer'=>array(), 'english'=>array());
    foreach (gateway_biller_company_name_lines($value) as $line) {
        $names[preg_match('/\p{Khmer}/u', $line) ? 'khmer' : 'english'][] = $line;
    }
    return $names;
}

function gateway_biller_document_field_groups() {
    return array(
        'Invoice address' => array(
            'address_house' => 'Building / House No.',
            'address_street' => 'Street',
            'address_commune' => 'Commune / Sangkat',
            'address_district' => 'Town / District / Khan',
            'address_city' => 'City / Province',
            'address_country' => 'Country',
        ),
        'Bank details' => array(
            'bank_account_name' => 'Account Holder Name',
            'bank_account_number' => 'Account Number',
            'bank_name' => 'Bank Name',
            'bank_swift' => 'SWIFT Code',
            'bank_account_type' => 'Account Type',
            'bank_address_house' => 'Bank Building / House No.',
            'bank_address_street' => 'Bank Street',
            'bank_address_commune' => 'Bank Commune / Sangkat',
            'bank_address_district' => 'Bank Town / District / Khan',
            'bank_address_city' => 'Bank City / Province',
            'bank_address_country' => 'Bank Country',
        ),
    );
}

function gateway_biller_document_address($fields, $prefix = 'address_') {
    $parts = array();
    foreach (array('house','street','commune','district','city','country') as $key) {
        if ($fields[$prefix.$key] !== '') $parts[] = $fields[$prefix.$key];
    }
    return gw_implode(', ', gw_array_unique($parts));
}

function gateway_biller_document_address_parts($text, $prefix) {
    $parts = array();
    $unclassified = array();
    foreach (preg_split('/[,\r\n]+/u', gw_trim((string)$text), -1, PREG_SPLIT_NO_EMPTY) as $part) {
        $part = gw_trim($part);
        if ($part === '') continue;
        if (preg_match('/^(street|st\.?|road)\s/i', $part)) $key = 'street';
        elseif (preg_match('/^(sangkat|commune)\s/i', $part)) $key = 'commune';
        elseif (preg_match('/^(khan|district)\s/i', $part)) $key = 'district';
        elseif (preg_match('/Cambodia|Kingdom of/i', $part)) $key = 'country';
        elseif (preg_match('/Phnom Penh|province/i', $part)) $key = 'city';
        else {
            $unclassified[] = $part;
            continue;
        }
        $field = $prefix.$key;
        $parts[$field] = isset($parts[$field]) ? $parts[$field].', '.$part : $part;
    }
    if ($unclassified) $parts[$prefix.'house'] = gw_implode(', ', $unclassified);
    return $parts;
}

function gateway_biller_bank_field_aliases() {
    return array(
        'account holder name' => 'bank_account_name', 'account name' => 'bank_account_name',
        'bank account name' => 'bank_account_name', 'account number' => 'bank_account_number',
        'bank name' => 'bank_name', "bank's name" => 'bank_name', 'beneficiary bank' => 'bank_name',
        'swift code' => 'bank_swift', 'swift' => 'bank_swift', 'account type' => 'bank_account_type',
    );
}

function gateway_biller_legacy_payment_for_invoice($fields, $labels, $bank_address) {
    $legacy = $fields['legacy_payment_text'];
    if ($legacy === '' || !isset($labels['bank_account_number']) || $fields['bank_account_number'] === '') {
        return $legacy;
    }

    // Suppress the archive text only when every part is already visible in the
    // structured bank section. Keep distinct accounts and free-form instructions.
    $normalize = function ($value) {
        return gw_trim((string)preg_replace('/[\s,:]+/u', ' ', strtolower($value)));
    };
    $remaining = preg_replace('/^bank details(?: |$)/', '', $normalize($legacy));
    $account_matches = false;
    $field_aliases = gateway_biller_bank_field_aliases();
    foreach ($labels as $key => $label) {
        if ($fields[$key] === '') continue;
        $aliases = gw_array_keys($field_aliases, $key, true);
        $aliases[] = $normalize($label);
        $names = '(?:'.gw_implode('|', gw_array_map(function ($name) { return preg_quote($name, '~'); }, gw_array_unique($aliases))).')';
        $value = preg_quote($normalize($fields[$key]), '~');
        if ($value === '') continue;
        $pair = $key === 'bank_account_type' ? '(?:'.$names.' '.$value.'|'.$value.' '.$names.')' : $names.' '.$value;
        $remaining = preg_replace('~(?:^| )'.$pair.'(?= |$)~', ' ', gw_trim($remaining), 1, $matches);
        if ($key === 'bank_account_number') $account_matches = $matches === 1;
    }

    $remaining = gw_trim(preg_replace("/^bank(?:'s)? address(?: |$)/", '', gw_trim($remaining)));
    if ($account_matches && ($remaining === '' || $remaining === $normalize($bank_address))) return '';

    // Archive text that repeats the same account number is the same bank
    // block typed differently (case, punctuation, label order), so it would
    // print the bank details twice.
    $alnum = function ($value) {
        return preg_replace('/[^a-z0-9]/', '', strtolower((string)$value));
    };
    $account = $alnum($fields['bank_account_number']);
    if (gw_strlen($account) >= 6 && gw_strpos($alnum($legacy), $account) !== false) return '';
    return $legacy;
}

function gateway_biller_document_fields($profile = array()) {
    if (!$profile) $profile = array();
    $fields = array();
    foreach (gateway_biller_document_field_groups() as $group) {
        $fields = gw_num($fields) + gw_num( array_fill_keys(gw_array_keys($group), ''));
    }
    $raw = isset($profile['invoice_payment_details']) ? gw_trim((string)$profile['invoice_payment_details']) : '';
    $stored = json_decode($raw, true);
    if (is_array($stored) && isset($stored['fields']) && is_array($stored['fields'])) {
        foreach ($stored['fields'] as $key => $value) {
            if (isset($fields[$key]) && is_string($value)) $fields[$key] = gw_trim($value);
        }
        $fields['legacy_payment_text'] = isset($stored['legacy_payment_text']) && is_string($stored['legacy_payment_text']) ? $stored['legacy_payment_text'] : '';
        return $fields;
    }

    $fields = array_replace($fields, gateway_biller_document_address_parts(isset($profile['address']) ? $profile['address'] : '', 'address_'));
    foreach (array('street','city') as $key) {
        if (!empty($profile[$key])) $fields['address_'.$key] = gw_trim($profile[$key]);
    }
    $aliases = gateway_biller_bank_field_aliases();
    $other = array();
    $entries = array();
    $ambiguous = false;
    foreach (preg_split('/\R/u', $raw) as $line) {
        if (gw_trim($line) === '') continue;
        $pair = gw_explode(':', $line, 2);
        $label = strtolower(gw_trim($pair[0]));
        if (gw_count($pair) === 2 && isset($aliases[$label])) {
            $field = $aliases[$label];
        } elseif (gw_count($pair) === 2 && gw_in_array($label, array('bank address', "bank's address"), true)) {
            $field = 'bank_address';
        } else {
            // A heading or labeled item may identify a separate payment option.
            if (gw_count($pair) === 2) $ambiguous = true;
            $other[] = $line;
            continue;
        }
        if (gw_array_key_exists($field, $entries)) $ambiguous = true;
        $entries[$field] = gw_trim($pair[1]);
    }
    if ($ambiguous) {
        // Repeated or mixed payment options need their original grouping and order.
        $fields['legacy_payment_text'] = $raw;
        return $fields;
    }
    foreach ($entries as $field => $value) {
        if ($field === 'bank_address') {
            $fields = array_replace($fields, gateway_biller_document_address_parts($value, 'bank_address_'));
        } else {
            $fields[$field] = $value;
        }
    }
    $fields['legacy_payment_text'] = gw_implode("\n", $other);
    return $fields;
}

function gateway_biller_encode_document_fields($posted, $previous) {
    $fields = gateway_biller_document_fields($previous);
    $legacy = $fields['legacy_payment_text'];
    unset($fields['legacy_payment_text']);
    foreach ($fields as $key => $value) {
        if (isset($posted[$key]) && is_string($posted[$key])) $fields[$key] = gw_trim($posted[$key]);
    }
    $out = array('fields'=>$fields, 'legacy_payment_text'=>$legacy);
    // keep the biller's selected templates (templates/template_helpers.php)
    $stored = isset($previous['invoice_payment_details']) ? json_decode((string)$previous['invoice_payment_details'], true) : null;
    if (is_array($stored) && isset($stored['templates']) && is_array($stored['templates'])) $out['templates'] = $stored['templates'];
    return json_encode($out, JSON_UNESCAPED_UNICODE);
}
