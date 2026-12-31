<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
require_once __DIR__.'/building_subdivision_options.php';

$building_id = isset($_POST['buildid']) ? filter_var($_POST['buildid'], FILTER_VALIDATE_INT) : 0;
$selected_id = isset($_POST['floor']) ? filter_var($_POST['floor'], FILTER_VALIDATE_INT) : 0;
$unit_form = isset($_POST['unit_form']) && $_POST['unit_form'] === '1';

echo gateway_building_subdivision_options($building_id, $selected_id, $link, $unit_form);
