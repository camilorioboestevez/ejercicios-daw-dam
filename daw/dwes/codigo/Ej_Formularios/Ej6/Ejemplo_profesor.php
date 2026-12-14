<!DOCTYPE html>
<!-- Desarrollo Web en Entorno Servidor -->
<!-- Ejemplo: Procesar datos en la misma página que el formulario -->
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<title>Desarrollo Web</title>
</head>
<body>
	<?php
		if ( !empty($_POST['nombre']) && !empty($_POST['modulo']) ) 
		{
			nombre = $_POST['nombre'];
			$modulo = $_POST['modulo'];
			print "Nombre: ".$nombre."<br />";
			print "Modulo: ".$modulo."<br />";
		}
		else {
	?>
	<form name="input" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		Nombre del alumno: <input type="text" name="nombre" value="<?php echo $_POST['nombre'];?>"/>
		<?php
			if ( isset($_POST['enviar']) && empty($_POST['nombre']) )
				echo "<span style='color:red'> &lt;-- Debes introducir algún nombre!!</span>";
		?><br />
		<p>Módulo que cursa:</p>
		<input type="checkbox" name="modulo" value="DWES" 
		<?php
			if ($_POST['modulo']=='DWES') echo ' checked="checked"'; 
		?>
		/>
		Desarrollo web en entorno servidor
		<?php
			if ( isset($_POST['enviar']) && empty($_POST['modulo']) )
				echo "<span style='color:red'> &lt;-- Debes seleccionar algún módulo!!</span>";
		?><br /><br/>
		<input type="submit" value="Enviar" name="enviar"/>
	</form>
	<?php
		}
	?>
</body>
</html>