> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwesfuncpredef.php](https://daw.easycode.es/ejerciciosdwesfuncpredef.php)

# Ejercicios de funciones predefinidas de PHP

PHP trae cientos de funciones listas para usar. Estos diez ejercicios recorren las más habituales: datos de la petición, URLs, cadenas, arrays, matemáticas, tipos, fechas, validación, ficheros y configuración. Cada solución se ha ejecutado con PHP 8.3 y debajo tienes la salida real.

## Ejercicio 1. Datos de la petición con \$\_SERVER

Muestra el navegador del visitante, su IP, el método de la petición y la ruta del script, usando el array superglobal `$_SERVER`. Comprueba que cada dato existe antes de usarlo.

    <?php
    $datos = [
        'Navegador' => 'HTTP_USER_AGENT',
        'IP del visitante' => 'REMOTE_ADDR',
        'Método' => 'REQUEST_METHOD',
        'Script' => 'SCRIPT_NAME',
    ];
    foreach ($datos as $etiqueta => $clave) {
        // ?? devuelve el valor de la derecha si la clave no existe
        $valor = $_SERVER[$clave] ?? 'no disponible';
        echo $etiqueta . ': ' . htmlspecialchars($valor) . "<br>\n";
    }

**Salida:**

    Navegador: no disponible<br>
    IP del visitante: no disponible<br>
    Método: no disponible<br>
    Script: Standard input code<br>

Ejecutado desde la consola no hay navegador ni IP, por eso aparece «no disponible». `htmlspecialchars` evita que un dato manipulado, como el navegador, inyecte HTML en la página.

## Ejercicio 2. Trocear una URL

Dada la dirección `https://tienda.ejemplo.es:8080/catalogo/libros.php?tema=php&pagina=2#opiniones`, muestra por separado el protocolo, el dominio, el puerto, la ruta, cada parámetro con su valor y el fragmento.

    <?php
    $url = 'https://tienda.ejemplo.es:8080/catalogo/libros.php?tema=php&pagina=2#opiniones';
    $partes = parse_url($url);
    echo "Protocolo: {$partes['scheme']}\n";
    echo "Dominio: {$partes['host']}\n";
    echo "Puerto: {$partes['port']}\n";
    echo "Ruta: {$partes['path']}\n";

    parse_str($partes['query'], $parametros);   // convierte "a=1&b=2" en un array
    foreach ($parametros as $nombre => $valor) {
        echo "Parámetro $nombre = $valor\n";
    }
    echo "Fragmento: {$partes['fragment']}\n";
    echo "Fichero: " . basename($partes['path']) . "\n";

**Salida:**

    Protocolo: https
    Dominio: tienda.ejemplo.es
    Puerto: 8080
    Ruta: /catalogo/libros.php
    Parámetro tema = php
    Parámetro pagina = 2
    Fragmento: opiniones
    Fichero: libros.php

## Ejercicio 3. Funciones de cadenas

A partir del texto « Aprender PHP es más fácil de lo que parece », muestra: el texto sin espacios sobrantes, su longitud en caracteres, en mayúsculas, la posición de «PHP», el texto con «PHP» cambiado por «JavaScript» y las tres primeras palabras.

    <?php
    $texto = '  Aprender PHP es más fácil de lo que parece  ';
    $limpio = trim($texto);
    echo "Limpio: [$limpio]\n";
    echo 'Longitud (bytes): ' . strlen($limpio) . "\n";
    echo 'Longitud (caracteres): ' . mb_strlen($limpio) . "\n";
    echo 'Mayúsculas: ' . mb_strtoupper($limpio) . "\n";
    echo 'Posición de PHP: ' . strpos($limpio, 'PHP') . "\n";
    echo 'Cambiado: ' . str_replace('PHP', 'JavaScript', $limpio) . "\n";
    $palabras = explode(' ', $limpio);
    echo 'Tres primeras: ' . implode(' ', array_slice($palabras, 0, 3)) . "\n";

**Salida:**

    Limpio: [Aprender PHP es más fácil de lo que parece]
    Longitud (bytes): 44
    Longitud (caracteres): 42
    Mayúsculas: APRENDER PHP ES MÁS FÁCIL DE LO QUE PARECE
    Posición de PHP: 9
    Cambiado: Aprender JavaScript es más fácil de lo que parece
    Tres primeras: Aprender PHP es

Las funciones `mb_` cuentan caracteres y no bytes. Con `strlen`, la «á» cuenta como 2 porque en UTF-8 ocupa dos bytes.

## Ejercicio 4. Funciones de arrays

Con las notas `[7.5, 4, 9, 6.25, 3.5, 8]`, muestra la nota más alta y la más baja, la media con dos decimales, las aprobadas, las notas ordenadas de mayor a menor y cuántas hay de cada resultado (aprobado o suspenso).

    <?php
    $notas = [7.5, 4, 9, 6.25, 3.5, 8];
    echo 'Máxima: ' . max($notas) . "\n";
    echo 'Mínima: ' . min($notas) . "\n";
    echo 'Media: ' . number_format(array_sum($notas) / count($notas), 2, ',', '.') . "\n";

    $aprobadas = array_filter($notas, fn($n) => $n >= 5);
    echo 'Aprobadas: ' . implode(', ', $aprobadas) . "\n";

    $ordenadas = $notas;
    rsort($ordenadas);                       // ordena de mayor a menor la copia
    echo 'Ordenadas: ' . implode(', ', $ordenadas) . "\n";

    $resultados = array_map(fn($n) => $n >= 5 ? 'aprobado' : 'suspenso', $notas);
    print_r(array_count_values($resultados));

**Salida:**

    Máxima: 9
    Mínima: 3.5
    Media: 6,38
    Aprobadas: 7.5, 9, 6.25, 8
    Ordenadas: 9, 8, 7.5, 6.25, 4, 3.5
    Array
    (
        [aprobado] => 4
        [suspenso] => 2
    )

## Ejercicio 5. Funciones matemáticas

Muestra el resultado de redondear 2,567 de tres formas (al más cercano con dos decimales, hacia arriba y hacia abajo), la raíz cuadrada de 2 con cuatro decimales, 2 elevado a 10, el valor absoluto de −15, el resto de 17 entre 5 y un número aleatorio del 1 al 6.

    <?php
    echo 'round(2.567, 2) = ' . round(2.567, 2) . "\n";
    echo 'ceil(2.567) = ' . ceil(2.567) . "\n";
    echo 'floor(2.567) = ' . floor(2.567) . "\n";
    echo 'sqrt(2) = ' . number_format(sqrt(2), 4) . "\n";
    echo '2 ** 10 = ' . 2 ** 10 . "\n";
    echo 'abs(-15) = ' . abs(-15) . "\n";
    echo '17 % 5 = ' . 17 % 5 . "\n";
    echo 'Dado: ' . random_int(1, 6) . "\n";

**Salida:**

    round(2.567, 2) = 2.57
    ceil(2.567) = 3
    floor(2.567) = 2
    sqrt(2) = 1.4142
    2 ** 10 = 1024
    abs(-15) = 15
    17 % 5 = 2
    Dado: 4

`random_int` genera números aleatorios seguros; el valor del dado cambia en cada ejecución.

## Ejercicio 6. Comprobar tipos

Para cada valor de la lista `[42, '42', 3.14, '3,14', true, null, [1, 2], 'hola']`, muestra su tipo y si es numérico según `is_numeric`.

    <?php
    $valores = [42, '42', 3.14, '3,14', true, null, [1, 2], 'hola'];
    foreach ($valores as $v) {
        $mostrar = is_array($v) ? '[1, 2]' : var_export($v, true);
        printf("%-8s tipo: %-7s numérico: %s\n", $mostrar, gettype($v), is_numeric($v) ? 'sí' : 'no');
    }

**Salida:**

    42       tipo: integer numérico: sí
    '42'     tipo: string  numérico: sí
    3.14     tipo: double  numérico: sí
    '3,14'   tipo: string  numérico: no
    true     tipo: boolean numérico: no
    NULL     tipo: NULL    numérico: no
    [1, 2]   tipo: array   numérico: no
    'hola'   tipo: string  numérico: no

`'42'` es una cadena, pero `is_numeric` la acepta. `'3,14'` no, porque PHP solo entiende el punto como separador decimal.

## Ejercicio 7. Fechas con date y mktime

Para la fecha fija 15 de marzo de 2026 a las 18:30, muestra la fecha en formato día/mes/año, el día de la semana en número, el número de días que tiene ese mes, si el año es bisiesto y la fecha de 45 días después.

    <?php
    $marca = mktime(18, 30, 0, 3, 15, 2026);   // hora, min, seg, mes, día, año
    echo 'Fecha: ' . date('d/m/Y H:i', $marca) . "\n";
    echo 'Día de la semana (1 = lunes): ' . date('N', $marca) . "\n";
    echo 'Días del mes: ' . date('t', $marca) . "\n";
    echo '¿Bisiesto?: ' . (date('L', $marca) ? 'sí' : 'no') . "\n";
    echo 'Dentro de 45 días: ' . date('d/m/Y', strtotime('+45 days', $marca)) . "\n";

**Salida:**

    Fecha: 15/03/2026 18:30
    Día de la semana (1 = lunes): 7
    Días del mes: 31
    ¿Bisiesto?: no
    Dentro de 45 días: 29/04/2026

Los formatos de `date` son letras: `N` es el día de la semana, `t` los días del mes y `L` vale 1 si el año es bisiesto.

## Ejercicio 8. Validar datos con filter_var

Comprueba qué valores de esta lista son un email válido, una URL válida o un entero entre 1 y 100: `ana@correo.es`, `ana@`, `https://easycode.es`, `easycode`, `42` y `420`.

    <?php
    $valores = ['ana@correo.es', 'ana@', 'https://easycode.es', 'easycode', '42', '420'];
    $rango = ['options' => ['min_range' => 1, 'max_range' => 100]];
    foreach ($valores as $v) {
        $email = filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
        $url = filter_var($v, FILTER_VALIDATE_URL) !== false;
        $entero = filter_var($v, FILTER_VALIDATE_INT, $rango) !== false;
        printf("%-20s email: %-3s url: %-3s entero 1-100: %s\n", $v, $email ? 'sí' : 'no', $url ? 'sí' : 'no', $entero ? 'sí' : 'no');
    }

**Salida:**

    ana@correo.es        email: sí url: no  entero 1-100: no
    ana@                 email: no  url: no  entero 1-100: no
    https://easycode.es  email: no  url: sí entero 1-100: no
    easycode             email: no  url: no  entero 1-100: no
    42                   email: no  url: no  entero 1-100: sí
    420                  email: no  url: no  entero 1-100: no

`filter_var` devuelve el valor si es válido y `false` si no, por eso se compara con `!== false`: el entero 0 sería válido pero se evaluaría como falso.

## Ejercicio 9. Leer y escribir ficheros

Crea un fichero de texto con tres líneas, añádele una cuarta, léelo línea a línea numerándolas, muestra su tamaño y bórralo al terminar.

    <?php
    $fichero = sys_get_temp_dir() . '/notas.txt';
    file_put_contents($fichero, "Primera línea\nSegunda línea\nTercera línea\n");
    file_put_contents($fichero, "Cuarta línea\n", FILE_APPEND);   // añade sin borrar

    $lineas = file($fichero, FILE_IGNORE_NEW_LINES);
    foreach ($lineas as $i => $linea) {
        echo ($i + 1) . ": $linea\n";
    }
    echo 'Tamaño: ' . filesize($fichero) . " bytes\n";
    unlink($fichero);
    echo file_exists($fichero) ? "Sigue existiendo\n" : "Fichero borrado\n";

**Salida:**

    1: Primera línea
    2: Segunda línea
    3: Tercera línea
    4: Cuarta línea
    Tamaño: 59 bytes
    Fichero borrado

`sys_get_temp_dir()` devuelve la carpeta temporal del sistema, donde PHP puede escribir sin problemas de permisos.

## Ejercicio 10. Información del entorno

Muestra la versión de PHP, el sistema operativo del servidor, el límite de memoria configurado, si está cargada la extensión `pdo_mysql` y la zona horaria activa.

    <?php
    echo 'Versión de PHP: ' . PHP_VERSION . "\n";
    echo 'Versión principal: ' . PHP_MAJOR_VERSION . "\n";
    echo 'Sistema operativo: ' . PHP_OS_FAMILY . "\n";
    echo 'Límite de memoria: ' . ini_get('memory_limit') . "\n";
    echo 'pdo_mysql: ' . (extension_loaded('pdo_mysql') ? 'cargada' : 'no cargada') . "\n";
    echo 'Zona horaria: ' . date_default_timezone_get() . "\n";

**Salida:**

    Versión de PHP: 8.3.6
    Versión principal: 8
    Sistema operativo: Linux
    Límite de memoria: -1
    pdo_mysql: cargada
    Zona horaria: Europe/Madrid

La salida depende del servidor donde se ejecute. Para ver toda la configuración está `phpinfo()`, que no debe dejarse en una web pública porque revela información útil para un atacante.

## Para seguir

- [Tema 3. Funciones](apuntesdwestema3.php) y [Tema 4. Arrays y cadenas](apuntesdwestema4.php).
- [Ejercicios resueltos de PHP](ejerciciosdwesphp.php) y [clases, herencia y fechas](ejerciciosdwesoopfechas.php).
- La referencia completa de cada función está en el [manual oficial de PHP](https://www.php.net/manual/es/).
