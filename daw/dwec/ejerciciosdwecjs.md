> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecjs.php](https://daw.easycode.es/ejerciciosdwecjs.php)

# Ejercicios de JavaScript: arrays, objetos, cadenas y funciones

Diez ejercicios para practicar el lenguaje, sin necesidad de página web: se pueden ejecutar con Node.js o en la consola del navegador. Intenta resolver cada uno antes de mirar la solución.

## Ejercicio 1. Sumar los pares

Dado un array de números, devuelve la suma de los pares.

    const numeros = [3, 8, 12, 5, 6, 7];
    const suma = numeros.filter(n => n % 2 === 0).reduce((acc, n) => acc + n, 0);
    console.log(suma);

**Resultado:**

    26

## Ejercicio 2. Transformar una lista

Dada la lista de precios sin IVA, obtén una lista con los precios con un 21 % de IVA, redondeados a dos decimales.

    const precios = [10, 24.5, 3.99];
    const conIva = precios.map(p => Number((p * 1.21).toFixed(2)));
    console.log(conIva);

**Resultado:**

    [ 12.1, 29.64, 4.83 ]

## Ejercicio 3. Ordenar objetos

Ordena a los alumnos por nota de mayor a menor y, si empatan, por nombre.

    const alumnos = [
      { nombre: 'Luis', nota: 7 },
      { nombre: 'Ana', nota: 9 },
      { nombre: 'Marta', nota: 7 },
      { nombre: 'Pablo', nota: 5 }
    ];
    alumnos.sort((a, b) => b.nota - a.nota || a.nombre.localeCompare(b.nombre));
    console.log(alumnos.map(a => a.nombre + ' (' + a.nota + ')').join(', '));

**Resultado:**

    Ana (9), Luis (7), Marta (7), Pablo (5)

`sort` modifica el array original. Para no cambiarlo, ordena una copia: `[...alumnos].sort(...)`. Sin función de comparación, `sort` ordena como texto: `[10, 9, 1].sort()` da `[1, 10, 9]`.

## Ejercicio 4. Agrupar y contar

Cuenta cuántas veces aparece cada palabra de una frase, sin distinguir mayúsculas.

    const frase = 'el gato y el perro y el pez';
    const cuenta = {};
    for (const palabra of frase.toLowerCase().split(' ')) {
      cuenta[palabra] = (cuenta[palabra] || 0) + 1;
    }
    console.log(cuenta);

**Resultado:**

    { el: 3, gato: 1, y: 2, perro: 1, pez: 1 }

## Ejercicio 5. Palíndromo

Escribe una función que diga si una frase es un palíndromo, ignorando espacios, mayúsculas y tildes.

    function esPalindromo(texto) {
      const limpio = texto
        .toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]/g, '');
      return limpio === [...limpio].reverse().join('');
    }
    console.log(esPalindromo('Dábale arroz a la zorra el abad'));
    console.log(esPalindromo('Esto no lo es'));

**Resultado:**

    true
    false

## Ejercicio 6. Desestructurar y propagar

Dado un usuario, crea una copia con la ciudad cambiada sin modificar el original, y muestra su nombre y ciudad.

    const usuario = { nombre: 'Ana', edad: 30, ciudad: 'Vigo' };
    const mudado = { ...usuario, ciudad: 'Lugo' };
    const { nombre, ciudad } = mudado;
    console.log(nombre, ciudad);
    console.log(usuario.ciudad);

**Resultado:**

    Ana Lugo
    Vigo

## Ejercicio 7. Un contador con closure

Crea una función `crearContador` que devuelva una función que, cada vez que se llama, aumenta y devuelve un contador privado.

    function crearContador(inicio = 0) {
      let cuenta = inicio;
      return () => ++cuenta;
    }
    const a = crearContador();
    const b = crearContador(10);
    console.log(a(), a(), a());
    console.log(b());

**Resultado:**

    1 2 3
    11

Cada llamada a `crearContador` crea su propia variable `cuenta`, a la que solo se puede acceder a través de la función devuelta. Eso es un *closure*.

## Ejercicio 8. Quitar duplicados

Elimina los elementos repetidos de un array conservando el orden de aparición.

    const datos = [3, 1, 3, 2, 1, 4];
    const unicos = [...new Set(datos)];
    console.log(unicos);

**Resultado:**

    [ 3, 1, 2, 4 ]

## Ejercicio 9. Manejar errores

Escribe una función que convierta un texto JSON en objeto y devuelva `null` si el texto no es válido.

    function leerJson(texto) {
      try {
        return JSON.parse(texto);
      } catch (e) {
        return null;
      }
    }
    console.log(leerJson('{"a": 1}'));
    console.log(leerJson('{a: 1}'));

**Resultado:**

    { a: 1 }
    null

## Ejercicio 10. Promesas en orden

Simula dos peticiones que tardan tiempos distintos y espera a las dos con `Promise.all`, mostrando los resultados en el orden en que se pidieron, no en el que terminaron.

    const espera = (ms, valor) => new Promise(res => setTimeout(() => res(valor), ms));

    async function main() {
      const resultados = await Promise.all([
        espera(80, 'lenta'),
        espera(10, 'rápida')
      ]);
      console.log(resultados);
    }
    main();

**Resultado:**

    [ 'lenta', 'rápida' ]

## Para seguir practicando

- Reescribe el ejercicio 4 con `reduce`.
- Haz el ejercicio 3 pero ordenando por nota ascendente.
- Añade al ejercicio 5 la entrada de un número: ¿es capicúa?
- Haz que el ejercicio 7 admita también «restar» y «reiniciar».

## Para ampliar

- [Fundamentos de JavaScript](apuntesdwecfundamentos.php)
- [Ejercicios del tema 2](ejerciciosdwecud2.php)
- [Ejercicios del tema 3](ejerciciosdwecud3.php)
- [Índice de DWEC](indexdwec.php)

<span class="small">Ejercicios originales. Cada solución se ejecutó con Node.js 22 al escribir la página; el lenguaje es el mismo que en el navegador, salvo lo que depende del DOM.</span>
