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
<?php
/*4. Escribe un script PHP que muestre por pantalla una tabla como la siguiente:
Pepe López 1300$
Juan Ortega 1500$
Diana Montenegro 1200$

Los valores del salario deben ser variables enteras cuyo valor ha sido asignado
previamente.*/
	
	$salario1=1300;
	$salario2=1500;
	$salario3=1200;

?>
<table border>
	<tr>
		<td class="azul">Pepe López</td>
		<td><?php echo $salario1 . "$"; ?></td>
	</tr>
	<tr>
		<td class="azul">Juan Ortega</td>
		<td><?php echo $salario2 . "$"; ?></td>
	</tr>
	<tr>
		<td class="azul">Diana Montenegro</td>
		<td><?php echo $salario3 . "$"; ?></td>
	</tr>
</table>

</body>
</html>