> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwesfuncpredef.php](https://daw.easycode.es/ejerciciosdwesfuncpredef.php)

# Funciones Predefinidas



### 1. Escribe un script PHP que detecte y muestre el navegador que usa el cliente.

#### Código:


    ?&gt;

    echo $_SERVER["HTTP_USER_AGENT"];

    ?&gt;

------------------------------------------------------------------------





[Volver ▲](#Volver)





### 2. Escribe un script PHP que muestre la IP del cliente, la IP del servidor y el nombre del fichero que se está visualizando (xxxxx.php)

#### Código:


    ?&gt;

    echo "IP del cliente: ";
        echo $_SERVER["REMOTE_ADDR"] . "<br>";

    echo "IP del servidor: ";
        echo $_SERVER["SERVER_ADDR"] . "<br>";

    echo "Nombre del fichero: ";
        echo $_SERVER["PHP_SELF"];

    ?&gt;

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 3. Escribe un script PHP que, dada la dirección de la propia página en el navegador, muestre de forma separada: a. Protocolo b. Nombre del host c. Path de la página en el servidor

#### Código:


    &lt;?php

    $dire = 'http://localhost/proyecto/index.php';

        echo parse_url($dire,PHP_URL_SCHEME) . "<br>";
        echo parse_url($dire,PHP_URL_HOST) . "<br>";
        echo parse_url($dire,PHP_URL_PATH) . "<br>";

    ?&gt;

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 4. Escribe un script PHP que muestre por pantalla una tabla como la siguiente: Pepe López 1300\$ Juan Ortega 1500\$ Diana Montenegro 1200\$ Los valores del salario deben ser variables enteras cuyo valor ha sido asignado previamente.

#### Código:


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

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 5. Escribe un script PHP para redirigir al usuario a una página web diferente

#### Código:


    &lt;?php

    header('Location: https://daw.easycode.es');

    ?&gt;

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 6. Escribe un script PHP que cuente el número de líneas en el fichero PHP actual. PISTA: almacena el nombre del fichero y busca una función que cuente el número de líneas en un fichero.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Funciones</title>
    </head>
    <body>
    &lt;?php
        
        $nom_fichero = "./Ejercicio6.php";

        $lineas = count(file($nom_fichero));

        echo "Numero de lineas: $lineas";

        //Otra forma:
        echo "<br>";

        echo count(file(__FILE__));

    ?&gt;
    </body>
    </html>

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 7. Escribe un script PHP que muestre solamente la versión de PHP (no utilizar phpinfo())

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Funciones</title>
    </head>
    <body>
    &lt;?php
        
        $nombre_version = phpversion();
        echo $nombre_version;

    ?&gt;
    </body>
    </html>

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 8. Escribe un programa PHP que escriba el último error que ha ocurrido. PISTA: forzar error previamente

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Funciones</title>
    </head>
    <body>
    &lt;?php
        
        echo $a;

        print_r(error_get_last());
        
    ?&gt;
    </body>
    </html>

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 9. Escribe un programa PHP que muestre la URL introducida completamente EJEMPLO: http://localhost/prueba.php

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Funciones</title>
    </head>
    <body>
    &lt;?php
        
        $url = "http:/" . $_SERVER['REQUEST_URI'];

        echo $url;
        
    ?&gt;
    </body>
    </html>

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)





### 10. Escribe un script PHP que muestre el propietario del script en ejecución EJEMPLO: Propietario del script actual: Carlos

#### Código:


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

------------------------------------------------------------------------





[Volver ▲](#volver%20arriba)
