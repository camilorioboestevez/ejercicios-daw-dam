
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Formulario</title>
</head>
<body>


<?php


$nom = $_GET["nombre"];

$correo = $_GET["email"];

$pag = $_GET["pagina"];

$sug = $_GET["suger"];


?>

<table border>
	<tr>
		<td>Nombre:</td>
		<td><?php echo $nom; ?></td>
	</tr>
	<tr>
		<td>E-mail:</td>
		<td><?php echo $correo; ?></td>
	</tr>
	<tr>
		<td>Página:</td>
		<td><?php echo $pag; ?></td>
	</tr>
	<tr>
		<td>Sugerencia:</td>
		<td><?php echo $sug; ?></td>
	</tr>
	</table>
	
</body>
</html>