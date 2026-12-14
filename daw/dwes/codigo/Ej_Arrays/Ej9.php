
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <title>Arrays Ej6</title>
</head>
<body>
<?php

	$longitud = count($_GET);
	
	foreach($_GET as $nombre => $nota){

		$suma_notas += $nota;
	}
		
	$media = $suma_notas/$longitud;

	echo "La media es $media";

?>

</body>
</html>