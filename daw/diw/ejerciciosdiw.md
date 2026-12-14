> Versión web con la teoría y el resto de la materia: [https://daw.easycode.es/ejerciciosdiw.php](https://daw.easycode.es/ejerciciosdiw.php)

# Ejercicios de CSS resueltos: Flexbox, Grid y responsive

Diez ejercicios originales de maquetación con HTML y CSS. Pulsa **Ejecutar** para ver cada solución funcionando; en los de diseño adaptable, abre la página en una ventana estrecha o en el móvil para ver el cambio. La teoría está en los apuntes de [modelo de cajas](apuntesdiwcajas.php), [Flexbox y Grid](apuntesdiwflexgrid.php) y [diseño adaptable](apuntesdiwresponsive.php).



### 1. Especificidad: un párrafo tiene a la vez la etiqueta `p`, la clase `aviso` y el id `principal`, y tres reglas le dan colores distintos. Averigua qué color gana y por qué, y añade una regla que lo cambie sin usar `!important`.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Especificidad</title>
    <style>
    body { font-family: system-ui, sans-serif; margin: 2rem; }
    /* Especificidad (id, clases, etiquetas) */
    p              { color: gray;  }   /* (0,0,1) */
    .aviso         { color: orange; }  /* (0,1,0) */
    #principal, #otro { color: green; }   /* (1,0,0) → gana */
    /* Para ganar al id sin !important hace falta más especificidad: id + clase */
    #otro.urgente  { color: crimson; font-weight: bold; }   /* (1,1,0) */
    </style>
    </head>
    <body>
    <p id="principal" class="aviso">Este párrafo es verde: el id pesa más que la clase y la etiqueta.</p>
    <p id="otro" class="aviso urgente">Con la clase «urgente» añadida, gana la regla de id + clase.</p>
    <p class="aviso">Este solo tiene la clase: naranja.</p>
    <p>Y este solo es un párrafo: gris.</p>
    </body>
    </html>





### 2. Modelo de cajas: crea dos tarjetas con `width: 300px`, 20 px de relleno y 5 px de borde. Comprueba cuánto miden realmente con `box-sizing: content-box` y con `border-box`.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modelo de cajas</title>
    <style>
    body { font-family: system-ui, sans-serif; margin: 2rem; }
    .caja { width: 300px; padding: 20px; border: 5px solid #2563eb; margin-bottom: 1rem; background: #eff6ff; }
    .contenido { box-sizing: content-box; }   /* ancho total = 300 + 2·20 + 2·5 = 350 px */
    .borde     { box-sizing: border-box; }    /* ancho total = 300 px; el contenido se reduce a 250 px */
    </style>
    </head>
    <body>
    content-box: mide 350 px de ancho en total.
    border-box: mide 300 px; el relleno y el borde van por dentro.
    <p>Por eso muchas hojas de estilo empiezan con <code>*, *::before, *::after { box-sizing: border-box; }</code>.</p>
    </body>
    </html>





### 3. Barra de navegación con Flexbox: logotipo a la izquierda y enlaces a la derecha, centrados verticalmente, con separación uniforme entre enlaces.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barra de navegación con Flexbox</title>
    <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, sans-serif; }
    .barra {
      display: flex;
      justify-content: space-between;   /* logo a un lado, menú al otro */
      align-items: center;              /* centrado vertical */
      padding: 0.75rem 1.5rem;
      background: #1e293b;
    }
    .logo { color: #fbbf24; font-weight: 700; font-size: 1.3rem; text-decoration: none; }
    .menu { display: flex; gap: 1.25rem; list-style: none; margin: 0; padding: 0; }
    .menu a { color: #e2e8f0; text-decoration: none; }
    .menu a:hover, .menu a:focus-visible { color: #fff; text-decoration: underline; }
    </style>
    </head>
    <body>
    <nav class="barra">
      <a class="logo" href="#">MiWeb</a>
      <ul class="menu">
        <li><a href="#">Inicio</a></li>
        <li><a href="#">Cursos</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Contacto</a></li>
      </ul>
    </nav>
    </body>
    </html>





### 4. Centrar: centra una tarjeta en horizontal y en vertical dentro de una caja de 300 px de alto, primero con Flexbox y después con Grid.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Centrar con Flexbox y Grid</title>
    <style>
    body { font-family: system-ui, sans-serif; margin: 1rem; display: grid; gap: 1rem; }
    .zona { height: 300px; background: #f1f5f9; border: 2px dashed #94a3b8; }
    .tarjeta { padding: 1rem 1.5rem; background: #2563eb; color: #fff; border-radius: 8px; }
    .con-flex { display: flex; justify-content: center; align-items: center; }
    .con-grid { display: grid; place-items: center; }   /* place-items = align-items + justify-items */
    </style>
    </head>
    <body>
    Centrada con Flexbox
    Centrada con Grid
    </body>
    </html>





### 5. Maquetación con Grid: crea una página con cabecera, menú lateral de 200 px, contenido principal y pie, usando `grid-template-areas`.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maquetación con grid-template-areas</title>
    <style>
    * { box-sizing: border-box; }
    body {
      margin: 0; min-height: 100vh; font-family: system-ui, sans-serif;
      display: grid;
      grid-template-columns: 200px 1fr;
      grid-template-rows: auto 1fr auto;
      grid-template-areas:
        "cabecera cabecera"
        "lateral  principal"
        "pie      pie";
    }
    header { grid-area: cabecera; background: #1e293b; color: #fff; padding: 1rem; }
    aside  { grid-area: lateral;  background: #e2e8f0; padding: 1rem; }
    main   { grid-area: principal; padding: 1rem; }
    footer { grid-area: pie; background: #cbd5e1; padding: 0.75rem 1rem; }
    </style>
    </head>
    <body>
    <header>Cabecera</header>
    <aside>Menú lateral</aside>
    <main><h1>Contenido</h1><p>Las áreas con nombre hacen que la estructura se lea en el propio CSS.</p></main>
    <footer>Pie de página</footer>
    </body>
    </html>





### 6. Tarjetas adaptables: muestra una galería de tarjetas que se reparten solas en tantas columnas como quepan, cada una de al menos 200 px, sin usar media queries.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galería adaptable con auto-fill</title>
    <style>
    * { box-sizing: border-box; }
    body { margin: 1rem; font-family: system-ui, sans-serif; }
    .galeria {
      display: grid;
      /* tantas columnas como quepan, de 200 px mínimo y repartiendo el sobrante */
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 1rem;
    }
    .tarjeta { background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 1rem; }
    .tarjeta h2 { margin: 0 0 .5rem; font-size: 1.1rem; }
    </style>
    </head>
    <body>
    <p>Cambia el ancho de la ventana: el número de columnas se ajusta solo.</p>
    
      <article class="tarjeta"><h2>HTML</h2><p>Estructura.</p></article>
      <article class="tarjeta"><h2>CSS</h2><p>Presentación.</p></article>
      <article class="tarjeta"><h2>JavaScript</h2><p>Comportamiento.</p></article>
      <article class="tarjeta"><h2>Accesibilidad</h2><p>Para todos.</p></article>
      <article class="tarjeta"><h2>Rendimiento</h2><p>Que cargue rápido.</p></article>
    
    </body>
    </html>





### 7. Diseño responsive con media queries: un bloque de dos columnas que pasa a una sola en pantallas de menos de 600 px, partiendo del diseño para móvil.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Media queries</title>
    <style>
    * { box-sizing: border-box; }
    body { margin: 1rem; font-family: system-ui, sans-serif; }
    .bloque { display: grid; gap: 1rem; }        /* móvil primero: una columna */
    .bloque > div { padding: 1rem; background: #dbeafe; border-radius: 8px; }
    .aviso::after { content: "Pantalla estrecha: una columna"; }

    @media (min-width: 600px) {
      .bloque { grid-template-columns: 2fr 1fr; }   /* a partir de 600 px, dos columnas */
      .aviso::after { content: "Pantalla ancha: dos columnas"; }
    }
    </style>
    </head>
    <body>
    <p class="aviso"></p>
    
      Contenido principal
      Columna lateral
    
    </body>
    </html>





### 8. Formulario accesible: crea un formulario de contacto en el que cada campo tenga su etiqueta asociada, los obligatorios se indiquen también con texto y el foco del teclado se vea con claridad.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulario accesible</title>
    <style>
    * { box-sizing: border-box; }
    body { margin: 1.5rem; font-family: system-ui, sans-serif; max-width: 32rem; }
    label { display: block; font-weight: 600; margin-top: 1rem; }
    input, textarea { width: 100%; padding: .5rem; border: 1px solid #64748b; border-radius: 6px; font: inherit; }
    /* El foco debe verse siempre: nunca outline: none sin alternativa */
    input:focus-visible, textarea:focus-visible, button:focus-visible { outline: 3px solid #f59e0b; outline-offset: 2px; }
    .obligatorio { color: #b91c1c; }
    .ayuda { font-size: .9rem; color: #475569; margin: .25rem 0 0; }
    button { margin-top: 1rem; padding: .6rem 1.2rem; border: 0; border-radius: 6px; background: #1d4ed8; color: #fff; font: inherit; }
    </style>
    </head>
    <body>
    <form>
      <p>Los campos marcados con <span class="obligatorio">*</span> son obligatorios.</p>
      <label for="nombre">Nombre <span class="obligatorio">* (obligatorio)</span></label>
      <input id="nombre" name="nombre" autocomplete="name" required>

      <label for="email">Correo electrónico <span class="obligatorio">* (obligatorio)</span></label>
      <input id="email" name="email" type="email" autocomplete="email" required aria-describedby="ayuda-email">
      <p id="ayuda-email" class="ayuda">Solo lo usaremos para responderte.</p>

      <label for="mensaje">Mensaje</label>
      <textarea id="mensaje" name="mensaje" rows="4"></textarea>

      <button type="submit">Enviar</button>
    </form>
    </body>
    </html>





### 9. Variables CSS y modo oscuro: define los colores de la página con variables y cámbialos todos de una vez cuando el sistema del usuario use el modo oscuro.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Variables CSS y modo oscuro</title>
    <style>
    :root {
      --fondo: #ffffff;
      --texto: #1e293b;
      --acento: #2563eb;
      --tarjeta: #f1f5f9;
    }
    @media (prefers-color-scheme: dark) {
      :root {
        --fondo: #0f172a;
        --texto: #e2e8f0;
        --acento: #60a5fa;
        --tarjeta: #1e293b;
      }
    }
    body { margin: 0; padding: 1.5rem; background: var(--fondo); color: var(--texto); font-family: system-ui, sans-serif; }
    .tarjeta { background: var(--tarjeta); border-left: 5px solid var(--acento); padding: 1rem; border-radius: 6px; }
    a { color: var(--acento); }
    </style>
    </head>
    <body>
    
      <h1>Un tema, dos modos</h1>
      <p>Cambia tu sistema a modo oscuro y recarga: los colores cambian sin tocar ninguna regla, solo las variables.</p>
      <p><a href="#">Un enlace de ejemplo</a></p>
    
    </body>
    </html>





### 10. Cabecera fija y transiciones: haz que la cabecera se quede pegada arriba al desplazarse con `position: sticky` y que los botones cambien de color y tamaño suavemente al pasar el ratón, respetando a quien prefiere menos movimiento.

#### Código:


    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sticky y transiciones</title>
    <style>
    body { margin: 0; font-family: system-ui, sans-serif; }
    header { position: sticky; top: 0; background: #1e293b; color: #fff; padding: 1rem; z-index: 1; }
    main { padding: 1rem; }
    main p { height: 140px; background: #f1f5f9; margin: 0 0 1rem; padding: 1rem; border-radius: 6px; }
    .boton {
      display: inline-block; padding: .6rem 1.2rem; border-radius: 6px;
      background: #2563eb; color: #fff; text-decoration: none;
      transition: background-color .25s ease, transform .25s ease;
    }
    .boton:hover, .boton:focus-visible { background: #1d4ed8; transform: scale(1.05); }
    @media (prefers-reduced-motion: reduce) {
      .boton { transition: none; }   /* sin animaciones para quien lo ha pedido en su sistema */
    }
    </style>
    </head>
    <body>
    <header>Cabecera fija <a class="boton" href="#">Entrar</a></header>
    <main>
      <p>Desplázate hacia abajo: la cabecera se queda arriba.</p>
      <p>Contenido de relleno.</p>
      <p>Más contenido.</p>
      <p>Y más contenido.</p>
      <p>Fin.</p>
    </main>
    </body>
    </html>



Para practicar con corrección automática, prueba el [curso interactivo de HTML y CSS](https://easycode.es/curso-html-css.html) y los [retos web de easycode](https://easycode.es/retos-html-css.html).
