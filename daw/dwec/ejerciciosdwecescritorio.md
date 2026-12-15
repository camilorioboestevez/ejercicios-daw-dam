> Versión web con la demo y el resto de la materia: [https://daw.easycode.es/ejerciciosdwecescritorio.php](https://daw.easycode.es/ejerciciosdwecescritorio.php)

# Ejercicio resuelto: un escritorio web con ventanas en JavaScript

Un ejercicio más largo que los habituales, de los que sirven como práctica final del módulo o como punto de partida para un [proyecto de fin de ciclo](https://daw.easycode.es/proyectofinaldaw.php): un mini escritorio que funciona en el navegador. Tiene iconos que abren aplicaciones al hacer doble clic, ventanas que se arrastran por la barra de título, se ponen delante al pulsarlas y se cierran, una barra de tareas con reloj y un bloc de notas que recuerda lo que escribes. Todo con HTML, CSS y JavaScript, sin jQuery ni otras librerías.

<img src="escritorio/escritorio.png" style="max-width:100%;height:auto" loading="lazy" width="900" height="520" alt="Mini escritorio web con las ventanas Notas, Calculadora y Acerca de abiertas y la barra de tareas abajo" />

[Abre la demo](escritorio/index.html) y prueba a arrastrar las ventanas antes de mirar el código. Funciona también en el móvil.

## Enunciado

Crea una página que simule un escritorio con estas condiciones:

1.  A la izquierda, tres iconos: Notas, Calculadora y Acerca de. Con doble clic (o Enter con el teclado) se abre la aplicación en una ventana.
2.  Si la aplicación ya está abierta, no se abre otra vez: su ventana pasa al frente.
3.  Las ventanas se arrastran desde la barra de título, con ratón o con el dedo, y no pueden salirse de la pantalla.
4.  Al pulsar una ventana, se pone delante de las demás y se marca como activa.
5.  Abajo hay una barra de tareas con un botón por ventana abierta y un reloj. El botón trae su ventana al frente.
6.  La aplicación Notas guarda el texto en `localStorage`, así que sigue ahí al recargar. La Calculadora suma dos números mientras escribes.

Pista: guarda las ventanas abiertas en un `Map` y usa los [eventos de puntero](https://daw.easycode.es/apuntesdweceventos.php) (`pointerdown`, `pointermove` y `pointerup`) para el arrastre.

## Solución paso a paso

### 1. Las aplicaciones como datos

Cada aplicación es un objeto con su título y una función que fabrica su contenido. Así, añadir una aplicación nueva no obliga a tocar el resto del código.

    // 1. Las aplicaciones: título y una función que crea su contenido
    const apps = {
      notas: {
        titulo: 'Notas',
        crear() {
          const area = document.createElement('textarea');
          area.value = localStorage.getItem('notas') ?? '';
          area.addEventListener('input', () => localStorage.setItem('notas', area.value));
          return area;
        },
      },
      calculadora: {
        titulo: 'Calculadora',
        crear() {
          const caja = document.createElement('div');
          caja.innerHTML = '<input type="number" value="0" aria-label="a"> + <input type="number" value="0" aria-label="b"> = <output>0</output>';
          const [a, b] = caja.querySelectorAll('input');
          const res = caja.querySelector('output');
          caja.addEventListener('input', () => { res.textContent = Number(a.value) + Number(b.value); });
          return caja;
        },
      },
      acerca: {
        titulo: 'Acerca de',
        crear() {
          const p = document.createElement('p');
          p.textContent = 'Mini escritorio hecho con HTML, CSS y JavaScript, sin librerías.';
          return p;
        },
      },
    };

    const abiertas = new Map();      // nombre de la app -> { ventana, boton }
    let zSuperior = 10;
    let desplazamiento = 0;

### 2. Traer una ventana al frente

Un contador que solo crece da a la ventana pulsada el `z-index` más alto. A la vez, se marca como activa la ventana y su botón de la barra de tareas.

    // 2. Traer una ventana al frente
    function activar(nombre) {
      for (const [n, { ventana, boton }] of abiertas) {
        ventana.classList.toggle('activa', n === nombre);
        boton.classList.toggle('activa', n === nombre);
      }
      const v = abiertas.get(nombre);
      if (v) v.ventana.style.zIndex = ++zSuperior;
    }

### 3. Abrir y cerrar ventanas

Se crea la ventana con `createElement`. El título se escribe con `textContent` y no dentro del `innerHTML`, para que un título con caracteres especiales no rompa el HTML. Cada ventana nueva aparece un poco desplazada para que no tape del todo a la anterior.

    // 3. Abrir (o reactivar si ya está abierta)
    function abrir(nombre) {
      if (abiertas.has(nombre)) return activar(nombre);
      const app = apps[nombre];

      const ventana = document.createElement('section');
      ventana.className = 'ventana';
      ventana.innerHTML = `<div class="barra"><span></span><button aria-label="Cerrar">✕</button></div><div class="contenido"></div>`;
      ventana.querySelector('.barra span').textContent = app.titulo;
      ventana.querySelector('.contenido').append(app.crear());
      ventana.style.left = `${150 + desplazamiento}px`;
      ventana.style.top = `${40 + desplazamiento}px`;
      desplazamiento = (desplazamiento + 30) % 150;   // cada ventana nueva, un poco más abajo
      document.body.append(ventana);

      const boton = document.createElement('button');
      boton.textContent = app.titulo;
      boton.addEventListener('click', () => activar(nombre));
      document.querySelector('.tareas').append(boton);

      abiertas.set(nombre, { ventana, boton });
      ventana.addEventListener('pointerdown', () => activar(nombre));
      ventana.querySelector('.barra button').addEventListener('click', () => cerrar(nombre));
      hacerArrastrable(ventana);
      activar(nombre);
    }

    function cerrar(nombre) {
      const { ventana, boton } = abiertas.get(nombre);
      ventana.remove();
      boton.remove();
      abiertas.delete(nombre);
    }

### 4. El arrastre

Al pulsar la barra se guarda la distancia entre el puntero y la esquina de la ventana; al mover, la ventana se coloca en la posición del puntero menos esa distancia, limitada a los bordes de la pantalla. `setPointerCapture` hace que la barra siga recibiendo los movimientos aunque el puntero se salga de ella, y `touch-action: none` en el CSS evita que en el móvil el gesto haga scroll de la página.

    // 4. Arrastrar por la barra de título con eventos de puntero (ratón y pantalla táctil)
    function hacerArrastrable(ventana) {
      const barra = ventana.querySelector('.barra');
      barra.addEventListener('pointerdown', (e) => {
        if (e.target.closest('button')) return;        // el botón de cerrar no arrastra
        const difX = e.clientX - ventana.offsetLeft;
        const difY = e.clientY - ventana.offsetTop;
        barra.setPointerCapture(e.pointerId);

        function mover(ev) {
          const maxX = innerWidth - ventana.offsetWidth;
          const maxY = innerHeight - 40 - barra.offsetHeight;   // que no se esconda tras la barra de tareas
          ventana.style.left = `${Math.min(Math.max(ev.clientX - difX, 0), maxX)}px`;
          ventana.style.top = `${Math.min(Math.max(ev.clientY - difY, 0), maxY)}px`;
        }
        function soltar() {
          barra.removeEventListener('pointermove', mover);
          barra.removeEventListener('pointerup', soltar);
        }
        barra.addEventListener('pointermove', mover);
        barra.addEventListener('pointerup', soltar);
      });
    }

### 5. Iconos y reloj

    // 5. Iconos con doble clic (y Enter con el teclado) y reloj de la barra de tareas
    document.querySelectorAll('.icono').forEach((icono) => {
      icono.addEventListener('dblclick', () => abrir(icono.dataset.app));
      icono.addEventListener('keydown', (e) => { if (e.key === 'Enter') abrir(icono.dataset.app); });
    });

    function actualizarReloj() {
      document.querySelector('.reloj').textContent =
        new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
    }
    actualizarReloj();
    setInterval(actualizarReloj, 1000);

### El HTML y el CSS

    <div class="iconos">
      <button class="icono" data-app="notas"><span>📝</span>Notas</button>
      <button class="icono" data-app="calculadora"><span>🧮</span>Calculadora</button>
      <button class="icono" data-app="acerca"><span>ℹ️</span>Acerca de</button>
    </div>
    <div class="barra-tareas"><div class="tareas"></div><span class="reloj"></span></div>

      * { box-sizing: border-box; }
      body { margin: 0; height: 100vh; overflow: hidden; font-family: system-ui, sans-serif;
             background: linear-gradient(135deg, #1e3a5f, #3b6ea5); }
      .iconos { display: flex; flex-direction: column; gap: 12px; padding: 16px; width: 110px; }
      .icono { background: none; border: 0; color: #fff; cursor: pointer; padding: 6px; border-radius: 6px;
               display: flex; flex-direction: column; align-items: center; gap: 4px; font: inherit; font-size: 13px; }
      .icono span { font-size: 32px; }
      .icono:hover, .icono:focus-visible { background: rgba(255,255,255,.18); outline: none; }
      .ventana { position: absolute; width: 300px; min-height: 160px; background: #fff; border-radius: 8px;
                 box-shadow: 0 8px 24px rgba(0,0,0,.35); display: flex; flex-direction: column; }
      .ventana.activa { box-shadow: 0 10px 30px rgba(0,0,0,.55); outline: 2px solid #f5c518; }
      .barra { display: flex; align-items: center; justify-content: space-between; padding: 6px 8px 6px 12px;
               background: #2b2b2b; color: #fff; border-radius: 8px 8px 0 0; cursor: move; user-select: none;
               touch-action: none; }
      .barra button { background: #e5484d; color: #fff; border: 0; border-radius: 4px; width: 24px; height: 24px; cursor: pointer; }
      .contenido { padding: 12px; flex: 1; }
      .contenido textarea { width: 100%; height: 110px; font: inherit; }
      .contenido input { width: 70px; }
      .barra-tareas { position: fixed; left: 0; right: 0; bottom: 0; height: 40px; background: rgba(0,0,0,.7);
                      display: flex; align-items: center; gap: 6px; padding: 0 8px; color: #fff; }
      .barra-tareas button { background: #444; color: #fff; border: 0; border-radius: 4px; padding: 6px 10px; cursor: pointer; }
      .barra-tareas button.activa { background: #f5c518; color: #000; }
      .reloj { margin-left: auto; font-variant-numeric: tabular-nums; }

El fichero completo, listo para abrir en el navegador, es el de la [demo](escritorio/index.html): guárdalo con «Guardar como».

## Para seguir practicando

- Añade un botón para minimizar: la ventana se oculta y vuelve al pulsar su botón en la barra de tareas.
- Guarda en `localStorage` la posición de cada ventana para que se abran donde las dejaste.
- Permite cambiar el tamaño de las ventanas arrastrando la esquina inferior derecha.
- Crea una aplicación nueva, por ejemplo una lista de tareas, añadiendo solo una entrada al objeto `apps`.

Si te atascas con algún paso, repasa los apuntes del [DOM](https://daw.easycode.es/apuntesdwecdom.php), de [eventos](https://daw.easycode.es/apuntesdweceventos.php) y de [almacenamiento local](https://daw.easycode.es/apuntesdwecalmacenamiento.php).
