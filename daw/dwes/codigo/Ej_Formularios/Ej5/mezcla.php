
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Formulario</title>
</head>
<body>


<?php

$nom = $_REQUEST["nombre"];

$mail = $_REQUEST["email"];

$pag = $_REQUEST["pagina"];

$sug = $_REQUEST["suger"];

$bas = $_REQUEST["base"];

$alt = $_REQUEST["altura"];

$eda = $_REQUEST["edad"];

$num = $_REQUEST["numero"];

if(isset($nom)){
	echo "Nombre: $nom <br>";
}
if(isset($mail)){
	echo "Email: $mail <br>";
}
if(isset($pag)){
	echo "Página: $pag <br>";
}
if(isset($sug)){
	echo "Sugerencia: $sug <br>";
}
if(isset($bas)){
	echo "Base: $bas <br>";
}
if(isset($alt)){
	echo "altura: $alt <br>";
}
if(isset($eda)){
	echo "Edad: $eda <br>";
}
if(isset($num)){
	echo "Número: $num <br>";
}



?>


	
</body>
</html>