> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecud3.php](https://daw.easycode.es/ejerciciosdwecud3.php)

# Ejercicios Tema 3: fechas, cadenas y ventanas

Ejercicios resueltos con los objetos `Date`, `Math` y `String`, temporizadores y ventanas del navegador. Pulsa **Ejecutar** para probar cada uno. Los de ventanas necesitan que el navegador permita las ventanas emergentes de esta web. La teoría está en [Fundamentos de JavaScript](apuntesdwecfundamentos.php) y [objetos del navegador](apuntesdwecbom.php).

## Parte 1: fechas, números aleatorios y cadenas



### 1. Escribe la fecha y la hora actuales con el formato «Hoy es martes, 5 de enero de 2013 y son las 14:32 horas».

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Fecha y hora en texto</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Fecha actual</h1>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    const DIAS = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    const MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
                   'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    const ahora = new Date();
    const hh = String(ahora.getHours()).padStart(2, '0');
    const mm = String(ahora.getMinutes()).padStart(2, '0');
    mostrar('Hoy es ' + DIAS[ahora.getDay()] + ', ' + ahora.getDate() + ' de ' + MESES[ahora.getMonth()] +
            ' de ' + ahora.getFullYear() + ' y son las ' + hh + ':' + mm + ' horas.');
    </script>
    </body>
    </html>





### 2. Pide un nombre y dos apellidos y muestra cuánto tiempo se ha tardado en escribirlos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Tiempo en escribir</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Cronómetro</h1><button id='go'>Empezar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const inicio = Date.now();               // milisegundos desde 1970
      const nombre = prompt('Nombre');
      const ap1 = prompt('Primer apellido');
      const ap2 = prompt('Segundo apellido');
      if ([nombre, ap1, ap2].includes(null)) return mostrar('Cancelado');
      const segundos = Math.round((Date.now() - inicio) / 1000);
      mostrar('En escribir ' + nombre + ' ' + ap1 + ' ' + ap2 + ' has tardado ' + segundos + ' segundos.');
    });
    </script>
    </body>
    </html>





### 3. Pide un mes y un año y muestra su calendario. Como nivel avanzado, en forma de tabla con los fines de semana sombreados.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Calendario de un mes</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Calendario</h1>
    <label>Mes <select id="mes"></select></label>
    <label>Año <input id="anio" type="number" value="2026"></label>
    <button id="go">Mostrar</button>
    <script>
    const DIAS = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    const MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
                   'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    const selMes = document.getElementById('mes');
    MESES.forEach((m, i) => selMes.add(new Option(m, i)));
    selMes.value = new Date().getMonth();

    document.getElementById('go').addEventListener('click', () => {
      const mes = Number(selMes.value), anio = Number(document.getElementById('anio').value);
      const diasDelMes = new Date(anio, mes + 1, 0).getDate();     // día 0 del mes siguiente = último de este
      const primero = (new Date(anio, mes, 1).getDay() + 6) % 7;   // 0 = lunes

      const tabla = document.createElement('table');
      tabla.createCaption().textContent = MESES[mes].toUpperCase() + ' ' + anio;
      const cab = tabla.insertRow();
      for (const d of ['L', 'M', 'X', 'J', 'V', 'S', 'D']) cab.insertCell().textContent = d;

      let fila = tabla.insertRow();
      for (let i = 0; i < primero; i++) fila.insertCell();          // huecos antes del día 1
      for (let dia = 1; dia <= diasDelMes; dia++) {
        if (fila.cells.length === 7) fila = tabla.insertRow();
        const td = fila.insertCell();
        td.textContent = dia;
        if (fila.cells.length >= 6) td.style.background = '#fee2e2';   // sábado y domingo
      }
      document.getElementById('zona').replaceChildren(tabla);
    });
    </script>
    </body>
    </html>





### 4. Pide una fecha de nacimiento y calcula cuántos días han pasado hasta hoy.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Días vividos</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Días de vida</h1>
    <label>Fecha de nacimiento <input id="f" type="date" value="2000-01-01"></label> <button id="go">Calcular</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const valor = document.getElementById('f').value;
      if (!valor) return mostrar('Elige una fecha');
      const [a, m, d] = valor.split('-').map(Number);
      const nacimiento = new Date(a, m - 1, d);
      const hoy = new Date();
      hoy.setHours(0, 0, 0, 0);
      const dias = Math.round((hoy - nacimiento) / 86400000);   // 86.400.000 ms tiene un día
      mostrar(dias >= 0 ? 'Tienes ' + dias + ' días de vida.' : 'Esa fecha todavía no ha llegado');
    });
    </script>
    </body>
    </html>





### 5. Pide una fecha y muestra las fechas que caen 30, 60 y 90 días después.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Sumar días a una fecha</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Dentro de 30, 60 y 90 días</h1>
    <input id="f" type="date" value="2026-12-15"> <button id="go">Calcular</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      limpiar();
      const [a, m, d] = document.getElementById('f').value.split('-').map(Number);
      for (const dias of [30, 60, 90]) {
        // Date ajusta solo los desbordamientos: el día 45 de enero pasa a ser 14 de febrero
        const nueva = new Date(a, m - 1, d + dias);
        mostrar('+' + dias + ' días: ' + nueva.toLocaleDateString('es-ES'));
      }
    });
    </script>
    </body>
    </html>





### 6. Pide tres nombres con sus edades e indica quién es el mayor.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>El de más edad</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>¿Quién es el mayor?</h1>
    <p><input id="n1" value="Ana"> <input id="e1" type="number" value="31"></p>
    <p><input id="n2" value="Luis"> <input id="e2" type="number" value="45"></p>
    <p><input id="n3" value="Marta"> <input id="e3" type="number" value="28"></p>
    <button id="go">Comprobar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      let nombreMayor = '', edadMayor = -Infinity;
      for (let i = 1; i <= 3; i++) {
        const edad = Number(document.getElementById('e' + i).value);
        if (edad > edadMayor) {
          edadMayor = edad;
          nombreMayor = document.getElementById('n' + i).value;
        }
      }
      mostrar('El mayor es ' + nombreMayor + ', con ' + edadMayor + ' años');
    });
    </script>
    </body>
    </html>





### 7. Genera un número aleatorio entre 1 y 49.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Aleatorio del 1 al 49</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Bola</h1><button id='go'>Sacar bola</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      mostrar(Math.floor(Math.random() * 49) + 1);
    });
    </script>
    </body>
    </html>





### 8. Genera tres números aleatorios distintos entre 1 y 49 sin usar arrays.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Tres aleatorios distintos</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Tres bolas</h1><button id='go'>Sacar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    const bola = () => Math.floor(Math.random() * 49) + 1;

    document.getElementById('go').addEventListener('click', () => {
      const a = bola();
      let b = bola();
      while (b === a) b = bola();                 // repetimos hasta que sea distinto
      let c = bola();
      while (c === a || c === b) c = bola();
      mostrar(a + ', ' + b + ', ' + c);
    });
    </script>
    </body>
    </html>





### 9. Escribe al azar los 14 resultados de una quiniela (1, X o 2).

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Quiniela aleatoria</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Quiniela</h1><button id='go'>Otra quiniela</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    function quiniela() {
      limpiar();
      for (let partido = 1; partido <= 14; partido++) {
        const r = Math.floor(Math.random() * 3);          // 0, 1 o 2 con la misma probabilidad
        mostrar(String(partido).padStart(2) + '.  ' + ['1', 'X', '2'][r]);
      }
    }
    quiniela();
    document.getElementById('go').addEventListener('click', quiniela);
    </script>
    </body>
    </html>





### 10. Repite la quiniela con probabilidades distintas: un 50 % para el 1, un 40 % para la X y un 10 % para el 2.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Quiniela con probabilidades</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Quiniela ponderada</h1><button id='go'>Otra quiniela</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    function signo() {
      const r = Math.random();     // número entre 0 y 1
      if (r < 0.5) return '1';     // de 0 a 0,5: 50 %
      if (r < 0.9) return 'X';     // de 0,5 a 0,9: 40 %
      return '2';                  // de 0,9 a 1: 10 %
    }
    function quiniela() {
      limpiar();
      for (let p = 1; p <= 14; p++) mostrar(String(p).padStart(2) + '.  ' + signo());
    }
    quiniela();
    document.getElementById('go').addEventListener('click', quiniela);
    </script>
    </body>
    </html>





### 11. Pide nombre y apellidos y guárdalos en mayúsculas en la misma variable.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Pasar a mayúsculas</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Mayúsculas</h1>
    <input id="t" value="Lucía Pérez Gómez"> <button id="go">Convertir</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      let nombre = document.getElementById('t').value;
      nombre = nombre.toUpperCase();              // los textos no cambian: se reasigna el nuevo
      mostrar(nombre);
    });
    </script>
    </body>
    </html>





### 12. Muestra un texto con un guion entre cada carácter («ana luz» → «a-n-a- -l-u-z») sin usar `replace`.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Guiones entre caracteres</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Separar con guiones</h1>
    <input id="t" value="ana luz"> <button id="go">Separar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const texto = document.getElementById('t').value;
      let resultado = '';
      for (let i = 0; i < texto.length; i++) {
        resultado += texto.charAt(i);
        if (i < texto.length - 1) resultado += '-';
      }
      mostrar(resultado);
    });
    </script>
    </body>
    </html>





### 13. Cuenta cuántas vocales tiene un texto.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Contar vocales</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Vocales</h1>
    <input id="t" size="40" value="Programar es divertido"> <button id="go">Contar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const texto = document.getElementById('t').value.toLowerCase();
      let total = 0;
      for (const c of texto) {
        if ('aeiouáéíóúü'.includes(c)) total++;
      }
      mostrar('"' + document.getElementById('t').value + '" tiene ' + total + ' vocales');
    });
    </script>
    </body>
    </html>





### 14. Pide un texto y un número del 1 al 5 (a, e, i, o, u) y cuenta cuántas veces aparece esa vocal, con el menor número posible de `if` o `switch`.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Contar una vocal</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>¿Cuántas veces aparece?</h1>
    <input id="t" size="30" value="Hola, Inés, ¿vienes hoy?">
    <select id="n"><option>1</option><option>2</option><option selected>3</option><option>4</option><option>5</option></select>
    <button id="go">Contar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const texto = document.getElementById('t').value.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '');      // quita tildes: í cuenta como i
      const vocal = 'aeiou'.charAt(Number(document.getElementById('n').value) - 1);   // sin ningún if
      const veces = texto.split(vocal).length - 1;
      mostrar(veces + ' es el número de veces que aparece la vocal ' + vocal);
    });
    </script>
    </body>
    </html>





### 15. Extrae el texto que hay entre paréntesis. Si no hay «(», muestra una cadena vacía; si hay «(» pero no «)», muestra desde el paréntesis hasta el final.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Texto entre paréntesis</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Entre paréntesis</h1>
    <input id="t" size="30" value="Rosa (Vigo) Pérez"> <button id="go">Extraer</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const texto = document.getElementById('t').value;
      const abre = texto.indexOf('(');
      let resultado = '';
      if (abre !== -1) {
        const cierra = texto.indexOf(')', abre);
        resultado = cierra === -1 ? texto.substring(abre + 1) : texto.substring(abre + 1, cierra);
      }
      mostrar('"' + resultado + '"');
    });
    </script>
    </body>
    </html>





### 16. Muestra un texto al revés: «ana luz» → «zul ana».

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Texto al revés</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Al revés</h1>
    <input id="t" value="ana luz"> <button id="go">Girar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const texto = document.getElementById('t').value;
      let reves = '';
      for (let i = texto.length - 1; i >= 0; i--) reves += texto.charAt(i);
      mostrar(reves);
    });
    </script>
    </body>
    </html>





### 17. Indica si un texto es un palíndromo, es decir, si se lee igual en ambos sentidos sin contar espacios, tildes ni mayúsculas (como «Anita lava la tina»).

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>¿Es un palíndromo?</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Palíndromos</h1>
    <input id="t" size="40" value="Anita lava la tina"> <button id="go">Comprobar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const original = document.getElementById('t').value;
      // Normalizamos: minúsculas, sin tildes y solo letras o números
      const limpio = original.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9ñ]/g, '');
      const reves = limpio.split('').reverse().join('');
      mostrar('"' + original + '" ' + (limpio !== '' && limpio === reves ? 'es' : 'no es') + ' un palíndromo');
    });
    </script>
    </body>
    </html>





### 18. Reescribe el cálculo de la letra del DNI usando los métodos de String.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Letra del DNI con String</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Letra del DNI</h1>
    <input id="t" value="12345678" maxlength="8"> <button id="go">Calcular</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const texto = document.getElementById('t').value.trim();
      // padStart rellena con ceros a la izquierda; charAt elige la letra por posición
      if (!/^\d{1,8}$/.test(texto)) return mostrar('Escribe entre 1 y 8 dígitos');
      const letra = 'TRWAGMYFPDXBNJZSQVHLCKE'.charAt(Number(texto) % 23);
      mostrar(texto.padStart(8, '0') + letra);
    });
    </script>
    </body>
    </html>





### 19. Muestra todas las propiedades del objeto `screen` con su valor.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Propiedades de screen</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Tu pantalla</h1>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    // for...in recorre las propiedades del objeto, incluidas las heredadas
    for (const propiedad in screen) {
      const valor = screen[propiedad];
      if (typeof valor !== 'function' && typeof valor !== 'object') mostrar(propiedad + ': ' + valor);
    }
    mostrar('orientation.type: ' + (screen.orientation ? screen.orientation.type : 'no disponible'));
    </script>
    </body>
    </html>



## Parte 2: temporizadores y ventanas



### 1. Pregunta con `confirm()` si se quiere entrar en la página y, si la respuesta es no, redirige a otra web con `location`.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Confirmar la entrada</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Bienvenida</h1><button id='go'>Entrar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      if (confirm('¿Quieres entrar en la página?')) {
        mostrar('¡Bienvenido!');
      } else {
        // assign añade la nueva página al historial; replace no lo haría
        location.assign('https://easycode.es/');
      }
    });
    </script>
    </body>
    </html>





### 2. Avisa al usuario cada 10 segundos de que han pasado otros 10 segundos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Aviso cada 10 segundos</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Temporizador</h1><button id='parar' class='sec'>Parar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    let segundos = 0;
    mostrar('Empieza la cuenta…');
    // setInterval repite la función cada 10.000 ms y devuelve un identificador para pararlo
    const id = setInterval(() => {
      segundos += 10;
      mostrar('Han pasado ' + segundos + ' segundos');
    }, 10000);
    document.getElementById('parar').addEventListener('click', () => {
      clearInterval(id);
      mostrar('Parado');
    });
    </script>
    </body>
    </html>





### 3. Redirige a otra página a los 20 segundos de entrar, mostrando una cuenta atrás.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Redirección con cuenta atrás</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Te vamos a llevar a easycode</h1>
    <p>Quedan <strong id="cuenta">20</strong> segundos. <button id="cancelar" class="sec">Cancelar</button></p>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    let quedan = 20;
    const cuenta = document.getElementById('cuenta');
    const intervalo = setInterval(() => cuenta.textContent = --quedan, 1000);
    const redireccion = setTimeout(() => location.href = 'https://easycode.es/', 20000);

    document.getElementById('cancelar').addEventListener('click', () => {
      clearInterval(intervalo);
      clearTimeout(redireccion);       // anula la redirección programada
      mostrar('Redirección cancelada');
    });
    </script>
    </body>
    </html>





### 4. Pide un nombre y, a los 10 segundos, abre una ventana nueva con fondo rojo que muestre ese nombre.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Ventana con retraso</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Ventana nueva</h1>
    <input id="n" value="Lucía"> <button id="go">Abrir en 10 s</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const nombre = document.getElementById('n').value;
      mostrar('La ventana se abrirá en 10 segundos…');
      setTimeout(() => {
        const v = window.open('', '_blank', 'width=320,height=200');
        if (!v) return mostrar('El navegador ha bloqueado la ventana emergente');
        v.document.title = 'Hola';
        v.document.body.style.background = 'red';     // document.bgColor está obsoleto
        v.document.body.style.color = 'white';
        v.document.body.style.font = '24px system-ui';
        v.document.body.textContent = 'Hola, ' + nombre;
        mostrar('Ventana abierta');
      }, 10000);
    });
    </script>
    </body>
    </html>





### 5. Abre una ventana nueva y cambia su tamaño cada 10 segundos.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Cambiar el tamaño de una ventana</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Ventana que cambia</h1><button id='go'>Abrir</button> <button id='parar' class='sec'>Parar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    let ventana = null, id = null;
    document.getElementById('go').addEventListener('click', () => {
      ventana = window.open('', 'redimensionable', 'width=300,height=200');
      if (!ventana) return mostrar('El navegador ha bloqueado la ventana emergente');
      ventana.document.body.textContent = 'Cambio de tamaño cada 10 segundos';
      id = setInterval(() => {
        if (ventana.closed) { clearInterval(id); return mostrar('La ventana se ha cerrado'); }
        const ancho = 250 + Math.floor(Math.random() * 400);
        const alto = 150 + Math.floor(Math.random() * 300);
        ventana.resizeTo(ancho, alto);      // solo funciona en ventanas abiertas con window.open
        mostrar('Nuevo tamaño: ' + ancho + ' × ' + alto);
      }, 10000);
    });
    document.getElementById('parar').addEventListener('click', () => { clearInterval(id); mostrar('Parado'); });
    </script>
    </body>
    </html>





### 6. A los 10 segundos, abre una segunda ventana que, 20 segundos después, cambie el color de fondo de la primera.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Una ventana que cambia a la otra</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Ventana principal</h1><p>En 10 segundos se abrirá otra ventana.</p>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    setTimeout(() => {
      const v = window.open('', 'segunda', 'width=320,height=200');
      if (!v) return mostrar('El navegador ha bloqueado la ventana emergente');
      v.document.body.textContent = 'Soy la segunda ventana. En 20 s cambiaré el fondo de la primera.';
      // window.opener, desde la segunda ventana, es la ventana que la abrió
      v.setTimeout(() => {
        v.opener.document.body.style.background = '#fde68a';
        v.document.body.textContent = 'Hecho: he cambiado el color de la ventana principal.';
      }, 20000);
      mostrar('Segunda ventana abierta');
    }, 10000);
    </script>
    </body>
    </html>





### 7. Pide nombre, apellidos y edad y, si es mayor de edad, abre una ventana con su nombre completo y un mensaje de bienvenida.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Bienvenida a mayores de edad</title>
    <style>
    body{font-family:system-ui,sans-serif;margin:1rem;line-height:1.5;color:#1f2937}
    button{margin:.25rem .25rem .25rem 0;padding:.4rem .8rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
    button.sec{background:#6b7280}input,select{padding:.3rem;margin:.2rem 0}
    table{border-collapse:collapse;margin-top:.5rem}td,th{border:1px solid #cbd5e1;padding:.25rem .5rem}
    .resultado{margin-top:.75rem;padding:.5rem;background:#f1f5f9;border-radius:6px;white-space:pre-wrap;font-family:ui-monospace,monospace;font-size:.9rem}
    .par{background:#dbeafe}.impar{background:#fef3c7}

    </style>
    </head>
    <body>
    <h1>Registro</h1>
    <p><input id="n" placeholder="Nombre" value="Ana"> <input id="a" placeholder="Apellidos" value="Ruiz Soto">
    <input id="e" type="number" placeholder="Edad" value="20"></p><button id="go">Enviar</button>
    
    <script>
    function mostrar(texto) {
      document.getElementById('resultado').textContent += texto + '\n';
    }
    function limpiar() {
      document.getElementById('resultado').textContent = '';
    }

    document.getElementById('go').addEventListener('click', () => {
      const nombre = document.getElementById('n').value.trim();
      const apellidos = document.getElementById('a').value.trim();
      const edad = Number(document.getElementById('e').value);
      if (!nombre || !apellidos || !edad) return mostrar('Rellena todos los datos');
      if (edad < 18) return mostrar('Lo siento, ' + nombre + ': hay que ser mayor de edad');

      const v = window.open('', 'bienvenida', 'width=360,height=200');
      if (!v) return mostrar('El navegador ha bloqueado la ventana emergente');
      const h1 = v.document.createElement('h1');
      h1.textContent = '¡Bienvenido, ' + nombre + ' ' + apellidos + '!';
      v.document.body.replaceChildren(h1);
      mostrar('Ventana de bienvenida abierta');
    });
    </script>
    </body>
    </html>



Para practicar con corrección automática, prueba los [retos de JavaScript de easycode](https://easycode.es/retos.html).
