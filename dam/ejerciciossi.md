> Versión web con la teoría y el resto de la materia: [https://dam.easycode.es/ejerciciossi.php](https://dam.easycode.es/ejerciciossi.php)

# Ejercicios de Sistemas informáticos resueltos

Catorce ejercicios con la solución explicada paso a paso, en tres bloques: representación de la información, redes IPv4 y Linux. Los cálculos se han comprobado con Python y los comandos se han ejecutado en una terminal Linux real. Intenta cada uno antes de abrir la solución.

## Bloque 1. Representación de la información

### Ejercicio 1. De decimal a binario

Convierte 200 y 77 a binario.

**Solución**

Se divide entre 2 y se toman los restos de abajo arriba:

    200 / 2 = 100 resto 0
    100 / 2 =  50 resto 0
     50 / 2 =  25 resto 0
     25 / 2 =  12 resto 1
     12 / 2 =   6 resto 0
      6 / 2 =   3 resto 0
      3 / 2 =   1 resto 1
      1 / 2 =   0 resto 1   → 200 = 11001000

    77 = 64 + 8 + 4 + 1   → 77 = 1001101 (01001101 con 8 bits)

El segundo método, sumar potencias de 2 (128, 64, 32, 16, 8, 4, 2, 1), suele ser más rápido con números pequeños.

### Ejercicio 2. De binario a decimal y a hexadecimal

Escribe 11001010 en decimal y en hexadecimal.

**Solución**

    Decimal: 128 + 64 + 8 + 2 = 202

    Hexadecimal: se agrupan los bits de 4 en 4
    1100 | 1010
      12 |   10
       C |    A   → 0xCA

Cada cifra hexadecimal equivale exactamente a 4 bits, por eso la conversión entre binario y hexadecimal es directa.

### Ejercicio 3. Hexadecimal en colores

El color `#7FB6FF` se escribe en hexadecimal. ¿Cuánto valen en decimal la componente roja (7F) y la verde (B6)?

**Solución**

    7F = 7·16 + 15 = 127   (01111111)
    B6 = 11·16 + 6 = 182   (10110110)

Cada componente va de 00 a FF, es decir, de 0 a 255: un byte por color.

### Ejercicio 4. Complemento a dos

Representa −20 en complemento a dos con 8 bits.

**Solución**

    1. 20 en binario:          00010100
    2. Se invierten los bits:   11101011
    3. Se suma 1:               11101100   → −20

Comprobación: con 8 bits el primer bit vale −128, así que −128 + 64 + 32 + 8 + 4 = −20.

### Ejercicio 5. Capacidad y tamaños

¿Cuántos valores distintos caben en 12 bits? ¿Cuántos bytes ocupa la palabra «Educación» en UTF-8? ¿Cuánto ocupa sin comprimir una foto de 4000 × 3000 píxeles con 3 bytes por píxel?

**Solución**

    12 bits: 2^12 = 4096 valores (de 0 a 4095)

    «Educación»: 9 caracteres, pero la «ó» ocupa 2 bytes en UTF-8 → 10 bytes

    Foto: 4000 × 3000 × 3 = 36.000.000 bytes
          36.000.000 / 1024 / 1024 ≈ 34,3 MiB

Por eso las fotos se guardan comprimidas en JPEG: el mismo archivo suele ocupar entre 3 y 8 MB.

## Bloque 2. Redes IPv4

### Ejercicio 6. Red, difusión y rango

¿Cuál es la dirección de red, la de difusión y el rango de equipos de `172.16.45.130/20`?

**Solución**

    /20 → máscara 255.255.240.0
    El tercer octeto es el que se reparte: 256 − 240 = 16, así que las redes van de 16 en 16 (0, 16, 32, 48…)
    45 está entre 32 y 47

    Red:       172.16.32.0
    Difusión:  172.16.47.255
    Equipos:   172.16.32.1 a 172.16.47.254 (4094 direcciones)

### Ejercicio 7. Dividir en subredes iguales

Divide `10.0.0.0/24` en 8 subredes iguales.

**Solución**

    8 subredes = 2^3 → se toman 3 bits más: /24 + 3 = /27 (255.255.255.224)
    Cada subred tiene 2^5 = 32 direcciones (30 equipos)

    10.0.0.0/27    10.0.0.32/27   10.0.0.64/27   10.0.0.96/27
    10.0.0.128/27  10.0.0.160/27  10.0.0.192/27  10.0.0.224/27

### Ejercicio 8. Equipos por red

¿Cuántos equipos admite una red /28?

**Solución**

    Bits de equipo: 32 − 28 = 4
    2^4 = 16 direcciones − 2 (red y difusión) = 14 equipos

### Ejercicio 9. ¿Están en la misma red?

Dos equipos tienen las direcciones `192.168.1.130/26` y `192.168.1.200/26`. ¿Pueden comunicarse sin router?

**Solución**

    /26 → bloques de 64 en el último octeto: 0, 64, 128, 192
    130 está en la red 192.168.1.128 (difusión .191)
    200 está en la red 192.168.1.192 (difusión .255)

No: están en redes distintas, así que necesitan una puerta de enlace que las conecte.

### Ejercicio 10. Reparto con VLSM

Reparte `192.168.5.0/24` entre tres departamentos de 100, 50 y 20 equipos, sin desperdiciar más de lo necesario.

**Solución**

Se asigna primero la red más grande y se elige para cada una la máscara más pequeña que tenga sitio (equipos + 2):

    Departamento  Necesita  Máscara                 Red               Equipos útiles
    100 equipos   102       /25 (255.255.255.128)   192.168.5.0/25    .1 a .126   (126)
     50 equipos    52       /26 (255.255.255.192)   192.168.5.128/26  .129 a .190 (62)
     20 equipos    22       /27 (255.255.255.224)   192.168.5.192/27  .193 a .222 (30)

    Libre: 192.168.5.224/27

Si se hubieran repartido en orden contrario, las redes pequeñas romperían los bloques y la de 100 equipos no cabría alineada.

## Bloque 3. Linux

### Ejercicio 11. Crear una estructura de carpetas

Crea con un solo comando la carpeta `web` con las subcarpetas `css`, `js` e `img`.

**Solución**

    $ mkdir -p web/{css,js,img}
    $ ls web
    css  img  js

`-p` crea las carpetas intermedias que falten, y las llaves generan las tres rutas.

### Ejercicio 12. Permisos en octal

Deja el archivo `informe.txt` legible y modificable por su dueño, solo legible por el grupo y sin permisos para el resto.

**Solución**

    $ chmod 640 informe.txt
    $ ls -l informe.txt
    -rw-r----- ...

    6 = 4 (r) + 2 (w)   dueño
    4 = 4 (r)           grupo
    0                   otros

La forma simbólica equivalente es `chmod u=rw,g=r,o= informe.txt`.

### Ejercicio 13. Contar y filtrar

En un archivo `usuarios.txt` con líneas como `ana:x:1001`, cuenta las líneas, cuenta cuántas contienen «x:100» y muestra los nombres ordenados.

**Solución**

    $ wc -l < usuarios.txt
    3
    $ grep -c "x:100" usuarios.txt
    2
    $ cut -d: -f1 usuarios.txt | sort
    ana
    luis
    root

`cut -d: -f1` corta por los dos puntos y se queda con el primer campo. La tubería `|` pasa la salida de un comando al siguiente.

### Ejercicio 14. Un script que crea una carpeta

Escribe un script que reciba un nombre de carpeta, compruebe que se ha indicado exactamente uno y que no existe ya, la cree y muestre un mensaje.

**Solución**

    #!/bin/bash
    # Uso: ./crear.sh nombre_de_carpeta
    if [ $# -ne 1 ]; then
      echo "Uso: $0 nombre_de_carpeta"
      exit 1
    fi
    if [ -e "$1" ]; then
      echo "Ya existe $1"
      exit 2
    fi
    mkdir -p "$1" && echo "Carpeta $1 creada"

    $ chmod u+x crear.sh
    $ ./crear.sh
    Uso: ./crear.sh nombre_de_carpeta
    $ ./crear.sh proyecto
    Carpeta proyecto creada
    $ ./crear.sh proyecto
    Ya existe proyecto

`$#` es el número de argumentos y `$1` el primero. Las comillas en `"$1"` evitan problemas con nombres que tengan espacios.

## Para ampliar

- [Representación de la información](apuntessirepresentacion.php)
- [Redes: direcciones IP, máscaras y subredes](apuntessiredes.php), con calculadora
- [Linux: terminal, ficheros y permisos](apuntessilinux.php)
