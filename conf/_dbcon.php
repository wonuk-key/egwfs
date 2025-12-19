<?
	// 2021.05.11
	foreach ($_GET as $value) {
		$value = preg_replace("/[\r\n\s\t\'\;\"\=\-\-\#\/*]+/", "", $value);
		if (preg_match('/(union|select|from|where|concat|information_schema)/i', $value)) {
			echo '..';
			exit();
		}
	}

	$server   = "";
	$username = "";
	$passwd   = "";
	$dbname   = "";

	$db = new mysqli($server, $username, $passwd, $dbname);

	if ($db->connect_errno) {
		echo "관리자에게 문의하세요 1644-8808";
	}
?>