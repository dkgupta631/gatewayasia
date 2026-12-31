<?php require_once __DIR__ . '/../php_compat.php';
function generateStrongPassword($length = 9, $add_dashes = false, $available_sets = 'luds')
{
	$sets = array();
	if(gw_strpos($available_sets, 'l') !== false)
		$sets[] = 'abcdefghjkmnpqrstuvwxyz';
	if(gw_strpos($available_sets, 'u') !== false)
		$sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';
	if(gw_strpos($available_sets, 'd') !== false)
		$sets[] = '23456789';
	if(gw_strpos($available_sets, 's') !== false)
		$sets[] = '!@#$%&*?';

	$all = '';
	$password = '';
	foreach($sets as $set)
	{
		$password .= $set[array_rand(str_split($set))];
		$all .= $set;
	}

	$all = str_split($all);
	for($i = 0; gw_num($i) < gw_num($length) - gw_count($sets); $i++)
		$password .= $all[array_rand($all)];

	$password = str_shuffle($password);

	if(!$add_dashes)
		return $password;

	$dash_len = gw_floor(sqrt($length));
	$dash_str = '';
	while(gw_strlen($password) > gw_num($dash_len))
	{
		$dash_str .= gw_substr($password, 0, $dash_len) . '-';
		$password = gw_substr($password, $dash_len);
	}
	$dash_str .= $password;
	return $dash_str;
}
?>