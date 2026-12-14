<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8"/>
	<title>Funciones</title>
	<style>
	.azul{
		color: blue;
	}
</style>
</head>
<body>

&lt;?php

	
	$salario1=1300;
	$salario2=1500;
	$salario3=1200;

?&gt;
	<table border>
		<tr>
			<td class="azul">Pepe López</td>
			<td>
			&lt;?php echo $salario1 . "$";?&gt;
			</td>
		</tr>
		<tr>
			<td class="azul">Juan Ortega</td>
			<td>
			&lt;?php echo $salario2 . "$"; ?&gt;
			</td>
		</tr>
		<tr>
			<td class="azul">Diana Montenegro</td>
			<td>
			&lt;?php echo $salario3 . "$" ?&gt;
			</td>
		</tr>
	</table>

</body>
</html>
