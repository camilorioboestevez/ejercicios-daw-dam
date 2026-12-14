> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwesphp.php](https://daw.easycode.es/ejerciciosdwesphp.php)

# Ejercicios resueltos de PHP

Doce ejercicios que siguen el orden de los [apuntes de DWES](indexdwes.php). Intenta resolverlos antes de abrir la solución: se aprende mucho más equivocándose. Todas las soluciones se han ejecutado con PHP 8.3 y el resultado que se muestra es el real.

Para probarlos en tu ordenador, guarda cada solución en un archivo `.php` y ejecútalo con `php archivo.php` o ábrelo desde un servidor local.



## Ejercicio 1. Datos personales y mayoría de edad

Guarda tu nombre y tu edad en variables y muestra una frase que diga si eres mayor de edad.

Ver solución

    <?php
    $nombre = "Lucía";
    $edad = 17;
    $esMayor = $edad >= 18;
    echo "$nombre tiene $edad años y " . ($esMayor ? "es mayor de edad." : "es menor de edad.") . "\n";

**Resultado:**

    Lucía tiene 17 años y es menor de edad.





## Ejercicio 2. Precio final con IVA y descuento

Un producto cuesta 80 €. Aplica un descuento del 10 % y después un IVA del 21 %. Muestra el precio con dos decimales.

Ver solución

    <?php
    const IVA = 0.21;
    $precio = 80;
    $conDescuento = $precio * (1 - 0.10);
    $final = $conDescuento * (1 + IVA);
    echo "Precio final: " . number_format($final, 2, ",", ".") . " €\n";

**Resultado:**

    Precio final: 87,12 €





## Ejercicio 3. Tabla de multiplicar

Muestra la tabla de multiplicar del 7 con un bucle `for`.

Ver solución

    <?php
    $n = 7;
    for ($i = 1; $i <= 10; $i++) {
        echo "$n x $i = " . $n * $i . "\n";
    }

**Resultado:**

    7 x 1 = 7
    7 x 2 = 14
    7 x 3 = 21
    7 x 4 = 28
    7 x 5 = 35
    7 x 6 = 42
    7 x 7 = 49
    7 x 8 = 56
    7 x 9 = 63
    7 x 10 = 70





## Ejercicio 4. Suma de los pares del 1 al 100

Calcula la suma de todos los números pares entre 1 y 100.

Ver solución

    <?php
    $suma = 0;
    for ($i = 2; $i <= 100; $i += 2) {
        $suma += $i;
    }
    echo "Suma: $suma\n";

**Resultado:**

    Suma: 2550





## Ejercicio 5. FizzBuzz

Escribe los números del 1 al 20. En los múltiplos de 3 escribe «Fizz», en los de 5 «Buzz» y en los de ambos «FizzBuzz».

Ver solución

    <?php
    for ($i = 1; $i <= 20; $i++) {
        $salida = "";
        if ($i % 3 == 0) $salida .= "Fizz";
        if ($i % 5 == 0) $salida .= "Buzz";
        echo ($salida === "" ? $i : $salida), " ";
    }
    echo "\n";

**Resultado:**

    1 2 Fizz 4 Buzz Fizz 7 8 Fizz Buzz 11 Fizz 13 14 FizzBuzz 16 17 Fizz 19 Buzz





## Ejercicio 6. Números primos

Escribe la función `esPrimo(int $n): bool` y úsala para listar los primos hasta 50.

Ver solución

    <?php
    function esPrimo(int $n): bool {
        if ($n < 2) return false;
        for ($i = 2; $i * $i <= $n; $i++) {
            if ($n % $i == 0) return false;
        }
        return true;
    }
    $primos = array_filter(range(1, 50), "esPrimo");
    echo implode(", ", $primos), "\n";

**Resultado:**

    2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47





## Ejercicio 7. Estadísticas de notas

Dado un array de notas, calcula la media, la nota más alta y cuántas notas aprueban (5 o más).

Ver solución

    <?php
    $notas = [4.5, 7, 9.25, 5, 3, 8];
    $media = array_sum($notas) / count($notas);
    $aprobados = count(array_filter($notas, fn($n) => $n >= 5));
    printf("Media: %.2f | Máxima: %s | Aprobados: %d de %d\n", $media, max($notas), $aprobados, count($notas));

**Resultado:**

    Media: 6.12 | Máxima: 9.25 | Aprobados: 4 de 6





## Ejercicio 8. Contar palabras

Cuenta cuántas veces aparece cada palabra de una frase, sin distinguir mayúsculas.

Ver solución

    <?php
    $frase = "el gato y el perro y el pez";
    $cuenta = array_count_values(explode(" ", mb_strtolower($frase)));
    arsort($cuenta);
    foreach ($cuenta as $palabra => $veces) {
        echo "$palabra: $veces\n";
    }

**Resultado:**

    el: 3
    y: 2
    gato: 1
    perro: 1
    pez: 1





## Ejercicio 9. Palíndromo

Escribe una función que diga si una frase es un palíndromo, ignorando espacios, tildes y mayúsculas.

Ver solución

    <?php
    function esPalindromo(string $texto): bool {
        $t = mb_strtolower($texto);
        $t = strtr($t, ["á" => "a", "é" => "e", "í" => "i", "ó" => "o", "ú" => "u"]);
        $t = preg_replace('/[^a-z0-9]/', "", $t);
        return $t === strrev($t);
    }
    var_dump(esPalindromo("Anita lava la tina"));
    var_dump(esPalindromo("Dábale arroz a la zorra el abad"));
    var_dump(esPalindromo("Esto no lo es"));

**Resultado:**

    bool(true)
    bool(true)
    bool(false)





## Ejercicio 10. Ordenar productos por precio

Ordena una lista de productos (arrays asociativos) por precio de menor a mayor y muéstralos.

Ver solución

    <?php
    $productos = [
        ["nombre" => "Monitor", "precio" => 139.0],
        ["nombre" => "Ratón", "precio" => 12.5],
        ["nombre" => "Teclado", "precio" => 24.9],
    ];
    usort($productos, fn($a, $b) => $a["precio"] <=> $b["precio"]);
    foreach ($productos as $p) {
        echo $p["nombre"], ": ", number_format($p["precio"], 2), " €\n";
    }

**Resultado:**

    Ratón: 12.50 €
    Teclado: 24.90 €
    Monitor: 139.00 €





## Ejercicio 11. Validar un formulario

Escribe una función `validar(array $datos): array` que devuelva los errores de un formulario con nombre, correo y edad (0 a 120).

Ver solución

    <?php
    function validar(array $d): array {
        $errores = [];
        if (trim($d["nombre"] ?? "") === "") $errores[] = "Falta el nombre";
        if (!filter_var($d["email"] ?? "", FILTER_VALIDATE_EMAIL)) $errores[] = "Correo no válido";
        $edad = filter_var($d["edad"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 120]]);
        if ($edad === false) $errores[] = "Edad fuera de rango";
        return $errores;
    }
    echo count(validar(["nombre" => "Ana", "email" => "ana@correo.es", "edad" => "30"])), " errores\n";
    echo implode("; ", validar(["nombre" => " ", "email" => "ana@", "edad" => "300"])), "\n";

**Resultado:**

    0 errores
    Falta el nombre; Correo no válido; Edad fuera de rango





## Ejercicio 12. Agenda con PDO

Con SQLite en memoria, crea una tabla `contactos`, inserta tres contactos con consultas preparadas, busca los que empiezan por una letra y borra uno.

Ver solución

    <?php
    $pdo = new PDO("sqlite::memory:", null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("CREATE TABLE contactos (id INTEGER PRIMARY KEY AUTOINCREMENT, nombre TEXT NOT NULL, telefono TEXT)");
    $ins = $pdo->prepare("INSERT INTO contactos (nombre, telefono) VALUES (?, ?)");
    foreach ([["Ana", "600111222"], ["Alberto", "600333444"], ["Berta", "600555666"]] as $c) {
        $ins->execute($c);
    }
    $busca = $pdo->prepare("SELECT nombre, telefono FROM contactos WHERE nombre LIKE :p ORDER BY nombre");
    $busca->execute([":p" => "A%"]);
    foreach ($busca as $f) {
        echo $f["nombre"], ": ", $f["telefono"], "\n";
    }
    $pdo->prepare("DELETE FROM contactos WHERE nombre = ?")->execute(["Berta"]);
    echo "Quedan ", $pdo->query("SELECT COUNT(*) FROM contactos")->fetchColumn(), " contactos\n";

**Resultado:**

    Alberto: 600333444
    Ana: 600111222
    Quedan 2 contactos



## Para seguir

- [Tema 5. Formularios](apuntesdwestema5.php) y [Tema 6. Bases de datos con PDO](apuntesdwestema6.php).
- [Ejercicios de funciones predefinidas](ejerciciosdwesfuncpredef.php).
