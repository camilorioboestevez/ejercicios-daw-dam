&lt;?php

$dire = 'http://localhost/proyecto/index.php';

	echo parse_url($dire,PHP_URL_SCHEME) . "<br>";
	echo parse_url($dire,PHP_URL_HOST) . "<br>";
	echo parse_url($dire,PHP_URL_PATH) . "<br>";

?&gt;