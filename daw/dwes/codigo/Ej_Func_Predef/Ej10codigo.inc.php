<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
</head>
<body>
&lt;?php
	
	//Usando get_current_user()
	echo get_current_user();

	//Usando fileowner
	echo "<br>";

	$owner = fileowner(__FILE__);

	$info = posix_getpwuid($owner);

    echo $info["name"];
    
?&gt;
</body>
</html>