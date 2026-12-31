<?php require_once __DIR__ . '/../php_compat.php';

// The Biller Profiles form validates permissions and its CSRF token before calling this.
function gateway_receipt_signature_change($file, $remove, $editing) {
    $upload = $file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE;
    if (!$upload && !$remove) return null;

    if (!$upload) {
        if (!$editing) throw new DomainException('Save the biller profile before removing a signature.');
        return '';
    }

    if ($remove) throw new DomainException('Choose to replace or remove the signature.');
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        throw new DomainException('The signature image must be 1 MB or smaller.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new DomainException('The signature image could not be uploaded.');
    }

    $size = filesize($file['tmp_name']);
    if ($size === false || gw_num($size) < 1 || gw_num($size) > 1024 * 1024) {
        throw new DomainException('The signature image must be 1 MB or smaller.');
    }

    $info = @getimagesize($file['tmp_name']);
    if (!$info || !gw_in_array($info[2], array(IMAGETYPE_PNG, IMAGETYPE_JPEG), true)) {
        throw new DomainException('Upload a valid PNG or JPEG signature image.');
    }
    if (gw_num($info[0]) > 2048 || gw_num($info[1]) > 1024) {
        throw new DomainException('The signature image must be 2048 pixels wide and 1024 pixels tall or smaller.');
    }

    if (!function_exists('imagecreatefromstring')) {
        throw new DomainException('Signature uploads require the PHP GD extension.');
    }

    $bytes = file_get_contents($file['tmp_name']);
    $image = $bytes === false ? false : @imagecreatefromstring($bytes);
    if (!$image) throw new DomainException('The signature image could not be read.');

    ob_start();
    if ($info[2] === IMAGETYPE_PNG) {
        imagesavealpha($image, true);
        $written = imagepng($image);
    } else {
        $written = imagejpeg($image, null, 92);
    }
    $signature = ob_get_clean();
    imagedestroy($image);
    if (!$written || $signature === '') throw new DomainException('The signature image could not be saved.');

    return $signature;
}

function gateway_receipt_signature_src($signature) {
    if (empty($signature)) return '';

    $info = @getimagesizefromstring($signature);
    if (!$info || !gw_in_array($info[2], array(IMAGETYPE_PNG, IMAGETYPE_JPEG), true)) return '';

    return 'data:'.$info['mime'].';base64,'.base64_encode($signature);
}
